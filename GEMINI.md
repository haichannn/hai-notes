# Project: Hai Notes

A robust notes management API built with Laravel 11, featuring user authentication, CRUD operations, and a clean architectural pattern.

## Project Overview

- **Purpose:** A backend API for managing personal notes with multi-user support.
- **Main Technologies:**
  - **Backend:** PHP 8.2+, Laravel 11.31+
  - **Authentication:** Laravel Sanctum
  - **Database:** SQLite (default)
  - **Frontend Assets:** Vite, Tailwind CSS (for potential future UI)
  - **Testing:** PHPUnit

## Architecture & Patterns

The project follows a decoupled **Controller -> Service -> Repository** architecture to ensure maintainability and testability.

### 1. Controllers (`app/Http/Controllers/Api`)
- Handle incoming HTTP requests and map them to service methods.
- Return structured JSON responses.
- Utilize Form Requests for validation.

### 2. Services (`app/Services`)
- Contain business logic.
- Bridge Controllers and Repositories.
- Transform data using API Resources (`app/Http/Resources`).
- Bound to interfaces (e.g., `NotesServiceInterface`) for dependency injection.

### 3. Repositories (`app/Repository`)
- Handle all database interactions using Eloquent models.
- Abstract the data source from the business logic.
- Bound to interfaces (e.g., `NotesRepositoryInterface`).

### 4. Models (`app/Models`)
- Standard Laravel Eloquent models.
- `User`: Standard user model.
- `Notes`: Represents a note entity.

### 5. Middleware & Observability (`app/Http/Middleware`)
- `AssignRequestId`: Attaches a unique UUID to each request context for log tracing.
- `LogContext`: Enriches logs with request metadata (method, path, IP, user-agent).

### 6. Service Providers (`app/Providers`)
- `NotesProvider`: Registers bindings for `NotesServiceInterface` and `NotesRepositoryInterface`.

## Key Commands

### Setup
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

### Development
```bash
# Start server, queue, logs, and vite concurrently
composer dev

# Standard Laravel server
php artisan serve
```

### Testing
```bash
# Run all tests
php artisan test

# Run a specific test file
php artisan test tests/Feature/NoteTest.php
```

## Development Conventions

- **API Routes:** Defined in `routes/api.php` with `/api` prefix.
- **Validation:** Always use Form Requests (`app/Http/Requests`) for validating input.
- **Responses:** Use API Resources (`app/Http/Resources`) to format JSON responses consistently.
- **Dependency Injection:** Inject Service/Repository interfaces into constructors rather than concrete classes.
- **Error Handling:** Use `HttpResponseException` within repositories or services for direct API error responses when necessary.
- **Database Migrations:** Keep migrations organized and use standard Laravel naming conventions.
- **Coding Style:** Laravel Pint is used for code style enforcement.

## Key Files & Directories

- `app/Http/Controllers/Api`: API Controllers.
- `app/Services`: Business logic layer.
- `app/Repository`: Data access layer.
- `app/Http/Requests`: Input validation logic.
- `app/Http/Resources`: Response formatting.
- `database/migrations`: Database schema definitions.
- `tests/Feature`: API endpoint tests.
- `routes/api.php`: API endpoint definitions.
