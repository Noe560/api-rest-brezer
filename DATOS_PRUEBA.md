# 🔑 DATOS DE PRUEBA - SEEDERS

## ✅ Base de Datos Poblada

Se ejecutó: `php artisan migrate:fresh --seed`

---

## 👥 USUARIOS DE PRUEBA (3 usuarios)

### Usuario 1 - Principal para pruebas
```
Email: test@example.com
Password: password123
Nombre: Usuario Test
```
**Tiene 5 tareas asignadas**

### Usuario 2 - Adicional
```
Email: juan@example.com
Password: password123
Nombre: Juan Pérez
```
**Tiene 2 tareas asignadas**

### Usuario 3 - Demostración
```
Email: maria@example.com
Password: password123
Nombre: María García
```
**Sin tareas asignadas**

---

## 📋 TAREAS CREADAS (7 tareas en total)

### Tareas del Usuario: test@example.com

1. **Completar proyecto Laravel**
   - Descripción: Terminar el proyecto de API REST con Laravel Breeze
   - Estado: `in_progress`

2. **Revisar documentación de Sanctum**
   - Descripción: Estudiar la documentación oficial de Laravel Sanctum
   - Estado: `pending`

3. **Ejecutar pruebas en Postman**
   - Descripción: Completar todas las pruebas de la colección de Postman
   - Estado: `pending`

4. **Preparar entregables**
   - Descripción: Generar PDF con evidencias y preparar el informe técnico
   - Estado: `pending`

5. **Configurar base de datos**
   - Descripción: Base de datos SQLite configurada y funcionando
   - Estado: `completed` ✅

### Tareas del Usuario: juan@example.com

6. **Estudiar APIs REST**
   - Descripción: Repasar conceptos de APIs REST y mejores prácticas
   - Estado: `in_progress`

7. **Practicar con Postman**
   - Descripción: Familiarizarse con las herramientas de testing en Postman
   - Estado: `pending`

---

## 🧪 CÓMO USAR EN POSTMAN

### 1. Login con Usuario de Prueba

```http
POST http://127.0.0.1:8000/api/login

Body:
{
  "email": "test@example.com",
  "password": "password123"
}
```

**Respuesta esperada:**
```json
{
  "token": "1|abc123xyz...",
  "user": {
    "id": 1,
    "name": "Usuario Test",
    "email": "test@example.com"
  }
}
```

### 2. Ver Tareas del Usuario

```http
GET http://127.0.0.1:8000/api/tasks

Headers:
Authorization: Bearer {token_del_login}
```

**Respuesta esperada:**
```json
[
  {
    "id": 1,
    "title": "Completar proyecto Laravel",
    "status": "in_progress",
    ...
  },
  ...
]
```

---

## 🔄 Recrear Datos de Prueba

Si necesitas resetear la base de datos y volver a cargar los datos:

```powershell
cd c:\laragon\www\breeze-api
php artisan migrate:fresh --seed
```

Esto:
1. ✅ Borra todas las tablas
2. ✅ Crea las tablas nuevamente
3. ✅ Inserta los 3 usuarios
4. ✅ Inserta las 7 tareas

---

## 📊 Estadísticas

- **3 usuarios** creados
- **7 tareas** creadas
- **5 tareas** para `test@example.com`
- **2 tareas** para `juan@example.com`
- **0 tareas** para `maria@example.com`

Estados de tareas:
- ✅ **Completed**: 1 tarea
- 🔄 **In Progress**: 2 tareas
- ⏳ **Pending**: 4 tareas

---

## ✅ VALIDACIÓN RÁPIDA

Verifica que los datos están cargados:

```powershell
# En terminal de PowerShell
cd c:\laragon\www\breeze-api
php artisan tinker

# Dentro de tinker:
User::count()           # Debe retornar: 3
Task::count()           # Debe retornar: 7
User::first()->email    # Debe retornar: "test@example.com"
```

---

## 🎯 RESUMEN PARA TU TAREA

**TODOS los pasos de instalación están COMPLETOS:**

| Paso | Estado |
|------|--------|
| ✅ PHP 8.1+ instalado | HECHO |
| ✅ Composer instalado | HECHO |
| ✅ Servidor local (Laragon) | HECHO |
| ✅ Proyecto Laravel creado | HECHO |
| ✅ Laravel Breeze instalado | HECHO |
| ✅ composer install | HECHO |
| ✅ npm install | NO NECESARIO (API pura) |
| ✅ php artisan key:generate | HECHO |
| ✅ php artisan migrate --seed | HECHO |
| ✅ php artisan serve | CORRIENDO |

**Endpoints disponibles:**
- ✅ POST /api/register
- ✅ POST /api/login
- ✅ GET /api/user (requiere token)
- ✅ POST /api/logout
- ✅ CRUD completo de tareas (/api/tasks)

---

**Todo está listo para usar en Postman** 🚀
