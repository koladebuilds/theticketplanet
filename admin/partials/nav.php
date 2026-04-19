<?php
    require_once "classes/AdminAccountService.php";
    $account = new AdminAccountService;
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
            <a class="navbar-brand fw-light tracking-wide" href="#">TICKETPLANET</a>
            
            <form class="d-flex mx-auto search-form" role="search" style="max-width: 400px;">
                <div class="input-group">
                    <input class="form-control border-0 bg-transparent" type="search" placeholder="Search events..." aria-label="Search">
                    <button class="btn btn-link text-white-50" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            
           <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="ticketcategory.php"> Ticket Categories</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="payments.php">All payments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="allusers.php">All Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="eventcategories.php"> Event Categories</a>
                </li>
                <li class="nav-item ms-1">
                    <a class="nav-link px-3 py-1 rounded-pill bg-white text-dark" href="logout.php">Log Out</a>
                </li>
            </ul>
            
        </div>
    </div>
</nav>