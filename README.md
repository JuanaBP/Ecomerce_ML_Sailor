# Grupo2 -SOFTWARE PARA LA GESTIÓN Y PREDICCIÓN DE VENTAS MEDIANTE ANÁLISIS DE SERIES TEMPORALES PARA RETAIL DE K-BEAUTY SAILOR MOON SCZ”


## Descripción del Proyecto

El proyecto "Sistema E-Commerce y Gestión y prev predicción de ventas”" consiste en el desarrollo de un sitio web con su respectiva base de datos, arquitectura de software, y un servicio de pago por internet. El sitio tiene como objetivo gestionar usuarios, productos, compras, productos, promociones, ventas, pagos y generar reportes estadísticos de forma eficiente y optimizada. El sitio web será desarrollado utilizando el patrón de arquitectura MVC (Modelo-Vista-Controlador) en Laravel, con el uso de MySQL como gestor de base de datos y otros componentes tecnológicos como XAMPP, Composer, Node.js, Tailwind CSS y Bootstrap para mejorar la interfaz y experiencia de usuario.

## Casos de Uso

1. **CU1. Gestión de Usuarios** (Administrativos, Clientes)
2. **CU2. Gestión de Productos**
3. **CU3. Gestión de Compras**
4. **CU4. Gestión de Inventarios** (Ingresos, Salidas, Método de Inventario)
5. **CU5. Gestión de Promociones** (Imágenes 360)
6. **CU6. Gestión de Pedidos-Ventas**
7. **CU7. Gestión de Pagos**
8. **CU8. Reportes y Estadísticas**

## Requisitos del Proyecto

### Funcionalidades
1. **Implementación de Casos de Uso Aprobados**: Todos los casos de uso definidos deben ser implementados en el proyecto, lo que incluye el manejo de usuarios, productos, compras, inventarios, promociones, pedidos, pagos y reportes.
2. **Estilos Únicos (CSS)**: El sitio web debe contar con un estilo único y atractivo, utilizando CSS para personalizar la apariencia. Además, se debe permitir la selección de al menos 3 temas predeterminados (niños, jóvenes, adultos) o un modo día/noche que cambie según el horario del cliente.
3. **Contador de Visitas**: En cada página del sitio web debe incluirse un contador que muestre el número de visitas de la página, y este contador debe estar ubicado en el pie de página.
4. **Validación de Formulario**: Todos los formularios deben estar debidamente validados. Los mensajes de error y validación deben estar en español.
5. **Roles de Acceso**: El sistema debe contar con al menos dos roles de acceso diferentes (excluyendo al administrador).
6. **Seguridad de Contraseñas**: Las contraseñas de los usuarios deben ser cifradas utilizando un algoritmo de encriptación y deben cumplir con al menos tres parámetros de seguridad: complejidad, longitud mínima y bloqueo de cuenta tras varios intentos fallidos.
7. **Menú Dinámico**: El sitio debe incluir un menú dinámico que cambie según las secciones del sitio y permita una navegación eficiente entre las diferentes funcionalidades.

### Tecnologías Utilizadas

- **Framework**: Laravel (MVC)
- **Base de Datos**: MySQL
- **Entorno de Desarrollo**: XAMPP (para el servidor local)
- **Gestores de Dependencias**: Composer
- **Frontend**: Node.js, Tailwind CSS, Bootstrap
- **Otros Requisitos**: La autenticación debe ser segura y debe utilizar parámetros como complejidad, longitud de las contraseñas y un sistema de bloqueo por intentos fallidos.

## Instalación

### Requisitos Previos

1. **Instalar XAMPP**: Descargar e instalar XAMPP desde su página oficial. Asegurarse de tener el servidor Apache y MySQL activos.
2. **Instalar Composer**: Composer es necesario para gestionar las dependencias del proyecto Laravel.
3. **Instalar Node.js**: Asegurarse de tener Node.js para ejecutar el entorno de desarrollo y las herramientas de frontend.
4. **Instalar Tailwind CSS y Bootstrap**: Se debe configurar Tailwind CSS y Bootstrap en el proyecto para el diseño de la interfaz.

### Pasos para la Instalación

1. **Clonar el repositorio**: Descargar el repositorio del proyecto desde GitHub.
2. **Instalar las dependencias**:
   - Ejecutar `composer install` para instalar las dependencias de Laravel.
   - Ejecutar `npm install` para instalar las dependencias de Node.js y configurar el entorno de frontend.
3. **Configurar el archivo `.env`**:
   - Configurar las variables de entorno de base de datos en el archivo `.env`.
   - Asegurarse de que las credenciales de MySQL y el nombre de la base de datos sean correctos.
4. **Migrar la base de datos**: Ejecutar `php artisan migrate` para crear las tablas en la base de datos.
5. **Generar clave de la aplicación**: Ejecutar `php artisan key:generate` para generar una clave de aplicación única.
6. **Iniciar el servidor de desarrollo**: Ejecutar `php artisan serve` para iniciar el servidor local y acceder al proyecto en el navegador.

## Notas de Desarrollo

- **Seguridad**: La seguridad es una prioridad en este proyecto, por lo que se recomienda utilizar prácticas de seguridad como HTTPS, validación de formularios y protección contra ataques como SQL injection.
- **Rendimiento**: Para mejorar el rendimiento, se recomienda el uso de caché en las consultas a la base de datos y minimizar el tamaño de las imágenes para optimizar la carga del sitio.
- **Personalización**: Se deberá proporcionar un archivo de configuración para permitir la personalización de los temas (niños, jóvenes, adultos, modo día/noche).



## Licencia

Este proyecto está licenciado bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para más detalles.



