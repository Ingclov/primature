<?php
//Database credentials
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASSWORD","");
define("DB_NAME", "my_database");
define("DB_TYPE", "mysql");


//Etablishing a database connection
try {
    $pdo= new PDO(DB_TYPE.":host=".
    DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASSWORD, 
    array (PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
    //echo "Pas d'erreur pour la connection de cette base de donnees !";
} catch (PDOException $e) {
    exit("Database connection failed: ". $e->getMessage());
}

?>