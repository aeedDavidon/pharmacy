<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Orders</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <!-- Custom CSS (optional for minor tweaks) -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- Orders Section -->
<section class="py-5">
   <div class="container">
      <h1 class="text-center mb-4">Placed Orders</h1>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
         <?php
         if($user_id == ''){
            echo '<p class="text-center w-100">Please login to see your orders</p>';
         }else{
            $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
            $select_orders->execute([$user_id]);
            if($select_orders->rowCount() > 0){
               while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
         ?>
         <div class="col">
            <div class="card h-100">
               <div class="card-body">
                  <p><strong>Placed on:</strong> <span><?= $fetch_orders['placed_on']; ?></span></p>
                  <p><strong>Name:</strong> <span><?= $fetch_orders['name']; ?></span></p>
                  <p><strong>Email:</strong> <span><?= $fetch_orders['email']; ?></span></p>
                  <p><strong>Phone Number:</strong> <span><?= $fetch_orders['number']; ?></span></p>
                  <p><strong>Address:</strong> <span><?= $fetch_orders['address']; ?></span></p>
                  <p><strong>Payment Method:</strong> <span><?= $fetch_orders['method']; ?></span></p>
                  <p><strong>Your Orders:</strong> <span><?= $fetch_orders['total_products']; ?></span></p>
                  <p><strong>Total Price:</strong> <span>Nrs.<?= $fetch_orders['total_price']; ?>/-</span></p>
                  <p><strong>Payment Status:</strong> 
                     <span style="color:<?php if($fetch_orders['payment_status'] == 'pending'){ echo 'red'; }else{ echo 'green'; }; ?>">
                        <?= $fetch_orders['payment_status']; ?>
                     </span>
                  </p>
               </div>
            </div>
         </div>
         <?php
            }
            }else{
               echo '<p class="text-center w-100">No orders placed yet!</p>';
            }
         }
         ?>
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