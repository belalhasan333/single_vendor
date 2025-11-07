<?php 
// Session 
session_start(); 

//  Database ও Header include
include('config/db.php'); 
include('includes/header.php'); 

// Category
if(isset($_GET['cat'])){
    $cat_id = intval($_GET['cat']);  //  intval()
    $query = "SELECT * FROM products WHERE category_id = $cat_id";
} else {
    $query = "SELECT * FROM products";
}

$result = mysqli_query($conn, $query);
?>

<!-- Main Content -->
<div class="container mt-4">
  <div class="row">
    <?php 
    
    if(mysqli_num_rows($result) > 0){
      while($row = mysqli_fetch_assoc($result)) { ?>
        <div class="col-md-3 mb-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" 
                 class="card-img-top" 
                 alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
              <p class="card-text">৳ <?php echo htmlspecialchars($row['price']); ?></p>
              <!-- Add to Cart  -->
              <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="btn btn-primary">Add to Cart</a>
            </div>
          </div>
        </div>
      <?php } 
    } else {
      echo "<p class='text-center mt-5'> No product found.</p>";
    }
    ?>





  </div>
</div>

<?php include('includes/footer.php'); ?>
