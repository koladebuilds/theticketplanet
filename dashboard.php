<?php
    session_start();
    require_once "userguard.php";
    require_once "classes/Ticket.php";
    $t = new Ticket;
    $myteeks = $t->show_user_tickets($_SESSION['user_online']);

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
    <title>My Events - Dashboard</title>
</head>
<body>
    <div class="container-fluid">

        <?php
         require_once "partials/nav.php";   
        ?>
        <!-- MAIN CONTENT SECTION -->
        <section class="dashboard-section py-5 mt-5">
            <div class="container-fluid px-3 px-md-5">
                <div class="row mb-5">
                    <div class="col-12">
                        <div class="dashboard-header">
                            <h1 class="dashboard-title">My Events</h1>
                            <p class="dashboard-subtitle">Manage your events and ticket information</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <div class="card-header-custom">
                                <h2 class="card-title">Event Management</h2>
                                <p class="card-description">View all your created events and their ticket status</p>
                            </div>
                            <div class="card-body-custom">
                                <?php if (!empty($myteeks)): ?>
                                <div class="table-wrapper">
                                    <table class="table-custom">
                                        <thead>
                                            <tr>
                                                <th class="col-id">S/N</th>
                                                <th class="col-title">Event Title</th>
                                                <th class="col-status">Status</th>
                                                <th class="col-actions">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $sn = 1;
                                                foreach($myteeks as $teeks){
                                                    $status_class = ($teeks['ticket_status'] == 'active') ? 'status-active' : (($teeks['ticket_status'] == 'inactive') ? 'status-inactive' : 'status-pending');
                                                    ?>
                                                    <tr class="table-row">
                                                        <td class="col-id" data-label="S/N"><span class="badge-number"><?php echo $sn++  ?></span></td>
                                                        <td class="col-title" data-label="Event Title"><?php echo htmlspecialchars($teeks['event_title']) ?></td>
                                                        <td class="col-status" data-label="Status">
                                                            <span class="status-badge <?php echo $status_class; ?>">
                                                                <?php echo ucfirst($teeks['ticket_status']) ?>
                                                            </span>
                                                        </td>
                                                        <td class="col-actions" data-label="Actions">
                                                            <div class="action-buttons">
                                                                <a class="btn-action btn-view" href="event.php?id=<?php echo $teeks['event_id'] ?>" title="View Details">
                                                                    <span>View</span>
                                                                </a>
                                                                <a class="btn-action btn-edit" href="editticket.php?id=<?php echo $teeks['ticket_event_id']  ?>" title="Edit Ticket">
                                                                    <span>Edit</span>
                                                                </a>
                                                                <form method="post" action="process/process_disable.php" class="disable-form">
                                                                    <input type="hidden" name="iddisable" value="<?php echo  $teeks['ticket_id'] ?>">
                                                                    <button type="submit" class="btn-action btn-disable" name="disable" title="Disable Event">
                                                                        <span>Disable</span>
                                                                    </button>
                                                                </form>
                                                            </div>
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
                                    <p>No events found. <a href="createevent.php">Create your first event</a></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END SECTION -->

            </div>
        </div>
        <!-- -->
        <!-- FIRST FOOTER-->
        <?php require_once "partials/footer.php"; ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/jquery.js"></script>
        
        <!-- END -->
    </div>
</body>
</html>