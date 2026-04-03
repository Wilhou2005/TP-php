<?php
$host = 'localhost';
$port = '3306';
$dbname = 'junia';
$username = 'root';
$password = 'root';

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);