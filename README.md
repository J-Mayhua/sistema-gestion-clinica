# HappyDent - Sistema de Gestión de Clínica Dental

Aplicación web PHP con arquitectura MVC casera para gestionar pacientes, doctores, disponibilidad y citas de una clínica dental. Proyecto de portafolio con foco en seguridad, claridad de código y flujo completo de reservas.

## Stack

- PHP 8+ (PDO/MySQL)
- MySQL 8.x / MariaDB 10.4+
- HTML5, CSS3 y JavaScript vanilla
- Apache + XAMPP para desarrollo local

## Estructura

```text
controllers/        Lógica de negocio y control de acceso
models/             Consultas PDO y reglas de datos
views/              Vistas de pacientes y doctores
config/             Bootstrap, sesiones, CSRF y conexión PDO
database/           schema.sql, seed_demo.sql y migraciones
assets/             CSS, JS e imágenes
public/index.php    Router de endpoints internos
index.php           Landing pública
```

## Instalación en XAMPP

1. Copia el proyecto en `C:\xampp\htdocs\sistema-gestion-clinica`.
2. Inicia Apache y MySQL desde XAMPP.
3. Crea el archivo `.env` a partir de `.env.example`.
   - En local: `DB_HOST=localhost`, `DB_PORT=3306`, `DB_USER=root`, `DB_PASSWORD=` (vacío), `DB_NAME=clinica`, `DB_SSL=false`.
4. Importa la base de datos local:
   - phpMyAdmin: importa `database/schema.sql` y luego `database/seed_demo.sql`.
   - O por terminal:
     ```bash
     mysql -u root < database/schema.sql
     mysql -u root < database/seed_demo.sql
     ```
5. Abre `http://localhost/sistema-gestion-clinica`.

`config/conexion.php` lee `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`, `DB_SSL` y `DB_SSL_CA`. Para Aiven usa SSL y apunta `DB_SSL_CA` a tu `ca.pem`.

## Usuarios demo

Datos ficticios incluidos en `database/seed_demo.sql`:

| Rol | Usuario / correo | Contraseña |
| --- | --- | --- |
| Paciente | `paciente_demo` | `DemoPaciente123!` |
| Paciente 2 | `paciente_demo2` | `DemoPaciente123!` |
| Doctor | `doctor.demo@example.com` | `DemoDoctor123!` |
| Doctor 2 | `ortodoncia.demo@example.com` | `DemoDoctor123!` |

## Flujo principal

- El paciente se registra, inicia sesión, elige un horario libre y solicita una cita.
- Al reservar, el horario pasa a `ocupado` dentro de una transacción con bloqueo `SELECT ... FOR UPDATE`.
- Si cancela, la cita pasa a `Cancelada` y el horario vuelve a `libre`.
- El doctor puede confirmar, completar o cancelar solo sus propias citas.
- Los estados siguen transiciones válidas: `Pendiente → Confirmada/Cancelada`, `Confirmada → Completada/Cancelada`.

## Seguridad

- Contraseñas con `password_hash`/`password_verify`.
- Consultas con prepared statements.
- CSRF en formularios y cambios por `POST`.
- Sesiones con `HttpOnly`, `SameSite=Lax` y regeneración al iniciar sesión.
- Control de acceso por rol y ownership de citas/horarios.
- `.htaccess` bloquea `.env`, `*.pem`, `*.sql`, `config/`, `models/` y `database/`.
- Errores detallados solo si `APP_DEBUG=true` (usar `false` en producción).

## Migraciones

Los cambios de esquema están en `database/migrations/`:

1. `000_precheck.sql`: revisa duplicados antes de crear UNIQUE.
2. `001_schema_hardening.sql`: añade `disponibilidad_id`, índices y UNIQUE.
3. `002_drop_login_doctor.sql`: elimina la tabla redundante `login_doctor`.

No ejecutes migraciones en producción sin backup y sin revisar el precheck.

## Capturas

> Pendiente: añadir capturas en `docs/screenshots/` (`landing.png`, `paciente.png`, `doctor.png`) después del rediseño visual.

## Licencia

MIT.
