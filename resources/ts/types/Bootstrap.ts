export interface BootstrapData {
    locale: string;
    enabledModules: string[];

    translations: {
        core: Record<string, unknown>;
    };

    modules: Record<string, Record<string, unknown>>;
}
