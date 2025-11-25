Tecnologias Utilizadas

- Backend: Laravel 10.x + PHP 8.1
- Autenticacion: JWT (tymon/jwt-auth)
- Base de Datos: MySQL
- Frontend: Vue.js 3 + Bootstrap 5
- API Externa: PokeAPI (https://pokeapi.co)

Requisitos del Sistema

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Node.js >= 16.x
- NPM

O con Docker:
- Docker
- Docker Compose

Instalacion con Docker (Recomendado)

1. Clonar repositorio

git clone https://github.com/Twoarle/prueba_tecnica.git
cd prueba_tecnica

2. Configurar variables de entorno

cp .env.docker .env

3. Construir y levantar contenedores

docker-compose up -d --build

Esto iniciara automaticamente:
- Aplicacion Laravel + PHP-FPM (puerto 9000)
- Servidor web Nginx (puerto 8000)
- Base de datos MySQL (puerto 3306)

4. Instalar dependencias de Node.js dentro del contenedor

docker-compose exec app npm install

5. Compilar assets de Vue.js

docker-compose exec app npm run build

6. Generar llaves de aplicacion

docker-compose exec app php artisan key:generate
docker-compose exec app php artisan jwt:secret

7. Ejecutar migraciones y crear usuario de prueba

docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed --class=UsuarioPruebaSeeder

8. Acceder a la aplicacion

http://localhost:8000

Usuario de prueba:
- Email: prueba@prueba.com
- Contrasena: 123

Instalacion Local

1. Clonar repositorio

git clone https://github.com/Twoarle/prueba_tecnica.git
cd prueba_tecnica

2. Instalar dependencias

composer install
npm install

3. Configurar variables de entorno

cp .env.example .env

Editar .env y configurar:

DB_CONNECTION=mysql
DB_DATABASE=pokemon_aggregator
DB_USERNAME=root
DB_PASSWORD=tu_password

POKEAPI_BASE_URL=https://pokeapi.co/api/v2

4. Generar llaves de aplicacion

php artisan key:generate
php artisan jwt:secret

5. Ejecutar migraciones

php artisan migrate

6. Crear usuario de prueba (opcional)

php artisan db:seed --class=UsuarioPruebaSeeder

Esto crea un usuario con:
- Email: prueba@prueba.com
- Contrasena: 123

7. Levantar servicios

En una terminal (frontend):
npm run dev

En otra terminal (backend):
php artisan serve

8. Acceder a la aplicacion

http://localhost:8000


9. (opcional) Ejecutar pruebas

composer run test

10. (opcional) Evaluacion por medio de cliente http

URL Base: http://localhost:8000/api

a) Iniciar sesion y obtener token:

POST /api/auth/iniciar-sesion
Headers:
  Content-Type: application/json
Body:
{
  "email": "prueba@prueba.com",
  "password": "123"
}

Respuesta:
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "tipo_token": "bearer",
  "expira_en": 3600
}

b) Listar pokemon (usar el token obtenido):

GET /api/pokemon?pagina=1&limite=20
Headers:
  Authorization: Bearer TU_TOKEN_AQUI

c) Obtener detalle de un pokemon:

GET /api/pokemon/25
Headers:
  Authorization: Bearer TU_TOKEN_AQUI

d) Listar favoritos:

GET /api/favoritos
Headers:
  Authorization: Bearer TU_TOKEN_AQUI

e) Agregar/Eliminar favorito (toggle):

POST /api/favoritos/editar
Headers:
  Authorization: Bearer TU_TOKEN_AQUI
  Content-Type: application/json
Body:
{
  "id_externo": "25",
  "tipo": "pokemon",
  "nombre": "pikachu",
  "datos": {}
}

f) Eliminar favorito:

DELETE /api/favoritos/25
Headers:
  Authorization: Bearer TU_TOKEN_AQUI


Para pruebas de token JWT y expiracion modificar en el .env de 3600 (equivalente a 60 minutos) a 60 (equivalente a 1 minuto)