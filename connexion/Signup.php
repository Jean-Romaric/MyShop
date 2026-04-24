<?php
require_once("layout/header.php");
require_once "../class/user.php";
$errors = [];
if (isset($_SESSION["email"])){
    header("Location: ../index.php");
}
if(isset($_POST["signup"])){
  $user=new User();
  $success= $user->addUser() ;
  if(!$success){
    $errors=$user->getErrors();
  }
  else{
    //$_SESSION["id"] = $_POST["id"];
    $_SESSION["username"] = $_POST["username"];
    $_SESSION["email"] = $_POST["email"];
    $_SESSION["admin"] = 0;
    echo '<script>window.location.href="../index.php";</script>';
    exit;   }
}

?>



<div class="tp">
<div class="container py-5" >
    <div class="row">
        <div class="col-lg-6 mx-auto border shadow p-4 doit">
            <h2 class="text-center mb-4">Signup</h2>
            <hr/>
            <form method="POST">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">username*</label>
                    <div class="col-sm-8">
                        <input class="form-control" name="username" value="<?php echo $_POST['username'] ?? ''?>">
                        <span class="text-danger"> <?php if (isset($errors['username'])): ?>
                                        <div class="text-danger"> <?php echo $errors['username']; ?> </div>
                                    <?php endif; ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Email*</label>
                    <div class="col-sm-8">
                        <input class="form-control" name="email" value="<?php echo $_POST['email'] ?? ''?>">
                        <span class="text-danger"><?php if (isset($errors['email'])): ?>
                                        <div class="text-danger"> <?php echo $errors['email']; ?> </div>
                                    <?php endif; ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">password*</label>
                    <div class="col-sm-8">
                        <input class="form-control" type="password" name="password" value="<?php echo $_POST['password'] ?? ''?>">
                        <span class="text-danger"><?php if (isset($errors['password'])): ?>
                                        <div class="text-danger"> <?php echo $errors['password']; ?> </div>
                                    <?php endif; ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">confirm_password*</label>
                    <div class="col-sm-8">
                        <input class="form-control" type="password" name="password_conf" value="<?php echo $_POST['password_conf'] ?? ''?>">
                        <span class="text-danger"><?php if (isset($errors['password_conf'])): ?>
                                        <div class="text-danger"> <?php echo $errors['password_conf']; ?> </div>
                                    <?php endif; ?></span>
                    </div>
                </div> 


                <div class="row mb-3">
                    <div class="offset-sm-4 col-sm-4 d-grid">
                        <button type="submit" name="signup" class="btn btn-primary">Signup</button>
                    </div>
                    <div class="col-sm-4 d-grid">
                        <a href="/index.php" class="btn btn-outline-primary">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>






</div>







<?php
require_once "layout/footer.php";
?>