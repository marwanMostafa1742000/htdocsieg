<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    $stmt = $pdo->prepare("INSERT INTO leads (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $message]);
    
    $lead = ['name' => $name, 'email' => $email, 'phone' => $phone, 'message' => $message];
    sendLeadNotification($lead);
    
    header('Location: contact.php?success=1');
    exit;
} else {
    header('Location: contact.php');
    exit;
}
?>