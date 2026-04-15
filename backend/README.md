# Qtec Task Manager - Backend API

Laravel RESTful API for the Task Management System.

## Technology Stack

- **Framework:** Laravel 10.x (PHP 8.1+)
- **Database:** SQLite (configurable to MySQL/PostgreSQL)
- **Testing:** PHPUnit
- **API Format:** JSON RESTful API

## Project Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── TaskController.php
│   │   ├── Requests/
│   │   │   ├── StoreTaskRequest.php
│   │   │   └── UpdateTaskRequest.php
│   │   └── Resources/
│   │       └── TaskResource.php
│   └── Models/
│       └── Task.php
├── config/
│   └── database.php
├── database/
│   ├── factories/
│   │   └── TaskFactory.php
│   └── migrations/
│       └── 2024_01_01_000000_create_tasks_table.php
├── routes/
│   └── api.php
├── tests/
│   ├── Feature/
│   │   └── TaskApiTest.php
│   └── Unit/
│       └── TaskModelTest.php
├── composer.json
├── phpunit.xml
└── .env.example
```

## Setup Instructions

### Prerequisites

- PHP 8.1 or higher
- Composer
- SQLite (default) or MySQL/PostgreSQL

### Installation

1. Navigate to the backend directory:
   ```bash
   cd backend
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy environment file:
   ```bash
   cp .env.example .env
   ```

4. Generate application key:
   ```bash
   php artisan key:generate
   ```

5. Create SQLite database (or configure your database in `.env`):
   ```bash
   touch database/database.sqlite
   ```

6. Run migrations:
   ```bash
   php artisan migrate
   ```

7. Start the development server:
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000/api`

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/tasks` | List all tasks |
| POST | `/api/tasks` | Create a new task |
| GET | `/api/tasks/{id}` | Get a single task |
| PUT | `/api/tasks/{id}` | Update a task |
| DELETE | `/api/tasks/{id}` | Delete a task |
| GET | `/api/tasks/stats` | Get task statistics |
| GET | `/api/tasks/filter/{status}` | Filter tasks by status |

## Request/Response Examples

### Create Task
```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title": "Complete project", "description": "Finish the Laravel backend", "status": "pending"}'
```

### Response
```json
{
  "data": {
    "id": 1,
    "title": "Complete project",
    "description": "Finish the Laravel backend",
    "status": "pending",
    "status_label": "Pending",
    "created_at": "2024-01-01T12:00:00+00:00",
    "updated_at": "2024-01-01T12:00:00+00:00"
  }
}
```

### Task Status Values
- `pending` - Not started
- `in_progress` - Currently working
- `completed` - Finished

## Running Tests

```bash
php artisan test
```

Or with PHPUnit directly:
```bash
./vendor/bin/phpunit
```

### Test Coverage

- **Unit Tests:** Task model constants, fillable attributes, casts
- **Feature Tests:** Full CRUD operations, validation, filtering, statistics

## Validation Rules

### Store Task
- `title`: required, string, max 255 characters
- `description`: nullable, string, max 1000 characters
- `status`: optional, enum (pending, in_progress, completed), defaults to "pending"

### Update Task
- `title`: sometimes, required, string, max 255 characters
- `description`: nullable, string, max 1000 characters
- `status`: sometimes, enum (pending, in_progress, completed)

## Design Decisions

1. **Single Resource API:** Focuses on Task CRUD with additional utility endpoints
2. **Status as Enum:** Predefined status values ensure data consistency
3. **API Resources:** Consistent JSON response structure using Laravel API Resources
4. **Form Requests:** Separate validation logic for cleaner controllers
5. **Factory Pattern:** Easy test data generation with TaskFactory
6. **In-Memory Testing:** Uses SQLite in-memory for fast test execution

## Database Schema

```sql
CREATE TABLE tasks (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

## Assumptions

1. **Single User System:** No authentication required for MVP
2. **No Pagination:** All tasks returned at once (suitable for small datasets)
3. **No Soft Deletes:** Tasks are permanently deleted
4. **SQLite Default:** Chosen for easy setup and testing
