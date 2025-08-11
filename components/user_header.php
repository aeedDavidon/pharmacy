<?php
if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="alert alert-info alert-dismissible fade show m-3" role="alert">
         <span>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</span>
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      ';
   }
}
?>

<header class="bg-white shadow sticky-top">
   <nav class="navbar navbar-expand-lg navbar-light container-fluid py-3">
      <a class="navbar-brand fw-bold d-flex align-items-center fs-2" href="home.php">
   <img src="images/Okolowhite-icon.png" alt="Okolowhite Logo" style="height: 50px; margin-right: 0px; margin-left: 10px;">
         <span class="text-primary">Okolo</span>
         <span class="text-dark">white</span>
      </a>
    
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarOffcanvas" aria-controls="navbarOffcanvas" aria-expanded="false" aria-label="Toggle navigation">
         <span class="navbar-toggler-icon"></span>
      </button>
      <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarOffcanvas" aria-labelledby="navbarOffcanvasLabel">
         <div class="offcanvas-header">
            <h5 class="offcanvas-title fw-bold" id="navbarOffcanvasLabel">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
         </div>
         <div class="offcanvas-body">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
               <li class="nav-item">
                  <a class="nav-link px-4 fs-5" href="home.php">Home</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link px-4 fs-5" href="about.php">About Us</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link px-4 fs-5" href="orders.php">Orders</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link px-4 fs-5" href="shop.php">Shop Now</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link px-4 fs-5" href="contact.php">Contact Us</a>
               </li>
            </ul>
            <div class="d-flex align-items-center">
               <?php
               $count_wishlist_items = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
               $count_wishlist_items->execute([$user_id]);
               $total_wishlist_counts = $count_wishlist_items->rowCount();

               $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
               $count_cart_items->execute([$user_id]);
               $total_cart_counts = $count_cart_items->rowCount();
               ?>
               <a class="nav-link px-3 position-relative" href="search_page.php" title="Search">
                  <i class="fas fa-search fs-4"></i>
               </a>
               <a class="nav-link px-3 position-relative" href="wishlist.php" title="Wishlist">
                  <i class="fas fa-heart fs-4 text-danger"></i>
                  <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle"><?= $total_wishlist_counts; ?></span>
               </a>
               <a class="nav-link px-3 position-relative" href="cart.php" title="Cart">
                  <i class="fas fa-shopping-cart fs-4 text-success"></i>
                  <span class="badge bg-success rounded-pill position-absolute top-0 start-100 translate-middle"><?= $total_cart_counts; ?></span>
               </a>
               <div class="nav-item dropdown ms-4">
                  <a class="nav-link dropdown-toggle fs-5" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                     <i class="fas fa-user-circle fs-3"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-4" aria-labelledby="userDropdown" style="min-width: 300px;">
                     <?php
                     $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
                     $select_profile->execute([$user_id]);
                     if($select_profile->rowCount() > 0){
                        $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                     ?>
                     <li class="text-center mb-3">
                        <i class="fas fa-user-circle display-6 text-muted mb-2"></i>
                        <p class="fw-bold mb-0 fs-5"><?= htmlspecialchars($fetch_profile["name"], ENT_QUOTES, 'UTF-8'); ?></p>
                        <small class="text-muted"><?= htmlspecialchars($fetch_profile["email"], ENT_QUOTES, 'UTF-8'); ?></small>
                     </li>
                     <li><a class="dropdown-item rounded-pill text-center bg-light py-3 mb-2 fs-6" href="update_user.php">Update Profile</a></li>
                     <li class="d-flex gap-2 justify-content-center mb-2">
                        <a class="dropdown-item rounded-pill text-center bg-outline-primary py-2 flex-fill fs-6" href="user_register.php">Register</a>
                        <a class="dropdown-item rounded-pill text-center bg-outline-primary py-2 flex-fill fs-6" href="user_login.php">Login</a>
                     </li>
                     <li><a class="dropdown-item rounded-pill text-center text-danger py-3 fs-6" href="components/user_logout.php" onclick="return confirm('Logout from the website?');">Logout</a></li>
                     <?php
                     }else{
                     ?>
                     <li class="text-center mb-3">
                        <i class="fas fa-user-circle display-6 text-muted mb-2"></i>
                        <p class="text-muted fs-5">Please Login or Register First!</p>
                     </li>
                     <li class="d-flex gap-2 justify-content-center">
                        <a class="dropdown-item rounded-pill text-center bg-primary text-white py-3 flex-fill fs-6" href="user_register.php">Register</a>
                        <a class="dropdown-item rounded-pill text-center bg-outline-primary py-3 flex-fill fs-6" href="user_login.php">Login</a>
                     </li>
                     <?php
                     }
                     ?>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </nav>
</header>