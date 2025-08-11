<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = sha1($_POST['cpass']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
   $select_user->execute([$email]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if($select_user->rowCount() > 0){
      $message[] = 'Email already exists!';
   }else{
      if($pass != $cpass){
         $message[] = 'Confirm password not matched!';
      }else{
         $insert_user = $conn->prepare("INSERT INTO `users`(name, email, password) VALUES(?,?,?)");
         $insert_user->execute([$name, $email, $cpass]);
         $message[] = 'Registered successfully, login now please!';
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>

   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

<?php include 'components/user_header.php'; ?>

<div class="container py-5">
   <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
         <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
               <h3 class="text-center mb-4">Register Now</h3>

               <?php if(!empty($message)): ?>
                  <div class="alert alert-warning">
                     <?php foreach($message as $msg) echo "<div>$msg</div>"; ?>
                  </div>
               <?php endif; ?>

               <form action="" method="post">
                  <div class="mb-3">
                     <label class="form-label">Username</label>
                     <input type="text" name="name" class="form-control" required placeholder="Enter your username" maxlength="20">
                  </div>

                  <div class="mb-3">
                     <label class="form-label">Email address</label>
                     <input type="email" name="email" class="form-control" required placeholder="Enter your email" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                  </div>

                  <div class="mb-3">
                     <label class="form-label">Password</label>
                     <input type="password" name="pass" class="form-control" required placeholder="Enter your password" maxlength="20" oninput="this.value = this.value.replace(/\s/g, '')">
                  </div>

                  <div class="mb-3">
                     <label class="form-label">Confirm Password</label>
                     <input type="password" name="cpass" class="form-control" required placeholder="Confirm your password" maxlength="20" oninput="this.value = this.value.replace(/\s/g, '')">
                  </div>

                  <div class="d-grid">
                     <button type="submit" class="btn btn-primary" name="submit">Register Now</button>
                  </div>

                  <p class="text-center mt-3 mb-0">
                     Already have an account? 
                     <a href="user_login.php" class="text-decoration-none">Login Now</a>
                  </p>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

<?php include 'components/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>
