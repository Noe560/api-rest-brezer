# 📸 GUÍA COMPLETA PARA CAPTURAS DEL INFORME

## PASO 1: REGISTRO DE USUARIO

### 🎯 Configuración en Postman

**URL:**
```
POST http://127.0.0.1:8000/api/register
```

### 📝 Headers (pestaña Headers)
```
Content-Type: application/json
Accept: application/json
```

### 📦 Body (pestaña Body → raw → JSON)
```json
{
  "name": "Luis Alberto Quispe Cutire",
  "email": "luis.quispe@upea.edu.bo",
  "password": "Upea2025!",
  "password_confirmation": "Upea2025!"
}
```

### ✅ Respuesta Esperada (Código 201)
```json
{
  "token": "1|abc123xyz...",
  "user": {
    "id": 7,
    "name": "Luis Alberto Quispe Cutire",
    "email": "luis.quispe@upea.edu.bo",
    "created_at": "2025-11-14T...",
    "updated_at": "2025-11-14T..."
  }
}
```

### 📸 CAPTURA 1: Registro Exitoso
**Qué incluir en la captura:**
- ✅ URL completa visible
- ✅ Método POST
- ✅ Pestaña Body con el JSON
- ✅ Código de respuesta 201
- ✅ Token y datos del usuario en la respuesta
- ✅ Timestamp visible

**Para el informe escribe:**
```
Figura 1: Registro exitoso de usuario
Se observa la petición POST al endpoint /api/register con los datos
del usuario. La respuesta retorna código 201 (Created) junto con el 
token de autenticación y los datos del usuario registrado.
```

---

## PASO 2: REGISTRO CON ERROR (Para tabla de errores)

### 📦 Body (email duplicado)
```json
{
  "name": "Luis Alberto Quispe Cutire",
  "email": "luis.quispe@upea.edu.bo",
  "password": "Upea2025!",
  "password_confirmation": "Upea2025!"
}
```

### ❌ Respuesta Esperada (Código 422)
```json
{
  "message": "The email has already been taken.",
  "errors": {
    "email": [
      "The email has already been taken."
    ]
  }
}
```

### 📸 CAPTURA 2: Error de Validación
**Para el informe escribe:**
```
Figura 2: Error de validación - Email duplicado
El sistema rechaza correctamente el registro con un email ya existente,
retornando código 422 (Unprocessable Entity) con el mensaje de error.
```

---

## PASO 3: LOGIN

### 🎯 Configuración en Postman

**URL:**
```
POST http://127.0.0.1:8000/api/login
```

### 📦 Body
```json
{
  "email": "luis.quispe@upea.edu.bo",
  "password": "Upea2025!"
}
```

### ✅ Respuesta Esperada (Código 200)
```json
{
  "token": "2|xyz789...",
  "user": {
    "id": 7,
    "name": "Luis Alberto Quispe Cutire",
    "email": "luis.quispe@upea.edu.bo",
    "created_at": "2025-11-14T...",
    "updated_at": "2025-11-14T..."
  }
}
```

### 📸 CAPTURA 3: Login Exitoso
**🚨 IMPORTANTE:** Copia el TOKEN completo de la respuesta, lo necesitarás para todas las siguientes pruebas.

**Para el informe escribe:**
```
Figura 3: Autenticación exitosa
El endpoint /api/login valida las credenciales y retorna un token
de acceso único (Sanctum) con código 200 (OK).
```

---

## PASO 4: LOGIN CON ERROR

### 📦 Body (contraseña incorrecta)
```json
{
  "email": "luis.quispe@upea.edu.bo",
  "password": "contraseña_incorrecta"
}
```

### ❌ Respuesta Esperada (Código 422)
```json
{
  "message": "The provided credentials are incorrect.",
  "errors": {
    "email": [
      "The provided credentials are incorrect."
    ]
  }
}
```

### 📸 CAPTURA 4: Error de Credenciales

---

## PASO 5: OBTENER USUARIO AUTENTICADO

### 🎯 Configuración en Postman

**URL:**
```
GET http://127.0.0.1:8000/api/user
```

### 📝 Headers
```
Authorization: Bearer TU_TOKEN_DEL_LOGIN
Accept: application/json
```

**🚨 IMPORTANTE:** Reemplaza `TU_TOKEN_DEL_LOGIN` con el token que copiaste del PASO 3.

### ✅ Respuesta Esperada (Código 200)
```json
{
  "id": 7,
  "name": "Luis Alberto Quispe Cutire",
  "email": "luis.quispe@upea.edu.bo",
  "email_verified_at": null,
  "created_at": "2025-11-14T...",
  "updated_at": "2025-11-14T..."
}
```

### 📸 CAPTURA 5: Usuario Autenticado
**Qué incluir:**
- ✅ URL visible
- ✅ Método GET
- ✅ Pestaña Headers con el token (puedes difuminarlo parcialmente)
- ✅ Respuesta con datos del usuario
- ✅ Código 200

---

## PASO 6: ACCESO SIN TOKEN (Seguridad)

### 🎯 Configuración en Postman

**URL:**
```
GET http://127.0.0.1:8000/api/user
```

### 📝 Headers
```
Accept: application/json
```

**🚨 IMPORTANTE:** NO incluyas el header `Authorization`

### ❌ Respuesta Esperada (Código 401)
```json
{
  "message": "Unauthenticated."
}
```

### 📸 CAPTURA 6: Acceso Denegado
**Para el informe escribe:**
```
Figura 6: Prueba de seguridad - Acceso sin token
El sistema rechaza correctamente las peticiones sin token de 
autenticación, retornando código 401 (Unauthorized).
```

---

## PASO 7: CREAR TAREA

### 🎯 Configuración en Postman

**URL:**
```
POST http://127.0.0.1:8000/api/tasks
```

### 📝 Headers
```
Authorization: Bearer TU_TOKEN_DEL_LOGIN
Content-Type: application/json
Accept: application/json
```

### 📦 Body
```json
{
  "title": "Completar informe técnico de APIs REST",
  "description": "Documentar todas las pruebas realizadas con Postman incluyendo capturas de pantalla y análisis de resultados",
  "status": "pending"
}
```

### ✅ Respuesta Esperada (Código 201)
```json
{
  "id": 8,
  "user_id": 7,
  "title": "Completar informe técnico de APIs REST",
  "description": "Documentar todas las pruebas realizadas con Postman...",
  "status": "pending",
  "created_at": "2025-11-14T...",
  "updated_at": "2025-11-14T..."
}
```

### 📸 CAPTURA 7: Tarea Creada
**🚨 IMPORTANTE:** Guarda el `id` de la tarea (en este caso 8), lo necesitarás para actualizar y eliminar.

---

## PASO 8: LISTAR TAREAS

### 🎯 Configuración en Postman

**URL:**
```
GET http://127.0.0.1:8000/api/tasks
```

### 📝 Headers
```
Authorization: Bearer TU_TOKEN_DEL_LOGIN
Accept: application/json
```

### ✅ Respuesta Esperada (Código 200)
```json
[
  {
    "id": 8,
    "user_id": 7,
    "title": "Completar informe técnico de APIs REST",
    "description": "Documentar todas las pruebas realizadas...",
    "status": "pending",
    "created_at": "2025-11-14T...",
    "updated_at": "2025-11-14T..."
  },
  {
    "id": 1,
    "user_id": 7,
    "title": "Completar proyecto Laravel",
    "description": "Terminar el proyecto de API REST...",
    "status": "in_progress",
    "created_at": "2025-11-14T...",
    "updated_at": "2025-11-14T..."
  }
]
```

### 📸 CAPTURA 8: Lista de Tareas

---

## PASO 9: ACTUALIZAR TAREA

### 🎯 Configuración en Postman

**URL:**
```
PUT http://127.0.0.1:8000/api/tasks/8
```

**🚨 Reemplaza el `8` con el ID de TU tarea del PASO 7**

### 📝 Headers
```
Authorization: Bearer TU_TOKEN_DEL_LOGIN
Content-Type: application/json
Accept: application/json
```

### 📦 Body
```json
{
  "status": "completed"
}
```

### ✅ Respuesta Esperada (Código 200)
```json
{
  "id": 8,
  "user_id": 7,
  "title": "Completar informe técnico de APIs REST",
  "description": "Documentar todas las pruebas realizadas...",
  "status": "completed",
  "created_at": "2025-11-14T...",
  "updated_at": "2025-11-14T..."
}
```

### 📸 CAPTURA 9: Tarea Actualizada

---

## PASO 10: ELIMINAR TAREA

### 🎯 Configuración en Postman

**URL:**
```
DELETE http://127.0.0.1:8000/api/tasks/8
```

### 📝 Headers
```
Authorization: Bearer TU_TOKEN_DEL_LOGIN
Accept: application/json
```

### ✅ Respuesta Esperada (Código 200)
```json
{
  "message": "Task deleted successfully"
}
```

### 📸 CAPTURA 10: Tarea Eliminada

---

## PASO 11: LOGOUT

### 🎯 Configuración en Postman

**URL:**
```
POST http://127.0.0.1:8000/api/logout
```

### 📝 Headers
```
Authorization: Bearer TU_TOKEN_DEL_LOGIN
Accept: application/json
```

### ✅ Respuesta Esperada (Código 200)
```json
{
  "message": "Logged out successfully"
}
```

### 📸 CAPTURA 11: Sesión Cerrada

---

## 📊 RESUMEN PARA TU TABLA DE RESULTADOS

| # | Endpoint | Método | Código Esperado | Resultado | Captura |
|---|----------|--------|-----------------|-----------|---------|
| 1 | /api/register | POST | 201 | ✅ PASS | Fig. 1 |
| 2 | /api/register | POST | 422 | ✅ PASS | Fig. 2 |
| 3 | /api/login | POST | 200 | ✅ PASS | Fig. 3 |
| 4 | /api/login | POST | 422 | ✅ PASS | Fig. 4 |
| 5 | /api/user | GET | 200 | ✅ PASS | Fig. 5 |
| 6 | /api/user | GET | 401 | ✅ PASS | Fig. 6 |
| 7 | /api/tasks | POST | 201 | ✅ PASS | Fig. 7 |
| 8 | /api/tasks | GET | 200 | ✅ PASS | Fig. 8 |
| 9 | /api/tasks/{id} | PUT | 200 | ✅ PASS | Fig. 9 |
| 10 | /api/tasks/{id} | DELETE | 200 | ✅ PASS | Fig. 10 |
| 11 | /api/logout | POST | 200 | ✅ PASS | Fig. 11 |

---

## 🎓 CONSEJOS PARA LAS CAPTURAS

1. **Usa pantalla completa** en Postman
2. **Muestra claramente** el código de respuesta (200, 201, 401, etc.)
3. **Asegúrate** que la URL sea visible
4. **Incluye timestamps** cuando sea posible
5. **Difumina parcialmente** los tokens (por seguridad en el documento)
6. **Nombra los archivos:** `figura_01_registro.png`, `figura_02_error_validacion.png`, etc.

---

## ✅ CHECKLIST FINAL

- [ ] 11 capturas tomadas
- [ ] Todas las figuras numeradas
- [ ] Tabla de resultados completada
- [ ] Descripción de cada figura
- [ ] Token copiado y guardado
- [ ] Servidor corriendo durante las pruebas

---

**🚀 EMPIEZA AHORA CON EL PASO 1: REGISTRO**

¿Alguna duda? ¡Pregúntame! 😊
