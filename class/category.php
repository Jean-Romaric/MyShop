<?php
require_once("Database.php") ;
class Category{
    private   $id ;
    private $name ;
    private $parent_id ;
    private $error ;
    public function __construct($id=0,$name="",$parent_id=0) {
        $this->id = $id ;
        $this->name = $name ;
        $this->parent_id = $parent_id ;
    }
    public function getId(){
        return $this->id ;
    }
    public function setId($id){
        $this->id = $id ;
    }
    public function getName(){
        return $this->name ;
    }
    public function setUsername($name){
        $this->name = $name ;
    }
    public function addCategory(){
        global $db;
        try{
            $name = trim($_POST['name']) ;
            $parent_id = $_POST['parent_id'] ;
            $description = trim($_POST['description']) ;
            if($parent_id==0){
                $parent_id = NULL ;
            }
            if ($name==="") {
                $this->error['name'] = 'Le nom de la catégorie est requis.';
            }
            if ($description==="") {
                $this->error['description'] = 'La description est requise';
            }
            if(empty($this->error)){
                $stmt=$db->prepare("SELECT * FROM categories where name=:name");
                $stmt->bindParam(":name",$name);
                $stmt->execute() ;
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($result){
                    $this->error['name'] = 'Cette categorie existe déjà.';
                    return false ;
                }
                if($parent_id==0){
                     $parent_id = NULL ;
                }
                $stmt=$db->prepare("INSERT INTO  categories(name,parent_id,description)values(:nam,:pi,:descr)");
                $stmt->bindParam(":nam",$name);
                $stmt->bindParam(":pi",$parent_id);
                $stmt->bindParam(":descr",$description);
                $stmt->execute() ;
                return true ;
            }
            else{
                return false ;
            }   

        }
        catch(PDOException $e) {
           return $e->getMessage();
        }

     }

    public function allCategories(){
        global $db;
        try{
            $query = "SELECT * FROM categories" ;
            $stmt= $db->prepare($query);
            $stmt->execute() ;
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC) ;
            return $result ;
        }
        catch(Exception $e){
            return $e->getMessage() ;
        }

    }
    public function showCategory(){
        try {
            global $db;
            $stmt=$db->prepare("SELECT * FROM categories where id=:id");
            $stmt->bindParam(":id", $this->id);
            $stmt->execute() ;
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch(PDOException $e){
            return $e->getMessage();
        }
    }
    public function updateCategory(){
        global $db ;
        $name = $_POST['name'] ;
        $parent_id = $_POST['parent_id'];
        $description = $_POST['description'] ;
        if (empty($_POST['name'])) {
            $this->error['name'] = 'Le nom d\'utilisateur est requis.';
        }
        if(empty($_POST['description'])) {
            $this->error['description'] = 'La description est  requise';
        }
        if($parent_id==$this->id){
            $this->error['parent_id'] = 'Vous ne pouvez pas choisir cette categorie comme parent';
        }
        if(empty($this->error)){
            $stmt=$db->prepare("SELECT * FROM categories where name=:name and id!=:id");
            $stmt->bindParam(":name",$name);
            $stmt->bindParam(":id",$this->id);
            $stmt->execute() ;
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result){
                $this->error['name'] = 'Cette categorie existe déjà.';
                return false ;
            }
            $stmt=$db->prepare("SELECT * FROM categories where id=:id");
            $stmt->bindParam(":id",$parent_id);
            try{
                if($parent_id==0){
                    $parent_id = NULL ;
               }
                $stmt=$db->prepare("UPDATE  categories 
                SET name=:n,parent_id=:pi,description=:descr WHERE id=:id");
                $stmt->bindParam(":id",$this->id);
                $stmt->bindParam(":n",$name);
                $stmt->bindParam(":pi",$parent_id);
                $stmt->bindParam(":descr",$description);
                $stmt->execute() ;
                return true ;
                }
                catch(PDOException $e){
                    return $e->getMessage();
                }
        }
        else{
            return false ;
        }   
        
        

    }
    public function deleteCategory(){
        global $db ;
        $stmt=$db->prepare("DELETE FROM categories where id=:id");
        $stmt->bindParam(":id",$this->id);
        if($stmt->execute()){
           // header("Location:users.php");
        }
    }
    public function getErrors() {
        return $this->error;
    }
    public function getinfo($pid){
        global $db ;
        $stmt=$db->prepare("SELECT name FROM categories where id=:id");
        $stmt->bindParam(":id",$pid);
        $stmt->execute() ;
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            return $result["name"];
        }
        else{
            return null ;
           
        }
    }
    public function getCategories(){
        global $db ;
        $stmt = $db->prepare("SELECT id, name,parent_id FROM categories   ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function  countCate(){
        global $db ;
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM categories");
        $stmt->execute();
        $result=$stmt->fetch(PDO::FETCH_ASSOC);
        $nb_cte= (int)$result['total'];
        return $nb_cte   ;
    }
  
}


?>