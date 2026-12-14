import fs from 'fs/promises';
import path from 'path';
import { fileURLToPath, pathToFileURL } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

function hasErrorCode(error, code) {
  return error !== null
    && typeof error === 'object'
    && 'code' in error
    && error.code === code;
}

function getErrorDetails(error) {
  return error instanceof Error ? error.message : String(error);
}

async function collectModuleAssetsPaths(paths, modulesPath) {
  modulesPath = path.join(__dirname, modulesPath);

  const moduleStatusesPath = path.join(__dirname, 'modules_statuses.json');

  try {
    // Read module_statuses.json
    const moduleStatusesContent = await fs.readFile(moduleStatusesPath, 'utf-8');
    const moduleStatuses = JSON.parse(moduleStatusesContent);

    // Read module directories
    const moduleDirectories = (await fs.readdir(modulesPath)).sort();
    const reactModules = [];

    for (const moduleDir of moduleDirectories) {
      if (moduleDir === '.DS_Store') {
        // Skip .DS_Store directory
        continue;
      }

      // Check if the module is enabled (status is true)
      if (moduleStatuses[moduleDir] === true) {
        const reactEntryPath = path.join(modulesPath, moduleDir, 'resources', 'ts', 'index.ts');

        try {
          await fs.access(reactEntryPath);
          reactModules.push(moduleDir);
        } catch (error) {
          // A React entry point for a module is optional.
          if (!hasErrorCode(error, 'ENOENT')) {
            throw new Error(
              `Failed to check React entry for module "${moduleDir}" at "${reactEntryPath}": ${getErrorDetails(error)}`,
            );
          }
        }

        const viteConfigPath = path.join(modulesPath, moduleDir, 'vite.config.js');

        try {
          await fs.access(viteConfigPath);
        } catch (error) {
          // Vite configuration for a module is optional.
          if (hasErrorCode(error, 'ENOENT')) continue;

          throw new Error(
            `Failed to check Vite config for module "${moduleDir}" at "${viteConfigPath}": ${getErrorDetails(error)}`,
          );
        }

        try {
          // Convert to a file URL for Windows compatibility, then import the module config.
          const moduleConfigURL = pathToFileURL(viteConfigPath);
          const moduleConfig = await import(moduleConfigURL.href);

          if (moduleConfig.paths && Array.isArray(moduleConfig.paths)) {
            paths.push(...moduleConfig.paths);
          }
        } catch (error) {
          throw new Error(
            `Failed to import Vite config for module "${moduleDir}" at "${viteConfigPath}": ${getErrorDetails(error)}`,
          );
        }
      }
    }

    await writeReactModuleRegistry(reactModules, modulesPath);
  } catch (error) {
    throw new Error(
      `Failed to collect module assets and generate the React module registry: ${getErrorDetails(error)}`,
    );
  }

  return paths;
}

async function writeReactModuleRegistry(moduleNames, modulesPath) {
  const registryPath = path.join(__dirname, 'resources', 'ts', 'app', 'generated', 'modules.ts');
  const imports = moduleNames.map((moduleName, index) => {
    const entryPath = path.join(modulesPath, moduleName, 'resources', 'ts', 'index.ts');
    const importPath = path.relative(path.dirname(registryPath), entryPath)
      .replaceAll('\\', '/')
      .replace(/\.ts$/, '');

    return `import module${index} from '${importPath}';`;
  });
  const instances = moduleNames.map((_, index) => `    module${index},`);
  const generated = [
    '// THIS FILE IS AUTO-GENERATED.',
    '// DO NOT EDIT MANUALLY.',
    '',
    ...imports,
    '',
    'const modules = [',
    ...instances,
    '];',
    '',
    'export default modules;',
    '',
  ].join('\n');

  await fs.mkdir(path.dirname(registryPath), {recursive: true});

  let current = null;

  try {
    current = await fs.readFile(registryPath, 'utf-8');
  } catch (error) {
    // The registry has not been created yet; this is normal during the first run.
    if (hasErrorCode(error, 'ENOENT')) {
      current = null;
    } else {
      throw new Error(
        `Failed to read generated module registry at "${registryPath}": ${getErrorDetails(error)}`,
      );
    }
  }

  if (current !== generated) {
    await fs.writeFile(registryPath, generated, 'utf-8');
  }
}

export default collectModuleAssetsPaths;
