# Build a reversible migration with Laravel Schema Blueprint

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer. Enable PDO SQLite to run this repository's standalone tests.
2. Copy `ImportSchema.php` to `app/Services/ImportSchema.php`. Change its namespace to `App\Services` and import `App\Services\ImportSchema` wherever you use it.
3. Generate `php artisan make:migration create_import_batches_table` and call the copied class from its `up()` and `down()` using `Schema::getFacadeRoot()`.
4. Run `php artisan migrate` in development. The resulting table stores one external ID per import source.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   (new ImportSchema())->up(\Illuminate\Support\Facades\Schema::getFacadeRoot());
   ~~~

6. On a disposable test database, confirm the table and unique index exist after migrate and the table is removed after rollback. Copy `ImportSchemaTest.php` to `tests/Unit/ImportSchemaTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=ImportSchemaTest`.

[Laravel documentation](https://laravel.com/docs/13.x/migrations)
