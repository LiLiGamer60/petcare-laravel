# Manual paso a paso de instalación y despliegue
## Local (Windows)
1. Instalar PHP 8.2+, Composer, Node.js LTS y MySQL (por ejemplo XAMPP/Laragon).
2. Crear proyecto: `composer create-project laravel/laravel petcare`; entrar a carpeta.
3. Instalar Breeze: `composer require laravel/breeze --dev`; `php artisan breeze:install blade`; `npm install`; `npm run build`.
4. Copiar archivos de este paquete a la raíz del Laravel, conservando `vendor`, `node_modules`, `artisan`, `.env` y archivos del framework.
5. Crear base `petcare` en MySQL. Copiar `.env.example` a `.env` si aún no existe y configurar DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=petcare, DB_USERNAME, DB_PASSWORD.
6. Agregar alias middleware siguiendo `bootstrap/app.middleware-snippet.php`.
7. `php artisan key:generate`; `php artisan migrate --seed`; `php artisan storage:link`.
8. `php artisan serve`; abrir http://127.0.0.1:8000. Breeze crea las páginas login/registro.
9. Probar usuarios de README y cada rol.

## Publicación
Opción de alojamiento: VPS/hosting PHP con soporte PHP 8.2+, Composer, MySQL y HTTPS; alternativa de laboratorio: Render/Railway/Fly.io según disponibilidad y plan vigente, más base de datos MySQL externa. Los planes gratuitos cambian y pueden suspender servicios; confirmar condiciones antes de entregar.

1. Subir repositorio Git privado/público según indicación docente.
2. Crear servicio PHP y base MySQL en proveedor; registrar variables de entorno de producción (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://dominio`, `DB_*`, `APP_KEY`).
3. Instalar dependencias `composer install --no-dev --optimize-autoloader`; compilar assets `npm ci && npm run build`.
4. Ejecutar `php artisan migrate --force`; si requiere cuentas demo, ejecutar `php artisan db:seed --force` solo en ambiente de evaluación.
5. Configurar raíz web del servidor en directorio `public` de Laravel, no en la raíz del repositorio.
6. Configurar almacenamiento persistente, permisos de `storage` y `bootstrap/cache`, HTTPS y backups.
7. Revisar `/login`, dashboard, CRUD, autorización y logs. Desactivar registro público si no se requiere y crear usuarios de evaluación seguros.
8. No subir `.env`, contraseñas reales ni claves a Git.

## Evidencia
Capturas: login, dashboard, mascotas CRUD, categorías CRUD, solicitudes, administración de roles, empresa, responsive móvil y respuestas 403 al intentar ruta sin rol.
