<?php
session_start();
include('config/db.php'); // Database connection
include_once 'includes/header.php'; // Navbar
?>

<div class="container my-5">
    <h2 class="mb-4 text-center">Categories</h2>

    <div class="row">
    <?php
    $cat_result = $conn->query("SELECT * FROM categories");
    if($cat_result->num_rows > 0){
        while($row = $cat_result->fetch_assoc()){
            // Image fallback
            $img = !empty($row['image']) && file_exists("assets/images/".$row['image']) ? $row['image'] : 'default.png';
            $name = htmlspecialchars($row['name']);

            echo "
            <div class='col-md-4 mb-3'>
                <div class='card'>
                    <img src='assets/images/$img' class='card-img-top' alt='$name'>
                    <div class='card-body text-center'>
                        <h5 class='card-title'>$name</h5>
                    </div>
                </div>
            </div>
            ";
        }
    } else {
        echo "<p class='text-center'>No categories found</p>";
    }
    ?>
    </div>
</div>

<?php include_once 'includes/footer.php'; // Footer ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
