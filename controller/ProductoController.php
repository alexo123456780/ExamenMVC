<?php
/**
 * Controlador de Productos
 * Gestiona la lógica de negocio y coordina entre el modelo y las vistas
 */

require_once __DIR__ . '/../model/Producto.php';
require_once __DIR__ . '/../model/Categoria.php';

class ProductoController {
    private $productoModel;
    private $categoriaModel;

    /**
     * Constructor
     */
    public function __construct() {
        $this->productoModel = new Producto();
        $this->categoriaModel = new Categoria();
    }

    /**
     * Maneja la subida de archivos de imagen
     * @param array $file Archivo desde $_FILES
     * @param string $carpeta Carpeta destino (productos/categorias)
     * @return string|null Ruta del archivo subido o null si hay error
     */
    private function subirImagen($file, $carpeta = 'productos') {
        // Verificar si se subió un archivo
        if (empty($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        // Verificar errores de subida
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // Validar tamaño (máximo 5MB)
        $maxSize = 5 * 1024 * 1024; // 5MB en bytes
        if ($file['size'] > $maxSize) {
            $_SESSION['error'] = 'La imagen no debe superar 5MB';
            return null;
        }

        // Validar tipo de archivo
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedTypes)) {
            $_SESSION['error'] = 'Solo se permiten imágenes JPG, PNG, GIF o WEBP';
            return null;
        }

        // Generar nombre único
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nombreArchivo = uniqid() . '_' . time() . '.' . $extension;

        // Crear directorio si no existe
        $directorioDestino = __DIR__ . '/../uploads/' . $carpeta;
        if (!is_dir($directorioDestino)) {
            mkdir($directorioDestino, 0777, true);
        }

        // Mover archivo
        $rutaDestino = $directorioDestino . '/' . $nombreArchivo;
        if (move_uploaded_file($file['tmp_name'], $rutaDestino)) {
            return 'uploads/' . $carpeta . '/' . $nombreArchivo;
        }

        return null;
    }

    /**
     * Elimina una imagen del servidor
     * @param string $ruta Ruta de la imagen
     */
    private function eliminarImagen($ruta) {
        if (!empty($ruta)) {
            $rutaCompleta = __DIR__ . '/../' . $ruta;
            if (file_exists($rutaCompleta)) {
                unlink($rutaCompleta);
            }
        }
    }

    /**
     * Muestra el listado de productos
     */
    public function index() {
        $productos = $this->productoModel->getAll();
        $estadisticas = $this->productoModel->getEstadisticas();
        $stockBajo = $this->productoModel->getStockBajo();

        require_once __DIR__ . '/../view/productos/index.php';
    }

    /**
     * Muestra el formulario para crear un nuevo producto
     */
    public function crear() {
        $categorias = $this->categoriaModel->getAll(true);

        if (empty($categorias)) {
            $_SESSION['error'] = 'Debe crear al menos una categoría antes de agregar productos.';
            header('Location: index.php?controller=categoria&action=index');
            exit;
        }

        require_once __DIR__ . '/../view/productos/crear.php';
    }

    /**
     * Procesa el guardado de un nuevo producto
     */
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        // Validar campos requeridos
        $errores = [];

        if (empty($_POST['nombre'])) {
            $errores[] = '❌ El nombre del producto es requerido';
        } elseif (strlen(trim($_POST['nombre'])) < 3) {
            $errores[] = '❌ El nombre debe tener al menos 3 caracteres';
        }

        if (empty($_POST['precio'])) {
            $errores[] = '❌ El precio es requerido';
        } elseif (!is_numeric($_POST['precio'])) {
            $errores[] = '❌ El precio debe ser un número válido';
        } elseif ($_POST['precio'] <= 0) {
            $errores[] = '❌ El precio debe ser mayor a $0.00';
        } elseif ($_POST['precio'] > 999999.99) {
            $errores[] = '❌ El precio no puede ser mayor a $999,999.99';
        }

        if (!isset($_POST['stock'])) {
            $errores[] = '❌ El stock es requerido';
        } elseif (!is_numeric($_POST['stock'])) {
            $errores[] = '❌ El stock debe ser un número entero válido';
        } elseif ($_POST['stock'] < 1) {
            $errores[] = '❌ El stock debe ser al menos 1 unidad (no se permite 0 o negativos)';
        } elseif ($_POST['stock'] > 999999) {
            $errores[] = '❌ El stock no puede ser mayor a 999,999 unidades';
        }

        if (empty($_POST['categoria'])) {
            $errores[] = '❌ La categoría es requerida';
        }

        if (!empty($errores)) {
            $_SESSION['error'] = implode('<br>', $errores);
            header('Location: index.php?controller=producto&action=crear');
            exit;
        }

        // Manejar subida de imagen
        $rutaFoto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $rutaFoto = $this->subirImagen($_FILES['foto'], 'productos');
            if ($rutaFoto === null && isset($_SESSION['error'])) {
                header('Location: index.php?controller=producto&action=crear');
                exit;
            }
        }

        // Preparar datos
        $data = [
            'nombre' => trim($_POST['nombre']),
            'precio' => floatval($_POST['precio']),
            'stock' => intval($_POST['stock']),
            'categoria' => intval($_POST['categoria']),
            'activo' => isset($_POST['activo']) ? 1 : 0,
            'foto' => $rutaFoto
        ];

        // Crear producto
        $resultado = $this->productoModel->create($data);

        if ($resultado) {
            $_SESSION['success'] = 'Producto creado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al crear el producto';
        }

        header('Location: index.php?controller=producto&action=index');
        exit;
    }

    /**
     * Muestra el formulario para editar un producto
     */
    public function editar() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        $id = intval($_GET['id']);
        $producto = $this->productoModel->getById($id);

        if (!$producto) {
            $_SESSION['error'] = 'Producto no encontrado';
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        $categorias = $this->categoriaModel->getAll(true);

        require_once __DIR__ . '/../view/productos/editar.php';
    }

    /**
     * Procesa la actualización de un producto
     */
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        if (!isset($_POST['id'])) {
            $_SESSION['error'] = 'ID de producto no especificado';
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        $id = intval($_POST['id']);

        // Validar campos requeridos
        $errores = [];

        if (empty($_POST['nombre'])) {
            $errores[] = '❌ El nombre del producto es requerido';
        } elseif (strlen(trim($_POST['nombre'])) < 3) {
            $errores[] = '❌ El nombre debe tener al menos 3 caracteres';
        }

        if (empty($_POST['precio'])) {
            $errores[] = '❌ El precio es requerido';
        } elseif (!is_numeric($_POST['precio'])) {
            $errores[] = '❌ El precio debe ser un número válido';
        } elseif ($_POST['precio'] <= 0) {
            $errores[] = '❌ El precio debe ser mayor a $0.00';
        } elseif ($_POST['precio'] > 999999.99) {
            $errores[] = '❌ El precio no puede ser mayor a $999,999.99';
        }

        if (!isset($_POST['stock'])) {
            $errores[] = '❌ El stock es requerido';
        } elseif (!is_numeric($_POST['stock'])) {
            $errores[] = '❌ El stock debe ser un número entero válido';
        } elseif ($_POST['stock'] < 1) {
            $errores[] = '❌ El stock debe ser al menos 1 unidad (no se permite 0 o negativos)';
        } elseif ($_POST['stock'] > 999999) {
            $errores[] = '❌ El stock no puede ser mayor a 999,999 unidades';
        }

        if (empty($_POST['categoria'])) {
            $errores[] = '❌ La categoría es requerida';
        }

        if (!empty($errores)) {
            $_SESSION['error'] = implode('<br>', $errores);
            header("Location: index.php?controller=producto&action=editar&id={$id}");
            exit;
        }

        // Manejar subida de imagen
        $rutaFoto = $_POST['foto_actual'] ?? null; // Mantener la foto actual por defecto

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nuevaFoto = $this->subirImagen($_FILES['foto'], 'productos');
            if ($nuevaFoto === null && isset($_SESSION['error'])) {
                header("Location: index.php?controller=producto&action=editar&id={$id}");
                exit;
            }

            // Si se subió una nueva foto, eliminar la anterior
            if ($nuevaFoto !== null) {
                $this->eliminarImagen($rutaFoto);
                $rutaFoto = $nuevaFoto;
            }
        }

        // Preparar datos
        $data = [
            'nombre' => trim($_POST['nombre']),
            'precio' => floatval($_POST['precio']),
            'stock' => intval($_POST['stock']),
            'categoria' => intval($_POST['categoria']),
            'activo' => isset($_POST['activo']) ? 1 : 0,
            'foto' => $rutaFoto
        ];

        // Actualizar producto
        $resultado = $this->productoModel->update($id, $data);

        if ($resultado) {
            $_SESSION['success'] = 'Producto actualizado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al actualizar el producto';
        }

        header('Location: index.php?controller=producto&action=index');
        exit;
    }

    /**
     * Desactiva un producto (Soft Delete)
     */
    public function eliminar() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        $id = intval($_GET['id']);

        // Obtener el producto
        $producto = $this->productoModel->getById($id);
        if (!$producto) {
            $_SESSION['error'] = 'Producto no encontrado';
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        // Desactivar el producto en lugar de eliminarlo
        $resultado = $this->productoModel->cambiarEstado($id, 0);

        if ($resultado) {
            $_SESSION['success'] = 'Producto desactivado exitosamente. Puedes reactivarlo desde la lista.';
        } else {
            $_SESSION['error'] = 'Error al desactivar el producto';
        }

        header('Location: index.php?controller=producto&action=index');
        exit;
    }

    /**
     * Elimina permanentemente un producto (Solo para administrador)
     */
    public function eliminarPermanente() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        $id = intval($_GET['id']);

        // Obtener el producto para eliminar su imagen
        $producto = $this->productoModel->getById($id);
        if ($producto && !empty($producto['txtfoto'])) {
            $this->eliminarImagen($producto['txtfoto']);
        }

        $resultado = $this->productoModel->delete($id);

        if ($resultado) {
            $_SESSION['success'] = 'Producto eliminado permanentemente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el producto';
        }

        header('Location: index.php?controller=producto&action=index');
        exit;
    }

    /**
     * Muestra los detalles de un producto
     */
    public function ver() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        $id = intval($_GET['id']);
        $producto = $this->productoModel->getById($id);

        if (!$producto) {
            $_SESSION['error'] = 'Producto no encontrado';
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        require_once __DIR__ . '/../view/productos/ver.php';
    }

    /**
     * Cambia el estado de un producto (activo/inactivo)
     */
    public function cambiarEstado() {
        if (!isset($_GET['id'])) {
            $_SESSION['error'] = 'ID de producto no especificado';
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        $id = intval($_GET['id']);
        $producto = $this->productoModel->getById($id);

        if (!$producto) {
            $_SESSION['error'] = 'Producto no encontrado';
            header('Location: index.php?controller=producto&action=index');
            exit;
        }

        $nuevoEstado = $producto['bactivo'] ? 0 : 1;
        $resultado = $this->productoModel->cambiarEstado($id, $nuevoEstado);

        if ($resultado) {
            $mensaje = $nuevoEstado ?
                'Producto reactivado exitosamente' :
                'Producto desactivado exitosamente';
            $_SESSION['success'] = $mensaje;
        } else {
            $_SESSION['error'] = 'Error al cambiar el estado del producto';
        }

        header('Location: index.php?controller=producto&action=index');
        exit;
    }

    /**
     * Busca productos
     */
    public function buscar() {
        $termino = $_GET['q'] ?? '';
        $productos = $this->productoModel->buscar($termino);

        echo json_encode($productos);
        exit;
    }
}
