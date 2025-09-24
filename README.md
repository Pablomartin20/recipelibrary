## Índice

- [📖 Introducción](#introducción)
- [🛠️ Tecnologías y herramientas utilizadas en el desarrollo](#tecnologías-y-herramientas-utilizadas-en-el-desarrollo)
- [⚙️ Instalación y configuración](#instalación-y-configuración)
- [🔐 Autenticación](#autenticación)
- [📡 Endpoints](#endpoints-provistos)

## Introducción

Esta es una API REST desarrollada en [Laravel](https://laravel.com/) que permite gestionar una biblioteca de recetas de cocina.
El fin último de este proyecto es tener a disposición un entorno más o menos realista para diseñar y ejecutar casos de prueba, aunque también es verdad que me sirvió (y me sirve) para aprender y entender mejor el funcionamiento del backend y, en general, del MVC.

La API permite realizar operaciones CRUD sobre las recetas, usuarios registrados, ingredientes y recetas favoritas.
Se incluye un conjunto de migraciones y seeders para facilitar la puesta en marcha y generar datos de prueba rápidamente.

## Tecnologías y herramientas utilizadas en el desarrollo

- Laravel 12
- PHP 8.2
- SQLite Viewer (extensión de Visual Studio Code)
- Postman
- Composer
- Git

## Instalación y configuración

1. Clonar el repositorio:
   ```bash
   git clone git@github.com:Pablomartin20/recipelibrary.git
   cd recipelibrary

2. Instalar dependencias:
   ```bash
   composer install

3. Copiar el archivo de entorno:
   ```bash
   cp .env.example .env

4. Generar una key para el proyecto:
   ```bash
   php artisan key:generate

5. Ejecutar migrations y seeders para poblar la base de datos (por defecto se intentará crear una BBDD .sqlite):
   ```bash
   php artisan migrate --seed

6. Levantar el servidor:
   ```bash
   php artisan serve

## Autenticación

Esta API utiliza [Laravel Sanctum](https://laravel.com/docs/12.x/sanctum) para manejar la autenticación. Luego, será necesario registrar un usuario o loguearse con uno existente para poder obtener un token y acceder a las rutas protegidas.
Al realizar una solicitud a una de estas rutas, se debe enviar el token en el encabezado de autorización:

    Authorization: Bearer <yourTokenHere>

En la siguiente sección, presentaré todos los endpoints de la API, siendo los primeros 3 correspondientes a la autenticación.

## Endpoints provistos

Aquellos endpoints que tengan el ícono 🔐 requieren autenticación, mientras que aquellos que tengan 👑 requieren autenticación y además que el usuario autenticado tenga rol de administrador.

### Registrar un usuario
`POST /api/sign-up`

Permite registrar un nuevo usuario introduciendo un nombre, email y contraseña válidos. Devuelve un token.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/sign-up' \
--header 'Content-Type: application/json' \
--data-raw '{"name":"Postman","email":"postman@example.com","password":"Hello1234!","password_confirmation":"Hello1234!"}'
```

Ejemplo de respuesta exitosa (**201 Created**):

```json
{
    "message": "Successfully registered user.",
    "user_info": {
        "name": "Postman",
        "email": "postman@example.com",
        "token": "<yourTokenHere>"
    }
}
```

### Iniciar sesión
`POST /api/login`

Permite iniciar sesión con un email y contraseña registrados y devuelve un token.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/login' \
--header 'Content-Type: application/json' \
--data-raw '{"email": "postman@example.com","password": "Hello1234!"}'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "message": "Successfully logged in.",
    "user_info": {
        "name": "Postman",
        "email": "postman@example.com",
        "token": "<yourTokenHere>"
    }
}
```

### Cerrar sesión
`DELETE /api/logout 🔐`

Cierra la sesión y destruye los tokens activos del usuario.

Ejemplo de solicitud (cURL):

```curl
curl --location --request DELETE 'http://127.0.0.1:8000/api/logout' \
--header 'Authorization: Bearer <yourTokenHere>'
```

Ejemplo de respuesta exitosa (**204 No Content**):

***Tras una eliminación exitosa se devuelve un cuerpo de respuesta vacío.***

### Listar recetas
`GET /api/recipes`

Devuelve la lista completa de recetas publicadas.
Permite dos parámetros opcionales para filtrar las recetas que se pueden usar por separado o a la vez:

`user_id`: para obtener las recetas cuyo autor esté identificado por el ID user_id.

`ingredient_id`: para mostrar las recetas que incluyan en su lista de ingredientes aquel cuyo ID sea ingredient_id.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/recipes?user_id=2&ingredient_id=7'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "recipes": [
        {
            "id": 2,
            "title": "Sorrentinos con salsa blanca",
            "description": "Una de las mejores pastas rellenas.",
            "user_id": 2,
            "created_at": "2025-09-23T19:52:21.000000Z",
            "updated_at": "2025-09-23T19:52:21.000000Z"
        }
    ]
}
```

### Ver una receta específica
`GET /api/recipes/:id`

Devuelve toda la información relacionada a la receta cuyo ID se pasó por parámetro.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/recipes/18'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "recipe": {
        "id": 18,
        "title": "Sopa de verduras",
        "description": "Caldo con brócoli, zanahoria, zapallo y papa.",
        "created_at": "2025-09-23T19:52:21.000000Z",
        "updated_at": "2025-09-23T19:52:21.000000Z",
        "ingredients": [
            {
                "id": 26,
                "name": "Brócoli",
                "ingredient_type_id": 5
            },
            ...
            {
                "id": 60,
                "name": "Agua",
                "ingredient_type_id": 12
            }
        ]
    }
}
```

### Publicar una receta 🔐
`POST /api/recipes`

Permite publicar una receta introduciendo un título, descripción y lista de ingredientes válidos.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/recipes' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer <yourTokenHere>' \
--data-raw '{"title": "Tortilla de papas","description": "Uno de los platos más emblemáticos de la cocina española.","ingredients": [4,24,55,64,65]}'
```

Ejemplo de respuesta exitosa (**201 Created**):

```json
{
    "message": "Recipe created successfully.",
    "recipe": {
        "id": 21,
        "title": "Tortilla de papas",
        "ingredients": [4,24,55,64,65]
    }
}
```

### Actualizar una receta 🔐
`PATCH /api/recipes/:id`

Permite al usuario autor de la receta cuyo ID se pasó por parámetro, actualizar el título, descripción y/o lista de ingredientes de la misma.

Ejemplo de solicitud (cURL):

```curl
curl --location --request PATCH 'http://127.0.0.1:8000/api/recipes/21' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer <yourTokenHere>' \
--data-raw '{"ingredients": [4,22,24,55,64,65]}'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "message": "Recipe updated successfully."
}
```

### Eliminar una receta 🔐
`DELETE /api/recipes/:id`

Permite al usuario autor de la receta cuyo ID fue pasado por parámetro, eliminar dicha receta.

Ejemplo de solicitud (cURL):

```curl
curl --location --request DELETE 'http://127.0.0.1:8000/api/recipes/21' \
--header 'Authorization: Bearer <yourTokenHere>'
```

Ejemplo de respuesta exitosa (**204 No Content**):

***Tras una eliminación exitosa se devuelve un cuerpo de respuesta vacío.***

### Listar ingredientes
`GET /api/ingredients`

Devuelve la lista completa de ingredientes junto con el tipo de ingrediente de cada una.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/ingredients'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "ingredients": [
        {
            "id": 1,
            "name": "Aceite de oliva",
            "ingredient_type_id": 1
        },
        ...
        {
            "id": 73,
            "name": "Nuez",
            "ingredient_type_id": 15
        }
    ]
}
```

### Ver un ingrediente específico
`GET /api/ingredients/:id`

Devuelve toda la información relacionada al ingrediente cuyo ID se pasó por parámetro.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/ingredients/7'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "ingredient": {
        "id": 7,
        "name": "Queso mozzarella",
        "ingredient_type": {
            "id": 2,
            "name": "Lácteos"
        },
        "recipes": [
            {
                "id": 2,
                "title": "Sorrentinos con salsa blanca",
                "description": "Una de las mejores pastas rellenas.",
                "user_id": 2,
                "created_at": "2025-09-23T19:52:21.000000Z",
                "updated_at": "2025-09-23T19:52:21.000000Z"
            },
            ...
            {
                "id": 12,
                "title": "Tarta de espinaca y queso",
                "description": "Ideal para una comida ligera y nutritiva.",
                "user_id": 3,
                "created_at": "2025-09-23T19:52:21.000000Z",
                "updated_at": "2025-09-23T19:52:21.000000Z"
            }
        ]
    }
}
```

### Publicar un ingrediente 👑
`POST /api/admin/ingredients`

Permite publicar un nuevo ingrediente introduciendo un nombre y un tipo de ingrediente válidos.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/admin/ingredients' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer <yourTokenHere>' \
--data-raw '{"name": "Choclo","ingredient_type_id": 5}'
```

Ejemplo de respuesta exitosa (**201 Created**):

```json
{
    "message": "Ingredient created successfully.",
    "ingredient": {
        "id": 74,
        "name": "Choclo",
        "ingredient_type_id": 5
    }
}
```

### Actualizar un ingrediente 👑
`PATCH /api/admin/ingredients`

Permite actualizar el nombre y/o el tipo de ingrediente del ingrediente cuyo ID se pasó por parámetro.

Ejemplo de solicitud (cURL):

```curl
curl --location --request PATCH 'http://127.0.0.1:8000/api/admin/ingredients/74' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer <yourTokenHere>' \
--data-raw '{"name": "Almendra","ingredient_type_id": 15}'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "message": "Ingredient updated successfully."
}
```

### Ver los tipos de ingrediente
`GET /api/ingredient-types`

Devuelve la lista completa de los tipos de ingrediente disponibles.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/ingredient-types'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "ingredient_types": [
        {
            "id": 1,
            "name": "Aceites y grasas"
        },
        ...
        {
            "id": 15,
            "name": "Frutos secos"
        }
    ]
}
```

### Ver un tipo de ingrediente específico
`GET /api/ingredient-types/:id`

Devuelve el nombre y la lista de ingredientes correspondientes al tipo de ingrediente cuyo ID se pasó por parámetro.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/ingredient-types/5'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "ingredient_type": {
        "id": 5,
        "name": "Verduras",
        "ingredients": [
            {
                "id": 20,
                "name": "Lechuga",
                "ingredient_type_id": 5
            },
            ...
            {
                "id": 28,
                "name": "Espinaca",
                "ingredient_type_id": 5
            }
        ]
    }
}
```

### Listar recetas favoritas 🔐
`GET /api/favorites`

Devuelve la lista completa de recetas marcadas como favoritas.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/favorites' \
--header 'Authorization: Bearer <yourTokenHere>'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "favorites": [
        {
            "id": 4,
            "title": "Empanadas de humita",
            "creator_id": 4
        },
        {
            "id": 2,
            "title": "Sorrentinos con salsa blanca",
            "creator_id": 2
        }
    ]
}
```

### Agregar una receta a las favoritas 🔐
`POST /api/favorites`

Permite agregar una receta a la lista de favoritas introduciendo un ID de receta válido.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/favorites' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer <yourTokenHere>' \
--data-raw '{"recipe_id": 12}'
```

Ejemplo de respuesta exitosa (**201 Created**):

```json
{
    "message": "The ID 12 recipe added to favorites successfully."
}
```

### Eliminar una receta de la lista de favoritas 🔐
`DELETE /api/favorites/:id`

Permite eliminar la receta cuyo ID se pasó por parámetro de la lista de favoritas.

Ejemplo de solicitud (cURL):

```curl
curl --location --request DELETE 'http://127.0.0.1:8000/api/favorites/12' \
--header 'Authorization: Bearer <yourTokenHere>'
```

Ejemplo de respuesta exitosa (**204 No Content**):

***Tras una eliminación exitosa se devuelve un cuerpo de respuesta vacío.***

### Ver la información pública de un usuario
`GET /api/users/:id`

Devuelve el nombre, biografía y lista de recetas publicadas por el usuario cuyo ID se pasó por parámetro.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/users/4'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "user": {
        "id": 4,
        "name": "Martín",
        "bio": "Triunfador.",
        "recipes": [
            {
                "id": 4,
                "title": "Empanadas de humita",
                "description": "Muy rica variante del clásico platillo.",
                "user_id": 4,
                "created_at": "2025-09-23T19:52:21.000000Z",
                "updated_at": "2025-09-23T19:52:21.000000Z"
            },
            ...
            {
                "id": 19,
                "title": "Ensalada de frutas",
                "description": "Refrescante combinación de manzana, banana, frutilla y naranja.",
                "user_id": 4,
                "created_at": "2025-09-23T19:52:21.000000Z",
                "updated_at": "2025-09-23T19:52:21.000000Z"
            }
        ]
    }
}
```

### Ver mi perfil 🔐
`GET /api/my-profile`

Devuelve toda la información relacionada al usuario autenticado.

Ejemplo de solicitud (cURL):

```curl
curl --location 'http://127.0.0.1:8000/api/my-profile' \
--header 'Authorization: Bearer <yourTokenHere'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "profile": {
        "id": 1,
        "name": "Pablo",
        "email": "pablo@example.com",
        "bio": "Ingenioso.",
        "created_at": "2025-09-23T19:52:17.000000Z",
        "updated_at": "2025-09-23T19:52:17.000000Z",
        "recipes": [
            {
                "id": 1,
                "title": "Arroz con pollo",
                "description": "Delicioso arroz con pollo.",
                "user_id": 1,
                "created_at": "2025-09-23T19:52:21.000000Z",
                "updated_at": "2025-09-23T19:52:21.000000Z"
            },
            ...
            {
                "id": 14,
                "title": "Ensalada de lentejas",
                "description": "Refrescante mezcla de lentejas con tomate, cebolla y pimiento.",
                "user_id": 1,
                "created_at": "2025-09-23T19:52:21.000000Z",
                "updated_at": "2025-09-23T19:52:21.000000Z"
            }
        ],
        "favorites": [
            {
                "id": 4,
                "title": "Empanadas de humita",
                "description": "Muy rica variante del clásico platillo.",
                "user_id": 4,
                "created_at": "2025-09-23T19:52:21.000000Z",
                "updated_at": "2025-09-23T19:52:21.000000Z"
            },
            ...
            {
                "id": 2,
                "title": "Sorrentinos con salsa blanca",
                "description": "Una de las mejores pastas rellenas.",
                "user_id": 2,
                "created_at": "2025-09-23T19:52:21.000000Z",
                "updated_at": "2025-09-23T19:52:21.000000Z"
            }
        ]
    }
}
```

### Actualizar perfil 🔐
`PATCH /api/users/:id`

Permite actualizar el nombre, email y/o biografía del usuario autenticado.

Ejemplo de solicitud (cURL):

```curl
curl --location --request PATCH 'http://127.0.0.1:8000/api/users/1' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer <yourTokenHere>' \
--data-raw '{"name": "Postman Test","email": "postmantest@example.com","bio": "Automático."}'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "message": "Profile updated successfully."
}
```

### Cambiar contraseña
`PATCH /api/users/:id/password`

Permite cambiar la contraseña del usuario autenticado.

Ejemplo de solicitud (cURL):

```curl
curl --location --request PATCH 'http://127.0.0.1:8000/api/users/1/password' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer <yourTokenHere>' \
--data-raw '{"current_password": "Hello1234!","new_password": "Hello1234?","new_password_confirmation": "Hello1234?"}'
```

Ejemplo de respuesta exitosa (**204 No Content**):

***Tras una actualización exitosa se devuelve un cuerpo de respuesta vacío.***

### Desactivar/activar a un usuario 👑
`PATCH /api/users/ban/:id`

Permite desactivar o activar al usuario cuyo ID se pasó por parámetro.

Ejemplo de solicitud (cURL):

```curl
curl --location --request PATCH 'http://127.0.0.1:8000/api/admin/users/ban/5' \
--header 'Authorization: Bearer <yourTokenHere>'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "message": "User deactivated successfully."
}
```

### Ascender a un usuario 👑
`PATCH /api/users/promote/:id`

Permite asignarle el rol de administrador al usuario cuyo ID se pasó por parámetro.

Ejemplo de solicitud (cURL):

```curl
curl --location --request PATCH 'http://127.0.0.1:8000/api/admin/users/promote/6' \
--header 'Authorization: Bearer <yourTokenHere>'
```

Ejemplo de respuesta exitosa (**200 OK**):

```json
{
    "message": "User promoted successfully."
}
```
