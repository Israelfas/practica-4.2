# Práctica 4.2 · Despliegue y automatización de flujos

API Laravel 12 con un pipeline de integración continua en GitHub Actions. En
cada push y en cada pull request el flujo instala las dependencias, valida la
sintaxis y ejecuta las pruebas, incluida la de `GET /api/health`.

## Archivos

| Archivo | Para qué |
| ------- | -------- |
| `.github/workflows/ci.yml` | Pipeline de GitHub Actions |
| `routes/api.php` | Ruta `GET /api/health` |
| `tests/Feature/HealthTest.php` | Pruebas del endpoint de salud |

## Qué hace el pipeline

1. Descarga el código y prepara PHP 8.3.
2. Valida `composer.json` e instala las dependencias con Composer.
3. Revisa la sintaxis de los archivos PHP con `php -l`.
4. Copia `.env.example` a `.env` y genera la clave de la aplicación.
5. Ejecuta `php artisan test` y publica el resultado en el resumen de la
   ejecución. Si una prueba falla, aparece marcada como error con su nombre.

El repositorio no contiene `.env`, claves ni credenciales: el `.env` se crea en
la máquina del pipeline a partir de la plantilla.

## Ejecutar las pruebas en local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan test
```
