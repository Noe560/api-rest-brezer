# 🚀 GUÍA RÁPIDA DE INICIO

## ⚡ Inicio Rápido (3 pasos)

### 1. Verifica que el servidor esté corriendo
```powershell
# El servidor YA ESTÁ CORRIENDO en:
http://127.0.0.1:8000
```

### 2. Importa la colección en Postman
- Abre Postman
- Click en **Import**
- Selecciona: `Laravel_Breeze_API.postman_collection.json`

### 3. Ejecuta las pruebas en orden
1. **1. Autenticación** → Registro de Usuario
2. **1. Autenticación** → Login (guarda el token automáticamente)
3. **3. CRUD de Tareas** → Crear Nueva Tarea
4. **3. CRUD de Tareas** → Listar Todas las Tareas

¡Listo! Ya tienes la API funcionando. 🎉

---

## 📋 Endpoints Principales

### Sin autenticación
```http
POST http://127.0.0.1:8000/api/register
POST http://127.0.0.1:8000/api/login
```

### Con autenticación (requiere token)
```http
GET    http://127.0.0.1:8000/api/user
GET    http://127.0.0.1:8000/api/tasks
POST   http://127.0.0.1:8000/api/tasks
PUT    http://127.0.0.1:8000/api/tasks/{id}
DELETE http://127.0.0.1:8000/api/tasks/{id}
```

---

## 🧪 Ejemplo Rápido de Uso

### 1. Registrar Usuario
```json
POST /api/register
{
  "name": "Juan Pérez",
  "email": "juan@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Respuesta:**
```json
{
  "token": "1|abc123xyz...",
  "user": { "id": 1, "name": "Juan Pérez", "email": "juan@example.com" }
}
```

### 2. Crear Tarea (usa el token recibido)
```json
POST /api/tasks
Headers: Authorization: Bearer 1|abc123xyz...

{
  "title": "Mi primera tarea",
  "description": "Completar las pruebas",
  "status": "pending"
}
```

---

## 📊 Validaciones Automáticas

La colección incluye tests automáticos que verifican:
- ✅ Códigos HTTP correctos (200, 201, 401, 422)
- ✅ Estructura JSON válida
- ✅ Campos requeridos presentes
- ✅ Tiempo de respuesta < 500ms
- ✅ Tokens guardados automáticamente

---

## 🎯 Variables de Entorno

Ya configuradas en la colección:

| Variable   | Se guarda en            |
|------------|-------------------------|
| `base_url` | http://127.0.0.1:8000/api |
| `token`    | Después de login/register |
| `user_id`  | Después de login/register |
| `task_id`  | Después de crear tarea    |

---

## ⚠️ Importante

1. **Ejecuta las pruebas EN ORDEN** (primero registro/login, luego CRUD)
2. El **token se guarda automáticamente** al hacer login
3. Todas las rutas de tareas requieren **autenticación**
4. Si el servidor se detiene, reinícialo con:
   ```powershell
   cd c:\laragon\www\breeze-api
   php artisan serve
   ```

---

## 📁 Archivos del Proyecto

- `README.md` - Documentación completa
- `API_ENDPOINTS.md` - Detalles de todos los endpoints
- `Laravel_Breeze_API.postman_collection.json` - Colección de Postman
- `INICIO_RAPIDO.md` - Este archivo

---

## 🆘 Ayuda Rápida

**Error 401 (Unauthenticated)**
→ Ejecuta primero "Login" para obtener el token

**Error 422 (Validation Error)**
→ Verifica que enviaste todos los campos requeridos

**Error 404 (Not Found)**
→ Verifica que la URL sea: http://127.0.0.1:8000/api/...

**Las pruebas fallan**
→ Asegúrate de ejecutarlas en orden: Registro → Login → CRUD

---

## 📞 Estructura de la Colección Postman

```
📁 Laravel Breeze API - Pruebas Completas
  📁 1. Autenticación (6 pruebas)
  📁 2. Pruebas de Seguridad (3 pruebas)
  📁 3. CRUD de Tareas (6 pruebas)
  📁 4. Pruebas de Contrato (2 pruebas)
```

**Total: 17 pruebas automatizadas** ✅

---

¡Estás listo para empezar! 🚀

Para más detalles, consulta el archivo **README.md** completo.
