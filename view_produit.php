<?php
include_once("layout/header.php");
include_once("class/product.php");
if(isset($_GET['id'])){
    $stmt=$db->prepare("SELECT 
                products.id AS product_id,
                products.name AS product_name,
                products.price AS product_price,
                products.description AS product_description,
                products.image as product_image,
                categories.name AS category_name,
                categories.description AS category_description
                FROM products
                LEFT JOIN categories ON products.category_id = categories.id
                WHERE products.id=:id");
    $stmt->bindParam(":id", $_GET["id"], PDO::PARAM_INT);
    $stmt->execute();
    $dd=$stmt->fetch(PDO::FETCH_ASSOC);
}


?>
<main class="mt-5 ">
  <div  class="ms-5" >
  <div class="  ms-5" >
  <div  class="container-fluid  ms-5" >
  <div class="container  mt-5 " >
    <div class="container mt-5   ">
        <!--Grid row-->
        <div class="row mx-4 ml-5">
            <!--Grid column-->
            <div class="col-md-3 mb-4 ">
               <div> <img src="<?="admin/Images/".$dd["product_image"] ?>" class="img-fluid " alt=""   /></div>
            </div>
            <!--Grid column-->

            <!--Grid column-->
            <div class="col-md-6 mb-4">
                <!--Content-->
                <div class="p-4 ml-4">
                    <div class="mb-3">
                        <a href="">
                            <span class="badge bg-primary me-1">Category</span>
                        </a>
                        <a href="">
                            <span class="badge bg-dark me-1"><?=$dd["category_name"]?></span>
                        </a>
                    </div>

                    <p class="lead">
                        <h2><?=$dd['product_name']?></h1>
                        <span><?=$dd['product_price']?></span>
                    </p>

                    <strong><p>Description</p></strong>

                    <p><?=$dd["product_description"]?></p>

                    <form class="d-flex justify-content-left">
                        <!-- Default input -->
                        <div class="form-outline me-1" style="width: 100px;">
                            <input type="number" value="1" class="form-control" />
                        </div>
                        <button class="btn btn-primary ms-1" type="submit">
                            Add to cart
                            <i class="fas fa-shopping-cart ms-1"></i>
                        </button>
                    </form>
                </div>
                <!--Content-->
            </div>
            <!--Grid column-->
        </div>
        <!--Grid row-->

        <!--Grid row-->
        
    </div>
  </div>
</div>
</div>
</div>
</main>














<?php
include_once("layout/footer.php");
?>