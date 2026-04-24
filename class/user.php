<?php
require_once("Database.php") ;
define("ERROR_LOG_FILE","error_log_file.log") ;
class User{
    private   $id ;
    private $username ;
    private $email ;
    private  $admin ;
    private $password ;
    private $error ;
    public function __construct($id=0,$username="",$email="",$admin=0) {
        $this->id = $id ;
        $this->username = $username ;
        $this->email = $email ;
        $this->admin = $admin ;
    }
    public function getId(){
        return $this->id ;
    }
    public function setId($id){
        $this->id = $id ;
    }
    public function getUsername(){
        return $this->username ;
    }
    public function setUsername($username){
        $this->username = $username ;
    }
    public function addUser(){
        global $db;
        try{
            $username = trim($_POST['username']) ;
            $email = $_POST['email'] ;
            $password = trim($_POST['password']);
            $password_conf = trim($_POST['password_conf']) ;
            if(isset($_POST["admin"])){
                $admin = $_POST["admin"] ;
            }
            else{
                $admin = 0;
            }
            $date = date("Y-m-d");
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $regex = '/^([a-z0-9_\.-]+)@([\da-z\.-]+)\.([a-z\.]{2,6})$/';
            if ($username==="") {
                $this->error['username'] = 'Le nom d\'utilisateur est requis.';
            }
            if (  !preg_match($regex, $email)) {
                $this->error['email'] = 'Veuillez entrer une adresse email valide.';
            }
            if (empty($_POST['password'])) {
                $this->error['password'] = 'Le mot de passe est requis.';
            }
            else if(strlen($password)<8){
                $this->error['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            else if($password != $password_conf){
                $this->error['password_conf'] = 'Les mots de passe ne correspondent pas.';
            }  
           
            if(empty($this->error)){
                $stmt=$db->prepare("SELECT * FROM users where email=:email");
                $stmt->bindParam(":email",$email);
                $stmt->execute() ;
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($result){
                    $this->error['email'] = 'Cet email existe déjà.';
                    return false ;
                }
                $stmt=$db->prepare("SELECT * FROM users where username=:username");
                $stmt->bindParam(":username",$username);
                $stmt->execute() ;
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($result){
                    $this->error['username'] = 'Cet utilisateur existe déjà.';
                    return false ;
                }
                $stmt=$db->prepare("INSERT INTO  users(username,email,password,admin,created_at)values(:nam,:mail,:pass,:admi,:d)");
                $stmt->bindParam(":nam",$username);
                $stmt->bindParam(":mail",$email);
                $stmt->bindParam(":pass",$hash);   
                $stmt->bindParam(":admi",$admin);    
                $stmt->bindParam(":d",$date) ; 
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

    public function allUser(){
        global $db;
        try{
            $query = "SELECT * FROM users" ;
            $stmt= $db->prepare($query);
            $stmt->execute() ;
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC) ;
            return $result ;
        }
        catch(Exception $e){
            return $e->getMessage() ;
        }

    }
    public function showUser(){
        try {
            global $db;
            $stmt=$db->prepare("SELECT * FROM users where id=:id");
            $stmt->bindParam(":id", $this->id);
            $stmt->execute() ;
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch(PDOException $e){
            return $e->getMessage();
        }
    }
    public function updateUser(){
        global $db ;
        $username =  trim($_POST['username']);
        $email = $_POST['email'] ;
        $password = trim($_POST['password']);
        $password_conf =trim($_POST['password_conf']) ;
        $admin = $_POST['admin'] ;
        $regex = '/^([a-z0-9_\.-]+)@([\da-z\.-]+)\.([a-z\.]{2,6})$/';
        $date_modif=date("Y-m-d");  
        if ($username==="") {
            $this->error['username'] = 'Le nom d\'utilisateur est requis.';
        }
        if ( !preg_match($regex, $email)) {
            $this->error['email'] = 'Veuillez entrer une adresse email valide.';
        }
    if(empty($this->error)){
            $stmt=$db->prepare("SELECT * FROM users where email=:email and id!=:id");
            $stmt->bindParam(":email",$email);
            $stmt->bindParam(":id",$this->id);
            $stmt->execute() ;
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result){
                $this->error['email'] = 'Cet email existe déjà.';
                return false ;
            }
            $stmt=$db->prepare("SELECT * FROM users where username=:username and id!=:id");
            $stmt->bindParam(":username",$username);
            $stmt->bindParam(":id",$this->id);
            $stmt->execute() ;
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result){
                $this->error['username'] = 'Cet utilisateur existe déjà.';
                return false ;
            }
            try{
                if(empty($_POST['password'])){
     
                $stmt=$db->prepare("UPDATE  users 
                SET email=:email,username=:username,admin=:adm,date_modif=:date_modif WHERE id=:id");
                $stmt->bindParam(":id",$this->id);
                $stmt->bindParam(":username",$username);
                $stmt->bindParam(":email",$email);
                $stmt->bindParam(":adm",$admin);
                $stmt->bindParam(":date_modif",$date_modif);
                $stmt->execute() ;
                return true ;
                }
                else{
                    if ($password==="") {
                        $this->error["password"] = "Le mot de passe est obligatoire";
                        return false ;
                    }
                    if(strlen($password)<8){
                            $this->error['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
                        }
                        else if($password != $password_conf){
                            $this->error['password_conf'] = 'Les mots de passe ne correspondent pas.';
                        }  
                    }
                   
                    $password=password_hash($password, PASSWORD_DEFAULT);
                    $stmt=$db->prepare("UPDATE  users 
                    set email=:email,username=:username,password=:password,admin=:adm,date_modif=:date_modif WHERE id=:id");
                    $stmt->bindParam(":id",$this->id);
                    $stmt->bindParam(":username",$username);
                    $stmt->bindParam(":email",$email);
                    $stmt->bindParam(":password",$password);
                    $stmt->bindParam(":adm",$admin);
                    $stmt->bindParam("date_modif",$date_modif);
                    $stmt->execute() ;
                    return true ;
                }
                
            
                catch(PDOException $e){
                    error_log($e->getMessage(),3,ERROR_LOG_FILE);

                }
        }
        else{
            return false ;
        }   
        
        

    }
    public function deleteUser(){
        global $db ;
        $stmt=$db->prepare("DELETE FROM users where id=:id");
        $stmt->bindParam(":id",$this->id);
        if($stmt->execute()){
           // header("Location:users.php");
        }
    }
    public function getErrors() {
        return $this->error;
    }
    public function signIn(){
        global $db ;
        $email = $_POST['email'] ;
        $password = trim($_POST['password']) ;
        $regex = '/^([a-z0-9_\.-]+)@([\da-z\.-]+)\.([a-z\.]{2,6})$/';
        if (!preg_match($regex, $email)) {
            $this->error['email'] = 'Veuillez entrer une adresse email valide.';
        }
        if ($password==="") {
            $this->error['password'] = 'Le mot de passe est requis.';
        }
        else if(strlen($password)<8){
            $this->error['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }  
        if(empty($this->error)){
        $stmt=$db->prepare("SELECT * FROM users where email=:email");
        $stmt->bindParam(":email",$email);
        $stmt->execute() ;
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if($result){
            if(password_verify($password,$result['password'])){
                $_SESSION['id'] = $result['id'] ;
                $_SESSION['username'] = $result['username'] ;
                $_SESSION['email'] = $result['email'] ;
                $_SESSION['admin'] = $result['admin'] ;
                return true ;
            }
            else{
                $this->error['id_errors'] = 'Mot de passe ou email incorrect.';
                return false ;
            }
        }
        else{
            $this->error['id_errors'] = 'Mot de passe ou email incorrect.';
            return false ;
        }

        }
        else{
            return false ;
        }
        
    }
    public function countUser(){
        global $db;
        try{
            $stmt=$db->prepare("SELECT COUNT(*) AS nb_users FROM  users");
            $stmt->execute();
            $result=$stmt->fetch(PDO::FETCH_ASSOC);
            $nb_users = (int)$result['nb_users'];
            return $nb_users ;
        }
        catch(PDOException $e) {
            return $e->getMessage();
        }
     } 
   
}


?>