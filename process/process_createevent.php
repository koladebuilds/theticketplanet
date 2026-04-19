<?php
    session_start();
     require_once "../userguard.php";
    require_once "../classes/Sanitize.php";
    require_once "../classes/Venue.php";
    require_once "../classes/Ticket.php";
    require_once "../classes/Event.php";
   
    

    $v = new Venue;
    $t = new Ticket;
    $e = new Event;

    if(!isset($_SESSION['user_online'])){
        $response = [
            "status" => false, 
            "message" => "invalid Access"
        ];
        echo json_encode($response);
        exit();
    }


  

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

     if(empty($eventtitle) || empty($eventdescription) || empty($eventdate) || empty($eventstarttime) || empty($eventendtime) || empty($venuename) || empty($venuestateid) || empty($tickettypes) || empty($ticketprice) || empty($ticketqty)){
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
            "message" => "Event description cannot be less than 50"
        ];
        echo json_encode($response);
        exit;
    }

    if(!isset($_FILES['Imagepicture'])){
         $response = [
        "status" => false,
        "message" => "You must select a file"
    ];
    echo json_encode($response);
    exit;
    }

   

   
    $fname = $_FILES["Imagepicture"]["name"];
    $ferror = $_FILES["Imagepicture"]["error"];
    $ftemp = $_FILES["Imagepicture"]["tmp_name"];
    $fsize=$_FILES['Imagepicture']['size'];

    if($ferror){
        $response = [
        "status" => false,
        "message" => "Please Upload a valid file"
        ];
        echo json_encode($response);
        exit;

    
    }

    $max_size=5*1024*1024;

    if($fsize>$max_size) {
       $response = [
        "status" => false,
        "message" => "File is too large. Maximum accepted is 5mb"
        ];
        echo json_encode($response);
        exit;

    }

    $allowed=['png','jpg','jpeg'];
    $user_ext=strtolower(pathinfo($fname,PATHINFO_EXTENSION));

    if(!in_array($user_ext,$allowed)) {
      $response = [
        "status" => false,
        "message" => "Only image with extension png, jpg, gif and jpeg are allowed"
    ];
    echo json_encode($response);
    exit;

    }

    $unique_filename=uniqid("ticketplanet_").time().".".$user_ext;
    $destination = "uploads/$unique_filename";
    $res=move_uploaded_file($ftemp,"../$destination");

    if(!$res){
      $response = [
        "status" => false,
        "message" => "Unable to upload image"
    ];
    echo json_encode($response);
    exit;
    }


   

    $venuedetails = $v-> insert_venuedetails($venuename, $venueaddress,$venuestateid );
    $eventdetails = $e->insert_eventdetails($_SESSION['user_online'], $venuedetails,  $eventtitle , $eventdescription, $eventcategory, $eventdate, $eventstarttime, $eventendtime, $destination);
    $ticketdetails = $t->insert_ticket($_SESSION['user_online'], "pending", $tickettypes,$eventdetails, $ticketprice, $ticketqty );

   

    if(($eventdetails && $venuedetails && $ticketdetails)  == true){
        $response = [
            "status" => true,
            "message" => "ticket created",
        ];
        echo json_encode($response);
        exit;
    }else{
         $response = [
            "status" => false,
            "message" => "not able to create ticket currently",
        ];
        echo json_encode($response);
        exit;
    }





