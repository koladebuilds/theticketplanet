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
    <title>Welcome Back | TicketPlanet</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        h1, h2, h3 {
            font-weight: 300;
            letter-spacing: -0.02em;
        }

        h2 {
            font-size: 2.2rem;
            color: #1a2e3b;
            margin-bottom: 0.5rem;
        }

        h3 {
            font-size: 1.4rem;
            color: #2a4a5a;
            margin: 1.5rem 0 1rem;
            border-left: 4px solid #8a5a44;
            padding-left: 1rem;
        }

        h5 {
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #7a5a4a;
            margin-bottom: 0.25rem;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #faf9f7;
        }

        .navv {
            background: #1a2e3b;
            min-height: 70px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        .navv a {
            color: #f0f0f0;
            font-weight: 300;
            letter-spacing: 0.02em;
            transition: color 0.2s;
        }
        .navv a:hover {
            color: white;
        }

        .cont {
            min-height: 100vh;
            background: #faf9f7;
        }

        .crap {
            background: white;
            border-radius: 24px;
            border: 1px solid #f0eae4;
            box-shadow: 0 30px 50px -30px rgba(0, 0, 0, 0.15);
            padding: 2.5rem 2rem;
            position: relative;
        }

        .lack {
            min-height: calc(100vh - 70px);
            align-content: center;
            padding: 2rem 0;
        }

        /* Back button styling */
        .back-btn {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a2e3b;
            text-decoration: none;
            transition: all 0.2s;
            border: 1px solid #f0eae4;
        }

        .back-btn:hover {
            background: #1a2e3b;
            color: white;
            transform: translateX(-3px);
            border-color: #1a2e3b;
        }

        h1 {
            font-size: 2rem;
            font-weight: 300;
            letter-spacing: -0.02em;
            color: #1a2e3b;
            margin-bottom: 0.5rem;
            text-transform: none;
        }

        .form-label {
            font-size: 0.7rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #6f6f6f;
            margin-bottom: 0.25rem;
        }

        .form-control {
            font-family: 'Inter', sans-serif;
            border: 1.5px solid #eaeae5;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            font-weight: 300;
            background: #ffffff;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #1a2e3b;
            box-shadow: 0 0 0 3px rgba(26, 46, 59, 0.05);
            outline: none;
        }

        .form-control::placeholder {
            text-transform: none;
            font-weight: 300;
        }

        .btn-success {
            background: #1a2e3b;
            border: none;
            border-radius: 40px;
            padding: 1rem;
            font-weight: 400;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-success:hover {
            background: #0f1e27;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(26, 46, 59, 0.3);
        }

        .form-check-input {
            border-radius: 4px;
            border: 1.5px solid #d0d0d0;
        }

        .form-check-input:checked {
            background-color: #1a2e3b;
            border-color: #1a2e3b;
        }

        .text-danger {
            color: #8a5a44 !important;
        }
        
        a.text-danger:hover {
            color: #6a3f2f !important;
        }

        .text-muted {
            color: #8b8b8b !important;
        }

        hr {
            opacity: 0.3;
            margin: 1.5rem 0;
        }
        
        .small {
            font-size: 0.8rem;
        }
        
        .tracking-wide {
            letter-spacing: 0.02em;
        }
    </style>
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
                    
                    <form method="post" action="process/admin_process_login.php" class="forr">
                        <div class="text-center mb-4">
                            <h1>Admin Access</h1>
                            <p class="text-muted small tracking-wide">Please sign in to continue to the dashboard.</p>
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
                            <input type="email" id="email" name="email" class="form-control" placeholder="admin@ticketpanet.com">
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••">
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-success w-100" name="btn">Sign In →</button>
                        </div>

                        <hr class="my-4">
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>