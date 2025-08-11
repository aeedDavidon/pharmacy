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
   <title>Shop</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <!-- Custom CSS (optional for minor tweaks) -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- Products Section -->
<section class="py-5">
   <div class="container">
      <h1 class="text-center mb-4">Latest Products</h1>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
         <?php
         $select_products = $conn->prepare("SELECT * FROM `products`"); 
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
         ?>
         <div class="col">
            <form action="" method="post" class="card h-100">
               <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
               <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
               <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
               <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
               <div class="card-img-top position-relative">
                  <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" class="img-fluid" alt="<?= $fetch_product['name']; ?>">
                  <button class="btn btn-outline-light position-absolute top-0 start-0 m-2" type="submit" name="add_to_wishlist">
                     <i class="fas fa-heart"></i>
                  </button>
                  <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>" class="btn btn-outline-light position-absolute top-0 end-0 m-2">
                     <i class="fas fa-eye"></i>
                  </a>
               </div>
               <div class="card-body">
                  <h5 class="card-title"><?= $fetch_product['name']; ?></h5>
                  <div class="d-flex justify-content-between align-items-center">
                     <div class="price fs-5">Nrs.<?= $fetch_product['price']; ?>/-</div>
                     <input type="number" name="qty" class="form-control w-25" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
                  </div>
               </div>
               <div class="card-footer">
                  <input type="submit" value="Add to Cart" class="btn btn-primary w-100" name="add_to_cart">
               </div>
            </form>
         </div>
         <?php
            }
         }else{
            echo '<p class="text-center w-100">No products found!</p>';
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