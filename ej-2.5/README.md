# Apuntes INDEL · Proyecto integrador (Ej 2.5)

Mini-sistema de gestión académica: registro/login de usuarios y un panel
privado donde cada usuario administra sus propios apuntes de clase
(crear, listar, editar, eliminar). Cada usuario solo ve sus propios apuntes.

**Estudiante:** _(tu nombre)_
**Carnet:** _(tu carnet)_
**Módulo:** Desarrollo Web con VS Code · INDEL 2026

## Stack utilizado

- HTML5 semántico
- CSS3 (Flexbox + Grid + variables + media queries, diseño responsivo)
- JavaScript ES6+ (vanilla): búsqueda en vivo, contador de caracteres, modal de confirmación
- PHP 8.3 + PDO (arquitectura por capas: config / models / controllers / views / helpers)
- MySQL 8.0

## Cómo instalar y ejecutar

1. Copia la carpeta `ej-2.5/` completa dentro de tu `htdocs` (o `htdocs/<tu-carpeta>/indel-web/`).
2. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
3. Abre `http://localhost/phpmyadmin` e importa el archivo `esquema-final.sql`
   (pestaña **Importar** → seleccionar archivo → Continuar). Esto crea la
   base `indel_apuntes` con las tablas `usuarios` y `apuntes`.
4. Visita la aplicación en el navegador, por ejemplo:
   ```
   http://localhost/indel-web/ej-2.5/index.php
   ```
5. Crea tu primer usuario desde **"Crear cuenta gratis"** en la landing,
   inicia sesión y empieza a crear apuntes.

### Datos de ejemplo (opcional)

El `esquema-final.sql` no trae usuarios precargados porque las contraseñas
deben generarse con `password_hash()` desde el formulario real, nunca
escritas a mano en SQL. Si quieres apuntes de ejemplo:

1. Registra tu usuario desde la app.
2. En phpMyAdmin, copia el `id` que te asignó la tabla `usuarios`.
3. Descomenta y ajusta el bloque `INSERT INTO apuntes` al final de
   `esquema-final.sql` con ese id, y ejecútalo en la pestaña "SQL".

## Qué hace cada carpeta

| Carpeta / archivo   | Responsabilidad |
|---------------------|------------------|
| `config/`           | Conexión PDO a la base de datos (`getDB()`) |
| `helpers/`          | `auth.php`: `requireLogin()` y `currentUser()`, usados en cualquier página que necesite sesión |
| `models/`           | Clases que hablan con la BD: `Usuario.php` (registro/login) y `Apunte.php` (CRUD **siempre** filtrado por `usuario_id`) |
| `controllers/`      | Orquestan modelo + vista: `AuthController.php` (registro/login/logout) y `ApunteController.php` (CRUD del panel) |
| `views/`            | Solo HTML + variables. `layouts/` tiene el header/footer compartido; `auth/` y `apuntes/` tienen las vistas de cada sección |
| `public/css`        | Estilos responsivos de toda la app |
| `public/js/app.js`  | Búsqueda en vivo, contador de caracteres, modal de confirmación al eliminar |
| `index.php`         | Router único: lee `?accion=` y delega al controlador correspondiente |
| `esquema-final.sql` | Script para recrear la base de datos completa |

## Seguridad

- Las contraseñas se guardan con `password_hash()` (bcrypt), nunca en texto plano.
- Todo el CRUD de `apuntes` usa sentencias preparadas y **siempre** filtra
  por `usuario_id = ?` tomado de la sesión (`$_SESSION['user_id']`), nunca
  de un parámetro que venga del formulario o la URL. Así un usuario no
  puede ver, editar ni borrar apuntes de otro usuario aunque adivine el `id`.
- Las páginas del panel (`apuntes`, `apunte-crear`, `apunte-editar`,
  `apunte-eliminar`, `apunte-ver`) llaman `requireLogin()` al inicio, que
  redirige a `login` si no hay sesión activa.

## Cómo restaurar la base de datos desde cero

1. En phpMyAdmin, elimina la base `indel_apuntes` si existe (pestaña
   Operaciones → Eliminar la base de datos, o `DROP DATABASE indel_apuntes;`
   en la pestaña SQL).
2. Importa de nuevo `esquema-final.sql` (pestaña Importar).
3. Registra un usuario nuevo desde la app para volver a tener datos de prueba.
