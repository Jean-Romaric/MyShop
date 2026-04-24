<?php
include_once("layout/header.php") ;
require_once("../class/category.php") ;
require_once("../class/Database.php") ;
$errors = [];
$showModal = false;
if(isset($_POST["action"])){
  if($_POST["action"]=="supprimer"){
    $cate = new Category();
    $cate->setId($_POST["id"]); 
    $cate->deleteCategory();
  }
  else if($_POST["action"]=="ajouter"){
    $cate = new Category();
    $success = $cate->addCategory();
    if (!$success) {
        $errors = $cate->getErrors();
        $showModal = true;
    }
    
  }
}
$cate = new Category();
$resultat=$cate->allCategories();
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
            <h1 class="mt-4">Categories</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="admin.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Categories</li>
            </ol>
            
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Gestion des Categories</h4>
                    <button class="btn btn-success" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Ajouter</button>
                </div>
                
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="offcanvas offcanvas-end <?php echo $showModal ? 'show' : '';?>" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="offcanvasRightLabel">Ajouter Une Categorie</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom de la categorie</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo $_POST['name'] ??''?>" placeholder="Entrez le nom de la categorie">
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="text-danger mt-1"> <?php echo $errors['name']; ?> </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" value="<?php echo $_POST['description'] ??''?>" rows="3" placeholder="Entrez une description"></textarea>
                                    <?php if (isset($errors['description'])): ?>
                                        <div class="text-danger mt-1"> <?php echo $errors['description']; ?> </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="parent_id" class="form-label">Parent</label>
                                    <select class="form-select" id="parent_id" name="parent_id">
                                        <option value="0">Aucune</option>
                                        <?php foreach ($resultat as $d): ?>
                                            <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="action" value="ajouter" class="btn btn-primary">Ajouter</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Liste des Categories
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Parent</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultat as $row): ?>
                                <tr>
                                    <td><?= $row["name"] ?></td>
                                    <td><?= $row["description"] ?></td>
                                    <td><?= $cate->getinfo($row['parent_id']) ?></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal<?= $row['id'] ?>">Voir</button>
                                        <a href="update_categories.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id'] ?>">Supprimer</button>
                                    </td>
                                </tr>

                                <!-- Voir Modal -->
                                <div class="modal fade" id="viewModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel<?= $row['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="viewModalLabel<?= $row['id'] ?>">Détails de la Categorie</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Nom :</strong> <?= $row['name'] ?></p>
                                                <p><strong>Description :</strong> <?= $row['description'] ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Supprimer Modal -->
                                <div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                    <form action="" method="post">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteModalLabel">Confirmation de Suppression</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Voulez-vous vraiment supprimer cette categorie ?</p>
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" name="action" value="supprimer" class="btn btn-danger">Oui</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Non</button>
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