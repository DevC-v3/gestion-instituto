# Sistema de Gestión de Instituto

Sistema completo de gestión para un instituto educativo desarrollado en PHP con arquitectura MVC.

## Características

- **CRUD Completo** para todas las tablas principales
- **Gestión de Sedes**: Administración de sedes del instituto
- **Gestión de Programas**: Creación y administración de programas académicos
- **Gestión de Aulas**: Control de aulas disponibles
- **Gestión de Estudiantes**: Registro completo de estudiantes
- **Gestión de Profesores**: Administración del personal docente
- **Gestión de Cursos**: Control de cursos académicos
- **Gestión de Profesor-Curso**: Asignación de profesores a cursos
- **Gestión de Horarios**: Control de horarios de clases
- **Matrículas**: Sistema de matrícula de estudiantes a cursos
- **Notas**: Registro y consulta de calificaciones
- **Facturas**: Generación y gestión de facturas
- **Asistencia**: Control de asistencia de estudiantes
- **Becas**: Gestión de becas y asignación a estudiantes

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)
- Extensiones PHP: PDO, PDO_MySQL

## Instalación

1. Clonar o copiar el proyecto en el directorio del servidor web
2. Crear la base de datos ejecutando el script SQL en `INSTITUTO_MODELO_FISICO.txt`
3. Configurar la conexión a la base de datos en `config/database.php`:
   ```php
   private $host = "localhost";
   private $db_name = "gestion_instituto";
   private $username = "root";
   private $password = "tu_contraseña";
   ```
4. Asegurarse de que el servidor web tenga permisos de lectura/escritura

## Estructura del Proyecto

```
gestion-instituto/
├── config/              # Configuración
│   ├── database.php    # Conexión a BD
│   └── constants.php    # Constantes del sistema
├── controllers/        # Controladores MVC
├── models/             # Modelos de datos
├── views/              # Vistas (templates)
│   ├── layouts/        # Layouts base
│   └── [modulo]/       # Vistas por módulo
├── includes/           # Archivos auxiliares
│   ├── functions.php   # Funciones auxiliares
│   ├── messages.php    # Sistema de mensajes
│   └── validations.php # Validaciones
├── assets/             # Recursos estáticos
│   ├── css/           # Estilos
│   └── js/            # JavaScript
└── index.php          # Punto de entrada
```

## Uso

1. Acceder a `http://localhost/gestion-instituto/`
2. Navegar por los módulos desde el dashboard
3. Cada módulo tiene operaciones CRUD completas (Crear, Leer, Actualizar, Eliminar)

## Módulos Disponibles (CRUD Completo)

- **Sedes**: Gestión de sedes del instituto
- **Programas**: Programas académicos
- **Aulas**: Gestión de aulas
- **Estudiantes**: Registro y perfil de estudiantes
- **Profesores**: Gestión de profesores
- **Cursos**: Catálogo de cursos
- **Profesor-Curso**: Asignación de profesores a cursos
- **Horarios**: Horarios de clases
- **Matrículas**: Matrícula de estudiantes
- **Notas**: Registro de calificaciones
- **Facturas**: Facturación
- **Asistencia**: Control de asistencia
- **Becas**: Gestión de becas

## Base de Datos

El modelo de base de datos incluye las siguientes tablas principales:

- `sede` - Sedes del instituto
- `programa` - Programas académicos
- `aula` - Aulas disponibles
- `profesor` - Profesores
- `curso` - Cursos
- `profesor_curso` - Relación profesor-curso
- `horario` - Horarios de clases
- `estudiante` - Estudiantes
- `matricula` - Matrículas
- `factura` - Facturas
- `notas` - Calificaciones
- `asistencia` - Asistencias
- `detalle_asistencia` - Detalle de asistencias
- `beca` - Becas disponibles
- `beca_estudiante` - Asignación de becas

## Notas de Desarrollo

- Sistema sin autenticación (para desarrollo)
- Las validaciones están implementadas en el lado del servidor
- El sistema utiliza Bootstrap 5 para el diseño responsive
- Arquitectura MVC limpia y organizada

## Licencia

Este proyecto es de uso educativo.
