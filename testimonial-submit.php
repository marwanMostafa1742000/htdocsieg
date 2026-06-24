<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'name' => htmlspecialchars(trim($_POST['name'])),
        'position' => htmlspecialchars(trim($_POST['position'])),
        'company' => htmlspecialchars(trim($_POST['company'])),
        'content' => htmlspecialchars(trim($_POST['content'])),
        'rating' => intval($_POST['rating'])
    ];
    
    if (addSubmittedTestimonial($data)) {
        header('Location: testimonials.php?success=1');
    } else {
        header('Location: testimonials.php?error=1');
    }
    exit;
} else {
    header('Location: testimonials.php');
    exit;
}
?>