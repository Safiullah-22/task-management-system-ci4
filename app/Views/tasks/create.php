<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <title>Create Task - Premium Todo App</title>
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="mb-4">
                    <a href="/tasks" class="text-decoration-none d-flex align-items-center" style="color: #64748b; font-weight: 500;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-2" viewBox="0 0 16 16">
                          <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                        </svg>
                        Back to Tasks
                    </a>
                </div>

                <div class="glass-card bg-white p-5">
                    <h3 style="font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;">Create New Task</h3>
                    
                    <?php if(isset($validation)):?>
                        <div class="alert alert-danger" style="border-radius: 12px;">
                           <?= $validation->listErrors() ?>
                        </div>
                    <?php endif;?>
                    
                    <form action="/tasks/store" method="post">
                        <div class="mb-4">
                            <label for="title" class="form-label text-muted" style="font-weight: 600;">Task Title</label>
                            <input type="text" name="title" class="form-control form-control-lg" id="title" placeholder="What needs to be done?" value="<?= set_value('title') ?>" required>
                        </div>
                        <div class="mb-5">
                            <label for="description" class="form-label text-muted" style="font-weight: 600;">Description (Optional)</label>
                            <textarea name="description" class="form-control" id="description" rows="5" placeholder="Add more details about this task..."><?= set_value('description') ?></textarea>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-5 py-2">Create Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>
