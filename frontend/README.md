# Qtec Task Manager - Frontend

React frontend for the Task Management System.

## Technology Stack

- **Framework:** React 18 with Vite
- **Styling:** Tailwind CSS 4
- **HTTP Client:** Axios
- **State Management:** React Hooks

## Project Structure

```
frontend/
├── src/
│   ├── api/
│   │   └── tasks.js          # API client
│   ├── components/
│   │   ├── TaskCard.jsx      # Task display card
│   │   ├── TaskModal.jsx     # Create/Edit modal
│   │   ├── FilterTabs.jsx    # Status filter tabs
│   │   └── DeleteConfirmModal.jsx
│   ├── App.jsx               # Main application
│   ├── main.jsx              # Entry point
│   └── index.css             # Global styles
├── index.html
├── package.json
├── vite.config.js
└── tailwind.config.js
```

## Setup Instructions

1. Install dependencies:
   ```bash
   npm install
   ```

2. Start the development server:
   ```bash
   npm run dev
   ```

The application will be available at `http://localhost:5173`

**Note:** Ensure the Laravel backend is running on port 8000.

## Features

- Create new tasks with title, description, and status
- Edit existing tasks
- Delete tasks with confirmation
- Filter tasks by status (All, Pending, In Progress, Completed)
- Responsive grid layout
- Color-coded status badges

## API Configuration

The frontend expects the Laravel API to be available at `http://localhost:8000/api`.

Update `src/App.jsx` or `src/api/tasks.js` to change the API URL.
