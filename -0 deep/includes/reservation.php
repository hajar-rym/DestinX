<?php
require_once 'includes/config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$voyage_id = isset($_GET['voyage_id']) ? $_GET['voyage_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM voyages WHERE id = ?");
$stmt->execute([$voyage_id]);
$voyage = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$voyage) {
    header("Location: explore.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $number_of_people = $_POST['number_of_people'];
    $total_price = $voyage['price'] * $number_of_people;
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("INSERT INTO reservations (user_id, voyage_id, number_of_people, total_price, status) VALUES (?, ?, ?, ?, 'pending')");
    
    if($stmt->execute([$user_id, $voyage_id, $number_of_people, $total_price])) {
        $reservation_id = $pdo->lastInsertId();
        header("Location: payment.php?reservation_id=" . $reservation_id);
        exit();
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Book Your Trip</h4>
                </div>
                <div class="card-body">
                    <h5><?php echo htmlspecialchars($voyage['destination']); ?></h5>
                    <p class="text-muted">$<?php echo number_format($voyage['price'], 2); ?> per person</p>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Number of Travelers</label>
                            <input type="number" name="number_of_people" class="form-control" min="1" max="<?php echo $voyage['available_seats']; ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Proceed to Payment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>