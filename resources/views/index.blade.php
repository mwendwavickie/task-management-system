<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 30px;
        }
        
        .form-section {
            background: #f7f9fc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 15px;
            align-items: end;
        }
        
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        .filters {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .filters select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #f7f9fc;
            font-weight: bold;
            color: #333;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-pending { background: #ffc107; color: #333; }
        .status-in_progress { background: #17a2b8; color: white; }
        .status-done { background: #28a745; color: white; }
        
        .priority-high { color: #dc3545; font-weight: bold; }
        .priority-medium { color: #fd7e14; font-weight: bold; }
        .priority-low { color: #28a745; font-weight: bold; }
        
        button.small {
            padding: 5px 10px;
            font-size: 12px;
            margin: 0 5px;
        }
        
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .report-section {
            margin-top: 30px;
            padding: 20px;
            background: #f7f9fc;
            border-radius: 10px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Task Management System</h1>
            <p>Manage your tasks efficiently</p>
        </div>
        
        <div class="content">
            <div id="alert" class="alert"></div>
            
            <!-- Create Task Form -->
            <div class="form-section">
                <h2>Create New Task</h2>
                <form id="taskForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Title *</label>
                            <input type="text" id="title" required>
                        </div>
                        <div class="form-group">
                            <label for="due_date">Due Date *</label>
                            <input type="date" id="due_date" required>
                        </div>
                        <div class="form-group">
                            <label for="priority">Priority *</label>
                            <select id="priority" required>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit">Create Task</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Filters -->
            <div class="filters">
                <label>Filter by Status:</label>
                <select id="statusFilter">
                    <option value="">All Tasks</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="done">Done</option>
                </select>
                <button onclick="loadTasks()">Refresh</button>
            </div>
            
            <!-- Tasks Table -->
            <h2>Tasks List</h2>
            <div id="tasksList">
                <table id="tasksTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Due Date</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tasksBody">
                        <tr>
                            <td colspan="5" style="text-align: center;">Loading tasks...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Daily Report Section (Bonus) -->
            <div class="report-section">
                <h2>Daily Report</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="reportDate">Select Date:</label>
                        <input type="date" id="reportDate">
                    </div>
                    <div class="form-group">
                        <button onclick="loadReport()">Generate Report</button>
                    </div>
                </div>
                <div id="reportResult"></div>
            </div>
        </div>
    </div>
    
    <script>
        // API Base URL
        const API_BASE = '/api/tasks';
        
        // Get CSRF token from meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Show alert message
        function showAlert(message, type = 'success') {
            const alert = document.getElementById('alert');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;
            alert.style.display = 'block';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 3000);
        }
        
        // Load tasks with optional status filter
        async function loadTasks() {
            const statusFilter = document.getElementById('statusFilter').value;
            let url = API_BASE;
            if (statusFilter) {
                url += `?status=${statusFilter}`;
            }
            
            try {
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    renderTasks(data.data);
                }
            } catch (error) {
                console.error('Error loading tasks:', error);
                showAlert('Failed to load tasks', 'error');
            }
        }
        
        // Render tasks in table
        function renderTasks(tasks) {
            const tbody = document.getElementById('tasksBody');
            
            if (!tasks || tasks.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">No tasks found</td></tr>';
                return;
            }
            
            tbody.innerHTML = tasks.map(task => `
                <tr>
                    <td>${escapeHtml(task.title)}</td>
                    <td>${task.due_date}</td>
                    <td class="priority-${task.priority}">${task.priority.toUpperCase()}</td>
                    <td>
                        <span class="status-badge status-${task.status}">
                            ${task.status.replace('_', ' ').toUpperCase()}
                        </span>
                    </td>
                    <td>
                        ${task.status !== 'done' ? `
                            <button class="small" onclick="updateStatus(${task.id}, '${getNextStatus(task.status)}')">
                                Next Status
                            </button>
                        ` : ''}
                        ${task.status === 'done' ? `
                            <button class="small" onclick="deleteTask(${task.id})">
                                Delete
                            </button>
                        ` : ''}
                    </td>
                </tr>
            `).join('');
        }
        
        // Helper: Get next status based on current status
        function getNextStatus(currentStatus) {
            const statusFlow = {
                'pending': 'in_progress',
                'in_progress': 'done',
                'done': 'done'
            };
            return statusFlow[currentStatus];
        }
        
        // Create new task
        document.getElementById('taskForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const taskData = {
                title: document.getElementById('title').value,
                due_date: document.getElementById('due_date').value,
                priority: document.getElementById('priority').value
            };
            
            try {
                const response = await fetch(API_BASE, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(taskData)
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    showAlert('Task created successfully!');
                    document.getElementById('taskForm').reset();
                    loadTasks();
                } else {
                    const errorMsg = data.message || data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to create task';
                    showAlert(errorMsg, 'error');
                }
            } catch (error) {
                console.error('Error creating task:', error);
                showAlert('Failed to create task', 'error');
            }
        });
        
        // Update task status
        async function updateStatus(taskId, newStatus) {
            try {
                const response = await fetch(`${API_BASE}/${taskId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ status: newStatus })
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    showAlert('Task status updated successfully!');
                    loadTasks();
                } else {
                    showAlert(data.message || 'Failed to update status', 'error');
                }
            } catch (error) {
                console.error('Error updating status:', error);
                showAlert('Failed to update status', 'error');
            }
        }
        
        // Delete task
        async function deleteTask(taskId) {
            if (!confirm('Are you sure you want to delete this task? Only done tasks can be deleted.')) {
                return;
            }
            
            try {
                const response = await fetch(`${API_BASE}/${taskId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    showAlert('Task deleted successfully!');
                    loadTasks();
                } else if (response.status === 403) {
                    showAlert('Only completed (done) tasks can be deleted', 'error');
                } else {
                    showAlert(data.message || 'Failed to delete task', 'error');
                }
            } catch (error) {
                console.error('Error deleting task:', error);
                showAlert('Failed to delete task', 'error');
            }
        }
        
        // Load daily report (Bonus)
        async function loadReport() {
            const reportDate = document.getElementById('reportDate').value;
            
            if (!reportDate) {
                showAlert('Please select a date', 'error');
                return;
            }
            
            try {
                const response = await fetch(`${API_BASE}/report?date=${reportDate}`);
                const data = await response.json();
                
                if (data.success) {
                    displayReport(data);
                } else {
                    showAlert('Failed to load report', 'error');
                }
            } catch (error) {
                console.error('Error loading report:', error);
                showAlert('Failed to load report', 'error');
            }
        }
        
        // Display report
        function displayReport(data) {
            const reportDiv = document.getElementById('reportResult');
            
            if (data.total_tasks === 0) {
                reportDiv.innerHTML = '<p>No tasks found for this date.</p>';
                return;
            }
            
            let html = `<h3>Report for ${data.date}</h3>`;
            html += '<table><thead><tr><th>Priority</th><th>Pending</th><th>In Progress</th><th>Done</th></tr></thead><tbody>';
            
            const priorities = ['high', 'medium', 'low'];
            priorities.forEach(priority => {
                const stats = data.summary[priority];
                html += `
                    <tr>
                        <td class="priority-${priority}">${priority.toUpperCase()}</td>
                        <td>${stats.pending}</td>
                        <td>${stats.in_progress}</td>
                        <td>${stats.done}</td>
                    </tr>
                `;
            });
            
            html += `</tbody></table><p><strong>Total Tasks:</strong> ${data.total_tasks}</p>`;
            reportDiv.innerHTML = html;
        }
        
        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Set default due date to today
        document.getElementById('due_date').valueAsDate = new Date();
        
        // Set default report date to today
        document.getElementById('reportDate').valueAsDate = new Date();
        
        // Initial load
        loadTasks();
        
        // Refresh tasks when filter changes
        document.getElementById('statusFilter').addEventListener('change', loadTasks);
    </script>
</body>
</html>