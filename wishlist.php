<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:user_login.php');
};

include 'components/wishlist_cart.php';

if(isset($_POST['delete'])){
   $wishlist_id = $_POST['wishlist_id'];
   $delete_wishlist_item = $conn->prepare("DELETE FROM `wishlist` WHERE id = ?");
   $delete_wishlist_item->execute([$wishlist_id]);
}

if(isset($_GET['delete_all'])){
   $delete_wishlist_item = $conn->prepare("DELETE FROM `wishlist` WHERE user_id = ?");
   $delete_wishlist_item->execute([$user_id]);
   header('location:wishlist.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Wishlist</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <!-- Custom CSS (optional for minor tweaks) -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- Wishlist Section -->
<section class="py-5">
   <div class="container">
      <h3 class="text-center mb-4">Your Wishlist</h3>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
         <?php
         $grand_total = 0;
         $select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
         $select_wishlist->execute([$user_id]);
         if($select_wishlist->rowCount() > 0){
            while($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)){
               $grand_total += $fetch_wishlist['price'];  
         ?>
         <div class="col">
            <form action="" method="post" class="card h-100">
               <input type="hidden" name="pid" value="<?= $fetch_wishlist['pid']; ?>">
               <input type="hidden" name="wishlist_id" value="<?= $fetch_wishlist['id']; ?>">
               <input type="hidden" name="name" value="<?= $fetch_wishlist['name']; ?>">
               <input type="hidden" name="price" value="<?= $fetch_wishlist['price']; ?>">
               <input type="hidden" name="image" value="<?= $fetch_wishlist['image']; ?>">
               <div class="card-img-top position-relative">
                  <img src="uploaded_img/<?= $fetch_wishlist['image']; ?>" class="img-fluid" alt="<?= $fetch_wishlist['name']; ?>">
                  <a href="quick_view.php?pid=<?= $fetch_wishlist['pid']; ?>" class="btn btn-outline-light position-absolute top-0 end-0 m-2">
                     <i class="fas fa-eye"></i>
                  </a>
               </div>
               <div class="card-body">
                  <h5 class="card-title"><?= $fetch_wishlist['name']; ?></h5>
                  <div class="d-flex justify-content-between align-items-center">
                     <div class="price fs-5">Nrs.<?= $fetch_wishlist['price']; ?>/-</div>
                     <input type="number" name="qty" class="form-control w-25" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
                  </div>
               </div>
               <div class="card-footer d-flex justify-content-between">
                  <input type="submit" value="Add to Cart" class="btn btn-primary" name="add_to_cart">
                  <input type="submit" value="Delete Item" class="btn btn-danger" name="delete" onclick="return confirm('Delete this from wishlist?');">
               </div>
            </form>
         </div>
         <?php
            }
         }else{
            echo '<p class="text-center w-100">Your wishlist is empty</p>';
         }
         ?>
      </div>
      <div class="mt-4 text-center">
         <p class="fs-4">Grand Total: <span>₦<?= $grand_total; ?>/-</span></p>
         <a href="shop.php" class="btn btn-outline-primary me-2">Continue Shopping</a>
         <a href="wishlist.php?delete_all" class="btn btn-danger <?= ($grand_total > 1)?'':'disabled'; ?>" onclick="return confirm('Delete all from wishlist?');">Delete All Items</a>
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