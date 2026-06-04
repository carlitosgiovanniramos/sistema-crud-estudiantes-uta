<?php
session_start();
include "models/conexion.php";

if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = array();
}
?>



<?php if(!isset($_SESSION['usuario'])){ ?>

<div style="width:350px; margin:50px auto; text-align:center; border:1px solid #ccc; padding:25px; border-radius:10px;">
    <h2>Sistema de ventas</h2>

    <form method="post" action="models/login.php">

        Usuario:<br>
        <input type="text" name="usuario" required style="width:250px;"><br><br>

        Contraseña:<br>
        <input type="password" name="clave" required style="width:250px;"><br><br>

        <input type="submit" class="btn btn-primary" value="Ingresar">

    </form>

</div>

<?php }else{ ?>

<h3>Bienvenido: <?php echo $_SESSION['usuario']; ?></h3>
<a href="models/cerrarSesion.php" class="btn btn-danger">Cerrar sesión</a>

<?php if($_SESSION['perfil'] == "administrador"){ ?>

<h2>ADMINISTRACIÓN DE PRODUCTOS</h2>

<table id="dg" title="Productos" class="easyui-datagrid" style="width:900px;height:300px" url="models/select.php" toolbar="#toolbar" pagination="true" rownumbers="true" fitColumns="true" singleSelect="true">
    <thead>
        <tr>
            <th field="id" width="50">ID</th>
            <th field="nombre" width="120">Nombre</th>
            <th field="descripcion" width="180">Descripción</th>
            <th field="precio" width="80">Precio</th>
            <th field="imagen" width="120">Imagen</th>
        </tr>
    </thead>
</table>

<div id="toolbar">
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-add" plain="true" onclick="newProduct()">Nuevo</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-edit" plain="true" onclick="editProduct()">Editar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-remove" plain="true" onclick="destroyProduct()">Eliminar</a>
</div>

<div id="dlg" class="easyui-dialog" style="width:400px" data-options="closed:true,modal:true,border:'thin',buttons:'#dlg-buttons'">
    <form id="fm" method="post" novalidate style="margin:0;padding:20px 50px">
        <h3>Información del Producto</h3>
        <div style="margin-bottom:10px"><input name="nombre" class="easyui-textbox" required="true" label="Nombre:" style="width:100%"></div>
        <div style="margin-bottom:10px"><input name="descripcion" class="easyui-textbox" required="true" label="Descripción:" style="width:100%"></div>
        <div style="margin-bottom:10px"><input name="precio" class="easyui-textbox" required="true" label="Precio:" style="width:100%"></div>
        <div style="margin-bottom:10px"><input name="imagen" class="easyui-textbox" required="true" label="Imagen:" style="width:100%"></div>
    </form>
</div>

<div id="dlg-buttons">
    <a href="javascript:void(0)" class="easyui-linkbutton c6" iconCls="icon-ok" onclick="saveProduct()" style="width:90px">Guardar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="$('#dlg').dialog('close')" style="width:90px">Cancelar</a>
</div>

<script>
var url;

function newProduct(){
    $('#dlg').dialog('open').dialog('center').dialog('setTitle','Nuevo Producto');
    $('#fm').form('clear');
    url = 'models/insert.php';
}

function editProduct(){
    var row = $('#dg').datagrid('getSelected');
    if(row){
        $('#dlg').dialog('open').dialog('center').dialog('setTitle','Editar Producto');
        $('#fm').form('load', row);
        url = 'models/update.php?id=' + row.id;
    }
}

function saveProduct(){
    $('#fm').form('submit',{
        url: url,
        onSubmit:function(){ return $(this).form('validate'); },
        success:function(result){
            var result = JSON.parse(result);
            if(result.errorMsg){
                $.messager.show({title:'Error', msg:result.errorMsg});
            }else{
                $('#dlg').dialog('close');
                $('#dg').datagrid('reload');
            }
        }
    });
}

function destroyProduct(){
    var row = $('#dg').datagrid('getSelected');
    if(row){
        $.messager.confirm('Confirmar','¿Desea eliminar este producto?',function(r){
            if(r){
                $.post('models/delete.php',{id:row.id},function(result){
                    if(result.success){
                        $('#dg').datagrid('reload');
                    }else{
                        $.messager.show({title:'Error', msg:result.errorMsg});
                    }
                },'json');
            }
        });
    }
}
</script>

<?php }else{ ?>

<h2>CATÁLOGO DE PRODUCTOS</h2>

<?php $sql="SELECT * FROM productos"; $res=$conn->query($sql); while($fila=$res->fetch_assoc()){ ?>

<div style="width:30%; border:1px solid #ccc; padding:15px; margin:10px; display:inline-block; vertical-align:top;">
    <div style="display:flex;">
        <div style="margin-right:15px;">
            <img src="imagenes/<?php echo $fila['imagen']; ?>" width="150" height="120">
        </div>
        <div>
            <h3><?php echo $fila['nombre']; ?></h3>
            <p><?php echo $fila['descripcion']; ?></p>
            <p><strong>Precio:</strong> $<?php echo $fila['precio']; ?></p>
            <form method="post" action="models/carrito.php">
                <input type="hidden" name="id_producto" value="<?php echo $fila['id']; ?>">
                <input type="hidden" name="nombre_producto" value="<?php echo $fila['nombre']; ?>">
                <input type="hidden" name="precio_producto" value="<?php echo $fila['precio']; ?>">
                Cantidad:
                <input type="number" name="cantidad" min="1" value="1" required style="width:60px;">
                <br><br>
                <input type="submit" name="agregar" value="Agregar" class="btn btn-success btn-sm">
            </form>
        </div>
    </div>
</div>

<?php } ?>

<hr>

<h2>FACTURA</h2>

<table id="dgFactura" title="Detalle de Factura" class="easyui-datagrid" style="width:900px;height:250px" toolbar="#toolbarFactura" rownumbers="true" fitColumns="true" singleSelect="true">
    <thead>
        <tr>
            <th field="id" width="50">ID</th>
            <th field="nombre" width="150">Producto</th>
            <th field="cantidad" width="80">Cantidad</th>
            <th field="precio" width="80">Precio</th>
            <th field="subtotal" width="100">Subtotal</th>
        </tr>
    </thead>
</table>

<div id="toolbarFactura">
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-edit" plain="true" onclick="editCantidad()">Editar cantidad</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-remove" plain="true" onclick="removeProducto()">Remover</a>
</div>

<div id="dlgFactura" class="easyui-dialog" style="width:350px" data-options="closed:true,modal:true,border:'thin',buttons:'#dlgFactura-buttons'">
    <form id="fmFactura" method="post" novalidate style="margin:0;padding:20px 50px">
        <h3>Editar Cantidad</h3>
        <input type="hidden" name="id_actualizar">
        <div style="margin-bottom:10px"><input name="nueva_cantidad" class="easyui-numberbox" required="true" label="Cantidad:" style="width:100%"></div>
    </form>
</div>

<div id="dlgFactura-buttons">
    <a href="javascript:void(0)" class="easyui-linkbutton c6" iconCls="icon-ok" onclick="saveCantidad()" style="width:90px">Guardar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="$('#dlgFactura').dialog('close')" style="width:90px">Cancelar</a>
</div>

<script>
var productosFactura = [
<?php
$total = 0;
foreach($_SESSION['carrito'] as $producto){
    $subtotal = $producto['precio'] * $producto['cantidad'];
    $total += $subtotal;
?>
{id:'<?php echo $producto['id']; ?>', nombre:'<?php echo $producto['nombre']; ?>', cantidad:'<?php echo $producto['cantidad']; ?>', precio:'<?php echo $producto['precio']; ?>', subtotal:'<?php echo number_format($subtotal,2); ?>'},
<?php } ?>
];

function calcularTotal(){
    var total = 0;

    for(var i = 0; i < productosFactura.length; i++){
        total += parseFloat(productosFactura[i].subtotal);
    }

    document.getElementById("totalFactura").innerHTML = total.toFixed(2);
}

$(function(){
    $('#dgFactura').datagrid({data: productosFactura});
    calcularTotal();
});


function editCantidad(){
    var row = $('#dgFactura').datagrid('getSelected');
    if(row){
        $('#dlgFactura').dialog({ left: $('#dgFactura').parent().offset().left + 920,top: 
        $('#dgFactura').parent().offset().top });
        $('#dlgFactura').dialog('open').dialog('setTitle','Editar cantidad');
        $('#fmFactura').form('load',{id_actualizar: row.id,nueva_cantidad: row.cantidad });
    }
}

function saveCantidad(){
    $('#fmFactura').form('submit',{
        url:'models/carrito.php',
        onSubmit:function(){ return $(this).form('validate'); },
        success:function(){ location.reload(); }
    });
}

function removeProducto(){
    var row = $('#dgFactura').datagrid('getSelected');
    if(row){
        $.messager.confirm('Confirmar','¿Desea remover este producto?',function(r){
            if(r){
                $.post('models/carrito.php',{quitar:'1', id_quitar:row.id},function(){ location.reload(); });
            }
        });
    }
}
</script>

<h3>TOTAL: $<span id="totalFactura">0.00</span></h3>

<form method="post" action="models/venta.php" style="display:inline-block;">
    <input type="submit" name="finalizar" value="Finalizar Compra" class="btn btn-primary">
</form>

<?php if(isset($_SESSION['ultima_venta'])){ ?>
    <a href="factura.php?id=<?php echo $_SESSION['ultima_venta']; ?>" target="_blank">
        <button type="button" class="btn btn-secondary">Imprimir Factura PDF</button>
    </a>
<?php }else{ ?>
    <button type="button" disabled>Imprimir Factura PDF</button>
<?php } ?>

<?php } ?>

<?php } ?>