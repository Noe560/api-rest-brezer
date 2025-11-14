# API Endpoints - Laravel Breeze + Sanctum

## URL Base
```
http://127.0.0.1:8000/api
```

## Autenticación

### 1. Registro de Usuario
**Endpoint:** `POST /register`  
**Descripción:** Registra un nuevo usuario y devuelve un token de autenticación.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json"
}
```

**Body (JSON):**
```json
{
  "name": "Juan Pérez",
  "email": "juan@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Respuesta Exitosa (201):**
```json
{
  "message": "User registered successfully",
  "token": "1|abc123...",
  "user": {
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "created_at": "2025-11-14T15:30:00.000000Z",
    "updated_at": "2025-11-14T15:30:00.000000Z"
  }
}
```

---

### 2. Inicio de Sesión (Login)
**Endpoint:** `POST /login`  
**Descripción:** Autentica un usuario y devuelve un token.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json"
}
```

**Body (JSON):**
```json
{
  "email": "juan@example.com",
  "password": "password123"
}
```

**Respuesta Exitosa (200):**
```json
{
  "message": "Login successful",
  "token": "2|xyz789...",
  "user": {
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com"
  }
}
```

**Respuesta Error (422):**
```json
{
  "message": "The provided credentials are incorrect."
}
```

---

### 3. Cerrar Sesión (Logout)
**Endpoint:** `POST /logout`  
**Descripción:** Revoca el token actual del usuario.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Respuesta Exitosa (200):**
```json
{
  "message": "Logged out successfully"
}
```

---

### 4. Obtener Usuario Autenticado
**Endpoint:** `GET /user`  
**Descripción:** Devuelve la información del usuario autenticado.

**Headers:**
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Respuesta Exitosa (200):**
```json
{
  "id": 1,
  "name": "Juan Pérez",
  "email": "juan@example.com",
  "email_verified_at": null,
  "created_at": "2025-11-14T15:30:00.000000Z",
  "updated_at": "2025-11-14T15:30:00.000000Z"
}
```

**Respuesta Sin Token (401):**
```json
{
  "message": "Unauthenticated."
}
```

---

## CRUD de Tareas (Tasks)

### 5. Listar Todas las Tareas
**Endpoint:** `GET /tasks`  
**Descripción:** Obtiene todas las tareas del usuario autenticado.

**Headers:**
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Respuesta Exitosa (200):**
```json
[
  {
    "id": 1,
    "user_id": 1,
    "title": "Completar proyecto",
    "description": "Terminar el proyecto de Laravel",
    "status": "pending",
    "created_at": "2025-11-14T15:30:00.000000Z",
    "updated_at": "2025-11-14T15:30:00.000000Z"
  },
  {
    "id": 2,
    "user_id": 1,
    "title": "Revisar código",
    "description": null,
    "status": "in_progress",
    "created_at": "2025-11-14T16:00:00.000000Z",
    "updated_at": "2025-11-14T16:00:00.000000Z"
  }
]
```

---

### 6. Crear Nueva Tarea
**Endpoint:** `POST /tasks`  
**Descripción:** Crea una nueva tarea para el usuario autenticado.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Body (JSON):**
```json
{
  "title": "Nueva tarea",
  "description": "Descripción de la tarea",
  "status": "pending"
}
```

**Campos:**
- `title` (requerido): Título de la tarea (máx. 255 caracteres)
- `description` (opcional): Descripción detallada
- `status` (opcional): Estado de la tarea (`pending`, `in_progress`, `completed`)

**Respuesta Exitosa (201):**
```json
{
  "id": 3,
  "user_id": 1,
  "title": "Nueva tarea",
  "description": "Descripción de la tarea",
  "status": "pending",
  "created_at": "2025-11-14T16:30:00.000000Z",
  "updated_at": "2025-11-14T16:30:00.000000Z"
}
```

**Respuesta Error de Validación (422):**
```json
{
  "message": "The title field is required.",
  "errors": {
    "title": [
      "The title field is required."
    ]
  }
}
```

---

### 7. Obtener Una Tarea Específica
**Endpoint:** `GET /tasks/{id}`  
**Descripción:** Obtiene los detalles de una tarea específica.

**Headers:**
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Respuesta Exitosa (200):**
```json
{
  "id": 1,
  "user_id": 1,
  "title": "Completar proyecto",
  "description": "Terminar el proyecto de Laravel",
  "status": "pending",
  "created_at": "2025-11-14T15:30:00.000000Z",
  "updated_at": "2025-11-14T15:30:00.000000Z"
}
```

**Respuesta No Autorizado (403):**
```json
{
  "message": "Unauthorized"
}
```

**Respuesta No Encontrado (404):**
```json
{
  "message": "No query results for model [App\\Models\\Task] {id}"
}
```

---

### 8. Actualizar Tarea
**Endpoint:** `PUT /tasks/{id}` o `PATCH /tasks/{id}`  
**Descripción:** Actualiza una tarea existente.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Body (JSON):**
```json
{
  "title": "Título actualizado",
  "description": "Nueva descripción",
  "status": "completed"
}
```

**Nota:** Todos los campos son opcionales. Solo envía los que deseas actualizar.

**Respuesta Exitosa (200):**
```json
{
  "id": 1,
  "user_id": 1,
  "title": "Título actualizado",
  "description": "Nueva descripción",
  "status": "completed",
  "created_at": "2025-11-14T15:30:00.000000Z",
  "updated_at": "2025-11-14T16:45:00.000000Z"
}
```

---

### 9. Eliminar Tarea
**Endpoint:** `DELETE /tasks/{id}`  
**Descripción:** Elimina una tarea del usuario autenticado.

**Headers:**
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Respuesta Exitosa (200):**
```json
{
  "message": "Task deleted successfully"
}
```

---

## Recuperación de Contraseña

### 10. Solicitar Enlace de Restablecimiento
**Endpoint:** `POST /forgot-password`  
**Descripción:** Envía un correo con el enlace de restablecimiento.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json"
}
```

**Body (JSON):**
```json
{
  "email": "juan@example.com"
}
```

**Respuesta Exitosa (200):**
```json
{
  "message": "We have emailed your password reset link."
}
```

---

### 11. Restablecer Contraseña
**Endpoint:** `POST /reset-password`  
**Descripción:** Restablece la contraseña usando el token enviado por correo.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json"
}
```

**Body (JSON):**
```json
{
  "token": "reset_token_from_email",
  "email": "juan@example.com",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

---

## Códigos de Estado HTTP

- **200 OK**: Solicitud exitosa
- **201 Created**: Recurso creado exitosamente
- **401 Unauthorized**: Token inválido o faltante
- **403 Forbidden**: No tienes permiso para acceder a este recurso
- **404 Not Found**: Recurso no encontrado
- **422 Unprocessable Entity**: Error de validación
- **500 Internal Server Error**: Error del servidor

---

## Ejemplos de Uso en Postman

### Variables de Entorno Recomendadas

Crear un entorno en Postman con estas variables:

- `base_url`: `http://127.0.0.1:8000/api`
- `token`: (Se guardará automáticamente después del login)
- `user_id`: (Se guardará automáticamente después del login)

### Script para Guardar Token Automáticamente

En la pestaña **Tests** de las peticiones de registro o login, agregar:

```javascript
// Guardar token
if (pm.response.code === 200 || pm.response.code === 201) {
    const response = pm.response.json();
    if (response.token) {
        pm.environment.set("token", response.token);
        console.log("Token guardado:", response.token);
    }
    if (response.user && response.user.id) {
        pm.environment.set("user_id", response.user.id);
    }
}
```

### Validaciones Básicas en Tests

```javascript
// Validar código de respuesta
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

// Validar estructura JSON
pm.test("Response has required fields", function () {
    const json = pm.response.json();
    pm.expect(json).to.have.property("id");
    pm.expect(json).to.have.property("title");
});

// Validar tiempo de respuesta
pm.test("Response time is less than 500ms", function () {
    pm.expect(pm.response.responseTime).to.be.below(500);
});
```

---

## Notas Importantes

1. **Autenticación**: Todos los endpoints excepto `/register`, `/login`, `/forgot-password` y `/reset-password` requieren el header `Authorization: Bearer {token}`.

2. **Formato de Respuestas**: Todas las respuestas son en formato JSON. Siempre incluye el header `Accept: application/json`.

3. **Validaciones**: Los campos requeridos deben enviarse en cada petición correspondiente. Las validaciones se indican en las respuestas de error 422.

4. **Seguridad**: 
   - Los tokens expiran según la configuración de Sanctum
   - Las tareas solo son accesibles por el usuario que las creó
   - Las contraseñas se hashean automáticamente

5. **Base de Datos**: El proyecto usa SQLite por defecto. Los datos se almacenan en `database/database.sqlite`.
