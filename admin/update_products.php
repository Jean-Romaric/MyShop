<?php
include_once "layout/header.php"  ;
require_once("../class/product.php") ;
require_once("../class/category.php") ;


// Check if the ID is set in the URL
if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $produit = new Product();
        $produit->setId($_GET["id"]);
        $resultat=$produit->showProduct() ;
        $cate= new Category();
        $all= $cate->allCategories() ;
        
}
if(isset($_POST["update"])){
    $produit = new Product();
    $produit->setId($_POST["id"]);
    $success= $produit->updateProduct();
    $cate= new Category();
    $all= $cate->allCategories() ;
    if(!$success){
        $errors= $produit->getErrors();
    }
    else{
        echo '<script>window.location.href="produits.php?message=Produits modifié avec succès";</script>';
        exit; 
    }
}
?>
 <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">produit</a></li>
                            <li class="breadcrumb-item active">Modifer un produit</li>
                        </ol>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Modification d'un produit
                            </div>
                            <div class="card-body">
                            <form method="POST" action="update_products.php" enctype="multipart/form-data">
                          <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo $resultat['name'] ?? $_POST['name'] ?? '';?>" required>
                                <?php if (isset($errors['name'])): ?>
                                        <div class="text-danger"> <?php echo $errors['name']; ?> </div>
                                    <?php endif; ?>
                            </div>
                                
                            <div class="mb-3">
                                <label for="description" class="form-label">description</label>
                                <input type="text" class="form-control" id="description" name="description" value="<?php echo $resultat['description'] ?? $_POST['description'] ?? '';?>" required>
                                <?php if (isset($errors['description'])): ?>
                                        <div class="text-danger"> <?php echo $errors['description']; ?> </div>
                                    <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Prix</label>
                                <input type="text" class="form-control" id="price" name="price" value="<?php echo $resultat['price'] ?? $_POST['price'] ?? '';?>" required>
                                <?php if (isset($errors['price'])): ?>
                                        <div class="text-danger"> <?php echo $errors['price']; ?> </div>
                                    <?php endif; ?>
                            </div>
                                <div class="input-group mb-3">
                                        <span class="input-group-text">Categories</span>
                                        <select name="categorie" class="form-control">
                                     <?php 
                                     foreach($all as $row){
                                        ?>
                                        <option value="<?=$row['id']?>"<?=$row['id']==$resultat['category_id'] ?'selected':'';?> ><?=$row["name"]?></option>
                                   <?php
                                     }
                                      ?>
                              </select>
                                 </div>
                                 <div class="input-group mb-3">
                              <input  name="image" class="form-control form-control-lg" id="image" type="file" />           
                              <?php if (isset($errors['image'])): ?>
                              <div class="text-danger"> <?php echo $errors['image']; ?> </div>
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