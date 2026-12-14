<?php
require 'conexion.php';
$error=''; $registro=[];
try {
 if(isset($_POST['guardar'])) {
 $datos=[trim($_POST['identificacion']),trim($_POST['nombre']),trim($_POST['direccion']),trim($_POST['telefono']),trim($_POST['correo'])];
 if($_POST['id']) { $datos[]=$_POST['id']; $pdo->prepare("UPDATE clientes SET identificacion=?,nombre=?,direccion=?,telefono=?,correo=? WHERE id=?")->execute($datos); }
 else $pdo->prepare("INSERT INTO clientes (identificacion,nombre,direccion,telefono,correo) VALUES (?,?,?,?,?)")->execute($datos);
 header('Location: clientes.php'); exit;
 }
 if(isset($_POST['eliminar'])) { $pdo->prepare("DELETE FROM clientes WHERE id=?")->execute([$_POST['eliminar']]); header('Location: clientes.php'); exit; }
} catch(PDOException $ex) { $error='No se pudo guardar o eliminar. Revise los datos o las facturas relacionadas.'; }
if(isset($_GET['editar'])) { $q=$pdo->prepare("SELECT * FROM clientes WHERE id=?"); $q->execute([$_GET['editar']]); $registro=$q->fetch() ?: []; }
$lista=$pdo->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll();
require 'cabecera.php'; ?>
<h2>Clientes</h2><p class="error"><?=e($error)?></p><form method="post"><input type="hidden" name="id" value="<?=e($registro['id']??'')?>">
<label>Identificacion <input name="identificacion" required value="<?=e($registro['identificacion']??'')?>"></label>
<label>Nombre <input name="nombre" required value="<?=e($registro['nombre']??'')?>"></label>
<label>Direccion <input name="direccion" required value="<?=e($registro['direccion']??'')?>"></label>
<label>Telefono <input name="telefono" required value="<?=e($registro['telefono']??'')?>"></label>
<label>Correo <input name="correo" required type="email" value="<?=e($registro['correo']??'')?>"></label>
<button name="guardar">Guardar</button><a href="clientes.php">Cancelar</a></form><table><tr><th>ID</th><th>Identificacion</th><th>Nombre</th><th>Direccion</th><th>Telefono</th><th>Correo</th><th>Acciones</th></tr><?php foreach($lista as $r): ?><tr><td><?=e($r['id'])?></td><td><?=e($r['identificacion'])?></td><td><?=e($r['nombre'])?></td><td><?=e($r['direccion'])?></td><td><?=e($r['telefono'])?></td><td><?=e($r['correo'])?></td><td><a href="?editar=<?=e($r['id'])?>">Editar</a> <form method="post" style="display:inline" onsubmit="return confirm('¿Eliminar registro?')"><button class="rojo" name="eliminar" value="<?=e($r['id'])?>">Eliminar</button></form></td></tr><?php endforeach; ?></table></main></body></html>