# La Buena Mesa API

API RESTful para la gestión centralizada del menú del restaurante **La Buena Mesa**, desarrollada con **Laravel 12** y **Eloquent ORM**, siguiendo principios de arquitectura limpia y separación de responsabilidades (Requests para validación, Resources para la salida JSON, Controladores delgados).

## Caso de estudio

El restaurante necesita digitalizar la gestión del menú para:

- Centralizar la información en un único sistema accesible.
- Actualizar en tiempo real precios, disponibilidad y descripciones.
- Categorizar los platillos para facilitar su organización.
- Permitir integración futura con apps móviles y sistemas de punto de venta.
- Escalar hacia múltiples sucursales.

Esta API sirve como backend centralizado consumible por la app de meseros, el sistema de cocina y la plataforma web.

## Requisitos

- PHP >= 8.2
- Composer 2.x
- Extensiones PHP: `mbstring`, `curl`, `xml`, `pdo_sqlite` (o el driver de tu base de datos)
- SQLite (por defecto) o MySQL/PostgreSQL

## Instalación

```bash
# 1. Clonar el repositorio
git clone <url-del-repositorio>
cd kodigo

# 2. Instalar dependencias
composer install

# 3. Copiar el archivo de entorno
cp .env.example .env

# 4. Generar la clave de la aplicación
php artisan key:generate

# 5. Crear la base de datos SQLite (si usas el driver por defecto)
touch database/database.sqlite

# 6. Ejecutar migraciones y seeders
php artisan migrate --seed

# 7. Levantar el servidor de desarrollo
php artisan serve
```

La API queda disponible en `http://127.0.0.1:8000/api`.

### Uso de otra base de datos (MySQL/PostgreSQL)

Editá `.env` con tus credenciales:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=labuenamesa
DB_USERNAME=root
DB_PASSWORD=
```

## Estructura del proyecto

```
kodigo/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── MenuItemController.php   # Lógica de los endpoints CRUD
│   │   ├── Requests/
│   │   │   ├── StoreMenuItemRequest.php # Validación al crear
│   │   │   └── UpdateMenuItemRequest.php# Validación al actualizar (parcial)
│   │   └── Resources/
│   │       └── MenuItemResource.php     # Formato de respuesta JSON
│   └── Models/
│       └── MenuItem.php                 # Modelo Eloquent + scope de categoría
├── database/
│   ├── factories/
│   │   └── MenuItemFactory.php          # Datos de prueba
│   ├── migrations/
│   │   └── *_create_menu_items_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── MenuItemSeeder.php           # Carga inicial del menú
├── routes/
│   └── api.php                          # Definición de endpoints /api/menu-items
├── tests/
│   └── Feature/
│       └── MenuItemApiTest.php          # Pruebas de integración del CRUD
├── .env.example
└── README.md
```

## Modelo de datos: `menu_items`

| Campo         | Tipo               | Descripción                                  |
|---------------|--------------------|-----------------------------------------------|
| `id`          | bigint (PK)        | Identificador único                          |
| `name`        | string             | Nombre del platillo                          |
| `description` | text (nullable)    | Descripción del platillo                     |
| `price`       | decimal(8,2)       | Precio                                       |
| `category`    | string (indexado)  | Categoría (entradas, platos_fuertes, etc.)   |
| `is_available`| boolean            | Disponibilidad actual                        |
| `image_url`   | string (nullable)  | URL de imagen del platillo                   |
| `created_at`  | timestamp          | Fecha de creación                            |
| `updated_at`  | timestamp          | Fecha de última actualización                |

## Documentación de endpoints

Base URL: `/api/menu-items`

Todas las respuestas son JSON. Enviá `Accept: application/json` en tus peticiones.

### Listar todos los elementos

```
GET /api/menu-items
```

Parámetros de consulta opcionales:

- `category` — filtra por categoría (ej. `?category=postres`)
- `is_available` — filtra por disponibilidad (`?is_available=1` o `?is_available=0`)

**Respuesta `200 OK`**

```json
{
  "data": [
    {
      "id": 1,
      "name": "Ceviche de Camarón",
      "description": "Camarón fresco marinado en limón...",
      "price": 12.5,
      "category": "entradas",
      "is_available": true,
      "image_url": "https://picsum.photos/seed/ceviche/640/480",
      "created_at": "2026-08-15T01:32:34.000000Z",
      "updated_at": "2026-08-15T01:32:34.000000Z"
    }
  ],
  "meta": { "total": 1 }
}
```

### Obtener un elemento específico

```
GET /api/menu-items/{id}
```

**Respuesta `200 OK`** — objeto único bajo `data`.
**Respuesta `404 Not Found`** — si el `id` no existe.

### Crear un nuevo elemento

```
POST /api/menu-items
Content-Type: application/json
```

**Body**

```json
{
  "name": "Pulpo a la Parrilla",
  "description": "Pulpo grillado con papas al romero",
  "price": 24.90,
  "category": "platos_fuertes",
  "is_available": true,
  "image_url": "https://picsum.photos/seed/pulpo/640/480"
}
```

Campos requeridos: `name`, `price`, `category`. `description`, `is_available` e `image_url` son opcionales.

**Respuesta `201 Created`** — objeto creado bajo `data`.
**Respuesta `422 Unprocessable Entity`** — si falla la validación.

### Actualizar un elemento (completo o parcial)

```
PUT /api/menu-items/{id}
PATCH /api/menu-items/{id}
```

`PUT` espera el recurso completo; `PATCH` acepta solo los campos a modificar.

**Body (ejemplo `PATCH`)**

```json
{ "is_available": false }
```

**Respuesta `200 OK`** — objeto actualizado bajo `data`.
**Respuesta `404 Not Found`** — si el `id` no existe.
**Respuesta `422 Unprocessable Entity`** — si falla la validación.

### Eliminar un elemento

```
DELETE /api/menu-items/{id}
```

**Respuesta `204 No Content`**.
**Respuesta `404 Not Found`** — si el `id` no existe.

### Filtrar por categoría

```
GET /api/menu-items/category/{category}
```

**Respuesta `200 OK`**

```json
{
  "data": [ /* elementos de esa categoría */ ],
  "meta": { "total": 2, "category": "postres" }
}
```

## Ejemplos de uso (cURL)

```bash
# Listar todo el menú
curl http://127.0.0.1:8000/api/menu-items

# Filtrar disponibles de la categoría "bebidas"
curl "http://127.0.0.1:8000/api/menu-items?category=bebidas&is_available=1"

# Obtener un elemento
curl http://127.0.0.1:8000/api/menu-items/1

# Crear un elemento
curl -X POST http://127.0.0.1:8000/api/menu-items \
  -H "Content-Type: application/json" \
  -d '{"name":"Limonada de Coco","price":5.5,"category":"bebidas"}'

# Actualizar precio (parcial)
curl -X PATCH http://127.0.0.1:8000/api/menu-items/1 \
  -H "Content-Type: application/json" \
  -d '{"price":13.90}'

# Eliminar un elemento
curl -X DELETE http://127.0.0.1:8000/api/menu-items/1

# Filtrar por categoría vía path
curl http://127.0.0.1:8000/api/menu-items/category/postres
```

## Datos de prueba (Seeders)

El `MenuItemSeeder` carga 9 platillos representativos del menú de fusión contemporánea de "La Buena Mesa" más 10 elementos aleatorios generados por factory, para tener variedad de categorías y estados de disponibilidad.

```bash
php artisan migrate:fresh --seed
```

## Pruebas automatizadas

El proyecto incluye pruebas de integración (`Feature`) que cubren listado, detalle, creación, validación, actualización total y parcial, borrado, 404 y filtrado por categoría.

```bash
php artisan test
```

## Arquitectura y buenas prácticas aplicadas

- **Separación de responsabilidades**: validación en Form Requests, formato de salida en API Resources, lógica de negocio mínima en el Controller.
- **Eloquent ORM**: modelo `MenuItem` con `$fillable`, `$casts` (precio decimal, disponibilidad booleana) y un *local scope* (`scopeCategory`) reutilizado tanto en el índice filtrado como en el endpoint de categoría.
- **Migraciones versionadas** con índice en `category` para consultas de filtrado eficientes.
- **Códigos HTTP correctos**: `200`, `201`, `204`, `404`, `422`.
- **Rutas RESTful** vía `Route::apiResource`, con la ruta de categoría declarada antes para evitar colisión con el binding de `{menu_item}`.
- **Escalable**: al ser una API sin estado con datos versionados en migraciones, es sencillo añadir autenticación (Sanctum), multi-sucursal (tabla `branches` + relación) o nuevas plataformas consumidoras sin tocar el core del CRUD.
