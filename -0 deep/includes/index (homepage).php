<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM voyages ORDER BY id DESC LIMIT 3");
$featured_voyages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero-section">
    <div class="container text-center text-white">
        <h1 class="display-3 fw-bold">Discover Your Next Adventure</h1>
        <p class="lead">Explore the world's most beautiful destinations with TravelHub</p>
        <a href="explore.php" class="btn btn-primary btn-lg mt-3">Start Exploring <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<section class="search-section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Search Your Perfect Trip</h3>
                        <form action="explore.php" method="GET">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <input type="text" name="search" class="form-control form-control-lg" placeholder="Where do you want to go?">
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="featured-section py-5">
    <div class="container">
        <h2 class="text-center mb-5">Featured Destinations</h2>
        <div class="row">
            <?php foreach($featured_voyages as $voyage): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo $voyage['image_url']; ?>" class="card-img-top" alt="<?php echo $voyage['destination']; ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($voyage['destination']); ?></h5>
                        <p class="card-text"><?php echo substr(htmlspecialchars($voyage['description']), 0, 100); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary">$<?php echo number_format($voyage['price'], 2); ?></span>
                            <a href="voyage-details.php?id=<?php echo $voyage['id']; ?>" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>