<?php
include_once "layout/header.php"  ;
require_once("../class/user.php") ;
if(isset($_SESSION['admin']) && $_SESSION['admin'] == 0){
    echo '<script>window.location.href = "admin.php";</script>';
    exit;
}
if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $user = new User();
        $user->setId($_GET["id"]);
        $resultat=$user->showUser() ;
        
}
if(isset($_POST["update"])){
    $user = new User();
    $user->setId($_POST["id"]);
    $success= $user->updateUser();
    if(!$success){
        $errors= $user->getErrors();
    }
    else{
        echo '<script>window.location.href = "users.php?message=Utilisateur modifié avec succès";</script>';
        exit; // Terminez l'exécution du script PHP
    }
}
?>
 <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">User</a></li>
                            <li class="breadcrumb-item active">Modifer un utilisateur</li>
                        </ol>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Modification d'un utilisateur
                            </div>
                            <div class="card-body">
                            <form method="POST" action="update_users.php">
                                <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="<?php echo $resultat['username'] ?? $_POST['username'] ?? '';?>" required>
                                <?php if (isset($errors['username'])): ?>
                                        <div class="text-danger"> <?php echo $errors['username']; ?> </div>
                                    <?php endif; ?>
                            </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php  echo $resultat['email'] ?? $_POST['email'] ?? '';?>" required>
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="text-danger"> <?php echo $errors['email']; ?> </div>
                                    <?php endif; ?>
                                </div>
                                <div class="input-group mb-3">
                                        <span class="input-group-text">Admin</span>
                                        <select name="admin" class="form-control">
                                     <?php 
                                    $adminValue = isset($_POST['admin']) ? $_POST['admin'] : (isset($resultat['admin']) ? $resultat['admin'] : '');
                                      ?>
                                   <option value="1" <?php echo $adminValue == 1 ? 'selected' : ''; ?>>Oui</option>
                                   <option value="0" <?php echo $adminValue == 0 ? 'selected' : ''; ?>>Non</option>
                              </select>
                                 </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" value="" id="password" name="password">
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="text-danger"> <?php echo $errors['password']; ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="password_conf">
                                    <?php if (isset($errors['password_conf'])): ?>
                                        <div class="text-danger"> <?php echo $errors['password_conf']; ?></div>
                                    <?php endif; ?>
                                </div>
                                <input type="hidden" name="id" value="<?php echo  $resultat['id'] ?? $_POST['id'] ?? ''; ?>">
                                <button type="submit" class="btn btn-primary" name="update">Modifer</button>
                            </form>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
<?php
include "layout/footer.php";
?>