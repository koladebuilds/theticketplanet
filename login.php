<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- online bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- online fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
    <title>Welcome Back | TicketPlanet</title>
</head>
<body>
    <div class="container-fluid cont px-0">
        
        <div class="container">
            <div class="row lack justify-content-center">
                <div class="col-md-8 col-lg-5 crap">
                    
                    <!-- Back button -->
                    <a href="index.php" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    
                    <form method="post" action="process/process_login.php" class="forr">
                        <div class="text-center mb-4">
                            <h1>Welcome Back</h1>
                            <p class="text-muted small tracking-wide">Sign in to your account</p>
                            <?php if(isset($_SESSION['error'])): ?>
                                <div class="alert alert-danger rounded-3 py-2 small">
                                    <?php 
                                        echo $_SESSION['error']; 
                                        unset($_SESSION['error']);
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Mujab@example.com">
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label small text-muted" for="remember">
                                    Remember Me
                                </label>
                            </div>
                            <a href="#" class="text-danger small text-decoration-none">Forgot Password?</a>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-success w-100" name="btn">Sign In →</button>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">New here? <a href="signup.php" class="text-danger text-decoration-none">Create Account</a></p>
                        </div>

                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="text-muted small mb-0 tracking-wide">🎬 Experience the Extraordinary</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
