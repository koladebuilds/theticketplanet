<?php
    session_start();
    require_once "admin_guard.php";
    require_once "classes/Event.php";
    require_once "classes/Category.php";
    $c = new Category;
    $e = new Event;

    $events = $e->select_event();
    $categories = $c->display_category();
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
     <link rel="stylesheet" href="nav.css">
    <title>Homepage</title>
    <style>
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

        body{
            background: #faf9f7;
        }
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            padding: 1.5rem;
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            transition: margin-left 0.3s ease-in-out;
            overflow-y: auto;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .nav-link {
            color: #636e72;
            padding: 0.8rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(108, 92, 231, 0.1);
            color: var(--primary-color);
        }

        .nav-link i {
            font-size: 1.2rem;
        }

     .firstsection {
        margin-top:150px;
        margin-bottom:50px;
     } 
     .firstcards {
        margin-top:150px;
     }

     

    </style>
</head>
<body>
   <div class="container-fluid">
        <?php
         require_once "partials/nav.php"; 
     
       
     
        ?>
        <!-- FIRST SECTION -->
        <section class="min-vh-100 d-flex align-items-center py-5 mt-5">
            <div class="container">
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-10">
                        <h2 class="fw-bold mb-4">List of All Events</h2>
                        <div class="card border-0 shadow rounded-4">
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="bg-light">
                                            <tr>
                                                <th scope="col" class="py-3 border-0 rounded-start">S/N</th>
                                                <th scope="col" class="py-3 border-0">User Name</th>
                                                <th scope="col" class="py-3 border-0">Event Title</th>
                                                <th scope="col" class="py-3 border-0">Ticket Status</th>
                                                <th scope="col" class="py-3 border-0 rounded-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                 $sn = 1;
                                                foreach($events as $event){
                                                    ?>
                                                          <tr data-user-id ="<?php echo $event['ticket_id'] ?>">
                                                            <td class="fw-semibold"><?php echo $sn++  ?></td>
                                                            <td><?php echo $event['user_firstname']." ".$event['user_lastname'] ?></td>
                                                            <td><?php echo $event['event_title'] ?></td>
                                                            <td><span class="badge <?php
                                                             if($event['ticket_status'] == 'active'){
                                                                    echo 'bg-success';
                                                                }elseif($event['ticket_status'] == 'inactive'){
                                                                    echo 'bg-danger';
                                                                }else{
                                                                    echo 'bg-warning';
                                                                } ?>"><?php echo $event['ticket_status'] ;?></span></td>
                                                            <td class="text-center">
                                                                <a class="btn btn-sm btn-info text-white" name="detail" href="../event.php?id=<?php echo $event['event_id'] ?>"><i class="fas fa-eye"></i> Detail</a>
                                                                
                                                                <?php
                                                                    if($event['ticket_status'] == 'active'){
                                                                        ?>
                                                                            <a class="btn btn-danger btn-sm text-white disable" type="button" name="disable" href="process/disable_process.php?id=<?php echo $event['ticket_id'] ?>"><i class="fas fa-pen"></i> Disable</a>
                                                                        <?php
                                                                    }elseif($event['ticket_status'] == 'inactive'){
                                                                        ?>
                                                                            <a class="btn btn-sm btn-success text-white enable" href="process/enable_process.php?id=<?php echo $event['ticket_id'] ?>" type="button" name="enable"><i class="fas fa-pen"></i> Enable</a>
                                                                        <?php
                                                                    }else{
                                                                        ?>
                                                                            <a class="btn btn-sm btn-success text-white enable" href="process/enable_process.php?id=<?php echo $event['ticket_id'] ?>" type="button" name="enable"><i class="fas fa-pen"></i> Enable</a>
                                                                            <a class="btn btn-danger btn-sm text-white disable" type="button" name="disable" href="process/disable_process.php?id=<?php echo $event['ticket_id'] ?>"><i class="fas fa-pen"></i> Disable</a>

                                                                        <?php
                                                                    }
                                                                ?>
                                                                
                                                                
                                                                
                                                            </td>
                                                            </tr>
                                                    <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END SECTION -->
      
        <!-- FIRST FOOTER-->
        <?php require_once "partials/footer.php"; ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/jquery.js"></script>
        <!-- END -->
    </div>
</body>
</html>