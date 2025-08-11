<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <!-- Custom CSS (optional for minor tweaks) -->
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<!-- Dashboard Section -->
<section class="py-5">
   <div class="container">
      <h1 class="text-center mb-5">Dashboard</h1>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
         <!-- Welcome Box -->
         <div class="col">
            <div class="card h-100 shadow-sm">
               <div class="card-body text-center">
                  <h3 class="card-title mb-3">Welcome!</h3>
                  <p class="fs-5"><?= htmlspecialchars($fetch_profile['name'], ENT_QUOTES, 'UTF-8'); ?></p>
                  <a href="update_profile.php" class="btn btn-primary">Update Profile</a>
               </div>
            </div>
         </div>

         <!-- Total Pendings -->
         <div class="col">
            <div class="card h-100 shadow-sm">
               <div class="card-body text-center">
                  <?php
                  $total_pendings = 0;
                  $select_pendings = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                  $select_pendings->execute(['pending']);
                  if($select_pendings->rowCount() > 0){
                     while($fetch_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)){
                        $total_pendings += $fetch_pendings['total_price'];
                     }
                  }
                  ?>
                  <h3 class="card-title mb-3"><span>₦</span><?= $total_pendings; ?><span>/-</span></h3>
                  <p>Total Pendings</p>
                  <a href="placed_orders.php" class="btn btn-primary">See Orders</a>
               </div>
            </div>
         </div>

         <!-- Completed Orders -->
         <div class="col">
            <div class="card h-100 shadow-sm">
               <div class="card-body text-center">
                  <?php
                  $total_completes = 0;
                  $select_completes = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                  $select_completes->execute(['completed']);
                  if($select_completes->rowCount() > 0){
                     while($fetch_completes = $select_completes->fetch(PDO::FETCH_ASSOC)){
                        $total_completes += $fetch_completes['total_price'];
                     }
                  }
                  ?>
                  <h3 class="card-title mb-3"><span>₦</span><?= $total_completes; ?><span>/-</span></h3>
                  <p>Completed Orders</p>
                  <a href="placed_orders.php" class="btn btn-primary">See Orders</a>
               </div>
            </div>
         </div>

         <!-- Orders Placed -->
         <div class="col">
            <div class="card h-100 shadow-sm">
               <div class="card-body text-center">
                  <?php
                  $select_orders = $conn->prepare("SELECT * FROM `orders`");
                  $select_orders->execute();
                  $number_of_orders = $select_orders->rowCount();
                  ?>
                  <h3 class="card-title mb-3"><?= $number_of_orders; ?></h3>
                  <p>Orders Placed</p>
                  <a href="placed_orders.php" class="btn btn-primary">See Orders</a>
               </div>
            </div>
         </div>

         <!-- Products Added -->
         <div class="col">
            <div class="card h-100 shadow-sm">
               <div class="card-body text-center">
                  <?php
                  $select_products = $conn->prepare("SELECT * FROM `products`");
                  $select_products->execute();
                  $number_of_products = $select_products->rowCount();
                  ?>
                  <h3 class="card-title mb-3"><?= $number_of_products; ?></h3>
                  <p>Products Added</p>
                  <a href="products.php" class="btn btn-primary">See Products</a>
               </div>
            </div>
         </div>

         <!-- Normal Users -->
         <div class="col">
            <div class="card h-100 shadow-sm">
               <div class="card-body text-center">
                  <?php
                  $select_users = $conn->prepare("SELECT * FROM `users`");
                  $select_users->execute();
                  $number_of_users = $select_users->rowCount();
                  ?>
                  <h3 class="card-title mb-3"><?= $number_of_users; ?></h3>
                  <p>Normal Users</p>
                  <a href="users_accounts.php" class="btn btn-primary">See Users</a>
               </div>
            </div>
         </div>

         <!-- Admin Users -->
         <div class="col">
            <div class="card h-100 shadow-sm">
               <div class="card-body text-center">
                  <?php
                  $select_admins = $conn->prepare("SELECT * FROM `admins`");
                  $select_admins->execute();
                  $number_of_admins = $select_admins->rowCount();
                  ?>
                  <h3 class="card-title mb-3"><?= $number_of_admins; ?></h3>
                  <p>Admin Users</p>
                  <a href="admin_accounts.php" class="btn btn-primary">See Admins</a>
               </div>
            </div>
         </div>

         <!-- New Messages -->
         <div class="col">
            <div class="card h-100 shadow-sm">
               <div class="card-body text-center">
                  <?php
                  $select_messages = $conn->prepare("SELECT * FROM `messages`");
                  $select_messages->execute();
                  $number_of_messages = $select_messages->rowCount();
                  ?>
                  <h3 class="card-title mb-3"><?= $number_of_messages; ?></h3>
                  <p>New Messages</p>
                  <a href="messages.php" class="btn btn-primary">See Messages</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Custom JS (if needed for additional functionality) -->
<script src="../js/admin_script.js"></script>

</body>
</html>