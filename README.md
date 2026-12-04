# PetCare — proyecto Laravel base

Este ZIP contiene una **base mínima de Laravel 11** con pantalla de inicio y configuración inicial. No es aún la entrega final con login, roles y CRUD completos.

## Local
PHP 8.2+, Composer.
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```
Para desplegar, subir el contenido de esta carpeta a la raíz del repo. En Render configura Dockerfile y variables `APP_KEY` (generada con `php artisan key:generate --show` localmente), `APP_ENV=production`, `APP_DEBUG=false`. SQLite en disco efímero no conserva datos entre despliegues; para uso persistente configura base de datos administrada.
