<?php
include "layout/header.php" ;
include_once "../class/product.php" ;
include_once "../class/category.php" ;
include_once "../class/user.php" ;
$users=new User();
$nbre_user= $users->countUser();
$products=new Product();
$nbreProduits= $products->countProduct();
$cte = new Category();
$nbreCate =$cte->countCate();
?>
           <div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Dashboard</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
            <div class="row">
                <?php
            if($is_admin){?>
                           
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary text-white mb-4 shadow">
                        <div class="card-body text-center">
                            <h5 class="card-title">Utilisateurs</h5>
                            <p class="display-4 fw-bold"><?=$nbre_user?></p>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="users.php">Voir details</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
                <?php
                    }?>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-success text-white mb-4 shadow">
                        <div class="card-body text-center">
                            <h5 class="card-title">Produits</h5>
                            <p class="display-4 fw-bold"><?=$nbreProduits?></p>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="produits.php">Voir Détails</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-danger text-white mb-4 shadow">
                        <div class="card-body text-center">
                            <h5 class="card-title">Categories</h5>
                            <p class="display-4 fw-bold"><?=$nbreCate?></p>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="categories.php">Voir Détails</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; Babi shop 2025</div>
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