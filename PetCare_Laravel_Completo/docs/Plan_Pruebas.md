# Plan de pruebas y evidencias
| Caso | Acción | Resultado esperado |
|---|---|---|
| P01 | Login con credenciales válidas | Dashboard y nombre de usuario |
| P02 | Login incorrecto | Mensaje de validación, sin sesión |
| P03 | Logout | Sesión cerrada, redirige a login |
| P04 | Admin crea/edita/elimina mascota | CRUD persistido en MySQL |
| P05 | Admin CRUD categoría | Datos persistidos; impide borrar categoría con mascotas |
| P06 | Cliente envía solicitud | Solicitud Pendiente vinculada a usuario/mascota |
| P07 | Cliente visita /empresa | HTTP 403 |
| P08 | Editor intenta asignar roles | HTTP 403 |
| P09 | Admin cambia rol | Relación pivot actualizada |
| P10 | Empresa actualiza contacto | Cambios persistidos |
| P11 | Móvil 375px | Menú y tablas utilizables con scroll horizontal |
| P12 | Datos inválidos | Validación Laravel no guarda registro |
