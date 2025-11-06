<?php

require_once __DIR__ . '/../model/Categoria.php';

class CategoriaController {
    private $categoriaModel;

    /**
     * Constructor
     */
    public function __construct() {
        $this->categoriaModel = new Categoria();
    }

    /**
     * Maneja la subida de archivos de imagen
     * @param array $file Archivo desde $_FILES
     * @param string $carpeta Carpeta destino
     * @return string|null Ruta del archivo subido o null si hay error
     */
    private function subirImagen($file, $carpeta = 'categorias') {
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
     * Muestra el listado de categorías
     */
    public function index() {
        $categorias = $this->categoriaModel->getAll();
        require_once __DIR__ . '/../view/categorias/index.php';
    }

    /**
     * Muestra el formulario para crear una nueva categoría
     */
    public function crear() {
        require_once __DIR__ . '/../view/categorias/crear.php';
    }

    /**
     * Procesa el guardado de una nueva categoría
     */
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=categoria&action=index');
            exit;
        }

        // Validar campos requeridos
        if (empty($_POST['nombre'])) {
            $_SESSION['error'] = 'El nombre de la categoría es requerido';
            header('Location: index.php?controller=categoria&action=crear');
            exit;
        }

        // Manejar subida de imagen
        $rutaFoto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $rutaFoto = $this->subirImagen($_FILES['foto'], 'categorias');
            if ($rutaFoto === null && isset($_SESSION['error'])) {
                header('Location: index.php?controller=categoria&action=crear');
                exit;
            }
        }

        // Preparar datos
        $data = [
            'nombre' => trim($_POST['nombre']),
            'activo' => isset($_POST['activo']) ? 1 : 0,
            'foto' => $rutaFoto
        ];

        // Crear categoría
        $resultado = $this->categoriaModel->create($data);

        if ($resultado) {
            $_SESSION['success'] = 'Categoría creada exitosamente';
        } else {
            $_SESSION['error'] = 'Error al crear la categoría';
        }

        header('Location: index.php?controller=categoria&action=index');
        exit;
    }

    /**
     * Muestra el formulario para editar una categoría
     */
    public function editar() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?controller=categoria&action=index');
            exit;
        }

        $id = intval($_GET['id']);
        $categoria = $this->categoriaModel->getById($id);

        if (!$categoria) {
            $_SESSION['error'] = 'Categoría no encontrada';
            header('Location: index.php?controller=categoria&action=index');
            exit;
        }

        require_once __DIR__ . '/../view/categorias/editar.php';
    }

    /**
     * Procesa la actualización de una categoría
     */
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=categoria&action=index');
            exit;
        }

        if (!isset($_POST['id'])) {
            $_SESSION['error'] = 'ID de categoría no especificado';
            header('Location: index.php?controller=categoria&action=index');
            exit;
        }

        $id = intval($_POST['id']);

        // Validar campos requeridos
        if (empty($_POST['nombre'])) {
            $_SESSION['error'] = 'El nombre de la categoría es requerido';
            header("Location: index.php?controller=categoria&action=editar&id={$id}");
            exit;
        }

        // Manejar subida de imagen
        $rutaFoto = $_POST['foto_actual'] ?? null; // Mantener la foto actual por defecto

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nuevaFoto = $this->subirImagen($_FILES['foto'], 'categorias');
            if ($nuevaFoto === null && isset($_SESSION['error'])) {
                header("Location: index.php?controller=categoria&action=editar&id={$id}");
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
            'activo' => isset($_POST['activo']) ? 1 : 0,
            'foto' => $rutaFoto
        ];

        // Actualizar categoría
        $resultado = $this->categoriaModel->update($id, $data);

        if ($resultado) {
            $_SESSION['success'] = 'Categoría actualizada exitosamente';
        } else {
            $_SESSION['error'] = 'Error al actualizar la categoría';
        }

        header('Location: index.php?controller=categoria&action=index');
        exit;
    }

    /**
     * Elimina una categoría
     */
    public function eliminar() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?controller=categoria&action=index');
            exit;
        }

        $id = intval($_GET['id']);

        // Verificar si tiene productos asociados
        $totalProductos = $this->categoriaModel->tieneProductos($id);

        if ($totalProductos > 0) {
            $_SESSION['error'] = "No se puede eliminar la categoría porque tiene {$totalProductos} producto(s) asociado(s)";
            header('Location: index.php?controller=categoria&action=index');
            exit;
        }

        // Obtener la categoría para eliminar su imagen
        $categoria = $this->categoriaModel->getById($id);
        if ($categoria && !empty($categoria['txtfoto'])) {
            $this->eliminarImagen($categoria['txtfoto']);
        }

        $resultado = $this->categoriaModel->delete($id);

        if ($resultado) {
            $_SESSION['success'] = 'Categoría eliminada exitosamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar la categoría';
        }

        header('Location: index.php?controller=categoria&action=index');
        exit;
    }

    /**
     * Cambia el estado de una categoría
     */
    public function cambiarEstado() {
        if (!isset($_GET['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID no especificado']);
            exit;
        }

        $id = intval($_GET['id']);
        $categoria = $this->categoriaModel->getById($id);

        if (!$categoria) {
            echo json_encode(['success' => false, 'message' => 'Categoría no encontrada']);
            exit;
        }

        $nuevoEstado = $categoria['bactivo'] ? 0 : 1;
        $resultado = $this->categoriaModel->cambiarEstado($id, $nuevoEstado);

        if ($resultado) {
            echo json_encode([
                'success' => true,
                'message' => 'Estado actualizado',
                'nuevoEstado' => $nuevoEstado
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
        }
        exit;
    }
}
