# Laravel Project Agent Guidelines

## Build/Lint/Test Commands
- **Run tests**: `./vendor/bin/phpunit`
- **Run single test**: `./vendor/bin/phpunit tests/Feature/ExampleTest.php`
- **Run test suite**: `./vendor/bin/phpunit --testsuite Feature` or `./vendor/bin/phpunit --testsuite Unit`
- **Code style check**: `./vendor/bin/php-cs-fixer fix --dry-run --diff`
- **Fix code style**: `./vendor/bin/php-cs-fixer fix`
- **Build assets**: `npm run dev` (development) or `npm run production` (production)
- **Watch assets**: `npm run watch`

## Code Style Guidelines
- **PHP**: Follow PSR-12 and Laravel preset (configured in .styleci.yml)
- **Imports**: Use alphabetical order, no unused imports (disabled in styleci)
- **Naming**: PascalCase for classes, camelCase for methods/variables
- **Types**: Use PHP 8+ type hints and return types
- **Models**: Use `$fillable`, `$hidden`, and `$casts` properties
- **Controllers**: Extend base Controller, use validation traits
- **Tests**: Use descriptive test methods, arrange-act-assert pattern
- **Error handling**: Use Laravel's built-in exception handling and validation