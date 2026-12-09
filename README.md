# VetCare — aplicación Laravel

La documentación principal, incluida la descripción del proyecto, instalación, configuración de la agenda y recordatorios, está en el [README del repositorio](../README.md).

## Inicio rápido

Desde esta carpeta (`laravel/`):

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

Antes de migrar, configura en `.env` los datos de una base de datos vacía. Consulta la [guía de instalación](../README.md#instalación-local) para el paso a paso.

El proyecto PHP original y el volcado `sistema_citas.sql` se encuentran en la raíz del repositorio. Ese SQL es solo referencia de la versión anterior; no lo importes directamente en la base Laravel.
