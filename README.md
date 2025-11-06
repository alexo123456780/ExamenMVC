# 🛒 EdiCommer - Sistema de Gestión de Productos

Sistema completo de gestión de productos desarrollado con **arquitectura MVC** y **patrón Singleton**, implementado en PHP puro con diseño UI/UX moderno y responsivo en color **Cyan**.

---

## 📋 Descripción del Proyecto

EdiCommer es un sistema de gestión de inventario que permite administrar productos y categorías de manera eficiente. El proyecto implementa los conceptos fundamentales de la arquitectura MVC (Modelo-Vista-Controlador) y el patrón de diseño Singleton para la gestión de la conexión a la base de datos.

### 🌟 Características Destacadas V2.0

- 🎨 **Diseño Cyan Moderno**: Interfaz profesional con paleta de colores cyan/turquesa
- 📁 **Sistema de Subida de Archivos**: Subida de imágenes con validación y seguridad
- 🔄 **Soft Delete**: Los productos se desactivan en lugar de eliminarse permanentemente
- ✅ **Validaciones Mejoradas**: Mensajes de error específicos y detallados con emojis
- 🎯 **Modal de Confirmación**: Confirmación elegante antes de desactivar productos
- 📱 **100% Responsivo**: Compatible con todos los dispositivos
- 🎭 **Font Awesome**: Iconos profesionales en toda la aplicación
- 🔐 **Seguridad**: Validación MIME, límites de tamaño, nombres únicos

---

## ✨ Características Principales

### Gestión de Productos
- ✅ **Crear** nuevos productos con validación de datos mejorada
- ✅ **Subir imágenes** (JPG, PNG, GIF, WEBP - Máx. 5MB)
- ✅ **Listar** todos los productos con información detallada
- ✅ **Editar** productos existentes y cambiar imágenes
- ✅ **Desactivar** productos (soft delete) en lugar de eliminar
- ✅ **Reactivar** productos desactivados
- ✅ **Ver** detalles completos con imagen
- ✅ **Control de stock** con alertas de stock bajo
- ✅ **Validación de stock**: Mínimo 1 unidad (no se permite 0 o negativos)
- ✅ **Estado activo/inactivo** para productos
- ✅ **Estadísticas** de inventario en tiempo real

### Gestión de Categorías
- ✅ **Crear** categorías con imágenes
- ✅ **Listar** todas las categorías
- ✅ **Editar** categorías y actualizar imágenes
- ✅ **Eliminar** categorías (con validación de productos asociados)
- ✅ **Control de productos** por categoría
- ✅ **Subida de imágenes** para categorías

### Características Técnicas
- 🏗️ **Arquitectura MVC** bien estructurada
- 🔄 **Patrón Singleton** para conexión a base de datos
- 🎨 **Diseño UI/UX moderno** con paleta cyan
- 📱 **100% Responsivo** (Mobile, Tablet, Desktop)
- ✅ **Validación de datos** en cliente y servidor
- 🔐 **Consultas preparadas** (PDO) para seguridad
- ⚡ **Interfaz rápida** y fluida
- 📝 **Código limpio** y documentado
- 📁 **Sistema de archivos** seguro con validaciones
- 🎭 **Font Awesome 6.5.1** integrado
- 🎯 **Modal personalizado** para confirmaciones

---

## 📂 Arquitectura del Proyecto

```
EdiCommerMVC/
│
├── config/
│   └── config.php                    # Configuración de BD y aplicación
│
├── model/
│   ├── Database.php                  # Patrón Singleton para conexión DB
│   ├── Producto.php                  # Modelo de Productos (CRUD)
│   └── Categoria.php                 # Modelo de Categorías (CRUD)
│
├── controller/
│   ├── ProductoController.php        # Controlador de Productos + Upload
│   └── CategoriaController.php       # Controlador de Categorías + Upload
│
├── view/
│   ├── layouts/
│   │   ├── header.php                # Header común con Font Awesome
│   │   └── footer.php                # Footer común
│   ├── productos/
│   │   ├── index.php                 # Listado de productos
│   │   ├── crear.php                 # Formulario crear con upload
│   │   ├── editar.php                # Formulario editar con upload
│   │   └── ver.php                   # Detalles del producto con imagen
│   └── categorias/
│       ├── index.php                 # Listado de categorías
│       ├── crear.php                 # Formulario crear con upload
│       └── editar.php                # Formulario editar con upload
│
├── assets/
│   ├── css/
│   │   └── styles.css                # Estilos cyan + modal
│   ├── js/
│   │   └── main.js                   # JavaScript + modal
│   └── img/                          # Imágenes del sistema
│
├── uploads/
│   ├── productos/                    # Imágenes de productos
│   ├── categorias/                   # Imágenes de categorías
│   ├── .htaccess                     # Seguridad uploads
│   └── README.md                     # Documentación uploads
│
├── index.php                         # Punto de entrada (Front Controller)
└── README.md                         # Este archivo
```

---

## 🚀 Instalación y Configuración

### Requisitos Previos
- PHP 7.4 o superior (Recomendado: PHP 8.2)
- MySQL 5.7 o superior / MariaDB 10.4 o superior
- Servidor web (Apache/Nginx) o PHP Built-in Server
- Extensiones PHP requeridas:
  - PDO MySQL
  - FileInfo (para validación MIME)
  - GD o Imagick (opcional, para procesamiento de imágenes)

### Pasos de Instalación

#### 1. Crear la base de datos
```sql
-- Opción 1: Desde phpMyAdmin
1. Abrir phpMyAdmin (http://localhost/phpmyadmin)
2. Crear nueva base de datos: "edicommer"
3. Importar el archivo: edicommer.sql

-- Opción 2: Desde línea de comandos
mysql -u root -p
CREATE DATABASE edicommer;
USE edicommer;
SOURCE C:/EdiCommerMVC/edicommer.sql;
```

#### 2. Configurar la conexión a la base de datos
Editar el archivo `config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'edicommer');
define('DB_USER', 'root');        // Tu usuario de MySQL
define('DB_PASS', '');            // Tu contraseña de MySQL
```

#### 3. Configurar permisos de carpeta uploads
```bash
# Linux/Mac
chmod 777 uploads/productos
chmod 777 uploads/categorias

# Windows (desde símbolo del sistema como administrador)
icacls uploads\productos /grant Users:(OI)(CI)F
icacls uploads\categorias /grant Users:(OI)(CI)F
```

#### 4. Iniciar el servidor

**Opción A: Con XAMPP/WAMP**
```
1. Colocar el proyecto en C:\xampp\htdocs\EdiCommerMVC\
2. Iniciar Apache desde el panel de XAMPP
3. Abrir: http://localhost/EdiCommerMVC/
```

**Opción B: Con PHP Built-in Server**
```bash
cd C:\EdiCommerMVC
php -S localhost:8000
# Abrir: http://localhost:8000
```

---

## 🎨 Diseño UI/UX

### Paleta de Colores Cyan
- **Primary**: #06b6d4 (Cyan 500)
- **Primary Dark**: #0891b2 (Cyan 600)
- **Primary Light**: #22d3ee (Cyan 400)
- **Secondary**: #14b8a6 (Teal 500)
- **Success**: #10b981 (Green 500)
- **Danger**: #ef4444 (Red 500)
- **Warning**: #f59e0b (Amber 500)
- **Background**: Gradiente Cyan

### Componentes Visuales
- ✨ Tarjetas con sombras suaves
- 🎯 Botones con hover effects
- 📊 Estadísticas con iconos
- 🎨 Badges coloridos
- 🔔 Alertas auto-cerrables
- 🎭 Iconos Font Awesome 6.5.1
- 🎪 Modal personalizado animado

---

## 📁 Sistema de Subida de Archivos

### Características
- 📤 **Formatos permitidos**: JPG, JPEG, PNG, GIF, WEBP
- 📏 **Tamaño máximo**: 5MB por archivo
- 🔐 **Validación MIME**: Verificación real del tipo de archivo
- 🎲 **Nombres únicos**: `uniqid() + timestamp + extensión`
- 🛡️ **Seguridad**: Scripts PHP bloqueados en uploads
- ♻️ **Gestión**: Eliminación automática al borrar registros

### Ubicación de Archivos
```
/uploads/productos/[uniqid]_[timestamp].jpg
/uploads/categorias/[uniqid]_[timestamp].png
```

### Acceso Público
Las imágenes son accesibles vía:
```
http://localhost:8000/uploads/productos/[archivo].jpg
```

---

## 🔄 Sistema de Soft Delete

### ¿Qué es Soft Delete?
En lugar de eliminar permanentemente los productos, el sistema los **desactiva** cambiando su estado a inactivo. Esto permite:

- ✅ Recuperar productos accidentalmente "eliminados"
- ✅ Mantener historial de productos
- ✅ Reactivar productos cuando sea necesario
- ✅ Preservar relaciones e integridad de datos

### Funcionamiento
1. **Desactivar**: Cambia `bactivo = 0`
2. **Reactivar**: Cambia `bactivo = 1`
3. **Eliminar permanente**: Opción administrativa (elimina registro y archivo)

---

## ✅ Sistema de Validaciones Mejoradas

### Validaciones de Producto

#### Nombre
- ❌ **Requerido**: "El nombre del producto es requerido"
- ❌ **Longitud mínima**: "El nombre debe tener al menos 3 caracteres"

#### Precio
- ❌ **Requerido**: "El precio es requerido"
- ❌ **Numérico**: "El precio debe ser un número válido"
- ❌ **Mayor a 0**: "El precio debe ser mayor a $0.00"
- ❌ **Máximo**: "El precio no puede ser mayor a $999,999.99"

#### Stock
- ❌ **Requerido**: "El stock es requerido"
- ❌ **Numérico entero**: "El stock debe ser un número entero válido"
- ❌ **Mínimo 1**: "El stock debe ser al menos 1 unidad (no se permite 0 o negativos)"
- ❌ **Máximo**: "El stock no puede ser mayor a 999,999 unidades"

#### Categoría
- ❌ **Requerida**: "La categoría es requerida"

#### Imagen
- ❌ **Formato**: "Solo se permiten imágenes JPG, PNG, GIF o WEBP"
- ❌ **Tamaño**: "La imagen no debe superar 5MB"

---

## 🎯 Modal de Confirmación

### Características
- 🎨 Diseño moderno y elegante
- 📱 Completamente responsivo
- ⌨️ Cierre con tecla ESC
- 🖱️ Cierre al hacer clic fuera del modal
- ✨ Animaciones suaves
- 🎭 Iconos descriptivos
- 🔔 Mensajes contextuales

### Uso
El modal se muestra automáticamente al intentar desactivar un producto, mostrando:
- ⚠️ Icono de advertencia
- 📝 Nombre del producto
- 💡 Explicación de la acción
- ✅ Botón de confirmación
- ❌ Botón de cancelar

---

## 🔐 Seguridad Implementada

### Validación de Datos
- ✅ Validación en cliente (JavaScript + HTML5)
- ✅ Validación en servidor (PHP)
- ✅ Sanitización de entradas (trim, filters)
- ✅ Escape de salidas (htmlspecialchars)

### Base de Datos
- ✅ Consultas preparadas (PDO)
- ✅ Prevención de SQL Injection
- ✅ Manejo de errores seguro
- ✅ Transacciones para integridad
- ✅ Singleton para una sola conexión

### Archivos
- ✅ Validación MIME type (finfo)
- ✅ Validación de extensión
- ✅ Validación de tamaño (5MB)
- ✅ Nombres únicos (evita sobrescritura)
- ✅ PHP bloqueado en uploads (.htaccess)
- ✅ Directorio aislado

### Sesiones
- ✅ Mensajes flash (auto-destrucción)
- ✅ Control de acceso
- ✅ CSRF básico (formularios POST)

---

## 📊 Estructura de la Base de Datos

### Tabla: `tbl_productos`
```sql
iid                 BIGINT (PK, AUTO_INCREMENT)
txtnombre           VARCHAR(255) NOT NULL
txtfoto             VARCHAR(255) NULL             -- Ruta de imagen
dprecio             DECIMAL(10,2) NOT NULL
istock              INT NOT NULL DEFAULT 1        -- Mínimo 1
bactivo             TINYINT(1) NOT NULL DEFAULT 1 -- Soft delete
iidcategoria        BIGINT (FK) NOT NULL
created_at          TIMESTAMP NULL
updated_at          TIMESTAMP NULL
```

### Tabla: `tbl_categorias`
```sql
iid                 BIGINT (PK, AUTO_INCREMENT)
txtnombre_categoria VARCHAR(255) NOT NULL
txtfoto             VARCHAR(255) NULL             -- Ruta de imagen
bactivo             TINYINT(1) NOT NULL DEFAULT 1
created_at          TIMESTAMP NULL
updated_at          TIMESTAMP NULL
```

### Relaciones
- `tbl_productos.iidcategoria` → `tbl_categorias.iid` (ON DELETE CASCADE)

---

## 🚀 Uso del Sistema

### Dashboard Principal
```
http://localhost:8000/
```

Muestra:
- 📊 **4 Estadísticas**: Total productos, activos, stock total, stock bajo
- 📋 **Listado completo** de productos
- ⚠️ **Alertas** de stock bajo (< 10 unidades)

### URLs Principales

```
# Productos
http://localhost:8000/                                          # Lista
http://localhost:8000/index.php?controller=producto&action=crear      # Crear
http://localhost:8000/index.php?controller=producto&action=editar&id=X # Editar
http://localhost:8000/index.php?controller=producto&action=ver&id=X    # Ver
http://localhost:8000/index.php?controller=producto&action=eliminar&id=X # Desactivar

# Categorías
http://localhost:8000/index.php?controller=categoria&action=index     # Lista
http://localhost:8000/index.php?controller=categoria&action=crear     # Crear
http://localhost:8000/index.php?controller=categoria&action=editar&id=X # Editar
```

---

## 🎓 Conceptos Implementados

### Patrón MVC
- **Modelo**: Lógica de negocio y acceso a datos
- **Vista**: Presentación e interfaz de usuario
- **Controlador**: Coordinación y flujo de control

### Patrón Singleton
Garantiza una única instancia de conexión a BD:
```php
$db = Database::getInstance(); // Siempre la misma instancia
```

### Buenas Prácticas
- ✅ DRY (Don't Repeat Yourself)
- ✅ KISS (Keep It Simple, Stupid)
- ✅ SOLID principles (básicos)
- ✅ Clean Code
- ✅ Separation of Concerns

---

## 🐛 Solución de Problemas

### Error: "Base de datos no encontrada"
**Solución:** Importar `edicommer.sql` en MySQL/phpMyAdmin

### Error: "No se puede conectar a la base de datos"
**Solución:** Verificar credenciales en `config/config.php`

### Error: "Error al subir imagen"
**Solución:** Verificar permisos de carpeta `uploads/`
```bash
chmod 777 uploads/productos uploads/categorias
```

### Error: "CSS/JS no carga"
**Solución:** Verificar `BASE_URL` en `config/config.php`

### Productos con stock 0
**Solución:** El sistema ya no permite stock 0. Mínimo: 1 unidad

---

## 🆕 Changelog - Versión 2.0

### Cambios Visuales
- 🎨 Paleta de color cambió de Morado → **Cyan**
- 🎭 Iconos emoji → **Font Awesome 6.5.1**
- 🎪 Agregado **modal de confirmación** animado
- ✨ Mejoras en animaciones y transiciones

### Funcionalidades Nuevas
- 📁 **Sistema de subida de archivos** completo
- 🔄 **Soft Delete**: Desactivar en lugar de eliminar
- ✅ **Validaciones mejoradas** con mensajes específicos
- 🔢 **Stock mínimo**: No se permite 0 o negativos
- 🔄 **Botón Reactivar**: Para productos inactivos
- 🛡️ **Seguridad mejorada**: Validación MIME, límites

### Mejoras Técnicas
- 📝 Código más limpio y documentado
- 🗑️ Eliminadas carpetas vacías
- 🔐 Seguridad reforzada en uploads
- 📊 README mejorado y actualizado
- 🎯 JavaScript modularizado

---

## 👨‍💻 Información del Proyecto

**Proyecto:** EdiCommer - Sistema de Gestión de Productos
**Actividad:** Arquitectura MVC + Patrón Singleton
**Lenguaje:** PHP 8.2
**Base de Datos:** MySQL/MariaDB
**Diseño:** Cyan/Turquoise Theme
**Iconos:** Font Awesome 6.5.1

---


## 🙏 Tecnologías Utilizadas

- **Backend**: PHP 8.2 (PDO)
- **Frontend**: HTML5, CSS3, JavaScript ES6
- **Base de Datos**: MySQL/MariaDB
- **Iconos**: Font Awesome 6.5.1
- **Fuentes**: Google Fonts (Inter)
- **Arquitectura**: MVC
- **Patrones**: Singleton
- **Diseño**: Mobile-First, Responsive

---

**¡Gracias por usar EdiCommer! 🛒✨**

_Sistema desarrollado por Alejandro Magaña Lopez y Luis Gerardo Diaz Padernilla
