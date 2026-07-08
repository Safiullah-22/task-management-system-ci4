<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <title>Register - Premium Todo App</title>
  </head>
  <body>
    <div class="auth-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 animate-fade-in">
                    <div class="glass-card auth-card">
                        <div class="text-center mb-4">
                            <h2 style="font-weight: 700; color: #2b3452;">Create Account</h2>
                            <p class="text-muted">Start organizing your life today</p>
                        </div>
                        
                        <?php if(isset($validation)):?>
                            <div class="alert alert-danger" style="border-radius: 12px;">
                               <?= $validation->listErrors() ?>
                            </div>
                        <?php endif;?>
                        
                        <form action="/register/attempt" method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label" style="font-weight: 500;">Username</label>
                                <input type="text" name="username" class="form-control" id="username" placeholder="Choose a username" value="<?= set_value('username') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label" style="font-weight: 500;">Password</label>
                                <input type="password" name="password" class="form-control" id="password" placeholder="Create a password" required>
                            </div>
                            <div class="mb-4">
                                <label for="confpassword" class="form-label" style="font-weight: 500;">Confirm Password</label>
                                <input type="password" name="confpassword" class="form-control" id="confpassword" placeholder="Confirm your password" required>
                            </div>
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: #0f5132;">Sign Up</button>
                            </div>
                        </form>
                        
                        <div class="text-center">
                            <p class="text-muted mb-0">Already have an account? <a href="/login" style="font-weight: 600; color: #667eea; text-decoration: none;">Sign in</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>
