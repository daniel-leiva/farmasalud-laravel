# FarmaSalud Laravel

Aplicación web desarrollada con Laravel para la gestión de productos farmacéuticos, presentaciones y catálogo de la farmacia FarmaSalud, con autenticación de usuarios y consulta de bitácora de productos modificados.

## Vista previa

| Inicio de sesión y registro | Portada y secciones informativas |
| :---: | :---: |
| ![Inicio de sesión y registro](docs/screenshots/Diapositiva15.JPG) | ![Portada y secciones informativas](docs/screenshots/Diapositiva16.JPG) |
| **Gestión CRUD de productos** | **Catálogo de productos** |
| ![Gestión CRUD de productos](docs/screenshots/Diapositiva17.JPG) | ![Catálogo de productos](docs/screenshots/Diapositiva18.JPG) |

## Características principales

- Autenticación de usuarios mediante Laravel UI (inicio de sesión, registro y restablecimiento de contraseña) protegiendo con middleware `auth` las rutas de catálogo y administración.
- Portada y catálogo (`/home`) con vista modal de detalle por producto, secciones informativas de servicios, quiénes somos y formulario de contacto.
- Gestión CRUD de **Presentaciones** (nombre).
- Gestión CRUD de **Productos** (nombre, descripción, marca, precio, URL/ruta de imagen y presentación asociada mediante selector).
- Módulo de **Productos Modificados** (`bitacora_modificados`) para consultar y eliminar registros mediante peticiones HTTP hacia un servicio REST local (`http://localhost:4000/api`).
- Paginación de listados, validación en servidor y protección CSRF en formularios.

## Tecnologías utilizadas

- **Backend:** PHP (`^8.0.2`), Laravel (`^9.19`), Laravel UI (`^4.1`), Laravel Sanctum (`^3.0`), Guzzle / `Illuminate\Support\Facades\Http`
- **Frontend:** Blade, Bootstrap 5 (`^5.2.1`), Sass, Vite (`^3.0.0`), Axios, plantilla Bootstrap estática (`public/css/styles1.css`, `styles2.css`)
- **Base de datos:** MySQL (migraciones Eloquent para `presentaciones`, `productos` y `productos_modificados`)
- **Generación de código:** Ibex CRUD Generator (`ibex/crud-generator`)

## Contexto y estado del proyecto

Proyecto académico orientado a la gestión de catálogo e inventario farmacéutico con Laravel y consumo de API externa para bitácora.

Limitaciones comprobadas en el repositorio actual:
- El módulo `BitacoraModificadosController` depende de una API REST local en `http://localhost:4000/api` que no forma parte de este repositorio.
- El formulario de contacto en la plantilla (`resources/views/layouts/template.blade.php`) conserva el atributo de marcador de posición `data-sb-form-api-token="API_TOKEN"` sin integración de envío real.
- Los métodos `down()` de las migraciones personalizadas están vacíos y no se incluyen seeders con datos iniciales ni pruebas automatizadas personalizadas.

## Autor y colaboradores

- **Daniel Alejandro Arita Leiva** — Desarrollo del proyecto (único contribuyente registrado en el historial Git).
