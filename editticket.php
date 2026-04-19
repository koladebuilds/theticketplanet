<?php session_start(); 
    require_once "userguard.php";
    require_once "classes/Ticket.php";
    require_once "classes/Event.php";

     $eventid = $_GET['id'];
  
    if(empty($eventid)){
        header("location:index.php");
        exit;
    }
    $e = new Event;  
    $availableevents =  $e ->allevents();
    $all_ids = array_column($availableevents, 'event_id'); 
    if (!in_array($eventid, $all_ids)) {
    header("location:index.php");
    exit;
    }

       $details = $e->select_eachevents($eventid);
        foreach ($details as $dee){
    
            $eventowner = $dee['event_userid'];
                if(($_SESSION['user_online'] != $eventowner)){
                    header("location:index.php");
                }
        }
           
     $t = new Ticket;
    $tickettype = $t->select_tickettype();
    $eventcategory = $e->display_event_category();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- online bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- online fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600&display=swap" rel="stylesheet">
    <title>Welcome Back | TicketPlanet</title>
    <link rel="stylesheet" href="assets/css/editticket.css">
    <link rel="stylesheet" href="assets/css/nav.css">
    
</head>
<body>
<?php
    require_once "partials/nav.php";
     $states = $account->select_state();
?>
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
              <form id="ticketform">
            <div class="row eventrow">
                <div class="col-md-12">
                            
                            <div class="mb-1">
                                <label>Event Name</label>
                                <input type="text" name="eventname"  id="eventname"class="form-control">
                                <input type="hidden" name="ticket_id" id="ticket_id">
                                <input type="hidden" name="event_id" id="event_id">
                                <input type="hidden" name="venue_id" id="venue_id">
                            </div>

                            <div class="mb-1">
                                <label>Event Description</label>
                                <textarea name="eventdesc" class="form-control" style="height:100px;" id="eventdesc"></textarea>
                            </div>
                </div>
                <div class="col-md-4">
                            <div class="mb-1">
                                <label>Event Date</label>
                                <input type="date" class="form-control" id="eventdate" name="eventdate"/>
                            </div>
                </div>
                <div class="col-md-4">
                        <div class="mb-1">
                            <label>Event Start-time</label>
                            <input type="time" name="eventst" id="eventst" class="form-control">
                        </div>
                </div>
                <div class="col-md-4">
                        <div class="mb-1">
                            <label>Event End-time</label>
                            <input type="time" name="eventet" id="eventet" class="form-control">
                        </div>
                </div>
                <div class="col-md-12">
                        <div class="mb-1">
                                <select  class="form-select" aria-label="" id="categories" name="categories">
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

                        <!-- <div class="mb-1">
                            <label for="Imagepicture">Add Event Banner</label>
                            <input type="file" class="form-control w-auto" id="Imagepicture" name="Imagepicture" accept="image/*">
                        </div> -->
            </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="mb-1">
                        <select class="form-select" aria-label="" id="ticket_type" name="ticket_type">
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
                <div class="col-md-6">
                        <div class="mb-1">
                        <label>Ticket Price</label>
                        <input type="number" name="ticket_price" id="ticket_price" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                        <div class="mb-1">
                        <label>Ticket Quantity</label>
                        <input type="number" name="ticket_qty" id="ticket_qty" class="form-control">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                
                        <div class="mb-1">
                            <label>Venue Name</label>
                            <input type="text" name="venuename" id="venuename" class="form-control">
                        </div>

                        <div class="mb-1">
                            <label>Venue Address</label>
                            <input type="text" name="venueaddress" id="venueaddress" class="form-control">
                        </div>

                        <div class="mb-1">
                            <select class="form-select" aria-label="" id="state" name="venuestate">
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

                        
                        <div>
                            <p id="feedback"></p>
                        </div>
                        <div class="mb-3 col-md-12">
                            <button type="button" class="btn btn-success mb-2 col-md-12" name="ticketbtn" id="ticketbtn">Update Ticket</button>
                        </div>    
                
                </div>
            </div>
        </div>
        </form>
        </div>
    </div>
</div>




<?php
    require_once "partials/footer.php";
?>
     <script src="assets/jquery.js"></script>
        <script>
             $(document).ready(function(){
                const urlParams = new URLSearchParams(window.location.search);
                const ticket_id = urlParams.get('id');
              
            if(ticket_id){
                 $.ajax({
                    url:"process/process_fetch_ticket.php",
                    type:"POST",
                    data:{
                        ticket_id:ticket_id,
                    },
                    dataType:"json",
                    success:function(data){
                        $("#ticket_id").val(data.ticket_id);
                        $("#event_id").val(data.event_id);
                        $("#venue_id").val(data.venue_id);
                        $("#eventname").val(data.event_name);
                        $("#eventdesc").val(data.event_desc);
                        $("#eventdate").val(data.event_date);
                        $("#eventst").val(data.event_start);
                        $("#eventet").val(data.event_end);
                        $("#categories").val(data.category_id);
                        $("#ticket_type").val(data.ticket_typeid);
                        $("#ticket_price").val(data.ticket_price);
                        $("#ticket_qty").val(data.ticket_qty);
                        $("#venuename").val(data.venue_name);
                        $("#venueaddress").val(data.venue_address);
                        $("#state").val(data.state_id);
                       
                    },
                    complete:function(){},
                    error:function(err){console.log(err)},
                    cache:false,
                });
            }
               
            })



               $(function(){
                $("#ticketbtn").click(function(event){
               event.preventDefault();
                var forms = document.getElementById("ticketform");
                var formData = new FormData(forms);

                $.ajax({
                    url:"process/process_updateticket.php",
                    type: "POST",
                    data:formData,
                    dataType:"json",
                    beforeSend:function(){},
                    success:function(res){ 
                        console.log(res);
                       $("#feedback").html(res.message);
                           $("#feedback").removeClass('alert alert-success alert-danger');
                        if(res.status == true){
                            $("#feedback").addClass('alert alert-success');
                             window.location.href="event.php?id=<?php echo $eventid ?>"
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>


