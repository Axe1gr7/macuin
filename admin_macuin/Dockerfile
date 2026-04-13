FROM php:8.4-cli

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    libpq-dev libpng-dev libonig-dev libxml2-dev \
    zip unzip curl libzip-dev

RUN docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . .

# ==============================================
# LIMPIEZA AUTOMÁTICA DE PROVIDERS INEXISTENTES
# ==============================================
# Ejecuta un script PHP en una sola línea (para evitar errores de parseo)
RUN php -r '$configFile = "config/app.php"; if (!file_exists($configFile)) exit(0); $content = file_get_contents($configFile); preg_match_all("/App\\\\Providers\\\\([a-zA-Z0-9]+)ServiceProvider::class/", $content, $matches); foreach ($matches[1] as $provider) { $file = "app/Providers/{$provider}ServiceProvider.php"; if (!file_exists($file)) { echo "Removing missing provider: App\\Providers\\{$provider}ServiceProvider\n"; $content = preg_replace("/[ \t]*".preg_quote("App\\Providers\\{$provider}ServiceProvider::class", "/").",?\n/", "", $content); } } file_put_contents($configFile, $content);'

# Instalar dependencias (si vendor no existe localmente, se instalará)
RUN if [ ! -d "vendor" ]; then composer install --no-interaction --optimize-autoloader; fi

# Limpiar caché de configuración
RUN php artisan config:clear || true && php artisan optimize:clear || true

RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8000
USER www-data
CMD ["php", "artisan", "serve", "--host", "0.0.0.0", "--port", "8000"]