# Manual técnico — PetCare
## Arquitectura
Aplicación MVC Laravel: rutas `routes/web.php`, controladores en `app/Http/Controllers`, modelos Eloquent en `app/Models`, vistas Blade en `resources/views`, estilos externos en `public/css/petcare.css`, esquema con migraciones y carga inicial con `DatabaseSeeder`.

## Módulos
1. Mascotas: alta, listado paginado, edición y eliminación; valida especie, edad, sexo, estado y categoría.
2. Categorías: CRUD y conteo de mascotas relacionadas; evita eliminar categorías con registros dependientes.
3. Solicitudes: cliente crea y consulta las propias; Editor/Administrador cambia estado; el propietario o Administrador cancela.
4. Usuarios/roles: Administrador asigna uno de los roles.
5. Empresa: Administrador modifica datos institucionales.

## Seguridad
- Breeze implementa login/logout y protección CSRF.
- Laravel aplica hashing a passwords con cast `hashed`.
- Middleware `role` verifica autorización por rol y responde 403.
- Rutas bajo `auth`; configuración y asignación de roles protegidas.
- Validación server-side, Eloquent y claves foráneas.
- No publicar credenciales demo; cambiar claves y `APP_DEBUG=false` en producción.

## Relaciones
User N:M Rol vía rol_usuario. Categoria 1:N Mascota. User 1:N Solicitud. Mascota 1:N Solicitud. Empresa guarda configuración general.

## Componentes principales
- `DashboardController`: métricas.
- `MascotaController`, `CategoriaController`, `SolicitudController`.
- `EmpresaController`, `UsuarioController`.
- `RoleMiddleware`.
- Blade `layouts/petcare` compartido.
