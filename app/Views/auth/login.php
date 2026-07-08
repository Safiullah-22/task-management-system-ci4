<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <title>Login - Premium Todo App</title>
  </head>
  <body>
    <div class="auth-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 animate-fade-in">
                    <div class="glass-card auth-card">
                        <div class="text-center mb-4">
                            <h2 style="font-weight: 700; color: #2b3452;">Welcome Back</h2>
                            <p class="text-muted">Sign in to manage your tasks</p>
                        </div>
                        
                        <?php if(session()->getFlashdata('msg')):?>
                            <div class="alert alert-warning" style="border-radius: 12px;">
                               <?= session()->getFlashdata('msg') ?>
                            </div>
                        <?php endif;?>
                        
                        <form action="/login/attempt" method="post">
                            <div class="mb-4">
                                <label for="username" class="form-label" style="font-weight: 500;">Username</label>
                                <input type="text" name="username" class="form-control" id="username" placeholder="Enter your username" value="<?= set_value('username') ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label" style="font-weight: 500;">Password</label>
                                <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                            </div>
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary btn-lg">Sign In</button>
                            </div>
                        </form>
                        
                        <div class="text-center">
                            <p class="text-muted mb-0">Don't have an account? <a href="/register" style="font-weight: 600; color: #667eea; text-decoration: none;">Create one now</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>
