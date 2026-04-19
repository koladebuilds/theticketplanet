<?php
session_start();
require_once "../userguard.php"; 
require_once "../classes/Ticket.php";

header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['token'])) {
    
    $token = $_POST['token'];
    $t = new Ticket;
    
   
    $qrMarkup = $t->generate_qr_markup($token);

    if ($qrMarkup) {
        $response = [
            'status' => 'success',
            'qr_html' => '<img src="' . $qrMarkup . '" alt="QR Code" class="img-fluid" />'
        ];
        echo json_encode($response);
        exit;
    }
}

$response = [
    'status' => 'error',
    'message' => 'Invalid ticket request.'
];
echo json_encode($response);
exit;
?>