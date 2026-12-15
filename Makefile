.PHONY: setup start env composer npm-install key storage-link migrate npm-dev npm-build npm-watch clear-cache serve clean launch

setup: start env composer npm-install key storage-link migrate npm-build

start: ## Start the DDEV project
	ddev start

env: ## Create .env from the example when missing
	ddev exec bash -lc 'test -f .env || cp .env.example .env'

composer: ## Install PHP dependencies
	ddev exec composer install

npm-install: ## Install JavaScript dependencies
	ddev exec npm install

key: ## Generate APP_KEY only when it is not configured
	ddev exec bash -lc 'grep -q "^APP_KEY=base64:.\+" .env || php artisan key:generate'

storage-link: ## Link public/storage to storage/app/public
	ddev exec php artisan storage:link

migrate: ## Run pending database migrations
	ddev exec php artisan migrate

npm-dev: ## Run Vite development server
	ddev exec npm run dev

npm-build: ## Build production frontend assets and module registry
	ddev exec npm run build

npm-watch: ## Rebuild assets when source files change
	ddev exec npm run watch

clear-cache: ## Clear Laravel's cached bootstrap and compiled files
	ddev exec php artisan optimize:clear

serve: ## Show DDEV project URLs
	ddev describe

launch: ## Open the project in a browser
	ddev launch

clean: clear-cache
