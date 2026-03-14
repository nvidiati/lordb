# 📦 LordB - Sistema de Gestión de Almacén (Simple Stock)

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![MySQL](https://img.shields.io/badge/MySQL-00000f?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)

**LordB** es una aplicación web profesional diseñada para la administración eficiente de inventarios. Permite a pequeñas y medianas empresas reemplazar las complejas hojas de cálculo por una interfaz intuitiva, potente y centralizada para el control de existencias, ubicaciones y movimientos de mercancía.

---

## 🚀 Características Principales

- **Panel de Control Visual:** Interfaz amigable para visualizar productos mediante tarjetas informativas.
- **Gestión de Inventario:** Control detallado de cantidades, precios de venta y precios al por mayor.
- **Ubicaciones:** Manejo preciso de la ubicación física de cada producto dentro del almacén.
- **Módulo de Picking:** Optimización de la lista de recolección de productos.
- **Categorización:** Organización de productos por categorías personalizables.
- **Seguridad:** Sistema de autenticación de usuarios para proteger la integridad de la información.
- **Backups:** Funcionalidad integrada para respaldar la información del sistema.

---

## 📸 Vista Previa del Sistema

|             Inicio de Sesión             |              Panel Principal              |            Detalle de Producto            |
| :--------------------------------------: | :---------------------------------------: | :---------------------------------------: |
| <img src="docs/Captura.png" width="250"> | <img src="docs/Captura1.png" width="250"> | <img src="docs/Captura2.png" width="250"> |
|             _Acceso Seguro_              |            _Gestión de Stock_             |          _Control de Cantidades_          |

---

## 🛠️ Herramientas Utilizadas

El proyecto fue construido utilizando un stack tecnológico moderno para aplicaciones web tradicionales:

- **Backend:** PHP (Lógica del servidor y conexión a datos).
- **Frontend:** HTML5, CSS3, JavaScript.
- **Framework CSS:** Bootstrap (Diseño responsivo y componentes).
- **Base de Datos:** MySQL (Almacenamiento relacional).
- **Comunicación:** AJAX (Para actualizaciones de página sin recarga).

---

## ⚙️ Instalación y Configuración

Sigue estos pasos para desplegar el proyecto en un entorno local (Ej. XAMPP):

1.  **Clonar el repositorio:**
    ```bash
    git clone [https://github.com/nvidiati/lordb.git](https://github.com/nvidiati/lordb.git)
    ```
2.  **Preparar la Base de Datos:**
    - Accede a `phpMyAdmin`.
    - Crea una base de datos llamada `lordb_db`.
    - Importa el archivo `lordb_db.sql` incluido en la raíz del proyecto.
3.  **Configurar Conexión:**
    - Edita el archivo en `config/db.php` con tus credenciales locales:
    ```php
    define('DB_HOST', 'localhost');
    define('DB_USER', 'tu_usuario');
    define('DB_PASS', 'tu_password');
    define('DB_NAME', 'lordb_db');
    ```
4.  **Acceso:**
    - Abre tu navegador en `http://localhost/lordb/`
    - **Usuario por defecto:** `demo`
    - **Contraseña por defecto:** `demo`

---

## 📁 Estructura del Proyecto

- `/ajax`: Lógica para peticiones asíncronas.
- `/classes`: Clases PHP para manejo de base de datos y objetos.
- `/config`: Archivos de configuración del sistema.
- `/docs`: Documentación y capturas de pantalla.
- `/js` & `/css`: Archivos de estilo y scripts personalizados.
- `/modal`: Ventanas emergentes para acciones rápidas.

---

## ✒️ Autor

**Kris Bell** - _Desarrollo Inicial_ - [nvidiati](https://github.com/nvidiati)

---

_Este proyecto es parte de mi portafolio personal de desarrollo web._
