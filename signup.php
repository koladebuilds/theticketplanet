
<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- online bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- online fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- FOR INTER FONT AND -->
    <link rel="preconnect" href="https://fonts.googleapis.com"> 
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/signup.css">
    <title>Join | Ticketplanet</title>
    
    </head>
<body>
    <div class="container-fluid cont px-0">
        
        <div class="container">
            <div class="row lack">
                <div class="col-md-8 offset-md-2 col-lg-6 offset-lg-3 crap">

                <!-- stylish fontawesome button for going back to index page -->
                    <a href="index.php" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                    </a>

                    <form method="post" action="process/process_signup.php" class="forr">
                        <div class="text-center mb-4">
                            <h1 style="text-transform: capitalize;">create account</h1>
                            <p class="text-muted small" style="text-transform: uppercase;">join the ticketplanet family</p>
                            <?php if(isset($_SESSION['error'])): ?>
                                <div class="alert alert-danger rounded-3 py-2 small">
                                    <?php 
                                        echo $_SESSION['error']; 
                                        unset($_SESSION['error']);
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First name</label>
                                <input type="text" id="fname" name="fname" class="form-control" placeholder="Kolade" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last name</label>
                                <input type="text" id="lname" name="lname" class="form-control" placeholder="Afolabi" required>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Email address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="hello@example.com" required>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="conpassword" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="form-check">
                                <input class="form-check-input" name="checkbox" type="checkbox" value="checked" id="invalidCheck" required>
                                <label class="form-check-label small text-muted" for="invalidCheck">
                                    I agree to the <a href="#" class="text-primary text-decoration-none">terms</a> and <a href="#" class="text-primary text-decoration-none">privacy policy</a>
                                </label>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-success w-100" name="btn">CREATE ACCOUNT →</button>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">Already have an account? <a href="login.php" class="text-primary text-decoration-none">Sign In</a></p>
                        </div>

                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="text-muted small mb-0">✨ Events curated for You</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

