# Laravel practical exercises

Eight original exercises using Laravel Illuminate collections and validator components, runnable without a web server.

## Features
- Collection transformations and aggregation
- Sorting and pagination
- Nested request validation
- Inventory alerts
- Nested order rules with duplicate SKU detection
- Completed-order aggregates using collection pipelines

## Project structure
- `src/Exercises.php` — solutions
- `tests/run.php` — checks

## Local setup and verification

```sh
cd laravel-lab # from repository root
composer install
composer test
```

## Quality and scope

The CI workflow executes the included tests on pushes and pull requests. See the Actions tab for actual run results. This is an AI-assisted original portfolio demonstration or learning project; it uses synthetic data and does not claim production deployment.

PHP 8.3 and Composer required. These exercises use standalone Laravel components rather than a complete app.

## Practice workflow

Try the requirements above independently, compare with the provided reference solutions, and run the 12 executable checks. No full Laravel application, database, or HTTP server is required.
