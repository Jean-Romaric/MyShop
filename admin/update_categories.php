<?php
include_once "layout/header.php"  ;
require_once("../class/category.php") ;

// Check if the ID is set in the URL
if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $cate = new Category();
        $cate->setId($_GET["id"]);
        $resultat=$cate->showCategory() ;
        $all= $cate->allCategories() ;
        
}
else if(isset($_POST["update"])){
    $cate = new Category();
    $cate->setId($_POST["id"]);
    $success= $cate->updateCategory();
    if(!$success){
        $errors= $cate->getErrors();
        $resultat=$cate->showCategory() ;
        $all= $cate->allCategories() ;
    }
    else{
        echo '<script>window.location.href="categories.php?message=categorie modifié avec succès";</script>';
    }
}
else {
    header('Location : categories.php');

}
?>
 <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">categorie</a></li>
                            <li class="breadcrumb-item active">Modifer une categorie</li>
                        </ol>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Modification d'une categorie
                            </div>
                            <div class="card-body">
                            <form method="POST" action="update_categories.php" enctype="multipart/form-data">
                          <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo $resultat['name'] ?? $_POST['name'] ?? '';?>" >
                                <?php if (isset($errors['name'])): ?>
                                        <div class="text-danger"> <?php echo $errors['name']; ?> </div>
                                    <?php endif; ?>
                            </div>
                                
                            <div class="mb-3">
                                <label for="description" class="form-label">description</label>
                                <input type="text" class="form-control" id="description" name="description" value="<?php echo $resultat['description'] ?? $_POST['description'] ?? '';?>" >
                                <?php if (isset($errors['description'])): ?>
                                        <div class="text-danger"> <?php echo $errors['description']; ?> </div>
                                    <?php endif; ?>
                            </div>
                                <div class="input-group mb-3">
                                        <span class="input-group-text">Parent</span>
                                        <select name="parent_id" class="form-control">
                                            <option value="0">Aucune</option>
                                     <?php 
                                     foreach($all as $row){
                                        ?>
                                        <option value="<?=$row['id']?>"<?=$row['id']==$resultat['parent_id'] ?'selected':'';?> ><?=$row["name"]?></option>
                                   <?php
                                     }
                                      ?>
                              </select>
                              <?php if (isset($errors['parent_id'])): ?>
                                        <div class="text-danger"> <?php echo $errors['parent_id']; ?> </div>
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