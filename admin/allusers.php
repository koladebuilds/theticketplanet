<?php
    session_start();
    require_once "admin_guard.php";
    require_once "classes/User.php";
 
   $user = new User;
    $allusers = $user->select_all_users();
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
                        <h2 class="fw-bold mb-4">List of All Users</h2>
                        <div class="card border-0 shadow rounded-4">
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <p id="feedback"> </p>
                                    <table class="table table-hover align-middle">
                                        <thead class="bg-light">
                                            <tr>
                                                <th scope="col" class="py-3 border-0 rounded-start">S/N</th>
                                                <th scope="col" class="py-3 border-0">User Name</th>
                                                <th scope="col" class="py-3 border-0">User Phone</th>
                                                <th scope="col" class="py-3 border-0">User Created At</th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                 $sn = 1;
                                                foreach($allusers as $user){
                                                    ?>
                                                          <tr data-user-id ="<?php echo $user['user_id'] ?>">
                                                            <td class="fw-semibold"><?php echo $sn++  ?></td>
                                                            <td><?php echo $user['user_firstname']." ".$user['user_lastname'] ?></td>
                                                            <td><?php echo $user['user_phone'] ?></td>
                                                            <td><?php echo $user['user_createdat'] ?></td>
                                                            <td><span class=" status-cell badge <?php
                                                             if($user['user_status'] == 'active'){
                                                                    echo 'bg-success';
                                                                }elseif($user['user_status'] == 'suspended'){
                                                                    echo 'bg-danger';
                                                                }else{
                                                                    echo 'bg-warning';
                                                                } ?>"><?php echo $user['user_status'] ;?></span></td>
                                                            <td class="action-cell text-center">        
                                                                <?php
                                                                    if($user['user_status'] == 'active'){
                                                                        ?>
                                                                            <button class="btn btn-danger btn-sm text-white disable" type="button" name="disable"><i class="fas fa-pen"></i>Disable</button>
                                                                        <?php
                                                                    }elseif($user['user_status'] == 'suspended'){
                                                                        ?>
                                                                            <button class="btn btn-sm btn-success text-white enable" type="button" name="enable"><i class="fas fa-pen"></i> Enable</button>
                                                                        <?php
                                                                    }else{
                                                                        ?>
                                                                            <button class="btn btn-sm btn-success text-white enable" type="button" name="enable"><i class="fas fa-pen"></i> Enable</button>
                                                                            <button class="btn btn-danger btn-sm text-white disable" type="button" name="disable"><i class="fas fa-pen"></i> Disable</button>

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
        <script>
            class UserStatusManager{ 
   
                constructor() {
                    this.init();
                }

                init() {
                    $('tbody').on('click', '.enable, .disable', (e) => {
                        e.preventDefault();
                        const $clickedBtn = $(e.currentTarget);
                        const $row = $clickedBtn.closest('tr');

                        const userId = $row.data('user-id');
                        const isEnabling = $clickedBtn.hasClass('enable');

                        const newStatus = isEnabling ? 'active' : 'suspended';
                        const targetUrl = isEnabling ? 'process/enable_user_process.php' : 'process/suspend_user_process.php';

                        this.updateStatus(targetUrl, $row, newStatus, userId);
                    });
                }

                updateStatus(targetUrl, $row, newStatus, userId) {
                    const $actionContainer = $row.find('.action-cell');
                    const $button = $actionContainer.find('.btn');
                    const $badge = $row.find('.status-cell');
                    
                    const originalBtnHtml = $button.html();
                    $button.text('Processing...'); 

                    $.ajax({
                        url: targetUrl,
                        type: "POST",
                        data: { id: userId },
                        dataType: "json", 
                        success: (res) => {
                            console.log(res);
                            
                            if (res.status == true || res.status === "true") {
                                //$('#feedback').text(res.message || "Status updated").addClass('text-success').removeClass('text-danger');
                                this.updateRowUI($row, newStatus);
                            } else {
                               //$('#feedback').text(res.message || "Update failed").addClass('text-danger').removeClass('text-success');
                                $button.html(originalBtnHtml); 
                            }
                        },
                        error: (err) => {
                            console.log('AjaxError:', err);
                            alert("A server error occurred.");
                            $button.html(originalBtnHtml); 
                        }
                    });
                }

                updateRowUI($row, newStatus) {
                    const $badgeContainer = $row.find('.status-cell');
                    const $button = $row.find('.action-cell .btn'); 

                    if (newStatus === 'active') {
                        $badgeContainer.removeClass('bg-danger bg-warning').addClass('bg-success').text('active');
                        $button.removeClass('btn-success enable').addClass('btn-danger disable').html('<i class="fas fa-pen"></i> Disable');
                    } else {
                        $badgeContainer.removeClass('bg-success bg-warning').addClass('bg-danger').text('suspended');
                        $button.removeClass('btn-danger disable').addClass('btn-success enable').html('<i class="fas fa-pen"></i> Enable');
                    }
                }
    }

    $(document).ready(function() {
        const statusManager = new UserStatusManager();
    });

        </script>
    </div>
</body>
</html>