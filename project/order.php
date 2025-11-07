<?php 

session_start(); 


include('config/db.php'); 
include('includes/header.php'); 


if(isset($_POST['place_order'])){
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment  = mysqli_real_escape_string($conn, $_POST['payment']);

    // tatal price calculation
    $total = 0;
    if(!empty($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $item){
            $total += $item['price'] * $item['qty'];
        }
    }

    
    if(empty($_SESSION['cart'])){
        echo "<div class='alert alert-warning text-center mt-3'>Your cart is empty!</div>";
    } else {
        //  Order 
        $query = "INSERT INTO orders (customer_name, customer_address, customer_phone, payment_method, total_amount) 
                  VALUES ('$name', '$address', '$phone', '$payment', '$total')";
        if(mysqli_query($conn, $query)){
            echo "<div class='alert alert-success text-center mt-3'>Order has been successfully placed!</div>";
            
            $_SESSION['cart'] = [];
        } else {
            echo "<div class='alert alert-danger text-center mt-3'>Order could not be placed!</div>";
        }
    }
}
?>

<!-- ✅ Checkout Form UI -->
<div class="container mt-4">
  <h2>Checkout</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Phone Number</label>
      <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Payment Method</label>
      <select name="payment" class="form-select" required>
        <option value="Cash on Delivery">Cash on Delivery</option>
        <option value="Bkash">Bkash</option>
        <option value="Nagad">Nagad</option>
      </select>
    </div>
    <button type="submit" name="place_order" class="btn btn-success">Place Order</button>
  </form>
</div>

<?php include('includes/footer.php'); ?>
