
# Biblioteca – Backend (Laravel 11)
**Autor:** Camilo López

API para gestionar una **biblioteca** con **Autores**, **Libros**, **Miembros** y **Préstamos**. Incluye CRUDs, lógica de préstamos/devoluciones y endpoints de estadísticas.

## Requisitos
- PHP **8.2+**
- Composer **2+**
- MySQL/MariaDB o PostgreSQL

## Arranque rápido
```bash
git clone <repo-url>
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Edita `.env` con tus credenciales de base de datos:
```env
APP_NAME=Biblioteca
APP_ENV=local
APP_KEY=base64:GENERADA_POR_KEY_GENERATE
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Base de datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=root
DB_PASSWORD=

# CORS para el front
FRONTEND_URL=http://localhost:3000
```

> Si usas **PostgreSQL**, ajusta `DB_CONNECTION=pgsql` y el puerto (5432).

## Migraciones y datos de ejemplo
```bash
# Crea tablas
php artisan migrate

# (Opcional) Carga datos de demo (autores, libros y miembros)
php artisan db:seed --class=DemoSeeder
```

### Comandos útiles de base de datos
```bash
# Refrescar (rollback + migrate + seed)
php artisan migrate:refresh --seed

# Limpiar todo y volver a migrar (destruye todas las tablas)
php artisan migrate:fresh --seed
```

## Servidor de desarrollo
```bash
php artisan serve
# http://127.0.0.1:8000
```

## (Alternativa) Ejecutar con Docker (Sail)
```bash
# Instalar dependencias
composer install

## Rutas principales (API)
> Prefijo por defecto: `/api`

- **Authors**
  - `GET /api/authors` – listar
  - `POST /api/authors` – crear `{ name }`
  - `GET /api/authors/{id}` – detalle
  - `PUT /api/authors/{id}` – actualizar `{ name }`
  - `DELETE /api/authors/{id}` – eliminar (bloquea si tiene libros asociados)

- **Books**
  - `GET /api/books`
  - `POST /api/books`
  - `GET /api/books/{id}`
  - `PUT /api/books/{id}`
  - `DELETE /api/books/{id}`

- **Members**
  - `GET /api/members?per_page=10&q=texto`
  - `POST /api/members`
  - `GET /api/members/{id}`
  - `PUT /api/members/{id}`
  - `DELETE /api/members/{id}`

- **Loans**
  - `GET /api/loans`
  - `POST /api/loans`
  - `POST /api/loans/return`

- **Stats**
  - `GET /api/stats/overview`
  - `GET /api/stats/top-books`
  - `GET /api/stats/overdues`

## Tests
```bash
php artisan test
```


## Licencia
Uso interno para prueba técnica – Camilo López.
