<?php
    session_start();
    require_once "classes/Event.php";
    require_once "classes/Category.php";
    $eve = new Event;
    $category = new Category;
    $displayedevents = $eve->display_eventonindex();
    $categories = $category->select_categories();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="TICKETPLANET" content="Discover and create the hottest concerts, festivals, sports, and live events near youo. Fast, secure checkout with instant e-tickets and easy event management." >
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="assets/css/nav.css">
    <link rel="stylesheet" href="assets/css/index.css">
    <title>Homepage</title>
</head>
<body>
    <div class="container-fluid">
        <!-- navbar -->
        <?php require_once "partials/nav.php"; ?>
        <!-- FIRST SECTION -->
        <div class="row bgimage mb-3">
            <div class="col-12 text-center">
               <h1>Sell Event Tickets Faster, Smarter And Stress-Free</h1>
               <h3 class="text-white">Launch Your Event today</h3>
               <a class="btn btn-lg primary-button rounded-0"<?php
               if(isset($_SESSION['user_online'])){
                ?>
                    href="createevent.php"
                <?php
               }else{
                ?>
                    href="login.php"
                <?php
               }
                  
                  ?>>Create Ticket</a>
            </div>
        </div>
        <!--SECOND SECTION -->
        <div class="row mb-5">
            <div class="col-12 text-center section-heading mb-3"><h1>Explore Events by Categories</h1></div>
            <?php 
                foreach($categories as $cat){
                    ?>
                         <div class="col-6 col-sm-4 col-md-3 col-lg-2 p-3 card category-wrapper">
                            <a href="searchevents.php?category=<?php echo $cat['category_id'] ?>" class="category-link">
                                <div style="height:30px;">
                                    <h3 class="category-name"><?php echo htmlspecialchars($cat['category_name']); ?></h3>
                                </div>
                            </a>
                        </div>
                    <?php
                }
            ?>
             </div>
        </div>
        <!--THIRD SECTION -->
        <div class="row feature-showcase px-3 px-md-0">
            <div class="col-12 col-md-7 offset-md-1">
                <img src="images/event4.jpg" class="img-fluid shadow w-100">
            </div>
            <div class="col-12 col-md-4 feature-content">
                <h1>Host Free Events At Almost Zero Cost</h1>
                <p>Are you hosting a free event?</p>
                <p>The first 50 tickets are completely free, After that, a small fee applies</p>
                <br><br>
                <a 
                <?php
                    if(isset($_SESSION['user_online'])){
                        ?>
                             href="createevent.php"
                        <?php
                    }
                ?>
               >Create An Event <i class="fa-solid fa-arrow-right" style="color: #441313;"></i></a>
            </div>
        </div>
        <!-- FOURTH SECTION-->
        <div class="row events-container px-2">
            <div class="col-12 text-center mb-5 section-heading">
                <h1>Discover Events</h1>
            </div>
            <?php 
                foreach($displayedevents as $value){
                     $time =  $value['event_date'] 
                    ?>
                     <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                        <div class="card event-card">
                            <a class="event-card-link" href="event.php?id=<?php echo $value['event_id'] ?>">
                            <img src="<?php echo $value['event_banner'] ?>" class="card-img-top" alt="<?php echo htmlspecialchars($value['event_title']); ?>">
                            <div class="card-body">
                                <h5><?php echo htmlspecialchars($value['event_title']); ?></h5>
                                <div>
                                    <div class="price-section">
                                        <span class="event-price">₦<?php echo number_format($value['ticket_amount']); ?></span>
                                        <span class="ticket-availability"><i class="fa-solid fa-ticket"></i> <?php echo $value['ticket_qtyavailable']; ?> Left</span>
                                    </div>
                                    <div class="event-details">
                                        <div class="event-time">
                                            <i class="fa-solid fa-clock"></i>
                                            <span><?php echo $value['event_starttime']; ?> - <?php echo $value['event_endtime']; ?></span>
                                        </div>
                                        <div class="event-date">
                                            <i class="fa-solid fa-calendar"></i>
                                            <span><?php echo date('l, F j, Y', strtotime($time)); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                    </div>
            <?php
                }
            ?>
           
        </div>
           

        <!-- FIRST FOOTER-->
        <?php require_once "partials/footer.php"; ?>
        <!-- END -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </div>
</body>
</html>