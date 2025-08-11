<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:user_login.php');
};

if(isset($_POST['order'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $method = $_POST['method'];
   $method = filter_var($method, FILTER_SANITIZE_STRING);
   $address = 'flat no. '. $_POST['flat'] .', '. $_POST['street'] .', '. $_POST['city'] .', '. $_POST['state'] .', '. $_POST['country'] .' - '. $_POST['pin_code'];
   $address = filter_var($address, FILTER_SANITIZE_STRING);
   $total_products = $_POST['total_products'];
   $total_price = $_POST['total_price'];

   $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
   $check_cart->execute([$user_id]);

   if($check_cart->rowCount() > 0){

      $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price) VALUES(?,?,?,?,?,?,?,?)");
      $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $total_price]);

      $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
      $delete_cart->execute([$user_id]);

      $message[] = 'order placed successfully!';
   }else{
      $message[] = 'your cart is empty';
   }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <!-- Custom CSS (optional for minor tweaks) -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- Checkout Section -->
<section class="py-5">
   <div class="container">
      <div class="row g-4">
         <!-- Order Summary -->
         <div class="col-lg-6">
            <div class="card shadow-sm">
               <div class="card-body">
                  <h3 class="card-title mb-4">Your Orders</h3>
                  <div class="display-orders">
                     <?php
                     $grand_total = 0;
                     $cart_items[] = '';
                     $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                     $select_cart->execute([$user_id]);
                     if($select_cart->rowCount() > 0){
                        while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                           $cart_items[] = $fetch_cart['name'].' ('.$fetch_cart['price'].' x '. $fetch_cart['quantity'].') - ';
                           $total_products = implode($cart_items);
                           $grand_total += ($fetch_cart['price'] * $fetch_cart['quantity']);
                     ?>
                     <p class="mb-2"><?= htmlspecialchars($fetch_cart['name'], ENT_QUOTES, 'UTF-8'); ?> <span>(₦<?= $fetch_cart['price']; ?>/- x <?= $fetch_cart['quantity']; ?>)</span></p>
                     <?php
                        }
                     }else{
                        echo '<p class="text-center text-muted">Your cart is empty!</p>';
                     }
                     ?>
                     <input type="hidden" name="total_products" value="<?= htmlspecialchars($total_products, ENT_QUOTES, 'UTF-8'); ?>">
                     <input type="hidden" name="total_price" value="<?= $grand_total; ?>">
                     <div class="fs-4 fw-bold mt-3">Grand Total: <span>₦<?= $grand_total; ?>/-</span></div>
                  </div>
               </div>
            </div>
         </div>

         <!-- Checkout Form -->
         <div class="col-lg-6">
            <div class="card shadow-sm">
               <div class="card-body">
                  <h3 class="card-title mb-4">Place Your Order</h3>
                  <form action="" method="POST">
                     <div class="row g-3">
                        <div class="col-md-6">
                           <label for="name" class="form-label">Enter your name</label>
                           <input type="text" name="name" id="name" placeholder="Enter your name" class="form-control" maxlength="20" required>
                        </div>
                        <div class="col-md-6">
                           <label for="number" class="form-label">Your Number</label>
                           <input type="number" name="number" id="number" placeholder="Enter your number" class="form-control" min="0" max="999999999999" onkeypress="if(this.value.length == 14) return false;" required>
                        </div>
                        <div class="col-12">
                           <label for="email" class="form-label">Your Email</label>
                           <input type="email" name="email" id="email" placeholder="Enter your email" class="form-control" maxlength="50" required>
                        </div>
                        <div class="col-12">
                           <label for="method" class="form-label">Kasari Halnuhunx Paisa?</label>
                           <select name="method" id="method" class="form-select" required>
                              <option value="cash on delivery">Cash On Delivery</option>
                              <option value="credit card">Credit Card</option>
                              <!-- <option value="paytm">eSewa</option> -->
                              <!-- <option value="paypal">Khalti</option> -->
                           </select>
                        </div>
                        <div class="col-md-6">
                           <label for="flat" class="form-label">Address Line 01</label>
                           <input type="text" name="flat" id="flat" placeholder="e.g. Flat number" class="form-control" maxlength="50" required>
                        </div>
                        <div class="col-md-6">
                           <label for="street" class="form-label">Address Line 02</label>
                           <input type="text" name="street" id="street" placeholder="Street name" class="form-control" maxlength="50" >
                        </div>
                        <div class="col-md-6">
                           <label for="city" class="form-label">City</label>
                           <input type="text" name="city" id="city" placeholder="Kathmandu" class="form-control" maxlength="50" required>
                        </div>
                        <!-- <div class="col-md-6">
                           <label for="state" class="form-label">Province</label>
                           <input type="text" name="state" id="state" placeholder="Bagmati" class="form-control" maxlength="50" required>
                        </div> -->
                        <div class="col-md-6">
                           <label for="country" class="form-label">Country</label>
                           <input type="text" name="country" id="country" placeholder="Nepal" class="form-control" maxlength="50" required>
                        </div>
                        <div class="col-md-6">
                           <label for="pin_code" class="form-label">ZIP Code</label>
                           <input type="number" name="pin_code" id="pin_code" placeholder="e.g. 56400" class="form-control" min="0" max="999999" onkeypress="if(this.value.length == 6) return false;" required>
                        </div>
                        <div class="col-12 mt-4">
                           <input type="submit" name="order" class="btn btn-primary w-100 <?= ($grand_total > 1)?'':'disabled'; ?>" value="Place Order">
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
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