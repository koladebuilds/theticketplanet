<?php
    session_start();
    require_once "userguard.php";
    require_once "classes/Ticket.php";
  
     $ticket = $_GET['ticket'];
  
    if(empty($ticket)){
        header("Location:index.php");
        exit;
    }

    $t = new Ticket;  
    $availableevents =  $t ->alltickets();
    $all_ids = array_column($availableevents, 'ticket_event_id'); 
    if (!in_array($ticket, $all_ids)) {
    header("Location: findevents.php");
    exit;
    }

    $ticketdetails = $t->buy_ticket($ticket);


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
    <title>Homepage</title>
    <link rel="stylesheet" href="assets/css/purchase_ticket.css">
    
</head>
<body>
<?php
    require_once "partials/nav.php";
?>
<form method="post" action="process/process_ticket.php">
    <section class="min-vh-100 d-flex align-items-center py-5 mt-5">
        
        <div class="container">
            <div class="row g-5">
                
                    <!-- Ticket Options -->
                    <div class="col-lg-7">
                        <h2 class="fw-bold mb-4">Select Tickets</h2>
                            <div class="list-group">
                                <?php
                                if(isset($_SESSION['error'])){
                                    ?>
                                    <p class="alert alert-danger"><?php echo $_SESSION['error'] ?></p>
                                    <?php
                                    unset($_SESSION['error']);
                                }
                                    if($ticketdetails){
                                    
                                            ?>
                                                <label
                                                    class="list-group-item d-flex gap-3 align-items-center p-4 border rounded-3 mb-3 shadow-sm cursor-pointer border-danger<?php if($ticketdetails['ticket_amount'] > 30000){echo 'bg-danger bg-opacity-10';}?>">
                                                    <input class="form-check-input flex-shrink-0" type="radio" name="tickettype"
                                                        id="standardTicket" onclick="displayTicket(this)" value="<?php echo $ticketdetails['ticket_id']; ?>" style="width: 1.5em; height: 1.5em;" data-price="<?php echo $ticketdetails['ticket_amount'] ?>" data-name="<?php echo $ticketdetails['ticket_typename'] ?>">
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex w-100 justify-content-between align-items-center mb-3">
                                                            <h5 class="mb-0 fw-bold"  ><?php echo $ticketdetails['event_title'];?></h5>
                                                            <span class="fs-4 fw-bold text-dark">&#8358;<?php echo $ticketdetails['ticket_amount'];?></span>
                                                        </div>
                                                      
                                                    <label for="tickqty" class="mb-1 text-uppercase">Ticket Quantity</label>
                                                    <input type="hidden" name="ticketevent" value="<?php echo $ticketdetails['ticket_event_id'] ?>">
                                                     <input type="number" id="tickqty" name="tickqty" class="form-control mb-2" placeholder="123">
                                                      <p class="mb-2 text-muted small">Ticket Available: <?php echo $ticketdetails['ticket_qtyavailable'];?></p>
                                                    </div>
                                                     
                                                </label>
                                            <?php
                                      

                                    }
                                ?>

                                

                            </div>
                        
                    </div>
               

                <!-- Order Summary -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow bg-light rounded-4 sticky-top" style="top: 100px;">
                        <div class="card-body  p-4 p-lg-5">
                            <h4 class="fw-bold mb-4">Order Summary</h4>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Ticket Type</span>
                                <span class="fw-semibold" id="ticketName"></span>
                            </div>
                            <div class="d-flex justify-content-between mb-4 pb-4 border-bottom">

                            </div>

                            <div class="d-flex justify-content-between mb-4">
                                <span class="h5 fw-bold">Total</span>
                                <span class="h4 fw-bold text-danger total"></span>
                            </div>

                            <button class="btn btn-success w-100" name="btncheckout" >Checkout</button>

                        </div>
                    </div>
                </div>
                 
            </div>
        </div>
        
    </section>
    </form>

    <?php
        require_once "partials/footer.php";
    ?>
    <script src="assets/jquery.js"></script>
    <script>
      let currentTicketPrice = 0; 
    function displayTicket(element) {
    
        currentTicketPrice = $(element).data("price"); 
        var tname = $(element).data('name');
        $("#ticketName").html(tname);
        updateTotal();
    }

    $('#tickqty').on('input', function() {
        updateTotal();
    });

    
    function updateTotal() {
        var rawQty = $('#tickqty').val();
         var quantity = parseInt(rawQty) || 0; 
        var price = parseFloat(currentTicketPrice) || 0;
        var grandTotal = quantity * price;
          $(".total").html("₦" + grandTotal.toLocaleString()); 
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>


