<?php
require 'conexion.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
 $pdo->beginTransaction(); $lineas=[]; $subtotal=0;
 foreach($_POST['producto'] as $i=>$id){
 if(!$id) continue;
 $cantidad=filter_var($_POST['cantidad'][$i],FILTER_VALIDATE_INT); $descuento=round((float)$_POST['descuento'][$i],2);
 $q=$pdo->prepare('SELECT * FROM productos WHERE id=? FOR UPDATE'); $q->execute([$id]); $p=$q->fetch();
 if(!$p || $cantidad<1 || $cantidad>$p['stock'] || $descuento<0 || $descuento>$cantidad*$p['precio']) throw new Exception('Revise cantidad, stock y descuento.');
 $importe=round($cantidad*$p['precio']-$descuento,2); $subtotal+=$importe;
 $lineas[]=[$id,$p['codigo'],$p['descripcion'],$cantidad,$p['precio'],$descuento,$importe];
 $pdo->prepare('UPDATE productos SET stock=stock-? WHERE id=?')->execute([$cantidad,$id]);
 }
 if(!$lineas) throw new Exception('Seleccione al menos un producto.');
 $iva=round($subtotal*0.15,2); $total=$subtotal+$iva;
 $pdo->prepare('INSERT INTO facturas(cliente_id,fecha,subtotal,iva,total) VALUES(?,?,?,?,?)')->execute([$_POST['cliente'],date('Y-m-d'),$subtotal,$iva,$total]); $id=$pdo->lastInsertId();
 foreach($lineas as $l) $pdo->prepare('INSERT INTO detalles(factura_id,producto_id,codigo,descripcion,cantidad,precio,descuento,subtotal) VALUES(?,?,?,?,?,?,?,?)')->execute(array_merge([$id],$l));
 $pdo->commit(); header('Location: factura_pdf.php?id='.$id); exit;
 }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();$error=$ex instanceof PDOException?'No se pudo guardar la factura.':$ex->getMessage();}
}
$clientes=$pdo->query('SELECT * FROM clientes')->fetchAll(); $productos=$pdo->query('SELECT * FROM productos')->fetchAll(); require 'cabecera.php'; ?>
<h2>Nueva factura</h2><p class="error"><?=e($error)?></p><form method="post"><label>Cliente <select name="cliente" required><?php foreach($clientes as $c):?><option value="<?=e($c['id'])?>"><?=e($c['nombre'])?></option><?php endforeach;?></select></label><table><thead><tr><th>Producto</th><th>Cantidad</th><th>Descuento ($)</th></tr></thead><tbody id="lineas"><tr><td><select name="producto[]" onchange="calcular()"><option value="" data-precio="0">Seleccione</option><?php foreach($productos as $p):?><option value="<?=e($p['id'])?>" data-precio="<?=e($p['precio'])?>"><?=e($p['descripcion'])?> - <?=dinero($p['precio'])?> (stock <?=e($p['stock'])?>)</option><?php endforeach;?></select></td><td><input name="cantidad[]" type="number" min="1" value="1" oninput="calcular()" required></td><td><input name="descuento[]" type="number" min="0" step="0.01" value="0" oninput="calcular()" required></td></tr></tbody></table><button type="button" onclick="agregar()">Agregar producto</button><p id="total">Total: $0.00</p><button>Guardar factura</button></form><script>function agregar(){let t=document.querySelector('#lineas');let r=t.rows[0].cloneNode(true);r.querySelector('select').selectedIndex=0;r.querySelectorAll('input')[0].value=1;r.querySelectorAll('input')[1].value=0;t.append(r);calcular()}function calcular(){let s=0;for(let r of document.querySelectorAll('#lineas tr')){let p=+r.querySelector('select').selectedOptions[0].dataset.precio;let a=r.querySelectorAll('input');if(p)s+=p*+a[0].value-+a[1].value}document.querySelector('#total').textContent='Subtotal: $'+s.toFixed(2)+' | IVA 15%: $'+(s*.15).toFixed(2)+' | Total: $'+(s*1.15).toFixed(2)}</script></main></body></html>