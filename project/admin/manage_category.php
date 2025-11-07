<?php
session_start(); // Start session for admin login
include('../includes/header.php'); // Include header from includes folder
include('../config/db.php');       // Include database connection

// Add new category
if(isset($_POST['add_category'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $query = "INSERT INTO categories (name) VALUES ('$name')";
    mysqli_query($conn, $query);
    header("Location: manage_category.php"); // Refresh page after adding
    exit;
}

// Delete category
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $query = "DELETE FROM categories WHERE id = $id";
    mysqli_query($conn, $query);
    header("Location: manage_category.php"); // Refresh page after deletion
    exit;
}

// Fetch all categories
$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>

<div class="container mt-4">
  <h2>Manage Categories</h2>

  <!-- Add Category Form -->
  <form method="POST" action="" class="mb-4">
    <div class="mb-3">
      <label class="form-label">Category Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <button type="submit" name="add_category" class="btn btn-success">Add Category</button>
  </form>

  <!-- Category List -->
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Category Name</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['created_at']; ?></td>
          <td>
            <!-- Delete link -->
            <a href="manage_category.php?delete=<?php echo $row['id']; ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to delete this category?');">
               Delete
            </a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include('../includes/footer.php'); // Include footer from includes folder ?>
