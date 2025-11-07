<?php
session_start();
include('../includes/header.php'); 
include('../config/db.php');      

// Add new product
if(isset($_POST['add_product'])){
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price       = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $image       = mysqli_real_escape_string($conn, $_POST['image']); // শুধুই filename

    $query = "INSERT INTO products (name, description, price, category_id, image) 
              VALUES ('$name', '$description', '$price', '$category_id', '$image')";
    mysqli_query($conn, $query);
    header("Location: manage_product.php"); // Refresh page
    exit;
}

// Delete product
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $query = "DELETE FROM products WHERE id = $id";
    mysqli_query($conn, $query);
    header("Location: manage_product.php");
    exit;
}

// Fetch categories for dropdown
$cat_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

// Fetch all products
$prod_result = mysqli_query($conn, 
    "SELECT products.*, categories.name AS category_name 
     FROM products 
     JOIN categories ON products.category_id = categories.id 
     ORDER BY products.id DESC");
?>

<div class="container mt-4">
  <h2>Manage Products</h2>

  <!-- Add Product Form -->
  <form method="POST" action="" class="mb-4">
    <div class="mb-3">
      <label class="form-label">Product Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Price</label>
      <input type="number" step="0.01" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-select" required>
        <?php while($cat = mysqli_fetch_assoc($cat_result)) { ?>
          <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Image Filename</label>
      <input type="text" name="image" class="form-control" placeholder="e.g. product.jpg">
    </div>
    <button type="submit" name="add_product" class="btn btn-success">Add Product</button>
  </form>

  <!-- Product List -->
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Category</th>
        <th>Image</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($prod_result)) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['description']; ?></td>
          <td>৳ <?php echo $row['price']; ?></td>
          <td><?php echo $row['category_name']; ?></td>
          <td>
            <?php if($row['image'] != '') { ?>
              <img src="../assets/images/<?php echo $row['image']; ?>" width="50">
            <?php } else { echo '-'; } ?>
          </td>
          <td><?php echo $row['created_at']; ?></td>
          <td>
            <a href="manage_product.php?delete=<?php echo $row['id']; ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to delete this product?');">
               Delete
            </a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include('../includes/footer.php'); ?>
