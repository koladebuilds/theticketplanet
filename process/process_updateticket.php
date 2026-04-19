<?php
    session_start();
    require_once "../userguard.php";
    require_once "../classes/Sanitize.php";
    require_once "../classes/Ticket.php";
  
    

    $t = new Ticket;
    
    $eventtitle = Sanitize::clean($_POST['eventname']);
    $eventdescription = Sanitize::clean($_POST['eventdesc']);
    $eventdate = $_POST['eventdate'];
    $eventcategory = $_POST['categories'];
    $eventstarttime = $_POST['eventst'];
    $eventendtime = $_POST['eventet'];
    $venuename =  Sanitize::clean($_POST['venuename']);
    $venueaddress =  Sanitize::clean($_POST['venueaddress']);
    $venuestateid = $_POST['venuestate'];
    $tickettypes = $_POST['ticket_type'];
    $ticketprice = $_POST['ticket_price'];
    $ticketqty = $_POST['ticket_qty'];
    $ticket_id = $_POST['ticket_id'];
    $venue_id = $_POST['venue_id'];
    $event_id = $_POST['event_id'];

 


     if(empty($eventtitle) || empty($eventdescription) || empty($eventdate) || empty($eventstarttime) || empty($eventendtime) || empty($venuename) || empty($venuestateid) || empty($tickettypes) || empty($ticketprice) || empty($ticketqty) || empty($ticket_id)){
            $response = [
            "status" => false, 
            "message" => "All fields are required"
        ];
        echo json_encode($response);
        exit();
    }

       $eventdate = $_POST['eventdate'];
    
  
    $format = 'Y-m-d';
    $EventDate = DateTime::createFromFormat($format, $eventdate);

   
    if (!$EventDate || $EventDate->format($format) !== $eventdate) {
        $response = [
            "status" => false,
            "message" => "Invalid date format. Please use YYYY-MM-DD."
        ];
        echo json_encode($response);
        exit();
    }

    $EventDate->setTime(0, 0, 0);
    $today = new DateTime('today');

    if ($EventDate < $today) {
        $response = [
            "status" => false,
            "message" => "The event date cannot be in the past."
        ];
        echo json_encode($response);
        exit();
    }

    

    if(strlen($eventdescription) < 50){
        $response = [
            "status" => "fail",
            "message" => "Event description cannot be less than 50 characters"
        ];
        echo json_encode($response);
        exit();
    }

    

    $updated = $t->update_full_ticket_data($venue_id, $venuename, $venueaddress, $venuestateid,$event_id, $eventtitle, $eventdescription, $eventcategory, $eventdate, $eventstarttime, $eventendtime,$ticket_id, $tickettypes, $ticketprice, $ticketqty);

    
    if(($updated)  == true){
        $response = [
            "status" => true,
            "message" => "ticket Updated",
        ];
        echo json_encode($response);
        exit;
    }else{
         $response = [
            "status" => false,
            "message" => "not able to Update ticket currently",
        ];
        echo json_encode($response);
        exit;
    }



   
?>