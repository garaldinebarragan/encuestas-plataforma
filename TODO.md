# Plan de Corrección - Sección Permisos

## Información Recopilada:

1. **permisos.blade.php**: La vista intenta usar variables que no existen:
    - `$roles` - No se pasa desde el controlador
    - `$permissions` - No se pasa desde el controlador
    - `$assigned` - No se pasa desde el controlador
    - `route('permisos.update')` - La ruta no existe

2. **SectionController.php**: El método `permisos()` solo retorna la vista sin datos.

3. **Base de datos**: No existen tablas de `roles` ni `permissions`. Los roles están en la tabla `usuarios` como enum.

4. **Rutas**: Solo existe `GET /permisos`, no existe la ruta PUT.

## Plan de Ejecución:

### 1. Actualizar SectionController.php

- Modificar el método `permisos()` para pasar:
    - Roles basados en el enum de la base de datos
    - Permisos predefinidos
    - Array de permisos asignados

### 2. Agregar ruta PUT en web.php

- Agregar la ruta `permisos.update` para guardar cambios

### 3. Actualizar permisos.blade.php

- Corregir la ruta del formulario
- Asegurar que funcione con los datos del controlador

## Archivos a editar:

- `app/Http/Controllers/SectionController.php`
- `routes/web.php`
- `resources/views/sections/permisos.blade.php` (corrección menor)

## Nota:

La solución usará los roles existentes en la tabla usuarios (Administrador, Usuario, Candidato, Coordinador) y permisos predefinidos, ya que no existe un sistema RBAC completo en la base de datos.
