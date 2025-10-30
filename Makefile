.PHONY: setup test sync demo clean help

help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Available targets:'
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}'

setup: ## Install dependencies and configure the demo app
	@echo "Installing package dependencies..."
	cd packages/analyst-polls && composer install
	@echo "Installing demo app dependencies..."
	cd example-app && composer install
	@echo "Running migrations..."
	cd example-app && php artisan migrate --force
	@echo "Publishing package assets..."
	cd example-app && php artisan vendor:publish --tag=analyst-polls-assets --force
	@echo "Seeding demo polls..."
	cd example-app && php artisan tinker --execute="(new \TradeEngine\AnalystPolls\Database\Seeders\DemoPollsSeeder)->run();" || \
		php artisan tinker --execute="use TradeEngine\AnalystPolls\Models\{AnalystAction, Poll}; \
		\$$actions = [['source_firm' => 'Goldman Sachs', 'ticker' => 'AAPL', 'previous_rating' => 'Neutral', 'new_rating' => 'Buy', 'headline' => 'Goldman Sachs upgrades Apple Inc.', 'acted_at' => now()->subHours(2)], \
		['source_firm' => 'Morgan Stanley', 'ticker' => 'TSLA', 'previous_rating' => 'Buy', 'new_rating' => 'Hold', 'headline' => 'Morgan Stanley downgrades Tesla', 'acted_at' => now()->subHours(5)], \
		['source_firm' => 'JP Morgan', 'ticker' => 'NVDA', 'previous_rating' => 'Hold', 'new_rating' => 'Overweight', 'headline' => 'JP Morgan upgrades NVIDIA', 'acted_at' => now()->subHours(8)]]; \
		foreach (\$$actions as \$$data) { \$$action = AnalystAction::create(\$$data); Poll::create(['analyst_action_id' => \$$action->id, 'status' => 'active']); } \
		echo 'Demo polls seeded!';"
	@echo "Setup complete!"

test: ## Run Pest tests for the package
	cd packages/analyst-polls && vendor/bin/pest

sync: ## Sync analyst actions from TrendSeekerMax API
	cd example-app && php artisan analyst-polls:sync

demo: ## Start the Laravel development server
	cd example-app && php artisan serve --host=0.0.0.0 --port=5000

clean: ## Clean up vendor directories and caches
	rm -rf packages/analyst-polls/vendor
	rm -rf example-app/vendor
	cd example-app && php artisan cache:clear || true
	cd example-app && php artisan config:clear || true
	@echo "Cleaned up successfully!"
