<?php
try {
  $pdo = new PDO('mysql:host=127.0.0.1;dbname=ITE230db;charset=utf8mb4', 'ite230user', 'AItV)aGKb6Q[7Jsd');
  echo "Connected OK";
} catch (PDOException $e) {
  echo "Error: " . $e->getMessage();
}