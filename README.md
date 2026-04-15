# Qtec Task Manager

A simple task management system built with Laravel API and React frontend.

## Project Overview

This is a full-stack task management application for the Qtec Solution Limited technical assessment. The system allows users to create, read, update, and delete tasks with status tracking (pending, in progress, completed).

## Architecture

```
task-management/
├── backend/          # Laravel 10 REST API
│   ├── app/          # Application code (Models, Controllers, Requests)
│   ├── database/    # Migrations and factories
│   ├── routes/       # API routes
│   └── tests/        # PHPUnit tests
├── frontend/         # React 18 + Vite
│   └── src/          # React components and hooks
├── SPEC.md           # Technical specification
└── README.md         # This file
```

## Technology Stack

### Backend
- **Framework:** Laravel 10.x (PHP 8.1+)
- **Database:** SQLite
- **Testing:** PHPUnit
- **API:** RESTful JSON

### Frontend
- **Framework:** React 18 with Vite
- **Styling:** Tailwind CSS
- **HTTP Client:** Axios

## Setup Instructions

### Backend Setup

1. Navigate to backend directory:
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

5. Create SQLite database:
   ```bash
   touch database/database.sqlite
   ```

6. Run migrations:
   ```bash
   php artisan migrate
   ```

7. Start the server:
   ```bash
   php artisan serve
   ```

### Frontend Setup

1. Navigate to frontend directory:
   ```bash
   cd frontend
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Start the development server:
   ```bash
   npm run dev
   ```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/tasks` | List all tasks |
| POST | `/api/tasks` | Create a new task |
| GET | `/api/tasks/{id}` | Get a single task |
| PUT | `/api/tasks/{id}` | Update a task |
| DELETE | `/api/tasks/{id}` | Delete a task |
| GET | `/api/tasks/stats` | Get task statistics |
| GET | `/api/tasks/filter/{status}` | Filter by status |

### Task Status Values
- `pending` - Not started
- `in_progress` - Currently working
- `completed` - Finished

## Testing

### Backend Tests

```bash
cd backend
php artisan test
```

## Features

- Create tasks with title, description, and status
- View all tasks in a responsive grid layout
- Edit existing tasks
- Delete tasks with confirmation
- Filter tasks by status
- Visual status indicators with color-coded badges
- Task statistics dashboard

## Design Decisions

1. **Single User System:** No authentication required for MVP
2. **Simple Task Model:** Focus on core CRUD with status tracking
3. **SQLite Database:** Easy setup, portable, suitable for small-scale applications
4. **RESTful API:** Clean, predictable API design
5. **Form Request Validation:** Centralized validation logic
6. **API Resources:** Consistent JSON response structure

## Project Structure

### Backend (Laravel)
- `app/Models/Task.php` - Task model with status constants and scopes
- `app/Http/Controllers/TaskController.php` - RESTful controller
- `app/Http/Requests/` - Form request validation classes
- `app/Http/Resources/TaskResource.php` - JSON API resource
- `database/migrations/` - Database schema
- `tests/Feature/TaskApiTest.php` - API integration tests

### Frontend (React)
- `src/components/TaskCard.jsx` - Task display card
- `src/components/TaskModal.jsx` - Task creation/edit modal
- `src/components/FilterTabs.jsx` - Status filter tabs
- `src/components/DeleteConfirmModal.jsx` - Delete confirmation dialog
- `src/App.jsx` - Main application component
- `src/api/tasks.js` - API client

## Timeline

Expected effort: ~3-4 hours
