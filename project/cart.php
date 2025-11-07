<?php
session_start();
include('config/db.php'); 
include_once('includes/header.php');  // Navbar এবং <head> tag
?>

<div class="container my-5">
    <div class="row">
        <?php
        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                ?>
                <div class="col-md-3 mb-4">
                    <div class="card shadow">
                        <img src="assets/images/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $row['name']; ?></h5>
                            <p class="card-text">Price: $<?php echo $row['price']; ?></p>
                            <p class="d-inline-flex gap-2">
                                <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapse<?php echo $row['id']; ?>" role="button" aria-expanded="false" aria-controls="collapse<?php echo $row['id']; ?>">
                                    Add to Cart
                                </a>
                                <button class="btn btn-success" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $row['id']; ?>" aria-expanded="false" aria-controls="collapse<?php echo $row['id']; ?>">
                                    Buy Now
                                </button>
                            </p>
                            <div class="collapse mt-3" id="collapse<?php echo $row['id']; ?>">
                                <div class="card card-body">
                                    Added <?php echo $row['name']; ?> to cart!
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No products found.</p>";
        }
        ?>
    </div>
</div>

<?php 
   include('includes/footer.php'); // Footer include
   ?>
