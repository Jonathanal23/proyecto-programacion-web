L-Know: Plataforma de Aprendizaje de Idiomas
============================================

Descripción del Proyecto
-----------------------
L-Know es una aplicación web diseñada para facilitar el aprendizaje de idiomas. La plataforma permite a los usuarios registrarse, iniciar sesión, configurar su plan de estudio según el idioma y nivel de conocimiento, y practicar mediante ejercicios interactivos.

Funcionalidades principales:
- Registro de nuevos usuarios.
- Inicio de sesión con validación de correo y contraseña.
- Recuperación de contraseña (simulada).
- Configuración de un plan de estudio personalizado según el idioma, nivel de conocimiento y objetivo principal.
- Dashboard con menús de ejercicios.
- Ejercicios interactivos con selección de respuestas.
- Adaptabilidad a distintos tamaños de pantalla (responsive).

Instalación Local
-----------------
Para ejecutar el proyecto localmente, sigue estos pasos:

1. Clonar el repositorio:
   git clone <URL_DEL_REPOSITORIO>

2. Configurar un servidor local:
   - Instala XAMPP o cualquier servidor local compatible con PHP y MySQL.
   - Inicia Apache y MySQL desde el panel de control.

3. Crear la base de datos:
   - Abre phpMyAdmin y crea una base de datos llamada 'proyecto-programacion-web'.
   - Crea las siguientes tablas:

     CREATE TABLE data (
         id INT AUTO_INCREMENT PRIMARY KEY,
         name VARCHAR(100),
         email VARCHAR(100) UNIQUE,
         password VARCHAR(255)
     );

     CREATE TABLE plan (
         id INT AUTO_INCREMENT PRIMARY KEY,
         language VARCHAR(50),
         knowledge_level VARCHAR(50),
         principal_objective VARCHAR(50)
     );

4. Configurar conexión a la base de datos:
   Asegúrate de que las credenciales en los archivos PHP coincidan con tu servidor local:

   $server= "localhost";
   $user= "root";
   $key= "";
   $dataBase= "proyecto-programacion-web";
   $link= mysqli_connect($server, $user, $key, $dataBase);

5. Colocar archivos en la carpeta del servidor:
   - Copia todos los archivos PHP, CSS, JS e imágenes a la carpeta htdocs (si usas XAMPP) dentro de una subcarpeta, por ejemplo 'L-Know'.

6. Abrir la aplicación en el navegador:
   - Accede a http://localhost/L-Know/index.php para ver la página principal.

Uso
---
1. Página de inicio (index.php):
   - Contiene botones para iniciar sesión o registrarse.

2. Registro de usuario (register.php):
   - Completa los campos de nombre, correo y contraseña.
   - Después del registro, el usuario es redirigido a setup.php.

3. Configuración del plan de estudio (setup.php):
   - Selecciona el idioma, nivel de conocimiento y objetivo principal.
   - Al generar el plan, se guarda en la base de datos y se redirige al dashboard.php.

4. Dashboard (dashboard.php):
   - Visualiza el plan de estudio.
   - Cada menú permite acceder a ejercicios de práctica.

5. Ejercicios (exercises.php):
   - Contiene preguntas con múltiples opciones.
   - Permite regresar al dashboard con el botón "x".

6. Estilos y scripts:
   - Todos los estilos están en style.css.
   - La interacción de los menús del dashboard está en script.js.

Tecnologías Utilizadas
---------------------
- PHP
- MySQL
- HTML5
- CSS3 (con variables y media queries)
- JavaScript (DOM y eventos)
- Servidor local: XAMPP

Notas
-----
- La funcionalidad de recuperación de contraseña es simulada y no envía correos reales.
- La aplicación es responsiva y se adapta a distintos tamaños de pantalla, desde smartphones hasta desktops.
