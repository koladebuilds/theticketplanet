<?php 
    session_start();
    require_once "../userguard.php";
    require_once "../classes/Ticket.php";
    $t = new Ticket;

    $id = $_POST['ticket_id'];
    

    $fetchedData = $t->show_user_ticket_data($id);
 
    if($fetchedData){
    $response = [
        "ticket_id" => $fetchedData['ticket_id'],
        "event_id" => $fetchedData['event_id'],
        "venue_id" => $fetchedData['venue_id'],
        "event_name" => $fetchedData['event_title'],
        "event_desc" => $fetchedData['event_description'],
        "event_date" => $fetchedData['event_date'],
        "event_start" => $fetchedData['event_starttime'],
        "event_end" => $fetchedData['event_endtime'],
        "category_id" => $fetchedData['event_categoryid'],
        "ticket_typeid" => $fetchedData['ticket_typeid'],
        "ticket_price" => $fetchedData['ticket_amount'],
        "ticket_qty" => $fetchedData['ticket_qtyavailable'],
        "venue_name" => $fetchedData['venue_name'],
        "venue_address" => $fetchedData['venue_address'],
        "state_id" => $fetchedData['venue_state_id'],
        // "image_banner" => $fetchedData['event_banner']
    ];

    echo json_encode($response);
    exit;
} else {
    echo json_encode(["error" => "Ticket not found"]);
    exit;
}
?>
