# FakeStore CRUD — Arquitectura Hexagonal (POC)

Prueba de concepto de una aplicación CRUD construida con **Laravel 13** y **Arquitectura Hexagonal**, consumiendo la [FakeStoreAPI](https://fakestoreapi.com) como fuente de datos.

## Características

- **Arquitectura Hexagonal** — La capa de aplicación usa PHP puro (sin acoplamiento al framework)
- **Dos módulos**: Productos y Carritos con operaciones CRUD completas
- **Adaptadores REST** — La capa de infraestructura consume FakeStoreAPI vía HTTP
- **Interfaz Blade** — UI simple con tema oscuro, imágenes de productos, totales de carrito, etc.

## Arquitectura

```
app/Src/                          ← Núcleo hexagonal (agnóstico al framework)
├── Product/
│   ├── Application/              ← Casos de uso + Puertos (interfaces)
│   └── Infrastructure/           ← Adaptador REST (FakeStoreAPI)
└── Cart/
    ├── Application/
    └── Infrastructure/

app/UI/                           ← Adaptadores driving (controladores Laravel)
resources/views/                  ← Plantillas Blade
routes/                           ← Definición de rutas
```

## Requisitos

- **Docker** (recomendado) — no se necesitan otras dependencias
- O bien: PHP 8.4+, Composer 2.x

## Instalación con Docker

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd <directorio-del-proyecto>
```

### 2. Construir la imagen

```bash
docker build -t fakestoreapi-crud .
```

### 3. Ejecutar el contenedor

```bash
docker run -d -p 8000:8000 --name crud-app fakestoreapi-crud
```

### 4. Abrir en el navegador

- **Productos**: [http://localhost:8000/products](http://localhost:8000/products)
- **Carritos**: [http://localhost:8000/carts](http://localhost:8000/carts)

### Comandos útiles

```bash
# Ver logs
docker logs -f crud-app

# Detener el contenedor
docker stop crud-app

# Reiniciar
docker start crud-app

# Eliminar y reconstruir
docker rm -f crud-app
docker build -t fakestoreapi-crud .
docker run -d -p 8000:8000 --name crud-app fakestoreapi-crud
```

## Instalación local (sin Docker)

### 1. Instalar dependencias

```bash
composer install
```

### 2. Configurar entorno

```bash
cp .env.example .env
php artisan key:generate
```

Asegúrate de que `.env` contenga:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
FAKE_STORE_API_BASE_URL=https://fakestoreapi.com
```

### 3. Ejecutar el servidor de desarrollo

```bash
php artisan serve
```

## Rutas disponibles

| Método    | URI                    | Descripción              |
|-----------|------------------------|--------------------------|
| GET       | `/products`            | Listar productos         |
| GET       | `/products/create`     | Formulario de creación   |
| POST      | `/products`            | Guardar nuevo producto   |
| GET       | `/products/{id}`       | Detalle del producto     |
| GET       | `/products/{id}/edit`  | Formulario de edición    |
| PUT       | `/products/{id}`       | Actualizar producto      |
| DELETE    | `/products/{id}`       | Eliminar producto        |
| GET       | `/carts`               | Listar carritos          |
| GET       | `/carts/create`        | Formulario de creación   |
| POST      | `/carts`               | Guardar nuevo carrito    |
| GET       | `/carts/{id}`          | Detalle del carrito      |
| GET       | `/carts/{id}/edit`     | Formulario de edición    |
| PUT       | `/carts/{id}`          | Actualizar carrito       |
| DELETE    | `/carts/{id}`          | Eliminar carrito         |

## Licencia

Software de código abierto bajo la [licencia MIT](https://opensource.org/licenses/MIT).
