<?php
include_once("layout/header.php");
/*if( isset($_GET['alpha']) && $_GET['alpha']!='' && isset($_GET['price']) && $_GET['price']!=''){
         $search = $_GET['search'];
         $price=$_GET['price'];
         $alpha=$_GET['alpha'];
         try{
          $stmt= $db->prepare('SELECT * FROM products where name LIKE "%'.$search.'%" order by name '.$alpha.'');
          $stmt->execute();
          $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
         }
         catch(PDOException $e){
          echo ''.$e->getMessage();
         }
        
}*/
 if(isset($_GET['search'])){
    $search = $_GET['search'];
    $produits= new Product();
    $result = $produits->searchProduit($search);
}
?>
  <!--section produit-->  
  <section class="pb-5">
      <div class="container-lg">

        <div class="row">
          <div class="col-md-12">
           <form action="" method="get">
            <div class="section-header d-flex flex-wrap justify-content-between my-4">
            
              <div class="col-md-3-none d-md-block">
               <div><h5>Resultat de la recherche pour:</h5><span><?=$search?></span></div>
               
              </div>
              <div class="col-md-2-none d-md-block">
                <input type="hidden" name="search" value="<?=$search ?? '' ?>" >
                  <button type="submit" class="btn btn-primary">filtrer</button>           
                <a href="search.php"><button class="btn btn-danger">reset</button></a>               
  
                </div>

              <!--boutton vert d-flex align-items-center">
                <a href="#" class="btn btn-primary rounded-1">View All</a>
              </div> -->
            </div>
            </form>
            
          </div>
        </div>
        
        <div class="row">
          <div class="col-md-12">

            <div class="product-grid  row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-3">

              
                <?php
                if($result){
                foreach($result as $row){
                  ?>
                  <div class="col">
                <div class="product-item">
                  <figure>
                  <a href="view_produit.php?id=<?=$row["product_id"]?>" title="Product Title">
                  <img src="<?="admin/Images/". $row["product_image"] ?>" alt="Product Thumbnail" class="tab-image">
                    </a>
                  </figure>
                  <div class="d-flex flex-column text-center">
                    <h3 class="fs-6 fw-normal"><?=$row["product_name"]?></h3>
                    <div>
                      <span class="rating">
                        <svg width="18" height="18" class="text-warning"><use xlink:href="#star-full"></use></svg>
                        <svg width="18" height="18" class="text-warning"><use xlink:href="#star-full"></use></svg>
                        <svg width="18" height="18" class="text-warning"><use xlink:href="#star-full"></use></svg>
                        <svg width="18" height="18" class="text-warning"><use xlink:href="#star-full"></use></svg>
                        <svg width="18" height="18" class="text-warning"><use xlink:href="#star-half"></use></svg>
                      </span>
                      <span>(222)</span>
                    </div>
                    <div class="d-flex justify-content-center align-items-center gap-2">
                      <del>$24.00</del>
                      <span class="text-dark fw-semibold"><?=$row["product_price"]?></span>
                      <span class="badge border border-dark-subtle rounded-0 fw-normal px-1 fs-7 lh-1 text-body-tertiary">10% OFF</span>
                    </div>
                    <div class="button-area p-3 pt-0">
                      <div class="row g-1 mt-2">
                        <div class="col-3"><input type="number" name="quantity" class="form-control border-dark-subtle input-number quantity" value="1"></div>
                        <div class="col-7"><a href="#" class="btn btn-primary rounded-1 p-2 fs-7 btn-cart"><svg width="18" height="18"><use xlink:href="#cart"></use></svg> Add to Cart</a></div>
                        <div class="col-2"><a href="#" class="btn btn-outline-dark rounded-1 p-2 fs-6"><svg width="18" height="18"><use xlink:href="#heart"></use></svg></a></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>




           <?php
                }
              }
              else{
                echo "<h2>No result found</h2>" ;
              }
                 ?>
              
            </div>
            <!-- / product-grid -->


          </div>
     
        </div>
  
      </div>
    </section>
    <!-- end section produit--> 


























    
<?php
include_once("layout/footer.php");
?>
