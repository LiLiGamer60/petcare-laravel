# Diagrama entidad-relación (Mermaid)
```mermaid
erDiagram
 USERS ||--o{ ROL_USUARIO : asigna
 ROL ||--o{ ROL_USUARIO : contiene
 CATEGORIAS ||--o{ MASCOTAS : clasifica
 USERS ||--o{ SOLICITUDES : realiza
 MASCOTAS ||--o{ SOLICITUDES : recibe
 EMPRESA {
  bigint id PK
  string nombre
  string correo
  string telefono
  string direccion
 }
 USERS { bigint id PK string name string email string password }
 ROL { bigint id PK string nombre }
 ROL_USUARIO { bigint user_id FK bigint rol_id FK }
 CATEGORIAS { bigint id PK string nombre }
 MASCOTAS { bigint id PK bigint categoria_id FK string nombre string estado }
 SOLICITUDES { bigint id PK bigint user_id FK bigint mascota_id FK string estado }
```
`users` es la tabla estándar de Laravel. `empresa` es singleton lógico: se administra el primer registro.
