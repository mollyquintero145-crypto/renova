ReNova – Plataforma de Gestión de Residuos de Construcción y Demolición (RCD)

1. Descripción del proyecto

ReNova es una plataforma web desarrollada por Renux, orientada a la gestión, consulta, seguimiento y aprovechamiento de los Residuos de Construcción y Demolición (RCD) en Colombia.

Su propósito es facilitar la organización de la información de los residuos generados en actividades de construcción, demolición, remodelación y adecuación, promoviendo su reutilización y aprovechamiento.

2. Objetivo general

Desarrollar una plataforma web que permita registrar, administrar, consultar y realizar seguimiento a los Residuos de Construcción y Demolición, facilitando la conexión entre generadores, gestores y posibles reutilizadores.

3. Tecnologías utilizadas

- HTML5: estructura de las páginas web.
- CSS3: diseño y estilos de la plataforma.
- JavaScript: funcionalidades e interactividad.
- PHP: procesamiento de información y conexión con el servidor.
- MySQL: almacenamiento y gestión de datos.
- Git y GitHub: control de versiones y trabajo colaborativo.
- API REST: intercambio y gestión de información mediante solicitudes HTTP.

4. Módulos del sistema

- Autenticación y usuarios: registro e inicio de sesión.
- Gestión de materiales RCD: administración de información de los residuos.
- Publicaciones: consulta y gestión de materiales publicados.
- Gestión de usuarios y roles: administración de los diferentes tipos de acceso.
- Solicitudes: gestión de solicitudes relacionadas con los materiales.
- Seguimiento: consulta de información relacionada con los procesos del sistema.

5. Base de datos

El proyecto cuenta con dos bases de datos independientes:

- renovas_db: base de datos principal de la plataforma ReNova.
- residuos_db: base de datos utilizada por la API REST para la gestión de residuos.

Ambas tienen estructuras independientes y no comparten información automáticamente.

6. API REST

El proyecto incorpora una API REST para gestionar información mediante los siguientes métodos HTTP:

Método| Operación| Descripción
GET| Read| Consultar información
POST| Create| Registrar información
PUT| Update| Actualizar información
DELETE| Delete| Eliminar información



ReNova – Transformando residuos en nuevas oportunidades.
