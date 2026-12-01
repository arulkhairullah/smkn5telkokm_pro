<p align="center">
    <h3>DOCUMENTATION FOR APPLICATION</h3>
</p>

## Setting UP for Production Live

Here is the command, run firstly:

- php artisan migrate:fresh
- php artisan db:seed
- php artisan storage:link

## Optimize Live Server
- php artisan config:cache
- php artisan route:cache
- php artisan view:cache
- php artisan optimize
- composer install --optimize-autoloader --no-dev

- php artisan config:clear
- php artisan route:clear
- php artisan view:clear
- php artisan optimize:clear

## Updated Package in Live Server
- composer install --no-scripts
- composer dump-autoload
- or to do two command on top, just type: composer update

## Creating loss directory
- storage/framework/cache/data
- storage/framework/testing
- storage/framework/views
- storage/framework/sessions

Shared hosted, change a bit code:

New Laravel version made a change to the default database character set, and it’s now utf8mb4 which includes support for storing emojis. This only affects new applications and as long as you are running MySQL v5.7.7 and higher you do not need to do anything.

below codes to resolve the promblem:

<pre>
    use Illuminate\Support\Facades\Schema; // add this line

    class AppServiceProvider extends ServiceProvider
    {
        public function boot()
        {
           Schema::defaultStringLength(191); // add this line
        }
    }
</pre>
