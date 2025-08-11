<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/wishlist_cart.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Quick View</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <!-- Custom CSS (optional for minor tweaks) -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- Quick View Section -->
<section class="py-5">
   <div class="container">
      <h1 class="text-center mb-4">Quick View</h1>
      <?php
      $pid = $_GET['pid'];
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?"); 
      $select_products->execute([$pid]);
      if($select_products->rowCount() > 0){
         while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
      ?>
      <form action="" method="post" class="card shadow-sm">
         <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
         <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
         <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
         <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
         <div class="row g-4">
            <div class="col-lg-6">
               <div class="card mb-3">
                  <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" class="card-img-top img-fluid" alt="<?= $fetch_product['name']; ?>">
               </div>
               <div class="d-flex justify-content-center gap-2">
                  <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" class="img-thumbnail" style="width: 100px; height: 100px;" alt="<?= $fetch_product['name']; ?>">
                  <img src="uploaded_img/<?= $fetch_product['image_02']; ?>" class="img-thumbnail" style="width: 100px; height: 100px;" alt="<?= $fetch_product['name']; ?>">
                  <img src="uploaded_img/<?= $fetch_product['image_03']; ?>" class="img-thumbnail" style="width: 100px; height: 100px;" alt="<?= $fetch_product['name']; ?>">
               </div>
            </div>
            <div class="col-lg-6">
               <div class="card-body">
                  <h3 class="card-title"><?= $fetch_product['name']; ?></h3>
                  <div class="d-flex align-items-center mb-3">
                     <div class="price fs-4 me-3">Nrs.<?= $fetch_product['price']; ?>/-</div>
                     <input type="number" name="qty" class="form-control w-25" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
                  </div>
                  <p class="card-text"><?= $fetch_product['details']; ?></p>
                  <div class="d-flex gap-2">
                     <input type="submit" value="Add to Cart" class="btn btn-primary" name="add_to_cart">
                     <input type="submit" value="Add to Wishlist" class="btn btn-outline-primary" name="add_to_wishlist">
                  </div>
               </div>
            </div>
         </div>
      </form>
      <?php
         }
      }else{
         echo '<p class="text-center w-100">No products added yet!</p>';
      }
      ?>
   </div>
</section>

<?php include 'components/footer.php'; ?>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Custom JS (if needed for additional functionality) -->
<script src="js/script.js"></script>

</body>
</html>