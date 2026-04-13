FROM php:8.2-cli

# crear carpeta de trabajo 
WORKDIR /var/www

# instalar dependencias del sistema y herramientas de php
RUN apt-get update && apt-get install -y \
    libpq-dev libpng-dev libonig-dev libxml2-dev \
    zip unzip curl libzip-dev

# Cambiar pdo_mysql por pdo_pgsql
RUN docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd zip

# copiar composer de la imagen oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# copiar codigo del proyecto
COPY . .

# Instalación de dependencias si no existe la carpeta vendor
RUN composer install --no-interaction --optimize-autoloader --no-dev || true

# dar permisos a las carpetas de escritura (Vital para Laravel en Mac/Docker)
RUN chmod -R 777 storage bootstrap/cache

# exponer puerto a trabajar
EXPOSE 8000

# Comandos para ejecutar laravel (estilo uvicorn de tus otros proyectos)
CMD ["php", "artisan", "serve", "--host", "0.0.0.0", "--port", "8000"]