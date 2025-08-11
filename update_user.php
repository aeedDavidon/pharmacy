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

   $update_profile = $conn->prepare("UPDATE `users` SET name = ?, email = ? WHERE id = ?");
   $update_profile->execute([$name, $email, $user_id]);

   $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';
   $prev_pass = $_POST['prev_pass'];
   $old_pass = sha1($_POST['old_pass']);
   $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);
   $new_pass = sha1($_POST['new_pass']);
   $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);
   $cpass = sha1($_POST['cpass']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   if($old_pass == $empty_pass){
      $message[] = 'please enter old password!';
   }elseif($old_pass != $prev_pass){
      $message[] = 'old password not matched!';
   }elseif($new_pass != $cpass){
      $message[] = 'confirm password not matched!';
   }else{
      if($new_pass != $empty_pass){
         $update_admin_pass = $conn->prepare("UPDATE `users` SET password = ? WHERE id = ?");
         $update_admin_pass->execute([$cpass, $user_id]);
         $message[] = 'password updated successfully!';
      }else{
         $message[] = 'please enter a new password!';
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
   <title>Update Profile</title>
   
   <!-- Bootstrap 5 CDN -->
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
      <div class="col-lg-6 col-md-8">
         <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-light text-black text-center py-3 rounded-top-4">
               <h3 class="fw-bold mb-0"><i class="fa-solid fa-user-pen me-2"></i>Update Profile</h3>
            </div>
            <div class="card-body p-4">
               <form action="" method="post" novalidate>
                  <input type="hidden" name="prev_pass" value="<?= $fetch_profile["password"]; ?>">

                  <!-- Username -->
                  <div class="mb-3">
                     <label class="form-label fw-semibold">Username</label>
                     <input type="text" name="name" value="<?= $fetch_profile["name"]; ?>" 
                            maxlength="20" placeholder="Enter your username" 
                            class="form-control form-control-lg" required>
                  </div>

                  <!-- Email -->
                  <div class="mb-3">
                     <label class="form-label fw-semibold">Email</label>
                     <input type="email" name="email" value="<?= $fetch_profile["email"]; ?>" 
                            maxlength="50" placeholder="Enter your email" 
                            class="form-control form-control-lg" 
                            oninput="this.value = this.value.replace(/\s/g, '')" required>
                  </div>

                  <!-- Old Password -->
                  <div class="mb-3">
                     <label class="form-label fw-semibold">Old Password</label>
                     <input type="password" name="old_pass" maxlength="20" 
                            placeholder="Enter your old password" 
                            class="form-control form-control-lg" 
                            oninput="this.value = this.value.replace(/\s/g, '')">
                  </div>

                  <!-- New Password -->
                  <div class="mb-3">
                     <label class="form-label fw-semibold">New Password</label>
                     <input type="password" name="new_pass" maxlength="20" 
                            placeholder="Enter your new password" 
                            class="form-control form-control-lg" 
                            oninput="this.value = this.value.replace(/\s/g, '')">
                  </div>

                  <!-- Confirm Password -->
                  <div class="mb-4">
                     <label class="form-label fw-semibold">Confirm New Password</label>
                     <input type="password" name="cpass" maxlength="20" 
                            placeholder="Confirm your new password" 
                            class="form-control form-control-lg" 
                            oninput="this.value = this.value.replace(/\s/g, '')">
                  </div>

                  <!-- Submit Button -->
                  <div class="d-grid">
                     <input type="submit" value="Update Now" 
                            class="btn btn-success btn-lg fw-bold" name="submit">
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

<?php include 'components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>
