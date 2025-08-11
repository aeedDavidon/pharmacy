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
   <title>Okolowhite</title>

    <!-- Favicon (Logo in browser tab) -->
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

<!-- Hero Carousel Section -->
<section class="py-5">
   <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
         <div class="carousel-item active">
            <div class="container">
               <div class="row align-items-center">
                  <div class="col-md-6">
                     <img src="images/bg1.jpeg" class="d-block w-100" alt="Smartphone">
                  </div>
                  <div class="col-md-6 text-center text-md-start">
                     <span class="badge bg-primary mb-2">Upto 50% Off</span>
                     <h3 class="display-5 fw-bold">Best sales</h3>
                     <a href="category.php?category=smartphone" class="btn btn-primary btn-lg">Shop Now</a>
                  </div>
               </div>
            </div>
         </div>
         <div class="carousel-item">
            <div class="container">
               <div class="row align-items-center">
                  <div class="col-md-6">
                     <img src="images/bg2.jpeg" class="d-block w-100" alt="Watch">
                  </div>
                  <div class="col-md-6 text-center text-md-start">
                     <span class="badge bg-primary mb-2">Upto 50% Off</span>
                     <h3 class="display-5 fw-bold">Latest Tea</h3>
                     <a href="category.php?category=watch" class="btn btn-primary btn-lg">Shop Now</a>
                  </div>
               </div>
            </div>
         </div>
         <div class="carousel-item">
            <div class="container">
               <div class="row align-items-center">
                  <div class="col-md-6">
                     <img src="images/bg3.jpeg" class="d-block w-100" alt="Headset">
                  </div>
                  <div class="col-md-6 text-center text-md-start">
                     <span class="badge bg-primary mb-2">Upto 50% Off</span>
                     <h3 class="display-5 fw-bold">Latest Stock</h3>
                     <a href="shop.php" class="btn btn-primary btn-lg">Shop Now</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
         <span class="carousel-control-prev-icon" aria-hidden="true"></span>
         <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
         <span class="carousel-control-next-icon" aria-hidden="true"></span>
         <span class="visually-hidden">Next</span>
      </button>
   </div>
</section>

<!-- Category Section -->
<!-- <section class="py-5 bg-light">
   <div class="container">
      <h1 class="text-center mb-4">Shop by Category</h1>
      <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
         <div class="col">
            <a href="category.php?category=laptop" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <img src="images/icon-1.png" class="card-img-top p-3" alt="Laptop">
                  <div class="card-body">
                     <h5 class="card-title">Laptop</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=tv" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <img src="images/icon-2.png" class="card-img-top p-3" alt="Television">
                  <div class="card-body">
                     <h5 class="card-title">Television</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=camera" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <img src="images/icon-3.png" class="card-img-top p-3" alt="Camera">
                  <div class="card-body">
                     <h5 class="card-title">Camera</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=mouse" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <img src="images/icon-4.png" class="card-img-top p-3" alt="Mouse">
                  <div class="card-body">
                     <h5 class="card-title">Mouse</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=fridge" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <img src="images/icon-5.png" class="card-img-top p-3" alt="Fridge">
                  <div class="card-body">
                     <h5 class="card-title">Fridge</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=washing" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <img src="images/icon-6.png" class="card-img-top p-3" alt="Washing Machine">
                  <div class="card-body">
                     <h5 class="card-title">Washing Machine</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=smartphone" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <img src="images/icon-7.png" class="card-img-top p-3" alt="Smartphone">
                  <div class="card-body">
                     <h5 class="card-title">Smartphone</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=watch" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <img src="images/icon-8.png" class="card-img-top p-3" alt="Watch">
                  <div class="card-body">
                     <h5 class="card-title">Watch</h5>
                  </div>
               </div>
            </a>
         </div>
      </div>
   </div>
</section> -->

<section class="py-5 bg-light">
   <div class="container">
      <h1 class="text-center mb-4">Shop by Category</h1>
      <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
         <div class="col">
            <a href="category.php?category=prescription" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <i class="fas fa-prescription-bottle-alt fa-3x p-3 text-primary" aria-hidden="true"></i>
                  <div class="card-body">
                     <h5 class="card-title">Prescription Drugs</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=otc" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <i class="fas fa-pills fa-3x p-3 text-primary" aria-hidden="true"></i>
                  <div class="card-body">
                     <h5 class="card-title">Over-the-Counter</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=supplements" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <i class="fas fa-vitamin fa-3x p-3 text-primary" aria-hidden="true"></i>
                  <div class="card-body">
                     <h5 class="card-title">Supplements</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=firstaid" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <i class="fas fa-first-aid fa-3x p-3 text-primary" aria-hidden="true"></i>
                  <div class="card-body">
                     <h5 class="card-title">First Aid</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=personalcare" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <i class="fas fa-soap fa-3x p-3 text-primary" aria-hidden="true"></i>
                  <div class="card-body">
                     <h5 class="card-title">Personal Care</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=babycare" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <i class="fas fa-baby-carriage fa-3x p-3 text-primary" aria-hidden="true"></i>
                  <div class="card-body">
                     <h5 class="card-title">Baby Care</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=medicaldevices" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <i class="fas fa-thermometer fa-3x p-3 text-primary" aria-hidden="true"></i>
                  <div class="card-body">
                     <h5 class="card-title">Medical Devices</h5>
                  </div>
               </div>
            </a>
         </div>
         <div class="col">
            <a href="category.php?category=healthfood" class="text-decoration-none">
               <div class="card h-100 text-center">
                  <i class="fas fa-apple-alt fa-3x p-3 text-primary" aria-hidden="true"></i>
                  <div class="card-body">
                     <h5 class="card-title">Health Food</h5>
                  </div>
               </div>
            </a>
         </div>
      </div>
   </div>
</section>

<!-- Latest Products Section -->
<section class="py-5">
   <div class="container">
      <h1 class="text-center mb-4">Latest Products</h1>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
         <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6"); 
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
                     <div class="price fs-5">₦<?= $fetch_product['price']; ?>/-</div>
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
            echo '<p class="text-center">No products added yet!</p>';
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