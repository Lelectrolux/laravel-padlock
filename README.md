```shell
composer require lelectrolux/laravel-padlock
```

```php
// In bootstrap/app.php
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\Lelectrolux\Padlock\PadlockMiddleware::class);
})
```

```dotenv
# In your .env
# PADLOCK_ENABLED=true
# PADLOCK_PASSWORD="padlock"
# PADLOCK_WHITELIST=
# PADLOCK_COOKIE_NAME=padlock
# Domain fallbacks to Laravel SESSION_DOMAIN
# PADLOCK_COOKIE_DOMAIN=
```

```shell
# If you want to publish the default config and view files
php artisan vendor:publish --provider="Lelectrolux\Padlock\PadlockServiceProvider"
```
