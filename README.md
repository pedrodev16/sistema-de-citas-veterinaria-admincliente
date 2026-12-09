# VetCare — Sistema de gestión de citas veterinarias

Aplicación web para que los clientes administren sus mascotas y soliciten consultas veterinarias, mientras el personal organiza la agenda, confirma citas y registra su atención.

La nueva versión está construida con **Laravel 12**, **PHP 8.2+** y **MySQL/MariaDB**. La interfaz está en español y adaptada a móvil. El proyecto PHP original y su volcado SQL siguen en la raíz como referencia; la aplicación activa está dentro de [`laravel/`](laravel/).

## Funcionalidades

### Para clientes

- Crear una cuenta e iniciar o cerrar sesión.
- Registrar varias mascotas con especie, raza, fecha de nacimiento y notas.
- Solicitar una cita para una mascota y consultar su historial.
- Ver las próximas citas, su estado y los datos de cada reserva.
- Editar o cancelar citas que todavía no hayan sido atendidas.
- Buscar y filtrar citas por mascota, especie, motivo, fecha o estado.

### Para el personal veterinario

- Consultar las citas de toda la clínica y los datos de contacto de los clientes.
- Revisar la agenda semanal organizada por día.
- Confirmar solicitudes, marcar consultas como atendidas o cancelarlas.
- Filtrar las reservas por cliente, mascota, fecha y estado.

### Agenda y recordatorios

- Disponibilidad inicial: lunes a sábado, de 08:00 a 17:00, en bloques de 30 minutos.
- El formulario muestra los bloques libres; el servidor vuelve a validar fecha, horario y disponibilidad al guardar.
- Los días y horas de atención se pueden configurar.
- Se programa un recordatorio por correo para las citas confirmadas, aproximadamente 24 horas antes.

## Tecnologías

| Área | Tecnología |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Base de datos | MySQL o MariaDB; SQLite para desarrollo opcional |
| Persistencia | Eloquent ORM y migraciones Laravel |
| Interfaz | Blade, Bootstrap 5 y CSS propio |
| Autenticación | Sesiones Laravel y contraseñas con hash |
| Correo y tareas | Mail de Laravel y Scheduler |

## Requisitos

- PHP 8.2 o superior con extensiones `Ctype`, `cURL`, `DOM`, `Fileinfo`, `Filter`, `Hash`, `Mbstring`, `OpenSSL`, `PDO`, `Tokenizer`, `XML` y el controlador de base de datos correspondiente (`pdo_mysql` o `pdo_sqlite`).
- Composer 2.
- MySQL/MariaDB y un cliente para crear la base de datos.
- Git para clonar el repositorio.

## Instalación local

### 1. Clonar el repositorio

```bash
git clone <URL_DEL_REPOSITORIO>
cd sistema-de-citas-veterinaria-laravel
```

En Windows PowerShell, desde la carpeta del repositorio:

```powershell
Set-Location laravel
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

### 2. Instalar dependencias y preparar el entorno

```bash
composer install
```

Si `.env` todavía no existe, créalo desde el ejemplo (`cp .env.example .env` en macOS/Linux). Luego genera la clave de la aplicación:

```bash
php artisan key:generate
```

### 3. Crear la base de datos

En MySQL o MariaDB, crea una base vacía:

```sql
CREATE DATABASE sistema_citas_laravel
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Configura los valores de conexión en `.env`:

```dotenv
APP_NAME="VetCare"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_TIMEZONE=America/Caracas

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_citas_laravel
DB_USERNAME=root
DB_PASSWORD=tu_clave
```

No subas `.env` al repositorio: contiene configuración privada. El archivo `.env.example` sirve como plantilla.

### 4. Ejecutar las migraciones

```bash
php artisan migrate
```

Las migraciones crean las tablas de usuarios, mascotas y citas, además de las tablas de soporte de Laravel. Si ya ejecutaste las migraciones iniciales y una migración posterior quedó pendiente, vuelve a ejecutar `php artisan migrate`; no es necesario borrar la base.

### 5. Iniciar la aplicación

```bash
php artisan serve
```

Abre [http://127.0.0.1:8000](http://127.0.0.1:8000), crea una cuenta y registra una mascota para comenzar a reservar.

## Crear una cuenta de personal

El registro público crea cuentas con rol `cliente`. Para dar acceso a la agenda de la clínica, crea primero la cuenta y luego, desde la carpeta `laravel/`, ejecuta:

```bash
php artisan usuarios:asignar-rol correo@clinica.com veterinario
```

También puedes asignar el rol `admin`:

```bash
php artisan usuarios:asignar-rol correo@clinica.com admin
```

El personal puede ver las citas y datos de contacto de los clientes. No hay una opción pública para elevar roles.

## Configurar el horario de atención

En `.env` puedes modificar la hora de apertura, cierre e intervalo:

```dotenv
CLINIC_OPENS=08:00
CLINIC_CLOSES=17:00
CLINIC_SLOT_MINUTES=30
```

Los días de atención están en `laravel/config/schedule.php`, usando ISO-8601: lunes es `1` y domingo `7`. Por defecto la clínica atiende de lunes a sábado.

## Configurar recordatorios por correo

En desarrollo, Laravel usa `MAIL_MAILER=log` por defecto y escribe los mensajes en `laravel/storage/logs/laravel.log`. Para enviar correos reales, configura SMTP en `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.ejemplo.com
MAIL_PORT=587
MAIL_USERNAME=usuario
MAIL_PASSWORD=clave
MAIL_SCHEME=tls
MAIL_FROM_ADDRESS="citas@clinica.com"
MAIL_FROM_NAME="VetCare"
```

El programador ejecuta `citas:recordatorios` cada diez minutos. En desarrollo, inicia el scheduler en otra terminal:

```bash
php artisan schedule:work
```

En un servidor Linux configura el cron de Laravel:

```cron
* * * * * cd /ruta/al/repositorio/laravel && php artisan schedule:run >> /dev/null 2>&1
```

## Estructura principal

```text
laravel/
├── app/Http/Controllers/   # Autenticación, citas, mascotas y agenda
├── app/Models/             # Usuario, mascota y cita
├── app/Console/Commands/   # Recordatorios y asignación de roles
├── config/schedule.php     # Horario de atención de la clínica
├── database/migrations/    # Esquema de la aplicación
├── resources/views/        # Vistas Blade en español
├── public/css/vetcare.css  # Identidad visual adaptable a móvil
└── routes/                 # Rutas web y tareas programadas
```

## Seguridad y reglas de negocio

- Las rutas de gestión requieren sesión autenticada.
- Los clientes solo pueden ver y cambiar sus propias mascotas y citas.
- Las acciones de personal están protegidas por middleware de rol.
- Los formularios incluyen protección CSRF y validación del lado servidor.
- Las vistas Blade escapan la salida y las contraseñas se guardan con hash.
- No se permiten reservas en días cerrados, fuera del horario configurado o en bloques ya ocupados.

## Base de datos PHP original

El volcado `sistema_citas.sql` pertenece a la versión PHP anterior y se conserva como referencia. La nueva aplicación usa un esquema distinto; para una instalación limpia crea una base vacía y ejecuta las migraciones de Laravel. No importes el SQL antiguo directamente sobre esa base.
