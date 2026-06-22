# Smart Calculator Platform
> Una aplicación web interactiva y reactiva para el cálculo matemático con persistencia de datos y análisis de historial en tiempo real.

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![SQLite](https://img.shields.io/badge/SQLite-3.x-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://www.sqlite.org)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)

---

## 📋 Descripción General

**Smart Calculator Platform** es un ecosistema web desarrollado bajo la arquitectura MVC de Laravel. El sistema transforma la experiencia convencional de las calculadoras de servidor en una interfaz híbrida reactiva. Incorpora un *pad* numérico virtual interactivo basado en hardware real, persistencia atómica en base de datos e ingeniería de filtrado sin latencia (*Zero-Lag Front-End Filtering*) para auditar registros históricos.

Diseñada con una estética oscura minimalista de alto contraste que reduce la fatiga visual y optimiza la navegación del desarrollador.

---

## ✨ Características Principales

### 🎮 Núcleo de la Calculadora (UX Interactiva)
* **Virtual Keypad Linkage:** Entrada de datos doble que permite operar de forma nativa desde el teclado físico o mediante la cuadrícula interactiva en pantalla.
* **Contextual Operator Shifting:** Cambio automático de foco e inputs dinámicos al seleccionar el operador aritmético primario, acelerando los flujos de cálculo.
* **CSS-Native Tooltips:** Identificación intuitiva de símbolos aritméticos mediante micro-interacciones construidas puramente sobre directivas de grupo en Tailwind CSS.

### 📊 Sistema de Historial Avanzado Auditores
* **Zero-Lag Engine:** Procesamiento y ordenación de datos del lado del cliente, evitando peticiones cíclicas a la base de datos (I/O).
* **Multi-Criterion Filtering:** Aislamiento de datos instantáneo basado en:
    * Identificador único (`ID`).
    * Signo de operación aritmética (`+`, `-`, `*`, `/`, `%`).
* **Bi-Directional Sort:** Reestructuración de la grilla de datos bajo orden de creación secuencial (1 al resto) o por volumen matemático de los resultados (mayor/menor).

---

## 🛠️ Stack Tecnológico

* **Core Backend:** PHP 8.2+ & Laravel 11 Framework.
* **Data Layer:** SQLite Embedded Database con motor Eloquent ORM.
* **UI/UX Layer:** Blade Template Engine, Tailwind CSS Framework (Next-Gen CDN) y Lucide Icons.
* **Scripting:** Vanilla JavaScript (ES6+) con manipulación asíncrona del DOM.

---

## 📂 Arquitectura del Proyecto

A continuación se detallan los componentes críticos modificados para esta implementación:

```text
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── CalculadoraController.php  # Lógica de cálculo, validación y persistencia
│   └── Models/
│       └── Operacion.php                  # Modelo Eloquent acoplado a la tabla de datos
├── database/
│   ├── migrations/
│   │   └── xxxx_create_operacions_table.php # Definición de la estructura de la tabla
│   └── database.sqlite                    # Base de datos relacional ligera
└── resources/
    └── views/
        ├── calculadora.blade.php          # Vista principal con el pad numérico interactivo
        └── historial.blade.php            # Panel de control e historial con filtros dinámicos

```

---

## 🚀 Guía de Instalación Local

Siga los pasos descritos a continuación para clonar, desplegar y ejecutar el entorno de desarrollo:

### Prerrequisitos

* PHP $\ge$ 8.2 instalado globalmente.
* Composer (Gestor de dependencias de PHP).

### Paso 1: Clonar el Repositorio

```bash
git clone [https://github.com/tu-usuario/calculadora-laravel.git](https://github.com/tu-usuario/calculadora-laravel.git)
cd calculadora-laravel

```

### Paso 2: Gestión de Dependencias

Descargue los paquetes requeridos por el núcleo de Laravel:

```bash
composer install

```

### Paso 3: Variables de Entorno

Instancie su archivo de configuración global:

```bash
cp .env.example .env

```

Asegúrese de que las credenciales de conexión apunten a SQLite en su archivo `.env`:

```env
DB_CONNECTION=sqlite
# DB_DATABASE puede quedar vacío para que tome el path por defecto

```

### Paso 4: Inicialización de Base de Datos

Cree el archivo físico de SQLite e impacte la estructura relacional mediante el sistema de migraciones de Artisan:

```bash
# En Windows (CMD/PowerShell)
copy NUL database\database.sqlite

# En Linux/macOS
touch database/database.sqlite

# Ejecutar ciclo de migración limpio
php artisan migrate:fresh

```

### Paso 5: Inicializar Servidor Local

Llevante el demonio HTTP local:

```bash
php artisan serve

```

El sistema estará disponible de forma inmediata en la dirección de bucle local: `http://127.0.0.1:8000`.

---

## 🔒 Validaciones y Seguridad

* **Protección CSRF:** Cada transacción POST en el formulario está blindada contra ataques de falsificación de solicitud en sitios cruzados vía directivas `@csrf`.
* **Data Type Validation:** El backend valida estrictamente las entradas numéricas (`numeric|required`) antes de ejecutar operaciones a nivel de memoria, evitando excepciones críticas de división por cero a través de capas de redirección seguras (`with('error')`).


