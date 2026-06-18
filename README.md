# Portal Académico - Métodos HTTP GET y POST en PHP

Este es un proyecto web educativo desarrollado en PHP estructurado de forma moderna y responsiva. Su objetivo principal es demostrar de manera práctica el funcionamiento de los métodos de petición HTTP **GET** y **POST** del lado del servidor.

## 🚀 Características del Proyecto
-   **Navegación Dinámica (GET)**: Menú interactivo que envía el nombre de la sección activa a través de parámetros de consulta en la URL (`?seccion=Nombre`). El servidor procesa la variable y renderiza dinámicamente la información correspondiente.
-   **Formulario de Contacto (POST)**: Un formulario que captura el **Nombre** y **Correo Electrónico** del usuario. Al enviarse, los datos se transmiten de forma segura en el cuerpo de la petición HTTP (`POST`) y el servidor los recupera y los muestra en una tarjeta de confirmación en pantalla.
-   **Diseño Moderno & Premium**: Estilizado con CSS nativo usando fuentes de Google (Outfit), gradientes sutiles, bordes redondeados y efectos interactivos (Glassmorphism).

---

## 🛠️ Requisitos de Ejecución
Para visualizar y ejecutar este proyecto de forma local, necesitas un entorno de ejecución PHP.

### Opción 1: Servidor Local (XAMPP / WAMP / Laragon)
1. Descarga e instala [XAMPP](https://www.apachefriends.org/).
2. Copia la carpeta de este proyecto dentro del directorio de publicación:
   - En Windows (XAMPP): `C:\xampp\htdocs\`
3. Inicia el módulo **Apache** en el Panel de Control de XAMPP.
4. Abre tu navegador web y accede a:
   `http://localhost/nombre-de-la-carpeta/index.php`

### Opción 2: Servidor Embebido de PHP (Línea de Comandos)
Si tienes el ejecutable de PHP configurado en tu variable de entorno `PATH`:
1. Abre una terminal en la carpeta raíz del proyecto.
2. Ejecuta el comando:
   ```bash
   php -S localhost:8000
   ```
3. Abre tu navegador web e ingresa a:
   `http://localhost:8000`

---

## 📂 Estructura del Proyecto
-   `index.php`: Archivo principal que contiene toda la estructura HTML5, lógica de procesamiento en PHP y los estilos de diseño CSS.

---

## ⚙️ Explicación Técnica
-   **GET**: El servidor recibe el parámetro a través de la variable superglobal `$_GET['seccion']`. Se valida el contenido contra una lista de secciones autorizadas para evitar inyección y luego se muestra en pantalla.
-   **POST**: El formulario de contacto utiliza el método `method="POST"`. El servidor recibe estos datos a través de `$_POST['nombre']` y `$_POST['correo']`. Se utiliza `htmlspecialchars()` para sanitizar los campos antes de renderizarlos y prevenir ataques de Scripting Entre Sitios (XSS).
