<?php
$pdo = new PDO('mysql:host=localhost;dbname=facturacion_aliabay;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
date_default_timezone_set('America/Guayaquil');
function e($v){return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');}
function dinero($v){return '$'.number_format($v,2);}
