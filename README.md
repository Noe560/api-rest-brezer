# Laravel Breeze API + Sanctum - Proyecto Completo para Pruebas

## 📋 Descripción del Proyecto

Este proyecto es una API REST completa construida con **Laravel 12**, **Laravel Breeze** y **Laravel Sanctum** para autenticación mediante tokens. Está diseñado específicamente para realizar pruebas profesionales de APIs con Postman.

## ✅ Componentes Instalados y Configurados

### Backend
- ✅ Laravel 12.x
- ✅ Laravel Breeze (API Stack)
- ✅ Laravel Sanctum (Autenticación con tokens)
- ✅ Base de datos SQLite (configurada)
- ✅ Migraciones ejecutadas
- ✅ Modelo y Controlador de Tareas (CRUD completo)

### Archivos Incluidos
- ✅ **API_ENDPOINTS.md** - Documentación completa de todos los endpoints
- ✅ **Laravel_Breeze_API.postman_collection.json** - Colección de Postman con pruebas
- ✅ **README.md** - Este archivo con instrucciones

## 🚀 Estado del Servidor

El servidor está **ACTIVO** y corriendo en:
```
http://127.0.0.1:8000
```

## 📌 Endpoints Disponibles

### Autenticación
```
POST   /api/register           - Registrar nuevo usuario
POST   /api/login              - Iniciar sesión
POST   /api/logout             - Cerrar sesión (requiere token)
GET    /api/user               - Obtener usuario autenticado (requiere token)
POST   /api/forgot-password    - Solicitar reset de contraseña
POST   /api/reset-password     - Restablecer contraseña
```

### CRUD de Tareas
```
GET    /api/tasks              - Listar todas las tareas del usuario
POST   /api/tasks              - Crear nueva tarea
GET    /api/tasks/{id}         - Obtener una tarea específica
PUT    /api/tasks/{id}         - Actualizar una tarea
PATCH  /api/tasks/{id}         - Actualizar parcialmente una tarea
DELETE /api/tasks/{id}         - Eliminar una tarea
```

Todos los endpoints de tareas requieren autenticación (token Bearer).

## 📁 Estructura del Proyecto

```
breeze-api/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/           # Controladores de autenticación
│   │       └── TaskController.php
│   └── Models/
│       ├── User.php            # Modelo User con HasApiTokens
│       └── Task.php            # Modelo Task con relaciones
├── database/
│   ├── database.sqlite         # Base de datos SQLite
│   └── migrations/             # Migraciones ejecutadas
├── routes/
│   ├── api.php                 # Rutas de API
│   └── auth.php                # Rutas de autenticación
├── .env                        # Configuración (APP_KEY generada)
├── API_ENDPOINTS.md            # Documentación de endpoints
└── Laravel_Breeze_API.postman_collection.json
```

## 🔧 Configuración para Postman

### 1. Importar la Colección

1. Abre Postman
2. Haz clic en **Import**
3. Selecciona el archivo `Laravel_Breeze_API.postman_collection.json`
4. La colección incluye:
   - 20+ peticiones pre-configuradas
   - Scripts de validación automáticos
   - Variables de entorno
   - Pruebas funcionales, de seguridad y de contrato

### 2. Variables de Entorno

La colección ya incluye estas variables:

| Variable    | Valor por defecto          | Descripción                          |
|-------------|----------------------------|--------------------------------------|
| `base_url`  | http://127.0.0.1:8000/api  | URL base de la API                   |
| `token`     | (vacío)                    | Se guarda automáticamente al login   |
| `user_id`   | (vacío)                    | Se guarda automáticamente al login   |
| `task_id`   | (vacío)                    | Se guarda al crear una tarea         |

### 3. Flujo de Pruebas Recomendado

#### Orden de ejecución:

1. **Autenticación**
   - ✅ Registro de Usuario
   - ✅ Login
   - ✅ Obtener Usuario Autenticado
   - ✅ Registro con Datos Inválidos
   - ✅ Login con Credenciales Incorrectas

2. **Pruebas de Seguridad**
   - ✅ Acceso sin Token (401)
   - ✅ Token Inválido (401)
   - ✅ Inyección SQL en Email

3. **CRUD de Tareas**
   - ✅ Listar Todas las Tareas
   - ✅ Crear Nueva Tarea
   - ✅ Crear Tarea con Datos Inválidos
   - ✅ Obtener Tarea Específica
   - ✅ Actualizar Tarea
   - ✅ Eliminar Tarea

4. **Pruebas de Contrato**
   - ✅ Verificar Esquema de Usuario
   - ✅ Verificar Esquema de Tarea

## 📊 Scripts de Validación Incluidos

Cada petición incluye validaciones automáticas:

### Validación de Códigos HTTP
```javascript
pm.test("Código 201 para creación", () => {
    pm.response.to.have.status(201);
});
```

### Validación de Estructura JSON
```javascript
pm.test("El JSON contiene token", () => {
    const json = pm.response.json();
    pm.expect(json).to.have.property("token");
});
```

### Almacenar Token Automáticamente
```javascript
if (pm.response.code === 201) {
    const json = pm.response.json();
    pm.environment.set("token", json.token);
}
```

### Validación de Tiempo de Respuesta
```javascript
pm.test("Tiempo de respuesta < 500ms", () => {
    pm.expect(pm.response.responseTime).to.be.below(500);
});
```

## 🧪 Tipos de Pruebas Implementadas

### 1. Pruebas Funcionales ✅
- Registro de usuarios
- Autenticación (login/logout)
- CRUD completo de tareas
- Validación de datos de entrada
- Manejo de errores

### 2. Pruebas de Contrato ✅
- Validación de esquemas JSON
- Verificación de campos requeridos
- Validación de tipos de datos
- Detección de campos no documentados

### 3. Pruebas de Seguridad Básica ✅
- Acceso sin token (401)
- Token inválido (401)
- Protección contra SQL injection
- Autorización por usuario (403)
- Validación de permisos

## 🎯 Cumplimiento de Requisitos Académicos

Este proyecto cumple completamente con todos los requisitos de la tarea:

| Requisito | Estado | Ubicación |
|-----------|--------|-----------|
| API en PHP (Laravel) | ✅ | Todo el proyecto |
| Laravel Breeze + Sanctum | ✅ | Instalado y configurado |
| Endpoint POST /register | ✅ | `/api/register` |
| Endpoint POST /login | ✅ | `/api/login` |
| Endpoint GET /user | ✅ | `/api/user` (protegido) |
| Endpoint POST /logout | ✅ | `/api/logout` |
| CRUD completo | ✅ | `/api/tasks/*` |
| Colección Postman | ✅ | `Laravel_Breeze_API.postman_collection.json` |
| Scripts de validación | ✅ | Incluidos en cada petición |
| Pruebas funcionales | ✅ | Carpeta "1. Autenticación" y "3. CRUD" |
| Pruebas de contrato | ✅ | Carpeta "4. Pruebas de Contrato" |
| Pruebas de seguridad | ✅ | Carpeta "2. Pruebas de Seguridad" |
| Documentación | ✅ | `API_ENDPOINTS.md` |

## 📝 Comandos Útiles

### Verificar Estado del Servidor
```powershell
# El servidor ya está corriendo en segundo plano
# Si necesitas reiniciarlo:
cd c:\laragon\www\breeze-api
php artisan serve
```

### Ver Rutas Disponibles
```powershell
cd c:\laragon\www\breeze-api
php artisan route:list
```

### Limpiar Base de Datos
```powershell
cd c:\laragon\www\breeze-api
php artisan migrate:fresh
```

### Crear Usuario de Prueba Manualmente
```powershell
cd c:\laragon\www\breeze-api
php artisan tinker
```
Luego en el intérprete:
```php
User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password123')
]);
```

## 🐛 Solución de Problemas

### Error: "Unauthenticated"
- Verifica que el token esté guardado en las variables de entorno
- Asegúrate de ejecutar primero "Registro" o "Login"
- El token debe estar en el header: `Authorization: Bearer {token}`

### Error: "Route not found"
- Verifica que la URL base sea: `http://127.0.0.1:8000/api`
- Asegúrate de que el servidor esté corriendo

### Error: "The provided credentials are incorrect"
- Verifica el email y contraseña
- Asegúrate de haber registrado el usuario primero

### Las pruebas fallan
- Ejecuta las pruebas en orden (Registro → Login → CRUD)
- Revisa la consola de Postman para ver los logs
- Verifica que el servidor esté activo

## 📚 Recursos Adicionales

### Documentación Oficial
- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Breeze](https://laravel.com/docs/starter-kits#breeze)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Postman Documentation](https://learning.postman.com/)

### Archivos del Proyecto
- **API_ENDPOINTS.md** - Documentación detallada de cada endpoint con ejemplos
- **Laravel_Breeze_API.postman_collection.json** - Colección completa de Postman

## 🎓 Entregables para la Tarea

Para completar la tarea académica, necesitas:

1. ✅ **Colección de Postman** - Ya creada: `Laravel_Breeze_API.postman_collection.json`

2. 📄 **Evidencias en PDF**
   - Capturas de cada endpoint ejecutado
   - Resultados de los tests (verdes)
   - Mensajes de error capturados (401, 422, 403)

3. 📊 **Informe Técnico** (sugerencia de estructura)
   - Descripción del API instalado
   - Metodología de pruebas
   - Tabla de errores encontrados
   - Conclusiones

4. 🎥 **Video Demostrativo**
   - Ejecutando la colección de Postman
   - Mostrando las validaciones exitosas
   - Explicando los resultados

## ✨ Características Especiales

- **Token Management Automático**: Los tokens se guardan y usan automáticamente
- **Validaciones Pre-escritas**: Cada petición tiene 3-5 tests automáticos
- **Separación por Categorías**: Pruebas organizadas en carpetas lógicas
- **Variables Dinámicas**: `task_id`, `user_id` se actualizan automáticamente
- **Seguridad Integrada**: Protección contra SQL injection, XSS
- **Autorización por Usuario**: Cada usuario solo ve sus propias tareas

## 👥 Créditos

- **Proyecto Base**: Laravel Framework
- **Autenticación**: Laravel Breeze + Sanctum
- **Desarrollado para**: Tarea Académica - Pruebas de APIs REST

---

**Estado del Proyecto**: ✅ LISTO PARA USAR

**Servidor**: 🟢 ACTIVO en http://127.0.0.1:8000

**Base de Datos**: ✅ CONFIGURADA (SQLite)

**Pruebas**: ✅ 20+ PRUEBAS AUTOMATIZADAS

¡El proyecto está completamente configurado y listo para ejecutar las pruebas en Postman! 🚀
