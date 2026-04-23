BandManager - Intranet de Gestión Musical
BandManager es una aplicación web integral diseñada para la digitalización y gestión operativa de bandas de música y asociaciones culturales. Esta plataforma permite centralizar los recursos musicales, la planificación de eventos y la administración de los integrantes en un entorno privado y seguro.

🛠️ Stack Tecnológico
El proyecto ha sido desarrollado utilizando un entorno LAMP/WAMP estándar para garantizar su portabilidad y estabilidad:

Backend: PHP 8.x (Arquitectura modular).

Base de Datos: MySQL / MariaDB (Diseño relacional).

Frontend: HTML5, CSS3 Avanzado (Flexbox & CSS Grid) y JavaScript.

Diseño Visual: Tipografías de Google Fonts y sistemas de iconografía vectorial (SVG).

✨ Características Principales
La plataforma se organiza en módulos especializados para cubrir todas las áreas de una agrupación musical:

Gestión de Repertorio: Archivo digital con soporte para metadatos (compositor, género) y vinculación directa a partituras (PDF) y audios de referencia.

Calendario dinámico: Planificación de actuaciones y ensayos con visualización interactiva y gestión de detalles logísticos.

Control de Plantilla: Directorio centralizado de músicos con clasificación por familia instrumental y datos de contacto.

Archivo Histórico: Vinculación de recursos multimedia (YouTube/Vimeo) a eventos pasados para conservar la memoria visual de la banda.

Panel Administrativo: Control total sobre el acceso de usuarios, gestión de privilegios y auditoría de la base de datos.

🔒 Seguridad y Roles
El sistema implementa una arquitectura de seguridad basada en RBAC (Role-Based Access Control) con los siguientes niveles:

Administrador: Acceso total al sistema y gestión de cuentas de usuario.

Directiva: Gestión de eventos, músicos y archivo musical.

Profesor: Capacidad de edición en el repertorio y material didáctico.

Músico: Acceso de consulta a la agenda, repertorio y ajustes personales.

Medidas de protección:

Cifrado de contraseñas mediante el algoritmo BCRYPT.

Prevención de inyecciones SQL mediante sanitización de entradas en el servidor.

Gestión de sesiones blindadas para evitar accesos no autorizados.

📁 Estructura del Proyecto
/css: Hojas de estilo unificadas y diseño responsivo.

/includes: Lógica de conexión a base de datos y configuración global.

/database: Scripts SQL para el despliegue de las tablas.

/img: Recursos gráficos y banners del sistema.

🚀 Instalación y Despliegue
Para poner en marcha el proyecto en un entorno local o servidor web:

Clonación: Descarga o clona el repositorio en tu directorio raíz (www o htdocs).

Base de Datos: Crea una nueva base de datos MySQL e importa el archivo localizado en /database/repertorio_banda.sql.

Configuración: Edita el archivo includes/db.php con tus credenciales locales (host, usuario, contraseña).

Acceso: Inicia la aplicación desde index.php en tu navegador.

✒️ Desarrollado por
Lorena Herranz Pascual - TuPerfilDeGitHub
