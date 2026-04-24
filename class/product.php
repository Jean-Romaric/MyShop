<?php
 define("ERROR_LOG_FILE","error_log_file.log") ;
require_once("Database.php") ;
class Product{
    private $id;
    private $name;
    private $price;
    private $description;
    private $image ;
    private $error ;
     public function __construct($id=0,$name="",$price="", $description= "",$image="")
     {
        $this->id=$id;
        $this->name=$name;
        $this->price=$price;
        $this->description=$description;
        $this->image=$image;
     }
     public function getId(){
        return $this->id;
     }
     public function getName(){
        return $this->name;
     }
     public function getPrice(){
        return $this->price;
     }
     public function getDescription(){
        return $this->description;
     }
     public function getImage(){
        return $this->image;
     }
     public function setId($id){
        $this->id=$id;
     }
     public function setName($name){
            $this->name=$name;
     }
     public function setPrice($price){
        $this->price=$price;
     }
     public function setDescription($description){
        $this->description=$description;
     }  
     public function setImage($image){
        $this->image=$image;
     }
     public function allProduct(){
        global $db;
        try {
            $stmt = $db->prepare("SELECT products.name,products.id as pid,products.price,products.category_id,products.image,products.description,products.created_at,categories.id, 
            categories.name as cname
            FROM products 
            LEFT JOIN categories on products.category_id=categories.id") ;
            $stmt->execute() ;
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC) ;
            return $result ;
        }
        catch(PDOException $e) {
         error_log($e->getMessage(),3,ERROR_LOG_FILE);
        }
        
     }
     public function addProduct(){
            global $db;
            $name = trim($_POST['name']) ;
            $price = trim($_POST['price']) ;
            $description = trim($_POST['description']) ;
            $categorie = $_POST['categorie'] ;
            $image = $_FILES['image']['name'] ;
            $imagePath ='Images/'.basename($image) ;
             $imageExtension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

           if($name===""){
               $this->error['name'] = "Le nom est obligatoire";
           }
           if($price===""){
               $this->error['price'] = "Le prix est obligatoire";
           }
           else if(!is_numeric($price)||$price <= 0){
               $this->error['price'] = "Le prix doit être un nombre positif";
           }
           if($description===""){
                  $this->error['description'] = "La description est obligatoire";
            }
            if(empty($image)){
                  $this->error['image'] = "L'image est obligatoire";
            }
            else if($imageExtension != "jpg" && $imageExtension != "png" && $imageExtension != "jpeg" && $imageExtension != "gif" ){
                $this->error['image'] = "Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés.";
            }
            else if($_FILES['image']['size'] > 6 * 1024 * 1024){
                $this->error['image'] = "Le fichier est trop volumineux";
            }
             /*  $unique_image = uniqid() . '.' .basename($image);
               $imagePath ='Images/'.$unique_image ;
               $imageExtension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
               if($imageExtension != "jpg" && $imageExtension != "png" && $imageExtension != "jpeg" && $imageExtension != "gif" ){
                   $this->error['image'] = "Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés.";
               }
               else if($_FILES['image']['size'] > 6 * 1024 * 1024){
                   $this->error['image'] = "Le fichier est trop volumineux";
               }
               else if(!move_uploaded_file($_FILES['image']['tmp_name'],$imagePath)){
                   $this->error['image'] = "Erreur lors du téléchargement du fichier";
               }
            }*/
            if((empty($this->error))){
                  try{
                    if(!move_uploaded_file($_FILES['image']['tmp_name'],$imagePath)){
                        $this->error['image'] = "Impossible de charger l'image";
                        return false;
                    }
                    
                     $stmt=$db->prepare("INSERT INTO products(name,price,description,category_id,image)values(:nam,:price,:descr,:categorie,:images)") ;                     
                     $stmt->bindParam(":nam",$name);
                     $stmt->bindParam(":price",$price);
                     $stmt->bindParam(":descr",$description);
                     $stmt->bindParam(":images",$image);
                     $stmt->bindParam(":categorie",$categorie);

                     if( $stmt->execute()){
                                 return true ;
                             }
                     else{
                         return false ;
                        }
                       
                     }
                     catch(PDOException $e) {
                            error_log($e->getMessage(),3,ERROR_LOG_FILE);
                     }
                 }
        else {
      return false ;
     }
   }
     public function showProduct(){
        global $db;
        try {
            $stmt = $db->prepare("SELECT * FROM products WHERE id=:id") ;
            $stmt->bindParam(":id", $this->id) ;
            $stmt->execute() ;
            $result = $stmt->fetch(PDO::FETCH_ASSOC) ;
            return $result ;
        }
        catch(PDOException $e) {
            return $e->getMessage();

        }
     }
     public function updateProduct(){
        global $db;
        $name = trim($_POST['name']) ;
        $price = trim($_POST['price']) ;
        $description = trim($_POST['description']) ;
        $image = $_FILES['image']['name'] ;
        $categorie = $_POST['categorie'] ;
        if($name===""){
            $this->error['name'] = "Le nom est obligatoire";
        }
        if($price===""){
            $this->error['price'] = "Le prix est obligatoire";
        }
        else if(!is_numeric($price)||$price <= 0){
            $this->error['price'] = "Le prix doit être un nombre positif";
        }
        if($description===""){
               $this->error['description'] = "La description est obligatoire";
         }
         if(!empty($image))
         {
            //$unique_image = uniqid().basename($image);
            $imagePath ='Images/'.basename($image) ;
            $imageExtension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
            if($imageExtension != "jpg" && $imageExtension != "png" && $imageExtension != "jpeg" && $imageExtension != "gif" ){
                $this->error['image'] = "Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés.";
            }
            else if($_FILES['image']['size'] > 6 * 1024 * 1024){
                $this->error['image'] = "Le fichier est trop volumineux";
            }
            else if(!move_uploaded_file($_FILES['image']['tmp_name'],$imagePath)){
                $this->error['image'] = "Erreur lors du téléchargement du fichier";
            }
         }
         if((empty($this->error))){
            if(!empty($image)){
               try{
                  $stmt=$db->prepare("UPDATE  products 
                  SET name=:nam,price=:price,description=:descr,image=:images,category_id=:categorie
                  WHERE id=:id");
                  $stmt->bindParam(":id",$this->id);
                  $stmt->bindParam(":nam",$name);
                  $stmt->bindParam(":price",$price);
                  $stmt->bindParam(":descr",$description);
                  $stmt->bindParam(":categorie",$categorie);
                  $stmt->bindParam(":images",$image);
                  if( $stmt->execute()){
                              return true ;
                        }
                    
                  }
                  catch(Exception $e) {
                      return $e->getMessage();
          
                  }
            }
            else{
                try{
                    $stmt=$db->prepare("UPDATE  products 
                    SET name=:nam,price=:price,description=:descr,category_id=:categorie
                    WHERE id=:id");
                    $stmt->bindParam(":id",$this->id);
                    $stmt->bindParam(":nam",$name);
                    $stmt->bindParam(":price",$price);
                    $stmt->bindParam(":descr",$description);
                    $stmt->bindParam(":categorie",$categorie);
                    if( $stmt->execute()){
                                return true ;
                            }
                      
                    }
                    catch(Exception $e) {
                        return $e->getMessage();
            
                    }
            }
           
         }
         else{
             return false ;
         }
       
     }
     public function deleteProduct(){
        global $db;
        try{
            $stmt=$db->prepare("DELETE FROM products where id=:id");
            $stmt->bindParam(":id",$this->id);
            error_log($this->id,3,ERROR_LOG_FILE);
            $stmt->execute() ;            
        }
       catch(PDOException $e) {
        error_log($e->getMessage(),3,ERROR_LOG_FILE);
    }
     }
     public function getErrors(){
        return $this->error ;
     }
     public function countProduct(){
        global $db;
        try{
            $stmt=$db->prepare("SELECT COUNT(*) AS nb_produits FROM  products");
            $stmt->execute();
            $result=$stmt->fetch(PDO::FETCH_ASSOC);
            $nb_produits = (int)$result['nb_produits'];
            return $nb_produits ;
        }
        catch(PDOException $e) {
            return $e->getMessage();
        }
     } 
     public function searchProduit($model){
            global $db ;
            try{
                $stmt=$db->query('SELECT 
                products.id AS product_id,
                products.name AS product_name,
                products.price AS product_price,
                products.description AS product_description,
                products.image as product_image,
                categories.name AS category_name,
                categories.description AS category_description
                FROM products
                LEFT JOIN categories ON products.category_id = categories.id
                WHERE 
                products.name LIKE "%'.$model.'%"
                OR products.description LIKE "%'.$model.'%"
                OR categories.name LIKE "%'.$model.'%"
                OR categories.description LIKE "%'.$model.'%" ');
                $stmt->execute();
                $result= $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $result ;

            }
            catch(PDOException $e) {
                error_log($e->getMessage(),3,ERROR_LOG_FILE);
            }
     }  
}
















?>