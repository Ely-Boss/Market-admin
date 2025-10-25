<?php
try {
 $conntodb = new PDO('mysql:host=localhost;dbname=stocks_management_db;charset=utf8', 'root', '');
 $conntodb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $p) {
 die("<h4>Impossible de se connecter à la base de données</h4>");
}