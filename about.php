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
   <title>About</title>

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

<!-- About Section -->
<section class="py-5">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-6 mb-4 mb-lg-0">
            <img src="images/23.png" class="img-fluid rounded" alt="Developer Image">
         </div>
         <div class="col-lg-6">
            <h3 class="fw-bold mb-3">Developer's Message:</h3>
            <p>Hey There! I'm Harsh Chaudhary, a student of BE in Software Engineering at NCIT College [Batch: 2023]. I love designing websites and exploring new things. Learning new things is my hobby.</p>
            <p>I would like to thank <a href="https://www.facebook.com/er.ashokbasnet" target="_blank">Er. Ashok Basnet</a> Sir for guiding me through the session and making me able to develop projects like this.</p>
            <a href="contact.php" class="btn btn-primary">Contact Us</a>
         </div>
      </div>
   </div>
</section>

<!-- Reviews Section -->
<section class="py-5 bg-light">
   <div class="container">
      <h1 class="text-center mb-4">Client's Reviews</h1>
      <div id="reviewsCarousel" class="carousel slide" data-bs-ride="carousel">
         <div class="carousel-inner">
            <div class="carousel-item active">
               <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                  <div class="col">
                     <div class="card h-100 text-center">
                        <img src="images/pic-5.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 100px; height: 100px;" alt="Denisha Adhikari">
                        <div class="card-body">
                           <p class="card-text">Been using their services for quite a bit and have never had an issue with the quality of their products. Online e-products working great as well. Only issue I have is they usually deliver when I'm a little caught up, though I've set a preferred delivery time. Everything else has been good.</p>
                           <div class="stars mb-2">
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star-half-alt text-warning"></i>
                           </div>
                           <h5 class="card-title"><a href="https://www.facebook.com/profile.php?id=100083292714419" target="_blank">Denisha Adhikari</a></h5>
                        </div>
                     </div>
                  </div>
                  <div class="col">
                     <div class="card h-100 text-center">
                        <img src="images/pic-1.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 100px; height: 100px;" alt="Rushab Risal">
                        <div class="card-body">
                           <p class="card-text">It is the first online services in Nepal which we can trust completely. I always unbox making a video and instantly complain if there's anything wrong. Sometimes even don't need to return the item and they process the refund. KinBech do heavy fine to sellers who send wrong products that's why its platform getting better day by day.</p>
                           <div class="stars mb-2">
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star-half-alt text-warning"></i>
                           </div>
                           <h5 class="card-title"><a href="https://www.facebook.com/profile.php?id=100075602340579" target="_blank">Rushab Risal</a></h5>
                        </div>
                     </div>
                  </div>
                  <div class="col">
                     <div class="card h-100 text-center">
                        <img src="images/pic-3.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 100px; height: 100px;" alt="Kaushal Shah">
                        <div class="card-body">
                           <p class="card-text">KinBech is great if you choose good sellers. A variety of required item available. Customers can return and refund full amount within 7 days easily. KinBech is boosting eCommerce business in Kathmandu. It provides great opportunity to sale items online with ease.</p>
                           <div class="stars mb-2">
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star-half-alt text-warning"></i>
                           </div>
                           <h5 class="card-title"><a href="https://www.facebook.com/kaushalsah135790" target="_blank">Kaushal Shah</a></h5>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="carousel-item">
               <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                  <div class="col">
                     <div class="card h-100 text-center">
                        <img src="images/pic-7.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 100px; height: 100px;" alt="Subash Ray">
                        <div class="card-body">
                           <p class="card-text">Using KinBech for online shopping from almost 3 years. Outstanding experience with them. Game vouchers and pick up point as delivery with 0 shipping charges are super saving services.</p>
                           <div class="stars mb-2">
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star-half-alt text-warning"></i>
                           </div>
                           <h5 class="card-title"><a href="https://www.facebook.com/fuccheekta.moh.1" target="_blank">Subash Ray</a></h5>
                        </div>
                     </div>
                  </div>
                  <div class="col">
                     <div class="card h-100 text-center">
                        <img src="images/pic-2.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 100px; height: 100px;" alt="Ranjit Chaudhary">
                        <div class="card-body">
                           <p class="card-text">I have been using their services for the last 2 years and I have found them extremely reliable. Their return policy is what gives you an extra layer of reliance and peace of mind. In case the product doesn't meet your expectations or if there is any fault in it, then you can return the product within seven days from the date of delivery.</p>
                           <div class="stars mb-2">
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star-half-alt text-warning"></i>
                           </div>
                           <h5 class="card-title"><a href="https://www.facebook.com/ranjitchaudhary159" target="_blank">Ranjit Chaudhary</a></h5>
                        </div>
                     </div>
                  </div>
                  <div class="col">
                     <div class="card h-100 text-center">
                        <img src="images/pic-6.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 100px; height: 100px;" alt="Pranil Poudel">
                        <div class="card-body">
                           <p class="card-text">KinBech is cool! I have ordered hundreds of products from it and never got any scam. It delivers products in time without delay. Packaging of products are strong and delivery rates are too low. Just amazing website, will keep shopping from KinBech.</p>
                           <div class="stars mb-2">
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star text-warning"></i>
                              <i class="fas fa-star-half-alt text-warning"></i>
                           </div>
                           <h5 class="card-title"><a href="https://www.facebook.com/pra.x.nil" target="_blank">Pranil Poudel</a></h5>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <button class="carousel-control-prev" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
         </button>
         <button class="carousel-control-next" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
         </button>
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