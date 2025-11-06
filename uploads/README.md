# Carpeta de Uploads

Esta carpeta contiene todas las imágenes subidas por los usuarios.

## Estructura

```
uploads/
├── productos/    # Imágenes de productos
└── categorias/   # Imágenes de categorías
```

## Formatos Permitidos

- JPG/JPEG
- PNG
- GIF
- WEBP

## Tamaño Máximo

5MB por imagen

## Seguridad

- Solo se permiten imágenes (validación por MIME type)
- Nombres de archivo únicos (timestamp + uniqid)
- Scripts PHP bloqueados (.htaccess)
- Validación de tamaño en servidor
