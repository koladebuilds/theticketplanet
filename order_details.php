<?php
session_start();
require_once "userguard.php";

if(!isset($_SESSION['reference'])){
    $_SESSION['error'] = "Please make sure an order has been placed";
    header("location:../purchase-ticket.php");
    exit;
}
require_once "classes/Order.php";
$o = new Order;
$order_deets =  $o->get_order_details($_SESSION['reference']);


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
    <link rel="stylesheet" href="assets/css/order_details.css">
    
</head>
<body>
<?php
    require_once "partials/nav.php";
?>
    <section class="min-vh-100 d-flex align-items-center py-5 mt-5">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10">
                    <h2 class="fw-bold mb-4">Order Details</h2>
<?php echo "<h3>Take note of your Transaction reference: ". $_SESSION['reference']; ?></h2>
<h4 class="fw-bold mb-4">Click on Make Payment when Ready</h4>
<?php require_once "partials/message.php"; ?>
                    <div class="card border-0 shadow rounded-4">
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="">
                                        <tr>
                                            <th scope="col" class="py-3 border-0 rounded-start">Transaction ID</th>
                                            <th scope="col" class="py-3 border-0">Ticket</th>
                                            <th scope="col" class="py-3 border-0">Ticket Quantity</th>
                                            <th scope="col" class="py-3 border-0">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <th scope="col" class="py-3 border-0 rounded-start"><?php echo $order_deets['order_referenceid']; ?></th>
                                            <th scope="col" class="py-3 border-0"><?php echo $order_deets['event_title']; ?></th>
                                            <th scope="col" class="py-3 border-0"><?php echo $order_deets['order_itemsqty']; ?></th>
                                            <th scope="col" class="py-3 border-0"><?php echo $order_deets['order_totalamount']; ?></th>
                                        </tr>

                                    </tbody>
                                </table>
                               <p align='right'>
                                <button onclick="document.location.href='index.php'" class="btn-danger btn me-3">Cancel Payment</button>
                               <a href="process/process_payment.php" class="btn btn-success">Yes, Make Payment</a></p>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
        require_once "partials/footer.php";
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>


