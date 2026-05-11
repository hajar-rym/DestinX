<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM voyages WHERE destination LIKE ? OR description LIKE ?";
$params = ["%$search%", "%$search%"];
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$voyages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Explore Our Destinations</h2>
    
    <div class="row">
        <?php foreach($voyages as $voyage): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?php echo $voyage['image_url']; ?>" class="card-img-top" alt="<?php echo $voyage['destination']; ?>" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($voyage['destination']); ?></h5>
                    <p class="card-text"><?php echo substr(htmlspecialchars($voyage['description']), 0, 120); ?>...</p>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="h4 text-primary">$<?php echo number_format($voyage['price'], 2); ?></span>
                        <span class="text-muted"><i class="far fa-calendar-alt"></i> <?php echo $voyage['duration']; ?> days</span>
                    </div>
                    <a href="voyage-details.php?id=<?php echo $voyage['id']; ?>" class="btn btn-primary w-100">View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>