<?php
include_once "layout/header.php";
require_once("../class/user.php");
if (isset($_SESSION['admin']) && $_SESSION['admin'] == 0) {
    echo '<script>window.location.href ="admin.php";</script>';
    exit;
}
$errors = [];
$showModal = false;
if (isset($_POST["action"])) {
    if ($_POST["action"] == "supprimer") {
        $user = new User();
        $user->setId($_POST["id"]);
        $user->deleteUser();
    } else if ($_POST["action"] == "ajouter") {
        $user = new User();
        $success = $user->addUser();
        if (!$success) {
            $errors = $user->getErrors();
            $showModal = true;
        }
    }
}
$user = new User();
$resultat = $user->allUser();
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
            <h1 class="mt-4">Gestion des Utilisateurs</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="admin.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Utilisateurs</li>
            </ol>
            <div class="card mb-4">
                <div class="card-body">
                    <button class="btn btn-success float-end" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Ajouter un Utilisateur</button>

                    <!-- Modal Ajouter -->
                    <form action="" method="post">
                        <div class="offcanvas offcanvas-end <?php echo $showModal ? 'show' : ''; ?>" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="offcanvasRightLabel">Ajouter Un Utilisateur</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Nom d'utilisateur</label>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Nom d'utilisateur">
                                    <?php if (isset($errors['username'])): ?>
                                        <div class="text-danger"> <?php echo $errors['username']; ?> </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="text-danger"> <?php echo $errors['email']; ?> </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Mot de Passe</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Mot de Passe">
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="text-danger"> <?php echo $errors['password']; ?> </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <label for="password_conf" class="form-label">Confirmation Mot de Passe</label>
                                    <input type="password" class="form-control" id="password_conf" name="password_conf" placeholder="Confirmer le Mot de Passe">
                                    <?php if (isset($errors['password_conf'])): ?>
                                        <div class="text-danger"> <?php echo $errors['password_conf']; ?> </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <label for="admin" class="form-label">Admin</label>
                                    <select id="admin" name="admin" class="form-select">
                                        <option value="1">Oui</option>
                                        <option value="0">Non</option>
                                    </select>
                                </div>
                                <div class="d-grid">
                                    <button class="btn btn-primary" name="action" value="ajouter" type="submit">Ajouter</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Liste des Utilisateurs
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nom d'utilisateur</th>
                                <th>Email</th>
                                <th>Date de Création</th>
                                <th>Admin</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($resultat as $row): ?>
                            <tr>
                                <td><?php echo $row["username"]; ?></td>
                                <td><?php echo $row["email"]; ?></td>
                                <td><?php echo $row["created_at"]; ?></td>
                                <td><?php echo $row["admin"] == 1 ? "Admin" : "Utilisateur"; ?></td>
                                <td>
                                    <a href="update_users.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Modifier</a>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $row['id']; ?>">Supprimer</button>
                                </td>
                            </tr>
                            <!-- Modal Supprimer -->
                            <div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel">Supprimer l'Utilisateur</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Voulez-vous vraiment supprimer cet utilisateur ?
                                        </div>
                                        <div class="modal-footer">
                                            <form action="" method="post">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" name="action" value="supprimer" class="btn btn-danger">Oui</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Non</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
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
                    <a href="#">Privacy Policy</a> &middot;
                    <a href="#">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>
</div>
<?php
include "layout/footer.php";
?>
