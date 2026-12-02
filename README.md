# Grupo Completo

## Descripción

Grupo Completo es una aplicación web que permite organizar actividades en grupo y encontrar personas interesadas en participar en ellas.

Los usuarios podrán publicar actividades, consultar las plazas disponibles e inscribirse hasta completar el grupo.

## Objetivos

- Facilitar la organización de actividades grupales.
- Permitir la inscripción de usuarios.
- Controlar las plazas disponibles.
- Evitar inscripciones duplicadas.
- Facilitar la búsqueda de actividades.

## Tecnologías utilizadas

- Laravel 13.
- PHP 8.4.
- MySQL 8.4.
- HTML y CSS.
- Blade.
- Docker y Docker Compose.
- Git y GitHub.

## Instalación con Docker

Clonar el repositorio:

```bash
git clone -b desarrollo-laravel https://github.com/Alaa23056/Grupo-Completo.git
cd Grupo-Completo
```

Crear el archivo de configuración:

```bash
cp .env.example .env
```

Iniciar los contenedores:

```bash
docker compose up -d --build
```

Instalar las dependencias:

```bash
docker compose exec -u www-data app composer install
```

Generar la clave de Laravel:

```bash
docker compose exec -u www-data app php artisan key:generate
```

Crear las tablas y cargar los datos de prueba:

```bash
docker compose exec -u www-data app php artisan migrate --seed
```

### Acceso a los servicios

| Servicio | Dirección |
|---|---|
| Aplicación web | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |
| MySQL | localhost:3307 |

## Instalación local con Laragon

1. Iniciar Apache y MySQL.
2. Crear una base de datos llamada `grupo_completo`.
3. Instalar las dependencias con `composer install`.
4. Copiar `.env.example` a `.env`.
5. Configurar la conexión a MySQL:

```env
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grupo_completo
DB_USERNAME=root
DB_PASSWORD=
```

6. Ejecutar:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Acceder a http://localhost:8000.

## Base de datos

La aplicación dispone de tres tablas principales:

- **users:** almacena los datos de los usuarios.
- **actividades:** almacena las actividades publicadas.
- **inscripciones:** relaciona los usuarios con las actividades.

## Estructura del proyecto

- `app/Models/`: modelos y relaciones.
- `app/Http/Controllers/`: controladores.
- `database/migrations/`: estructura de la base de datos.
- `database/seeders/`: datos de prueba.
- `resources/views/`: vistas de la aplicación.
- `public/css/`: estilos.
- `routes/`: rutas.
- `docker/`: configuración de Docker.
- `docs/`: documentación y diagramas.

## Estado del desarrollo

### Funcionalidades implementadas

- Conexión con la base de datos.
- Creación de tablas y relaciones.
- Página principal.
- Listado dinámico de actividades.
- Cálculo de plazas disponibles.
- Datos de prueba.

### Funcionalidades pendientes

- Registro e inicio de sesión.
- Publicación de actividades.
- Inscripción y cancelación de actividades.
- Gestión del perfil de usuario.
- Validación del límite de participantes.

## Documentación

La propuesta y los diagramas del proyecto se encuentran en la carpeta `docs/`.

## Autora

Alaa Abouzerrar El Byazi

2º Desarrollo de Aplicaciones Web

CPIFP Los Enlaces

Curso 2026/2027