<?php
    require_once "classes/AccountService.php";
    $account = new AccountService;
    if(isset($_SESSION['user_online'])){
        $res = $account->get_user($_SESSION['user_online']);
        // echo "<pre>";
        //     print_r($res);
        // echo "</pre>";
    }
   
?>
   
<nav class="navbar navbar-expand-lg navv fixed-top py-3">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" 
                aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            <a class="navbar-brand fw-light tracking-wide" href="#">THETICKETPLANET</a>
            
            <form method="get" action="process/process_search_index.php"  class="d-flex mx-auto search-form" role="search" style="max-width: 400px;">
                <div class="input-group">
                    <input class="form-control border-0 bg-transparent" type="search" name="search" placeholder="Search events..." aria-label="Search">
                    <button class="btn btn-link text-white-50" name="searchbtn" >
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="findevents.php">Find Event</a>
                </li>

<?php
    if(isset($_SESSION['user_online'])){
?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Hello <?php echo $res['user_firstname'] ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end rounded-3 border-0 shadow-sm">
                       <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                        <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                        <li><a class="dropdown-item" href="createevent.php">Create Ticket</a></li>
                         <li><a class="dropdown-item" href="usertickets.php">Purchased Tickets</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>         
                <?php 
                     if($res['user_role'] == 'admin'){
                        ?>
                            <li class="nav-item ms-1">
                                    <a class="nav-link px-3 py-1 rounded-pill bg-success" href="admin/index.php">Admin</a>
                                </li>
                        <?php
                    }
                ?>
<?php          
    }else{
?>
                <li class="nav-item ms-2">
                    <a class="nav-link px-3 py-1 rounded-pill border border-white-20" href="login.php">Log In</a>
                </li>
                <li class="nav-item ms-1">
                    <a class="nav-link px-3 py-1 rounded-pill bg-white text-dark" href="signup.php">Sign up</a>
                </li>
<?php
    }

   
?>
            </ul>
        </div>
    </div>
</nav>