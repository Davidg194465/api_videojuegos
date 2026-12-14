# 🎮 Game Store

## Descripción
Game Store es un proyecto académico desarrollado con HTML, CSS, JavaScript y PHP. Permite consultar, visualizar y registrar videojuegos mediante una API REST que utiliza un archivo JSON para almacenar la información.

## Tecnologías utilizadas
- HTML5
- CSS3
- JavaScript
- PHP
- JSON
- Git y GitHub

## Funcionalidades
- Consultar todos los videojuegos.
- Buscar videojuegos por ID.
- Registrar nuevos videojuegos.
- Mostrar detalles de cada videojuego.
- Filtrar videojuegos por plataforma.
- Validar los datos ingresados.
- Manejar errores de lectura y escritura.
- Guardar los registros en un archivo JSON.

## Estructura del proyecto
- `index.html`: estructura de la página.
- `estilos.css`: diseño visual.
- `app.js`: funciones e interacción.
- `videojuegos.php`: API en PHP.
- `videojuego.json`: almacenamiento de videojuegos.

## Endpoint de la API
La API se consulta localmente mediante:

`http://localhost/api_videojuegos/videojuegos.php`

### Métodos HTTP
- **GET:** consulta todos los videojuegos.
- **GET con ID:** consulta un videojuego específico.
- **POST:** registra un videojuego