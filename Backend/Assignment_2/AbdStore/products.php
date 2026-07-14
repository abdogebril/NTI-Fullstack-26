<?php

session_start();
require_once 'includes/functions.php';

$pageTitle = "All Products";

// Get the products associative array: $products["Product Name"] = ["price"=>.., "img"=>.., "desc"=>..]
$products = getProducts();

include 'includes/header.php';
include 'includes/navbar.php';
?>

    <section class="py-5 bg-light-section">
        <div class="container">
            <h2 class="text-center font-weight-bold mb-2">All Products</h2>
            <p class="text-center text-muted mb-5">Browse our full collection of quality products.</p>

            <div class="row">
                <?php foreach ($products as $name => $values): ?>
                    <div class="col-sm-6 col-md-4 mb-4">
                        <div class="card product-card h-100">
                            <img src="<?php echo e($values['img']); ?>" class="card-img-top" alt="<?php echo e($name); ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo e($name); ?></h5>
                                <p class="card-text text-muted flex-grow-1"><?php echo e($values['desc']); ?></p>
                                <p class="h5 text-primary mb-3">$<?php echo e($values['price']); ?></p>
                                <button type="button" class="btn btn-outline-primary rounded-pill mt-auto">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
