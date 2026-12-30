
<?php
function db(){
    $host="localhost";
    $name= "kari";
    $pass="NewPassword123!";
    $user = "root";
    try{
        $pdo = new PDO(
            "mysql:host=$host;dbname=$name;charset=utf8mb4",
            $user,
            $pass
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo; 
    }catch(PDOException $e){
        die("Erreur de connexion q la base des donnes!.");
    }
}
$pdo = db();
?>