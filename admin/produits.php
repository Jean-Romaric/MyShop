<?php
include_once("layout/header.php") ;
require_once("../class/product.php");
require_once("../class/category.php");
$errors = [];
$showModal = false;
if(isset($_POST["action"])){
  if($_POST["action"]=="supprimer"){
    $produit = new Product();
    $produit->setId($_POST["id"]); 
    $produit->deleteProduct();
  }
  else if($_POST["action"]=="ajouter"){
    $produit = new Product();
    $success = $produit->addProduct();
    if (!$success) {
        $errors = $produit->getErrors();
        $showModal = true;
    }
  }
}
$produit = new Product();
$resultat=$produit->allProduct();
$cate = new Category();
$ct=$cate->allCategories();
?>
    <div id="layoutSidenav_content">
    <main>
    <?php if (isset($_GET['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($_GET['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Tables</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="admin.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Produits</li>
            </ol>
            <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Gestion des Produits</h4>
                    <button class="btn btn-success" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Ajouter</button>
                </div>
                <div class="card-body">
                    <!-- Modal Ajouter -->
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="offcanvas offcanvas-end <?php echo $showModal ? 'show' : '';?>" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="offcanvasRightLabel">Ajouter Un Produit</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <div class="mb-3">
                                    <label for="productName" class="form-label">Nom du produit</label>
                                    <input type="text" id="productName" class="form-control" placeholder="Nom du produit" name="name" value="<?php echo $_POST['name'] ??''?>">
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="text-danger"> <?php echo $errors['name']; ?> </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="productDescription" class="form-label">Description</label>
                                    <textarea id="productDescription" class="form-control" name="description" placeholder="Description du produit" rows="4" ><?php echo $_POST['description'] ??''?>"</textarea>
                                    <?php if (isset($errors['description'])): ?>
                                        <div class="text-danger"> <?php echo $errors['description']; ?> </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="productPrice" class="form-label">Prix</label>
                                    <input type="text" id="productPrice" class="form-control" name="price" value="<?php echo $_POST['price'] ??''?>" placeholder="Prix du produit">
                                    <?php if (isset($errors['price'])): ?>
                                        <div class="text-danger"> <?php echo $errors['price']; ?> </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="productCategory" class="form-label">Catégories</label>
                                    <select name="categorie" id="productCategory" class="form-select">
                                        <?php foreach($ct as $d): ?>
                                            <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="productImage" class="form-label">Image</label>
                                    <input name="image" class="form-control" id="productImage" type="file">
                                    <?php if (isset($errors['image'])): ?>
                                        <div class="text-danger"> <?php echo $errors['image']; ?> </div>
                                    <?php endif; ?>
                                </div>

                                <div class="text-center">
                                    <button class="btn btn-primary" type="submit" name="action" value="ajouter">Ajouter</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- Fin Modal -->
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Liste des produits
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Aperçu</th>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Prix</th>
                                <th>Catégories</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($resultat as $row): ?>
                                <tr>
                                    <td><img class="datatable-img" src="<?php echo 'Images/'.$row['image']; ?>" alt=""></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['description'] ?></td>
                                    <td><?= $row['price'] ?></td>
                                    <td><?= $row['cname'] ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal<?= $row['pid']; ?>">Voir</button>
                                        <a href="update_products.php?id=<?= $row['pid']; ?>" class="btn btn-primary btn-sm">Modifier</a>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?= $row['pid']; ?>">Supprimer</button>
                                    </td>
                                </tr>
                                <!-- Modals -->
                                <div class="modal fade" id="viewModal<?= $row['pid']; ?>" tabindex="-1" aria-labelledby="viewModalLabel<?= $row['pid']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="viewModalLabel<?= $row['pid']; ?>">Détails du produit</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <img src="<?= 'Images/'.$row['image']; ?>" alt="<?= $row['name']; ?>" class="img-fluid rounded">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Nom:</strong> <?= $row['name']; ?></p>
                                                        <p><strong>Description:</strong> <?= $row['description']; ?></p>
                                                        <p><strong>Prix:</strong> <?= $row['price']; ?> FCFA</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="staticBackdrop<?= $row['pid']; ?>" data-bs-backdrop="static" tabindex="-1" aria-labelledby="staticBackdropLabel<?= $row['pid']; ?>" aria-hidden="true">
                                    <form action="" method="post">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="staticBackdropLabel<?= $row['pid']; ?>">Suppression de produit</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Voulez-vous vraiment supprimer ce produit  ?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <input type="hidden" name="id" value="<?= $row['pid']; ?>">
                                                    <button type="submit" name="action" value="supprimer" class="btn btn-danger btn-sm">Oui</button>
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Non</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; Babi Shop 2024</div>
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
include("layout/footer.php")
?>