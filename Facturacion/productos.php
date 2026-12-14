<?php
require 'conexion.php';
$error=''; $registro=[];
try {
 if(isset($_POST['guardar'])) {
 $datos=[trim($_POST['codigo']),trim($_POST['descripcion']),trim($_POST['precio']),trim($_POST['stock'])];
 if($_POST['id']) { $datos[]=$_POST['id']; $pdo->prepare("UPDATE productos SET codigo=?,descripcion=?,precio=?,stock=? WHERE id=?")->execute($datos); }
 else $pdo->prepare("INSERT INTO productos (codigo,descripcion,precio,stock) VALUES (?,?,?,?)")->execute($datos);
 header('Location: productos.php'); exit;
 }
 if(isset($_POST['eliminar'])) { $pdo->prepare("DELETE FROM productos WHERE id=?")->execute([$_POST['eliminar']]); header('Location: productos.php'); exit; }
} catch(PDOException $ex) { $error='No se pudo guardar o eliminar. Revise los datos o las facturas relacionadas.'; }
if(isset($_GET['editar'])) { $q=$pdo->prepare("SELECT * FROM productos WHERE id=?"); $q->execute([$_GET['editar']]); $registro=$q->fetch() ?: []; }
$lista=$pdo->query("SELECT * FROM productos ORDER BY id DESC")->fetchAll();
require 'cabecera.php'; ?>
<h2>Productos</h2><p class="error"><?=e($error)?></p><form method="post"><input type="hidden" name="id" value="<?=e($registro['id']??'')?>">
<label>Codigo <input name="codigo" required value="<?=e($registro['codigo']??'')?>"></label>
<label>Descripcion <input name="descripcion" required value="<?=e($registro['descripcion']??'')?>"></label>
<label>Precio <input name="precio" required type="number" min="0" step="0.01" value="<?=e($registro['precio']??'')?>"></label>
<label>Stock <input name="stock" required type="number" min="0" value="<?=e($registro['stock']??'')?>"></label>
<button name="guardar">Guardar</button><a href="productos.php">Cancelar</a></form><table><tr><th>ID</th><th>Codigo</th><th>Descripcion</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr><?php foreach($lista as $r): ?><tr><td><?=e($r['id'])?></td><td><?=e($r['codigo'])?></td><td><?=e($r['descripcion'])?></td><td><?=e($r['precio'])?></td><td><?=e($r['stock'])?></td><td><a href="?editar=<?=e($r['id'])?>">Editar</a> <form method="post" style="display:inline" onsubmit="return confirm('¿Eliminar registro?')"><button class="rojo" name="eliminar" value="<?=e($r['id'])?>">Eliminar</button></form></td></tr><?php endforeach; ?></table></main></body></html>