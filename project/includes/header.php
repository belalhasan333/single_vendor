<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Navber section</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <img src="assets/images/cart.jpg" alt="images" width="70" height="85">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav mx-auto" id="navber">
    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    <a class="nav-link <?php if($current_page=='index.php') echo 'active'; ?>" href="index.php">Home</a>
    <a class="nav-link <?php if($current_page=='category.php') echo 'active'; ?>" href="category.php">Categories</a>
    <a class="nav-link <?php if($current_page=='product.php') echo 'active'; ?>" href="product.php">Products</a>
    <a class="nav-link <?php if($current_page=='cart.php') echo 'active'; ?>" href="cart.php">Cart</a>
    <a class="nav-link <?php if($current_page=='order.php') echo 'active'; ?>" href="order.php">Order</a>
      </div>
    </div>
  </div>
</nav>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>