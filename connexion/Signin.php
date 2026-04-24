<?php
require_once("layout/header.php");
include "../class/user.php";
$errors = [];
if (isset($_SESSION["email"])){
    echo '<script>window.location.href = "../index.php";</script>';
}
if(isset ($_POST["connecter"])){
    $user = new User();
    $success = $user->signIn()  ;
    if(!$success){
        $error = $user->getErrors();
    }
    else{
        echo '<script>window.location.href = "../index.php";</script>';
       
    }
}
?>

<div class="tp2">
    <div class="container py-5">
      <div class="row">
        <div class="col-lg-6 mx-auto border shadow p-4 Signinform">
        <h2 class="text-center mb-4">Signin</h2>
        <hr/>
        <?php if (isset($error["id_errors"])){ ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Identifiants incorrect</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" arial-label="Close"></button>
            </div>
        <?php } ?>    

        <form method="POST">
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Email</label>
                <div class="col-sm-8">
                <input class="form-control" name="email" value="" />
                <?php if (isset($error['email'])): ?>
                                        <div class="text-danger"> <?php echo $error['email']; ?> </div>
                <?php endif; ?></span>
            </div>

            </div>

            <div class="row mb-3">
                <label class="col-sm-4 col-form-label"password>Password</label>
                <div class="col-sm-8">
                <input type="password" class="form-control" name="password" />
                <?php if (isset($error['password'])): ?>
                                        <div class="text-danger"> <?php echo $error['password']; ?> </div>
                <?php endif; ?></span>
            </div>

            </div>
            <div class="row mb-3">
                <div class="col d-grid">
                    <button type="submit" name="connecter" class="btn btn-primary">Sign in</button>
                </div>
                <div class="col d-grid">
                    <a href="/index.php" class="btn btn-outline-primary">Cancel</a>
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