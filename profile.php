<?php
    session_start();
    require_once "userguard.php";
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/nav.css">
    <title>Profile</title>
    <link rel="stylesheet" href="assets/css/profile.css">
    
</head>
<body>
    <div class="container-fluid cont">
        <?php 
         require_once "partials/nav.php";
         $details = $account->get_user($_SESSION['user_online']);
            if(empty($details)){
                header("Location:index.php");       
                exit;
            }
        ?>
        
        <!-- Profile Header Section -->
      

        <!-- Main Content Section -->
        <section class="profile-content bg-white mt-5 py-5">
            <div class="container">
                <div class="row g-4">
                    <!-- Tabs Navigation -->
                    <div class="col-12">
                        <ul class="nav nav-tabs profile-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="account-tab" data-bs-toggle="tab" data-bs-target="#account-pane" role="tab">Account Settings</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security-pane" role="tab">Security</button>
                            </li>
                            <!-- <li class="nav-item" role="presentation">
                                <button class="nav-link" id="preferences-tab" data-bs-toggle="tab" data-bs-target="#preferences-pane" role="tab">Preferences</button>
                            </li> -->
                        </ul>
                    </div>

                    <!-- Tab Content -->
                    <div class="col-12">
                        <div class="tab-content">
                            <!-- Account Settings Tab -->
                            <div class="tab-pane fade show active" id="account-pane" role="tabpanel">
                                <div class="profile-card">
                                    <div class="card-header">
                                        <h2 class="mb-0">Account Information</h2>
                                        <p class="text-muted small mb-0">Update your personal details</p>
                                    </div>
                                    <div class="card-body">
                                         <p id="feedback"></p>
                                        <form id="profileform">
                                            <div class="row g-4">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="firstName" class="form-label">First Name</label>
                                                        <input type="text" class="form-control form-control-lg" name="firstname" id="firstname" value="<?php echo $details['user_firstname'] ?>" placeholder="Enter first name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="lastName" class="form-label">Last Name</label>
                                                        <input type="text" class="form-control form-control-lg" name="lastname" id="lastname" value="<?php echo $details['user_lastname'] ?>" placeholder="Enter last name">
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="email" class="form-label">Email Address</label>
                                                        <input type="email" class="form-control form-control-lg" value="<?php echo $details['user_email'] ?>" disabled>
                                                        <small class="text-muted d-block mt-2">Email cannot be changed</small>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="phone" class="form-label">Phone Number</label>
                                                       <input type="tel" class="form-control form-control-lg" name="phone" value="<?php if(isset($details['user_phone'])) echo $details['user_phone']; ?>" id="phone" placeholder="+234 (555) 123-4567">
                                                    </div>
                                                </div>
                                           
                                                <div class="col-12 text-end pt-3">
                                                    <button type="submit" id="savechanges" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Tab -->
                            <div class="tab-pane fade" id="security-pane" role="tabpanel">
                                <div class="profile-card">
                                    <div class="card-header">
                                        <h2 class="mb-0">Security Settings</h2>
                                        <p class="text-muted small mb-0">Keep your account secure by updating your password regularly</p>
                                    </div>
                                    <div class="card-body">
                                         <p id="message"></p>
                                        <form id="passwordform">
                                            <div class="row g-4">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="currentPassword" class="form-label">Current Password</label>
                                                        <input type="password" name="currentpassword" class="form-control form-control-lg" id="currentpassword" placeholder="Enter your current password">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="newPassword" class="form-label">New Password</label>
                                                        <input type="password" id="newpassword" name="newpassword" class="form-control form-control-lg" id="newPassword" placeholder="Enter new password">
                                                        <small class="text-muted d-block mt-2">Minimum 8 characters, with uppercase and numbers</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="confirmpassword" class="form-label">Confirm New Password</label>
                                                        <input type="password" id="confirmpassword" name="confirmpassword" class="form-control form-control-lg" placeholder="Confirm new password">
                                                    </div>
                                                </div>
                                                <div class="col-12 text-end pt-3">
                                                    <button id="updatepassword" class="btn btn-primary">Update Password</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Preferences Tab -->
                            <!-- <div class="tab-pane fade" id="preferences-pane" role="tabpanel">
                                <div class="profile-card">
                                    <div class="card-header">
                                        <h2 class="mb-0">Preferences</h2>
                                        <p class="text-muted small mb-0">Customize your experience</p>
                                    </div>
                                    <div class="card-body">
                                        <form>
                                            <div class="row g-4">
                                                <div class="col-12">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="emailNotif" checked>
                                                        <label class="form-check-label" for="emailNotif">
                                                            <strong>Email Notifications</strong>
                                                            <br><small class="text-muted">Receive event updates and promotions</small>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="smsNotif">
                                                        <label class="form-check-label" for="smsNotif">
                                                            <strong>SMS Notifications</strong>
                                                            <br><small class="text-muted">Get time-sensitive alerts via text</small>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="twoFactor" checked>
                                                        <label class="form-check-label" for="twoFactor">
                                                            <strong>Two-Factor Authentication</strong>
                                                            <br><small class="text-muted">Extra layer of security for your account</small>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-12 pt-3">
                                                    <hr>
                                                </div>
                                                <div class="col-12 text-end pt-2">
                                                    <button type="submit" class="btn btn-primary">Save Preferences</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
         <!-- -->
     
            
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
       <script src="assets/jquery.js"></script>
    <script>
        $(document).ready(function(){
            $("#savechanges").click(function(event){

                event.preventDefault();
                let forms = document.getElementById('profileform');
                let formdata = new FormData(forms);
                $.ajax({
                    url: "process/process_updateprofile.php",
                    type: "POST",
                    data:formdata,
                    dataType:"json",
                    beforeSend:function(){},
                    success:function(rsp){
                        
                        $("#feedback").html(rsp.message);
                         $("#feedback").removeClass('alert alert-success alert-danger');
                        if(rsp.status == true){
                            $("#feedback").addClass('alert alert-success');
                        }else{
                            $("#feedback").addClass('alert alert-danger');
                        }
                    },
                    complete:function(){},
                    error:function(err){console.log(err)},
                    cache:false,
                    processData:false,
                    contentType:false,
                })
            });

             $("#updatepassword").click(function(event){

                event.preventDefault();
                let forms = document.getElementById('passwordform');
                let formdata = new FormData(forms);
                $.ajax({
                    url: "process/process_updatepassword.php",
                    type: "POST",
                    data:formdata,
                    dataType:"json",
                    beforeSend:function(){},
                    success:function(rsp){
                        
                        $("#message").html(rsp.message);
                         $("#message").removeClass('alert alert-success alert-danger');
                        if(rsp.status == true){
                            $("#message").addClass('alert alert-success');
                        }else{
                            $("#message").addClass('alert alert-danger');
                        }
                    },
                    complete:function(){},
                    error:function(err){console.log(err)},
                    cache:false,
                    processData:false,
                    contentType:false,
                })
            });
        });
  </script>
</body>
</html>
</html>


