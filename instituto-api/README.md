# API REST – GESTIÓN DE ESTUDIANTES Y MATRÍCULAS

## 1. Descripción del proyecto

El presente proyecto consiste en el desarrollo de una API REST utilizando Laravel, orientada a la gestión de estudiantes y sus respectivas matrículas.

La API permite realizar operaciones de creación, consulta, actualización y eliminación de registros mediante solicitudes HTTP. Además, utiliza MySQL para almacenar la información y Swagger UI para visualizar y probar los endpoints.

## 2. Tecnologías utilizadas

- **PHP:** 8.3 o superior.
- **Laravel:** 13.
- **MySQL:** Sistema de gestión de base de datos.
- **MySQL Workbench:** Administración de la base de datos.
- **Postman:** Pruebas de los endpoints.
- **Swagger UI:** Documentación interactiva de la API.
- **Visual Studio Code:** Entorno de desarrollo.

## 3. Estructura del proyecto

La organización principal del proyecto es la siguiente:

```text
instituto-api/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── EstudianteController.php
│   │       └── MatriculaController.php
│   │
│   └── Models/
│       ├── Estudiante.php
│       └── Matricula.php
│
├── database/
│   └── migrations/
│
├── public/
│   └── swagger/
│       ├── index.html
│       └── openapi.yaml
│
├── routes/
│   └── api.php
│
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## 4. Base de datos

El proyecto utiliza una base de datos MySQL denominada `instituto`.

### Tabla estudiantes

Contiene la información de los estudiantes:

- id: identificador del estudiante.
- nombre: nombres del estudiante.
- apellido: apellidos del estudiante.
- correo: correo electrónico único.
- created_at: fecha de creación.
- updated_at: fecha de actualización.

### Tabla matriculas

Contiene la información de las matrículas:

- id: identificador de la matrícula.
- estudiante_id: identificador del estudiante relacionado.
- curso: nombre del curso.
- fecha_matricula: fecha de inscripción.
- created_at: fecha de creación.
- updated_at: fecha de actualización.

### Relación entre las tablas

La relación establecida es de uno a muchos: un estudiante puede tener varias matrículas y cada matrícula pertenece a un estudiante.

La clave foránea `estudiante_id` permite mantener la relación entre ambas tablas.

## 5. Instalación y configuración

### Requisitos previos

- PHP 8.3 o superior.
- Composer.
- MySQL.
- Laravel 13.

### Clonar el repositorio

```bash
git clone URL_DE_TU_REPOSITORIO
```

### Ingresar a la carpeta

```bash
cd instituto-api
```

### Instalar dependencias

```bash
composer install
```

### Configurar el archivo de entorno

Crear el archivo `.env` a partir del ejemplo:

```bash
copy .env.example .env
```

Configurar la conexión con MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=instituto
DB_USERNAME=root
DB_PASSWORD=
```

La contraseña debe configurarse según las credenciales del servidor MySQL.

### Generar la clave de Laravel

```bash
php artisan key:generate
```

### Ejecutar las migraciones

```bash
php artisan migrate
```

### Iniciar el servidor

```bash
php artisan serve
```

## 6. Endpoints de la API

La API cuenta con diez endpoints distribuidos en dos recursos.

### 6.1. Estudiantes

| Método HTTP | Endpoint | Descripción |
|---|---|---|
| GET | /api/estudiantes | Listar estudiantes |
| POST | /api/estudiantes | Registrar estudiante |
| GET | /api/estudiantes/{id} | Consultar estudiante |
| PUT | /api/estudiantes/{id} | Actualizar estudiante |
| DELETE | /api/estudiantes/{id} | Eliminar estudiante |

### 6.2. Matrículas

| Método HTTP | Endpoint | Descripción |
|---|---|---|
| GET | /api/matriculas | Listar matrículas |
| POST | /api/matriculas | Registrar matrícula |
| GET | /api/matriculas/{id} | Consultar matrícula |
| PUT | /api/matriculas/{id} | Actualizar matrícula |
| DELETE | /api/matriculas/{id} | Eliminar matrícula |

## 7. Ejemplos de solicitudes JSON

### Registrar un estudiante

```json
{
    "nombre": "Emiliano",
    "apellido": "Arteaga Solorzano",
    "correo": "emiliano@gmail.com"
}
```

### Registrar una matrícula

```json
{
    "estudiante_id": 1,
    "curso": "Programacion Web",
    "fecha_matricula": "2026-12-09"
}
```

## 8. Validaciones y manejo de errores

La API incorpora validaciones para garantizar que la información ingresada sea correcta.

Entre las validaciones implementadas se encuentran:

- Campos obligatorios para estudiantes y matrículas.
- Verificación del formato del correo electrónico.
- Comprobación de correos electrónicos únicos.
- Verificación de la existencia del estudiante antes de registrar una matrícula.
- Validación del formato de la fecha de matrícula.
- Comprobación de registros existentes antes de actualizarlos o eliminarlos.

### Códigos de respuesta HTTP

| Código | Descripción |
|---|---|
| 200 | Operación realizada correctamente. |
| 201 | Registro creado correctamente. |
| 404 | Registro no encontrado. |
| 422 | Error de validación. |

## 9. Documentación Swagger

El proyecto utiliza Swagger UI para visualizar y probar la documentación de los endpoints de la API.

Para acceder a la documentación, iniciar el servidor Laravel y abrir:

http://127.0.0.1:8000/swagger/index.html

Desde esta interfaz se pueden consultar los diez endpoints, visualizar sus métodos HTTP, revisar los parámetros y ejecutar solicitudes de prueba.

## 10. Pruebas de funcionamiento

Las pruebas de funcionamiento se realizan utilizando Postman y Swagger UI.

Se comprueba el funcionamiento de las operaciones CRUD para estudiantes y matrículas, así como las respuestas de validación y los errores HTTP.

## 11. Conclusión

El desarrollo de esta API REST permitió implementar un sistema de gestión de estudiantes y matrículas mediante Laravel y MySQL.

Se estableció una relación entre las dos tablas, se implementaron las operaciones CRUD, se incorporaron validaciones y se documentaron los endpoints mediante Swagger UI.

El proyecto permite administrar la información de manera organizada y demuestra el funcionamiento de una API REST con operaciones HTTP y una base de datos relacional.