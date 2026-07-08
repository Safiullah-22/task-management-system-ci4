<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <title>Dashboard - Premium Todo App</title>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-5">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/tasks">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check2-square me-2" viewBox="0 0 16 16">
              <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5H3z"/>
              <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0z"/>
            </svg>
            TaskFlow
        </a>
        <div class="d-flex align-items-center">
            <div class="text-white me-4 opacity-75" style="font-weight: 500;">
                Hello, <?= esc(session()->get('username')) ?>
            </div>
            <a href="/logout" class="btn btn-sm btn-light text-primary fw-bold" style="border-radius: 8px;">Logout</a>
        </div>
      </div>
    </nav>

    <div class="container pb-5 animate-fade-in">
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 style="font-weight: 700; color: #1e293b; letter-spacing: -0.5px;">My Tasks</h2>
                <p class="text-muted mb-0">Here's what you need to do.</p>
            </div>
            <div class="col-auto">
                <a href="/tasks/create" class="btn btn-primary d-flex align-items-center px-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg me-2" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/>
                    </svg>
                    New Task
                </a>
            </div>
        </div>

        <div class="glass-card bg-white p-4">
            <?php if(empty($tasks)): ?>
                <div class="text-center py-5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#cbd5e1" class="bi bi-clipboard2-check mb-3" viewBox="0 0 16 16">
                      <path d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5h3Z"/>
                      <path d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5v-12Z"/>
                      <path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3Z"/>
                    </svg>
                    <h5 class="text-muted font-weight-bold">You're all caught up!</h5>
                    <p class="text-muted">You have no pending tasks. Enjoy your day or create a new task.</p>
                    <a href="/tasks/create" class="btn btn-outline-primary mt-2">Create Task</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-borderless table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 30%">Title</th>
                                <th style="width: 45%">Description</th>
                                <th style="width: 10%">Created</th>
                                <th style="width: 15%" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($tasks as $task): ?>
                            <tr>
                                <td class="fw-bold" style="color: #1e293b;"><?= esc($task['title']) ?></td>
                                <td><span class="text-muted"><?= esc($task['description']) ?: '<em>No description</em>' ?></span></td>
                                <td><span class="text-muted" style="font-size: 0.9rem;"><?= date('M d, Y', strtotime($task['created_at'])) ?></span></td>
                                <td class="text-end">
                                    <div class="btn-group shadow-sm" role="group" style="border-radius: 8px; overflow: hidden;">
                                        <a href="/tasks/edit/<?= $task['id'] ?>" class="btn btn-light btn-sm px-3" style="border: 1px solid #e2e8f0; color: #3b82f6;">Edit</a>
                                        <a href="/tasks/delete/<?= $task['id'] ?>" class="btn btn-light btn-sm px-3" style="border: 1px solid #e2e8f0; border-left: none; color: #ef4444;" onclick="return confirm('Are you sure you want to delete this task?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
  </body>
</html>
