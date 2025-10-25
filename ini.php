<!DOCTYPE html>
<html lang="en">

<head>
 <meta charset="UTF-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Document</title>
</head>

<body>

</body>

</html>
<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'stocks_management_db';

// Connexion à MySQL
$conn = new mysqli($host, $user, $password);

// Vérification de la connexion
if ($conn->connect_error) {
 die("Erreur de connexion : " . $conn->connect_error);
}
// Création de la base de données si elle n'existe pas
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
 echo "Base de données '$dbname' créée ou déjà existante.<br>";
} else {
 echo "Erreur : " . $conn->error . "<br>";
}
// Sélectionner la base de données
$conn->select_db($dbname);

$users_tbl = "CREATE TABLE IF NOT EXISTS table_users(
user_id INT(11) AUTO_INCREMENT PRIMARY KEY,
user_name VARCHAR(10) NOT NULL,
user_fstm VARCHAR(10) NOT NULL,
user_date DATE NOT NULL,
user_email VARCHAR(50) NOT NULL,
user_phone INT(11) NOT NULL
)";
$markets_tbl = "CREATE TABLE IF NOT EXISTS table_markets(
market_id INT(11) AUTO_INCREMENT PRIMARY KEY,
market_user_key INT(11) NOT NULL,
market_name VARCHAR(50) NOT NULL,
market_pass VARCHAR(200) NOT NULL 
)";
$customers_tbl = "CREATE TABLE IF NOT EXISTS table_customers(
customer_id INT(11) AUTO_INCREMENT PRIMARY KEY,
customer_user_key INT(11) NOT NULL,
customer_name VARCHAR(20) NOT NULL,
customer_fst VARCHAR(25) NULL,
customer_email VARCHAR(30) NULL,
customer_phone INT(11) NULL,
customer_add_date DATE NOT NULL, 
customer_add_time TIME NOT NULL
)";

$commands_tbl = "CREATE TABLE IF NOT EXISTS table_commands(
command_id INT(11) AUTO_INCREMENT PRIMARY KEY,
command_user_key INT(11) NOT NULL,
command_number INT(11) NOT NULL,
command_customer_key INT(11) NOT NULL,
command_inventory_key INT(11) NOT NULL,
command_add_date DATE NOT NULL, 
command_add_time TIME NOT NULL 
)";

$sells_tbl = "CREATE TABLE IF NOT EXISTS table_sells(
sell_id INT(11) AUTO_INCREMENT PRIMARY KEY,
sell_user_key INT(11) NOT NULL,
sell_number INT(11) NOT NULL,
sell_command_key INT(11) NOT NULL,
sell_inventory_key INT(11) NOT NULL,
sell_add_date DATE NOT NULL, 
sell_add_time TIME NOT NULL 
)";

$inventory_tbl = "CREATE TABLE IF NOT EXISTS table_inventory(
invent_id INT(11) AUTO_INCREMENT PRIMARY KEY,
invent_user_key INT(11) NOT NULL,
invent_name VARCHAR(50) NOT NULL,
invent_category INT(11) NULL,
invent_unity_price INT(100) NOT NULL,
invent_add_date DATE NOT NULL, 
invent_add_time TIME NOT NULL
)";

$categories_tbl = "CREATE TABLE IF NOT EXISTS table_category(
category_id INT(11) AUTO_INCREMENT PRIMARY KEY,
category_user_key INT(11) NOT NULL,
category_name VARCHAR(20) NOT NULL
)";

if ($conn->query($users_tbl) == true) {
 echo "<p>Table table_users crée avec succès</p>";
} else {
 echo '<p>Erreur lors de la création de la table table_users</p>';
};

if ($conn->query($markets_tbl) == true) {
 echo "<p>Table table_markets crée avec succès</p>";
} else {
 echo '<p>Erreur lors de la création de la table table_markets</p>';
};

if ($conn->query($customers_tbl) == true) {
 echo "<p>Table table_customer crée avec succès</p>";
} else {
 echo '<p>Erreur lors de la création de la table table_customer</p>';
};

if ($conn->query($commands_tbl) == true) {
 echo "<p>Table table_command crée avec succès</p>";
} else {
 echo '<p>Erreur lors de la création de la table table_command</p>';
};

if ($conn->query($sells_tbl) == true) {
 echo "<p>Table table_sells crée avec succès</p>";
} else {
 echo '<p>Erreur lors de la création de la table table_sells</p>';
};

if ($conn->query($categories_tbl) == true) {
 echo "<p>Table table_category crée avec succès</p>";
} else {
 echo '<p>Erreur lors de la création de la table table_category</p>';
};
