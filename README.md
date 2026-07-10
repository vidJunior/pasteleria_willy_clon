# Plataforma Web: Pastelería Fina Willy S.A.C (Laboratorio de Pruebas)

Este proyecto es una versión simplificada y depurada de la plataforma web de la **Pastelería Fina Willy S.A.C.**, adaptada específicamente para su uso en laboratorios de pruebas locales y entornos de aprendizaje.

> [!TIP]
> **Funcionamiento 100% Offline (Sin Internet)**: Se han descargado y localizado localmente todas las librerías y dependencias externas del frontend (Tailwind CSS, Font Awesome 6 y Chart.js) dentro de la carpeta `/public`. Por lo tanto, el sistema cargará correctamente los estilos, iconos y gráficos incluso en entornos de red cerrados o servidores sin acceso a internet.

---

## 🛠️ Guía de Instalación y Despliegue en Ubuntu

Esta guía detalla los pasos para instalar y desplegar este laboratorio en un servidor con **Ubuntu** (20.04, 22.04 o 24.04 LTS) utilizando una pila **LAMP** (Linux, Apache, MySQL, PHP).

### 📋 Requisitos Previos

Asegúrate de contar con privilegios de administrador (`sudo`) en tu servidor Ubuntu.

---

### Paso 1: Actualizar el Sistema e Instalar Dependencias

Abre la terminal en tu servidor Ubuntu y ejecuta los siguientes comandos para instalar Apache, MySQL Server, PHP y las extensiones necesarias para el correcto funcionamiento del proyecto:

```bash
sudo apt update && sudo apt upgrade -y

# Instalar Apache, MySQL, PHP y extensiones necesarias
sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql php-gd php-xml php-mbstring -y
```

> [!NOTE]
> La extensión `php-gd` es requerida para el procesamiento y redimensionamiento automático de imágenes subidas en formato WebP.

---

### Paso 2: Habilitar Mod-Rewrite en Apache (Rutas Amigables)

El proyecto utiliza un enrutador inteligente basado en reescritura de URLs en el archivo `.htaccess`. Debes activar este módulo en Apache y configurar los permisos:

1. Activa el módulo de reescritura:

   ```bash
   sudo a2enmod rewrite
   ```

2. Permite que el archivo `.htaccess` sobrescriba las configuraciones de Apache. Edita el archivo de configuración del sitio por defecto:

   ```bash
   sudo nano /etc/apache2/sites-available/000-default.conf
   ```

3. Agrega la siguiente directiva `<Directory>` dentro del bloque `<VirtualHost *:80>`:

   ```apache
   <Directory /var/www/html>
       AllowOverride All
       Require all granted
   </Directory>
   ```

4. Guarda el archivo (en nano: `Ctrl + O`, `Enter` y luego `Ctrl + X`) y reinicia el servicio de Apache:

   ```bash
   sudo systemctl restart apache2
   ```

---

### Paso 3: Clonar el Proyecto y Configurar Permisos

1. Clona el proyecto directamente desde tu repositorio de GitHub al directorio raíz web de Apache:

   ```bash
   cd /var/www/html
   sudo git clone https://github.com/vidJunior/pasteleria_willy_clon.git panaderia-clon
   ```

2. Configura los permisos para que el usuario del servidor web (`www-data`) tenga propiedad y pueda escribir archivos en la carpeta de subidas:

   ```bash
   sudo chown -R www-data:www-data /var/www/html/panaderia-clon
   sudo chmod -R 755 /var/www/html/panaderia-clon
   ```

---

### Paso 4: Configurar la Base de Datos MySQL

1. Inicia sesión en la consola de administración de MySQL:

   ```bash
   sudo mysql -u root
   ```

2. Crea la base de datos usando la codificación UTF-8 adecuada y crea un usuario específico para el laboratorio:

   ```sql
   CREATE DATABASE pasteleria_willy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

   -- Crear un usuario de base de datos local
   CREATE USER 'willy_user'@'localhost' IDENTIFIED BY 'WillyLocal2026!';

   -- Asignar privilegios sobre la base de datos
   GRANT ALL PRIVILEGES ON pasteleria_willy.* TO 'willy_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

3. Importa los archivos SQL ubicados en `sql/mysql/` en el orden indicado:

   ```bash
   # Importar estructura de tablas
   mysql -u willy_user -p pasteleria_willy < /var/www/html/panaderia-clon/sql/mysql/database.sql

   # Importar datos iniciales, categorías y productos de prueba
   mysql -u willy_user -p pasteleria_willy < /var/www/html/panaderia-clon/sql/mysql/database_seed_complete.sql
   ```

---

### Paso 5: Configurar la Base de Datos en `config.php`

1. Abre y edita el archivo `config.php` en la raíz del proyecto:

   ```bash
   nano /var/www/html/panaderia-clon/config.php
   ```

2. Configura los datos de conexión correspondientes a tu base de datos en Ubuntu (usando el usuario y contraseña creados en el Paso 4):

   ```php
   // Configuración de la Base de Datos
   define('DB_HOST', '127.0.0.1');
   define('DB_NAME', 'pasteleria_willy');
   define('DB_USER', 'willy_user');      // Usuario creado para Ubuntu
   define('DB_PASS', 'WillyLocal2026!'); // Contraseña del usuario
   define('DB_SSL_CA', '');
   ```

3. Guarda y cierra el archivo (`Ctrl + O`, `Enter`, `Ctrl + X`).

---

## 🌐 URLs de Acceso en el Servidor

Una vez instalado, podrás acceder a la aplicación desde tu red local o máquina host utilizando la IP del servidor Ubuntu:

* **Página Web Pública (Catálogo y Clientes)**:  
    👉 `http://IP_DE_TU_SERVIDOR/panaderia-clon/`
* **Panel Administrativo (Intranet / Gestión)**:  
    👉 `http://IP_DE_TU_SERVIDOR/panaderia-clon/login`

*(Si ejecutas Ubuntu de manera local con interfaz gráfica, puedes usar `http://localhost/panaderia-clon/`).*

---

## 🔑 Credenciales Administrativas Pre-cargadas

Para acceder al Panel de Control y realizar pruebas, puedes iniciar sesión con cualquiera de los siguientes usuarios:

| Rol | Correo Electrónico | Contraseña |
| :--- | :--- | :--- |
| **Administrador General** | `pasteleriafinawilly@gmail.com` | `WillyAdmin2026!` |
| **Jefe Pastelero** | `willypasteleria@gmail.com` | `WillyBaker2026!` |
| **Encargada de Ventas** | `estelapasteleriawilly@gmail.com` | `EstelaWilly2026!` |

---

## 🛠️ Notas Técnicas y Estructura del Código

### Arquitectura de Directorios

El código está estructurado bajo el patrón Modelo-Vista-Controlador (MVC) puro:

* **`index.php`**: Controlador frontal y bootstrap del enrutador.
* **`config.php`**: Inicialización general y constantes del negocio.
* **`app/`**: Contiene el código fuente organizado en carpetas:
  * `core/`: Clases núcleo (Enrutador, Database, Model, Controller).
  * `controllers/`: Controladores encargados de la lógica de peticiones.
  * `models/`: Clases para interactuar con las tablas mediante PDO.
  * `views/`: Vistas de usuario estructuradas con Tailwind CSS (layouts `header.php` y `footer.php`).
* **`public/`**: Recursos estáticos (estilos CSS, imágenes de productos y scripts en Javascript).
