<?php 
session_start(); // Start session if you are using admin login
include('../includes/header.php'); // Include header from includes folder
include('../config/db.php');       // Include database connection
?>

<?php
// Total categories
$cat_query = "SELECT COUNT(*) AS total_cat FROM categories";
$cat_result = mysqli_query($conn, $cat_query);
$cat_row = mysqli_fetch_assoc($cat_result);

// Total products
$prod_query = "SELECT COUNT(*) AS total_prod FROM products";
$prod_result = mysqli_query($conn, $prod_query);
$prod_row = mysqli_fetch_assoc($prod_result);

// Total orders
$order_query = "SELECT COUNT(*) AS total_order FROM orders";
$order_result = mysqli_query($conn, $order_query);
$order_row = mysqli_fetch_assoc($order_result);

// Total income (sum of all orders)
$income_query = "SELECT SUM(total_amount) AS total_income FROM orders";
$income_result = mysqli_query($conn, $income_query);
$income_row = mysqli_fetch_assoc($income_result);
?>

<div class="container mt-4">
  <h2>Admin Dashboard</h2>
  <div class="row">
    <div class="col-md-3">
      <div class="card text-center bg-light mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Categories</h5>
          <p class="card-text"><?php echo $cat_row['total_cat']; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center bg-light mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Products</h5>
          <p class="card-text"><?php echo $prod_row['total_prod']; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center bg-light mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Orders</h5>
          <p class="card-text"><?php echo $order_row['total_order']; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center bg-light mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Income</h5>
          <p class="card-text">৳ <?php echo $income_row['total_income'] ?? 0; ?></p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('../includes/footer.php'); // Include footer from includes folder ?>
