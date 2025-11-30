<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .task-item { padding: 10px; margin: 5px; background: #f9f9f9; cursor: move; }
        #task-list { min-height: 100px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Task Manager</h1>
        <div class="form-group">
            <label for="project">Select Project</label>
            <select id="project" class="form-control">
                <option value="">All Projects</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
        <form id="task-form">
            <div class="form-group">
                <input type="text" id="task-name" class="form-control" placeholder="Task Name" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Task</button>
        </form>
        <form id="project-form" style="margin-top: 20px;">
            <div class="form-group">
                <input type="text" id="project-name" class="form-control" placeholder="New Project Name" required>
            </div>
            <button type="submit" class="btn btn-success">Add Project</button>
        </form>
        <h3>Tasks</h3>
        <ul id="task-list" class="list-group"></ul>
    </div>
    <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        $(function() {

            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });
            
            function loadProjects() {
                $.get('/api/projects', function(projects) {
                    $('#project').empty().append('<option value="">All Projects</option>');
                    projects.forEach(function(project) {
                        $('#project').append(`<option value="${project.id}">${project.name}</option>`);
                    });
                });
            }
            function loadTasks(projectId) {
                var url = projectId ? `/api/tasks?project_id=${projectId}` : '/api/tasks';
                $.get(url, function(tasks) {
                    $('#task-list').empty();
                    tasks.sort((a, b) => a.priority - b.priority).forEach(function(task) {
                        $('#task-list').append(`
                            <li class="task-item list-group-item" data-id="${task.id}">
                                ${task.name} (Priority: ${task.priority})
                                <button class="btn btn-sm btn-warning edit-task" style="float:right;margin-left:5px;">Edit</button>
                                <button class="btn btn-sm btn-danger delete-task" style="float:right;">Delete</button>
                            </li>
                        `);
                    });
                });
            }
            // Add project
            $('#project-form').submit(function(e) {
                e.preventDefault();
                $.post('/api/projects', { name: $('#project-name').val() }, function() {
                    $('#project-name').val('');
                    loadProjects();
                });
            });
            // Add task
           $('#task-form').submit(function(e) {
                e.preventDefault();
                
                var projectId = $('#project').val();                  
                var data = {
                    name: $('#task-name').val(),
                    project_id: projectId ? parseInt(projectId) : null  
                };

                $.post('/api/tasks', data, function(task) {
                    $('#task-name').val('');
                    loadTasks($('#project').val() || '');   
                });
            });
            // Edit task
            $(document).on('click', '.edit-task', function() {
                var $li = $(this).closest('li');
                var taskId = $li.data('id');
                var newName = prompt('Enter new task name:', $li.text().split(' (')[0]);
                if (newName) {
                    $.ajax({
                        url: `/api/tasks/${taskId}`,
                        type: 'PUT',
                        data: { name: newName, project_id: $('#project').val() || null },
                        success: function() { loadTasks($('#project').val()); }
                    });
                }
            });
            // Delete task
            $(document).on('click', '.delete-task', function() {
                var $li = $(this).closest('li');
                var taskId = $li.data('id');
                if (confirm('Delete this task?')) {
                    $.ajax({
                        url: `/api/tasks/${taskId}`,
                        type: 'DELETE',
                        success: function() { loadTasks($('#project').val()); }
                    });
                }
            });
            // Drag and drop
            $('#task-list').sortable({
                update: function() {
                    var order = $(this).sortable('toArray', { attribute: 'data-id' });
                    $.post('/api/tasks/reorder', { order: order }, function() {
                        loadTasks($('#project').val());
                    });
                }
            });
       
            $('#project').change(function() {
                loadTasks($(this).val());
            });
       
            loadProjects();
            loadTasks();
        });
    </script>
</body>
</html>