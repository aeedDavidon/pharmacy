<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['submit'])){

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ?");
   $select_user->execute([$email, $pass]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if($select_user->rowCount() > 0){
      $_SESSION['user_id'] = $row['id'];
      header('location:home.php');
   }else{
      $message[] = 'incorrect username or password!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
   
   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<div class="container my-5">
   <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
         <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-4">
               <h3 class="text-center mb-4">Login Now</h3>

               <?php
               if(isset($message)){
                  foreach($message as $msg){
                     echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                              '.$msg.'
                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                           </div>';
                  }
               }
               ?>

               <form action="" method="post">
                  <div class="mb-3">
                     <label class="form-label">Email</label>
                     <input type="email" name="email" required placeholder="Enter your email" maxlength="50"  
                        class="form-control" 
                        oninput="this.value = this.value.replace(/\s/g, '')">
                  </div>
                  <div class="mb-3">
                     <label class="form-label">Password</label>
                     <input type="password" name="pass" required placeholder="Enter your password" maxlength="20"  
                        class="form-control" 
                        oninput="this.value = this.value.replace(/\s/g, '')">
                  </div>
                  <div class="d-grid">
                     <button type="submit" class="btn btn-primary" name="submit">Login Now</button>
                  </div>
               </form>

               <p class="text-center mt-3 mb-0">
                  Don't have an account? 
                  <a href="user_register.php" class="text-decoration-none">Register Now</a>
               </p>
            </div>
         </div>
      </div>
   </div>
</div>

<?php include 'components/footer.php'; ?>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>
