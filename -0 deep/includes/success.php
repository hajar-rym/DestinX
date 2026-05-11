<?php
require_once 'includes/config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$reservation_id = isset($_GET['reservation_id']) ? $_GET['reservation_id'] : 0;

$stmt = $pdo->prepare("
    SELECT r.*, v.destination, v.start_date, v.end_date 
    FROM reservations r 
    JOIN voyages v ON r.voyage_id = v.id 
    WHERE r.id = ? AND r.user_id = ?
");
$stmt->execute([$reservation_id, $_SESSION['user_id']]);
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow text-center">
                <div class="card-body py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    <h3 class="card-title text-success">Payment Successful!</h3>
					<p class="card-text">Thank you for booking your trip to <?php echo htmlspecialchars($reservation['destination']); ?>. Your reservation is confirmed.</p>
					