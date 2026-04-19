<?php 
    session_start();
      require_once "classes/Event.php";
  
     $eventid = $_GET['id'];
  
    if(empty($eventid)){
        header("Location:index.php");
        exit;
    }
    $eve = new Event;  
    $availableevents =  $eve ->allevents();
    $all_ids = array_column($availableevents, 'event_id'); 
    
    if (!in_array($eventid, $all_ids)) {
    header("Location:index.php");
    exit;
    }

       $details = $eve->select_eachevents($eventid);
        foreach ($details as $dee){
            $status =  $dee['ticket_status'];
            $eventowner = $dee['event_userid'];
                if(($status != 'active') && isset($_SESSION['user_online']) && $_SESSION['user_online'] != $eventowner){
                    header("Location:index.php");
                }
        }
              
    

     
?>

<!-- avatar.php - Transformed -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avatar: Fire & Ash | ticketplanet</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- online bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600&display=swap" rel="stylesheet">
    <!-- navbar styling -->
     <link rel="stylesheet" href="assets/css/nav.css">
    <link rel="stylesheet" href="assets/css/event.css">
    
</head>
<body>
    <div class="container-fluid cont px-0">
        <!-- Navigation -->
        <?php include "partials/nav.php";  ?>

        <div class="container">
            <!-- Hero section -->
            <div class="row first">
                <div class="col-md-7 p-3 type shadow">
                 <?php
                  foreach($details as $dee){
                        $status = $dee['ticket_status'];
                        ?>
                         <h2><?php echo $dee['event_title'] ?></h2>
                         <?php
                         if($status != 'active'){
                            ?>
                             <h5 class="mb-2">Ticket Status:<span class="badge bg-danger"><?php echo $dee['ticket_status']?></span> </h5>
                            <?php
                         }
                  }
                ?>
                   
                    
                    <h5>select location</h5>
                    <select class="form-select">
                         <?php
                            foreach($details as $detail){
                                ?>
                                <option selected><?php echo $detail['venue_name'] ?></option>
                                <?php
                            }
                        ?>
                        
                    </select>

                    <h5 class="mt-3">date</h5>
                    <select class="form-select">
                        <?php
                            foreach($details as $detail){
                              $time =  $detail['event_date'] 
                                ?>
                                <option selected><?php echo date('l, F j,Y', strtotime($time))  ?></option>
                                <?php
                            }
                        ?>
                    </select>
                </div>

                <div class="col-md-4 p-3 offset-md-1">
                    <div class="card shadow">
                        <div class="card-body">
                             <?php
                                foreach($details as $detail){
                                    ?>
                                    <h5 class="text-muted small text-uppercase tracking-wide">Regular ticket</h5>
                                    <div class="card-title">₦<?php echo $detail['ticket_amount'] ?></div>
                                    <h5 class="mt-3">Time</h5>
                                    <p class="card-text small text-muted"><?php echo $detail['event_starttime']." - ".$detail['event_endtime'] ?></p>
                                    <?php
                                       if(!isset($_SESSION['user_online'])){
                                    ?>
                                           <a class="btn btn-outline-info w-100" href="purchase_ticket.php?ticket=<?php echo $detail['ticket_event_id'] ?>">purchase →</a>
                                            <?php
                                    }elseif($_SESSION['user_online'] != $eventowner){
                                            ?>
                                            <a class="btn btn-outline-info w-100" href="purchase_ticket.php?ticket=<?php echo $detail['ticket_event_id'] ?>">purchase →</a>
                                            <?php
                                        }
                                    ?>
                                    <?php
                                }
                            ?>
                           
                        </div>
                    </div>
                </div>
            </div>

            <!-- Movie poster -->
            <div class="row mt-2">
                <div class="col-md-8 p-3 offset-md-1">
                    <img src="<?php echo $detail['event_banner'] ?>" class="img-fluid" alt="Avatar: Fire and Ash">
                </div>
            </div>

            <!-- Overview -->
            <div class="row">
                <div class="col-md-7 p-3 type shadow offset-md-1">
                    <h3>Event Description</h3>
                      <?php
                            foreach($details as $detail){
                                ?>
                                <p><?php echo $detail['event_description'] ?></p>
                                <?php
                            }
                        ?>
            </div>

           

            <!-- Cinema Location -->
            <div class="row">
                <div class="col-md-7 p-3 type shadow offset-md-1">
                    <h3>Event location</h3>
                    <p><strong><?php echo $detail['venue_name'] ?></strong><br><?php echo $detail['venue_address']?><br></p>
                    
                    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d31715.362447633346!2d3.2893753!3d6.4683216!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b89fae674927b%3A0x69a19a0857570af0!2sFestac%20City%20Mall!5e0!3m2!1sen!2sng!4v1769894152370!5m2!1sen!2sng" allowfullscreen="" loading="lazy"></iframe> -->
                </div>
            </div>

            <!-- Footer -->
           
        </div>

         <?php require_once  "partials/footer.php" ?>
        <!-- Fixed bottom bar -->
        <div class="row jack">
            <div class="col-12">
                <nav class="navbar">
                    <div class="container">
                        <span class="navbar-brand">₦<?php echo $detail['ticket_amount'] ?></span>
                        <?php
                            if(!isset($_SESSION['user_online'])){
                                    ?>
                                     <a class="btn btn-info" href="purchase_ticket.php?ticket=<?php echo $detail['ticket_event_id'] ?>">purchase →</a>
                                    <?php
                            }elseif($_SESSION['user_online'] != $eventowner){
                                    ?>
                                     <a class="btn btn-info" href="purchase_ticket.php?ticket=<?php echo $detail['ticket_event_id'] ?>">purchase →</a>
                                    <?php
                                 }
                          
                        ?>  
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

