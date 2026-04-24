<?php
class Database {
    private  $host="localhost" ;
    private  $dbName="my_shop" ;
    private   $port= "3306";
    private   $user= "root" ;
    private   $password= "0000";
    private  $db = null ;
    public  function connect(){
        try{
           $db= new PDO("mysql:host=$this->host;dbname=$this->dbName;port=$this->port",$this->user,$this->password);
           $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
           return $db ;
        }
        catch(PDOException $e){
            echo "Vous avez rencontré une ereur". $e->getMessage();
            exit();
        }
    }
}
$bd= new Database;
$db=$bd->connect() ;
?>