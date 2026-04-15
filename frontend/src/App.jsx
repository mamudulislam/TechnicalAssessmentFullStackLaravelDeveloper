import { useState, useEffect } from 'react';
import axios from 'axios';
import TaskCard from './components/TaskCard';
import TaskModal from './components/TaskModal';
import FilterTabs from './components/FilterTabs';
import DeleteConfirmModal from './components/DeleteConfirmModal';

const API_URL = 'http://localhost:8000/api/tasks';

function App() {
  const [tasks, setTasks] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [filter, setFilter] = useState('all');
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [editingTask, setEditingTask] = useState(null);
  const [deleteTask, setDeleteTask] = useState(null);

  const fetchTasks = async () => {
    try {
      setLoading(true);
      let url = API_URL;
      if (filter !== 'all') {
        url = `${API_URL}/filter/${filter}`;
      }
      const res = await axios.get(url);
      setTasks(res.data.data || res.data);
      setError(null);
    } catch (err) {
      setError('Failed to fetch tasks. Make sure the backend server is running on port 8000.');
      console.error(err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchTasks();
  }, [filter]);

  const handleCreateTask = async (taskData) => {
    try {
      await axios.post(API_URL, taskData);
      fetchTasks();
      setIsModalOpen(false);
    } catch (err) {
      setError('Failed to create task');
    }
  };

  const handleUpdateTask = async (taskData) => {
    try {
      await axios.put(`${API_URL}/${editingTask.id}`, taskData);
      fetchTasks();
      setEditingTask(null);
    } catch (err) {
      setError('Failed to update task');
    }
  };

  const handleDeleteTask = async () => {
    try {
      await axios.delete(`${API_URL}/${deleteTask.id}`);
      fetchTasks();
      setDeleteTask(null);
    } catch (err) {
      setError('Failed to delete task');
    }
  };

  return (
    <div className="min-h-screen bg-slate-50">
      <header className="bg-white shadow-sm sticky top-0 z-10">
        <div className="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
          <h1 className="text-2xl font-bold text-slate-800">Task Manager</h1>
          <button
            onClick={() => setIsModalOpen(true)}
            className="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors font-medium"
          >
            + Add Task
          </button>
        </div>
      </header>

      <main className="max-w-6xl mx-auto px-4 py-6">
        <FilterTabs filter={filter} onFilterChange={setFilter} />

        {loading ? (
          <div className="text-center py-12 text-slate-500">
            <div className="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mb-4"></div>
            <p>Loading tasks...</p>
          </div>
        ) : error ? (
          <div className="text-center py-12">
            <div className="text-red-500 mb-2">{error}</div>
            <button
              onClick={fetchTasks}
              className="text-blue-600 hover:text-blue-700 underline"
            >
              Try again
            </button>
          </div>
        ) : tasks.length === 0 ? (
          <div className="text-center py-12">
            <div className="text-6xl mb-4">📋</div>
            <p className="text-slate-500 text-lg mb-2">No tasks found</p>
            <p className="text-slate-400">Create your first task to get started!</p>
          </div>
        ) : (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {tasks.map((task) => (
              <TaskCard
                key={task.id}
                task={task}
                onEdit={() => setEditingTask(task)}
                onDelete={() => setDeleteTask(task)}
              />
            ))}
          </div>
        )}
      </main>

      {isModalOpen && (
        <TaskModal
          onClose={() => setIsModalOpen(false)}
          onSubmit={handleCreateTask}
          title="Create New Task"
        />
      )}

      {editingTask && (
        <TaskModal
          task={editingTask}
          onClose={() => setEditingTask(null)}
          onSubmit={handleUpdateTask}
          title="Edit Task"
        />
      )}

      {deleteTask && (
        <DeleteConfirmModal
          taskTitle={deleteTask.title}
          onConfirm={handleDeleteTask}
          onCancel={() => setDeleteTask(null)}
        />
      )}
    </div>
  );
}

export default App;