# Kimchi Foods

Aplicación web Laravel 12 para Kimchi Foods, orientada a ventas, presencia digital y pedidos por WhatsApp.

## Stack

- Laravel 12
- PHP 8+
- MySQL
- Bootstrap 5.3
- Blade Templates
- Eloquent ORM
- Font Awesome
- XAMPP para desarrollo local

## Instalación en XAMPP

1. Clona o copia este proyecto dentro de `htdocs`.
2. Crea una base de datos MySQL llamada `kimchi_foods`.
3. Ejecuta:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```
4. Configura el archivo `.env` con tu conexión local de MySQL.
5. Si deseas usar la imagen de marca real, reemplaza los archivos dentro de `public/assets/images`.
6. Accede al sitio desde `http://localhost/kimchi-foods/public` o configura un virtual host.

## Acceso administrativo

- Email: `admin@kimchifoods.com`
- Password: `password`

## Estructura principal

- Vistas públicas en `resources/views/pages`
- Layouts en `resources/views/layouts`
- Componentes Blade en `resources/views/components`
- Panel admin en `resources/views/admin`
- Migraciones en `database/migrations`
- Seeders en `database/seeders`
- SQL de referencia en `database/sql/kimchi_foods.sql`

## SEO

- Meta title y description configurables
- Open Graph en layout principal
- URL amigables para detalle de producto
- Sitemap recomendado para producción en una siguiente iteración

## Notas

Este scaffold está preparado para una instalación estándar de Laravel 12. Después de instalar Breeze, registra el middleware `admin` en `bootstrap/app.php` si aún no existe y confirma que las rutas de autenticación estén activas.
