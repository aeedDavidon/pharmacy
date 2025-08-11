<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:user_login.php');
};

if(isset($_POST['delete'])){
   $cart_id = $_POST['cart_id'];
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
   $delete_cart_item->execute([$cart_id]);
}

if(isset($_GET['delete_all'])){
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
   $delete_cart_item->execute([$user_id]);
   header('location:cart.php');
}

if(isset($_POST['update_qty'])){
   $cart_id = $_POST['cart_id'];
   $qty = $_POST['qty'];
   $qty = filter_var($qty, FILTER_SANITIZE_STRING);
   $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?");
   $update_qty->execute([$qty, $cart_id]);
   $message[] = 'cart quantity updated';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shopping Cart</title>

   <link rel="icon" type="image/png" href="images/Okolowhite-icon.png">

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <!-- Custom CSS (optional for minor tweaks) -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- Shopping Cart Section -->
<section class="py-5">
   <div class="container">
      <h3 class="text-center mb-4">Shopping Cart</h3>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
         <?php
         $grand_total = 0;
         $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
         $select_cart->execute([$user_id]);
         if($select_cart->rowCount() > 0){
            while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
         ?>
         <div class="col">
            <form action="" method="post" class="card h-100">
               <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>">
               <div class="card-img-top position-relative">
                  <img src="uploaded_img/<?= $fetch_cart['image']; ?>" class="img-fluid" alt="<?= $fetch_cart['name']; ?>">
                  <a href="quick_view.php?pid=<?= $fetch_cart['pid']; ?>" class="btn btn-outline-light position-absolute top-0 end-0 m-2">
                     <i class="fas fa-eye"></i>
                  </a>
               </div>
               <div class="card-body">
                  <h5 class="card-title"><?= $fetch_cart['name']; ?></h5>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                     <div class="price fs-5">₦<?= $fetch_cart['price']; ?>/-</div>
                     <div class="input-group w-50">
                        <input type="number" name="qty" class="form-control" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="<?= $fetch_cart['quantity']; ?>">
                        <button type="submit" class="btn btn-outline-primary" name="update_qty">
                           <i class="fas fa-edit"></i>
                        </button>
                     </div>
                  </div>
                  <div class="sub-total fs-6">Sub Total: <span>₦<?= $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>/-</span></div>
               </div>
               <div class="card-footer">
                  <input type="submit" value="Delete Item" class="btn btn-danger w-100" name="delete" onclick="return confirm('Delete this from cart?');">
               </div>
            </form>
         </div>
         <?php
         $grand_total += $sub_total;
            }
         }else{
            echo '<p class="text-center w-100">Your cart is empty</p>';
         }
         ?>
      </div>
      <div class="mt-4 text-center">
         <p class="fs-4">Grand Total: <span>₦<?= $grand_total; ?>/-</span></p>
         <a href="shop.php" class="btn btn-outline-primary me-2">Continue Shopping</a>
         <a href="cart.php?delete_all" class="btn btn-danger me-2 <?= ($grand_total > 1)?'':'disabled'; ?>" onclick="return confirm('Delete all from cart?');">Delete All Items</a>
         <a href="checkout.php" class="btn btn-primary <?= ($grand_total > 1)?'':'disabled'; ?>">Proceed to Checkout</a>
      </div>
   </div>
</section>

<?php include 'components/footer.php'; ?>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Custom JS (if needed for additional functionality) -->
<script src="js/script.js"></script>

</body>
</html>