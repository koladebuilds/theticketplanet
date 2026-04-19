<?php
    session_start();
   require_once "classes/Search.php";
   $sea = new Search;
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $searchedcategory = isset($_GET['category']) ? $_GET['category'] : '';
if(empty($search) && empty($searchedcategory)){
    header("Location:findevents.php");
    exit;
}

if($search){
    $eventsearched = $sea->search_event($search);
}elseif($searchedcategory){
    $eventsearched = $sea->search_event_by_category($searchedcategory);
}

 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
     <link rel="stylesheet" href="assets/css/nav.css">
    <title>Find Events</title>
    <link rel="stylesheet" href="assets/css/findevents.css">
    
</head>
<body>
    <div class="container-fluid">
        <!-- -->
        <?php require_once "partials/nav.php";
        ?>
        <!-- -->
    <div class="container">
         <div class="row bgimage">
            <div class="col-12 col-md-8 col-lg-6 mx-auto text-center">
                <h2 class="text-white">Discover the best events Around You today</h2>
                <form method="get" action="process/process_search_index.php" class="d-flex flex-column flex-md-row gap-2" role="search">
                    <input class="form-control rounded-0" type="search" name="search" placeholder="Search Event" aria-label="Search" id="sear"/>
                    <button class="btn btn-success rounded-0" name="searchbtn">Find Event</button>
                </form>

            </div>
         </div>
        <!-- -->
        
        <!-- -->
        <div class="row mt-3">
            <div class="col-md-12">
                 <h1>Searched Events</h1>
            </div>
            <?php
                foreach($eventsearched as $events){
                    $time = $events['event_date'];
                    ?>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                        <div class="card cards">
                            <a class="link" href="event.php?id=<?php echo $events['event_id'] ?>">
                            <img src="<?php echo $events['event_banner'] ?>" class="card-img-top" alt="<?php echo htmlspecialchars($events['event_title']); ?>">
                            <div class="card-body">
                                <div>
                                    <h5><?php echo htmlspecialchars($events['event_title']); ?></h5>
                                    <div class="price-section">
                                        <span class="event-price">₦<?php echo number_format($events['ticket_amount']); ?></span>
                                        <span class="tt"><i class="fa-solid fa-ticket"></i> <?php echo $events['ticket_qtyavailable']; ?> Left</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="event-time">
                                        <i class="fa-solid fa-clock"></i>
                                        <span><?php echo $events['event_starttime'] ?? 'TBD'; ?> - <?php echo $events['event_endtime'] ?? 'TBD'; ?></span>
                                    </div>
                                    <div class="event-date">
                                        <i class="fa-solid fa-calendar"></i>
                                        <span><?php echo date('M j, Y', strtotime($time)); ?></span>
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
       
        <!-- -->
       
    </div>
        <!-- -->
        <?php require_once "partials/footer.php"; ?>
        <!-- -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </div>
</body>
</html>


