<?php
    session_start();
     require_once "userguard.php";
      require_once "classes/Ticket.php";
    require_once "classes/Event.php";

    $t = new Ticket;
    $e = new Event;
    $tickettype = $t->select_tickettype();
    $eventcategory = $e->display_event_category();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="nav.css">
    <title>Create Ticket</title>
    <link rel="stylesheet" href="assets/css/createevent.css">
    
</head>
<body>
    <div class="container-fluid">
        <?php
         require_once "partials/nav.php"; 
        $states = $account->select_state();
        ?>
        <div class="container-fluid">
          
            <div class="row">
                <div class="col-12 col-sm-11 col-md-8 col-lg-8 mx-auto">
                        <h1>Create Event</h1>
                    <form class="form p-3 shadow event-form-card" id="ticketform" enctype="multipart/form-data">
                        <div class="row event-details-row">
                            <div class="col-12">
                            
                                
                                <div class="mb-3">
                                    <label class="form-label">Event Name</label>
                                    <input type="text" name="eventname" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Event Description</label>
                                    <textarea name="eventdesc" class="form-control" rows="4"></textarea>
                                </div>

                                <div class="row gx-2 gx-md-3">
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Event Date</label>
                                            <input type="date" class="form-control" id="eventdate" name="eventdate"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Event Start-time</label>
                                            <input type="time" name="eventst" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Event End-time</label>
                                            <input type="time" name="eventet" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Event Category</label>
                                    <select class="form-select" id="categories" name="categories">
                                        <option selected>Choose Event Category</option>
                                        <?php
                                            foreach($eventcategory as $event){
                                                ?>
                                                    <option value="<?php echo $event["category_id"];  ?>"><?php echo $event["category_name"];  ?></option>
                                                <?php
                                            }
                                        ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="Imagepicture">Add Event Banner</label>
                                    <input type="file" class="form-control" id="Imagepicture" name="Imagepicture" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-12">
                                <h4 class="mb-4">Ticket Information</h4>

                                <div class="row gx-2 gx-md-3">
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Ticket Category</label>
                                            <select class="form-select" id="ticket_type" name="ticket_type">
                                                <option selected>Choose Ticket Category</option>
                                                <?php
                                                    foreach($tickettype as $ticket){
                                                        ?>
                                                            <option value="<?php echo $ticket["ticket_typeid"];  ?>"><?php echo $ticket["ticket_typename"];  ?></option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Ticket Price</label>
                                            <input type="number" name="ticket_price" id="ticket_price" class="form-control" step="0.01">
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Ticket Quantity</label>
                                            <input type="number" name="ticket_qty" id="ticket_qty" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-12">
                                <h4 class="mb-4">Venue Information</h4>

                                <div class="mb-3">
                                    <label class="form-label">Venue Name</label>
                                    <input type="text" name="venuename" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Venue Address</label>
                                    <input type="text" name="venueaddress" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Venue State</label>
                                    <select class="form-select" id="state" name="venuestate">
                                        <option selected value="">Choose venue state</option>
                                        <?php
                                            foreach($states as $value){
                                                ?>
                                                    <option value="<?php echo $value["state_id"];  ?>"><?php echo $value["state_name"];  ?></option>  
                                                <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <p id="feedback"></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-success w-100" name="ticketbtn" id="ticketbtn">Submit Event</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    


      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      <script src="assets/jquery.js"></script>
      <script>
        $(function(){
                $("#ticketbtn").click(function(event){
               event.preventDefault();
                var forms = document.getElementById("ticketform");
                var formData = new FormData(forms);

                $.ajax({
                    url:"process/process_createevent.php",
                    type: "POST",
                    data:formData,
                    dataType:"json",
                    beforeSend:function(){},
                    success:function(res){ 
                       $("#feedback").html(res.message);
                           $("#feedback").removeClass('alert alert-success alert-danger');
                        if(res.status == true){
                            $("#feedback").addClass('alert alert-success');
                            window.location.href="dashboard.php";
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
            })
        })

      </script>
    </div>
</body>
</html>


