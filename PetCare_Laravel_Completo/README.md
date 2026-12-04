# PetCare — Sistema web de adopción y cuidado de mascotas

Proyecto académico de referencia para Laravel 11/12 + PHP 8.2+ + MySQL.

## Incluye
- Autenticación Laravel Breeze (recomendado instalar con el comando de abajo).
- Roles Administrador, Editor y Cliente mediante `rol`, `rol_usuario`.
- CRUD de mascotas, categorías y solicitudes de adopción.
- Configuración general de empresa/sistema.
- Dashboard y layout común responsive.
- Migraciones y seeders.
- Manual técnico, despliegue, pruebas y prototipo.

## Requisitos
PHP 8.2+, Composer, Node.js/npm, MySQL 8/MariaDB, extensiones Laravel habituales.

## Instalación
1. Crear proyecto Laravel:
   ```bash
   composer create-project laravel/laravel petcare
   cd petcare
   ```
2. Copiar el contenido de este paquete sobre el proyecto Laravel recién creado (sin sobrescribir `vendor` ni `node_modules`).
3. Instalar Breeze para vistas Blade:
   ```bash
   composer require laravel/breeze --dev
   php artisan breeze:install blade
   npm install && npm run build
   ```
   Si Breeze pregunta por stack, elegir Blade.
4. Configurar `.env` con DB_DATABASE=petcare, DB_USERNAME y DB_PASSWORD.
5. Ejecutar:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
6. Entrar a http://127.0.0.1:8000

## Credenciales demo
Administrador: admin@petcare.test / PetCare2026!
Editor: editor@petcare.test / PetCare2026!
Cliente: cliente@petcare.test / PetCare2026!

Cambiar contraseñas antes de publicar. Las cuentas demo solo se crean mediante seeder.

## Módulos
- `/mascotas` — CRUD mascotas
- `/categorias` — CRUD categorías
- `/solicitudes` — solicitudes adopción
- `/empresa` — configuración de negocio (solo Administrador)
- `/usuarios` — gestión usuarios (solo Administrador)

## Nota
Este paquete es un scaffold funcional para instalar sobre Laravel. Las pantallas de auth las genera Breeze y el framework aporta sesiones, CSRF, hashing y validación.
