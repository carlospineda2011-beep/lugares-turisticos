# Catálogo de Lugares Turísticos de El Salvador

Aplicación web desarrollada en Laravel que permite explorar destinos turísticos de El Salvador, visualizar el detalle de cada lugar y enviar un formulario de contacto para solicitar más información. Los datos se obtienen desde un archivo JSON en lugar de una base de datos, con el objetivo de comprender el flujo del patrón MVC en Laravel.

## Tecnologías utilizadas
- Laravel 
- PHP 
- Bootstrap 
- Archivos JSON como fuente de datos

## Instalación

1. Clonar el repositorio:
   ```bash
   git clone <URL-de-tu-repositorio>
   cd lugares-turisticos

2. Instalará dependencias: 
composer install

3.	Copiar el archivo de entorno y generar la clave de la aplicación:

cp .env.example .env

4.	Levantar el servidor:

php artisan serve

5.	Abrir en el navegador:

http://127.0.0.1:8000

Flujo MVC implementado

	1.	Modelo (app/Models/Lugar.php): en lugar de conectarse a una base de datos, lee y decodifica el archivo storage/app/data/lugares.json mediante el método obtenerTodos(), y busca un lugar específico por id con find().
	2.	Controlador (app/Http/Controllers/LugarController.php): obtiene los datos desde el modelo y los envía a las vistas mediante index() (listado completo) y show() (detalle de un lugar).
	3.	Controlador de contacto (app/Http/Controllers/ContactoController.php): muestra el formulario de contacto asociado a un lugar (create()) y valida y procesa el envío (store()), mostrando una vista de confirmación.
	4.	Vistas (resources/views/): construidas con Blade, muestran el listado de destinos, el detalle de cada uno, el formulario de contacto y la confirmación de envío.
	5.	Rutas (routes/web.php): conectan las URLs con los métodos correspondientes de cada controlador.
php artisan key:generate

Flujo de datos: JSON → Modelo → Controlador → Vista → Usuario

## Funcionalidades

- Listado de destinos turísticos (Ruta de las Flores, Puerto de La Libertad, Volcán de Santa Ana, Lago de Coatepeque, Tour por el Centro Histórico de San Salvador)
- Detalle de cada lugar (título, departamento, categoría, precio, descripción)
- Formulario de contacto para solicitar más información
- Confirmación de envío del formulario

## Capturas de pantalla

### Listado de destinos

<img src="Capturas/Listado.png" width="500">

### Detalle de un lugar

<img src="Capturas/detalle.png" width="500">

### Formulario de contacto

<img src="Capturas/formulario.png" width="500">

### Confirmación de envío

<img src="Capturas/Confirmacion.png" width="500">

Autor

Carlos Peña