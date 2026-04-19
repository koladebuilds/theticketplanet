<?php
    session_start();
    require_once "userguard.php";
    require_once "classes/Ticket.php";
    $t = new Ticket;
    $details = $t->get_individual_user_tickets($_SESSION['user_online']);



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
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <title>Purchase History - Tickets</title>
</head>
<body>
<?php
    require_once "partials/nav.php";
?>
    <!-- PURCHASE HISTORY SECTION -->
    <section class="tickets-section  bg-white py-5 mt-5">
        <div class="container-fluid px-3 px-md-5">
            <div class="row mb-5">
                <div class="col-12">
                    <div class="tickets-header">
                        <h1 class="tickets-title">Purchase History</h1>
                        <p class="tickets-subtitle">View all your ticket purchases and transactions</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="tickets-card">
                        <div class="card-header-custom rounded-4">
                            <h2 class="card-title">Your Purchases</h2>
                            <p class="card-description">Complete record of your ticket transactions</p>
                        </div>
                        <?php 
                            if(isset($_SESSION['success'])){
                                echo '<div class="alert alert-success alert-dismissible fade show p-3" role="alert">
                                        '.$_SESSION['success'].'
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>';
                                unset($_SESSION['success']);
                            }

                            if(isset($_SESSION['error'])){
                                echo '<div class="alert alert-danger alert-dismissible fade show p-3" role="alert">
                                        '.$_SESSION['error'].'
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>';
                                unset($_SESSION['error']);
                            }
                        ?>
                        <div class="card-body-custom">
                            <?php if (!empty($details)): ?>
                            <div class="table-wrapper">
                                <table class="table-custom">
                                    <thead>
                                        <tr>
                                            <th class="col-txid">Transaction ID</th>
                                            <th class="col-date">Date</th>
                                            <th class="col-event">Event</th>
                                            <th class="col-ticket">Ticket Type</th>
                                            <th class="col-amount">Amount</th>
                                            <th class="col-status">Status</th>
                                            <th class="col-action">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            foreach($details as $deets){
                                                $time = $deets['payment_paidat'];
                                                $status = $deets['order_status'];
                                                $status_class = ($status == 'Paid') ? 'status-paid' : (($status == 'Pending') ? 'status-pending' : 'status-failed');
                                                ?>
                                                <tr class="table-row">
                                                    <td class="col-txid" data-label="Transaction ID">
                                                        <span class="txid-badge"><?php echo $deets['order_referenceid']?></span>
                                                    </td>
                                                    <td class="col-date" data-label="Date">
                                                        <span class="date-text"><?php echo date('M d, Y', strtotime($time)); ?></span>
                                                        <span class="time-text"><?php echo date('h:i A', strtotime($time)); ?></span>
                                                    </td>
                                                    <td class="col-event" data-label="Event"><?php echo htmlspecialchars($deets['event_title']) ?></td>
                                                    <td class="col-ticket" data-label="Ticket Type"><?php echo htmlspecialchars($deets['ticket_typename']) ?></td>
                                                    <td class="col-amount" data-label="Amount">
                                                        <span class="amount-text">₦<?php echo number_format($deets['order_totalamount']) ?></span>
                                                    </td>
                                                    <td class="col-status" data-label="Status">
                                                        <span class="status-badge <?php echo $status_class; ?>"><?php echo $status ?></span>
                                                    </td>
                                                    <td class="col-action" data-label="Action">
                                                       <button class="btn-action btn-details" data-token="<?php echo htmlspecialchars($deets['unique_qr_token']); ?>" title="View QR Code">
                                                            <i class="fa-solid fa-qrcode"> View QR Code</i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <div class="empty-state">
                                <p>No purchases yet. <a href="searchevents.php">Browse events</a> to get started.</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- QR CODE MODAL -->
     <div class="modal fade" id="ticketModal" tabindex="-1" aria-labelledby="ticketModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pt-0">
                <h5 class="modal-title mb-3" id="ticketModalLabel">Your Entry Ticket</h5>
                
                <div id="qrContainer" class="p-3 bg-light rounded-3 mb-2">
                    <div id="qrLoader" class="spinner-border text-primary" role="status" style="display: none;">
                    <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                
                <p class="text-muted small mb-0">Show this code at the entrance. One-time use only.</p>
            </div>
            </div>
        </div>
    </div>

     <?php
        require_once "partials/footer.php";
    ?>

  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
    $(document).ready(function() {
        
       
        $('.btn-details').on('click', function(e) {
            e.preventDefault();
            
           
            let token = $(this).data('token');
            
           
            $('#qrContainer').find('img').remove(); 
            $('#qrContainer').find('p.text-danger').remove(); 
            $('#qrLoader').show();
            $('#ticketModal').modal('show');
            
          
            $.ajax({
                url: 'process/process_qrcode.php',
                type: 'POST',
                dataType: 'json',
                data: { token: token },
                success: function(response) {
                    $('#qrLoader').hide(); 
                    if (response.status === 'success') {
                    
                        $('#qrContainer').append(response.qr_html);
                    } else {
                        $('#qrContainer').append('<p class="text-danger mt-2">Error loading ticket.</p>');
                    }
                },
                error: function(xhr, status, error) {
                    $('#qrLoader').hide();
                    $('#qrContainer').append('<p class="text-danger mt-2">Network error. Please try again.</p>');
                    console.error("AJAX Error:", error);
                }
            });
        });
        
    });
    </script>
</body>

</html>


