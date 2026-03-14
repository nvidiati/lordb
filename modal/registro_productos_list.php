<form class="form-horizontal"  method="post" name="listaProductos" id="lista_productos" enctype="multipart/form-data" onsubmit="ShowLoading()">
<!-- Modal -->
<div id="listaProductos" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h4 class="modal-title">Agregar lista de productos</h4>
      </div>
      <div class="modal-body">
        
          <div class="form-group">
            <label for="file" class="col-sm-3 control-label">Buscar archivo</label>
            <div class="col-sm-6">
              <span class="btn btn-primary btn-file" style="width: 150px; ">
              ABRIR AQUI... <input type="file" name="file" required>
              </span>
            </div>
          </div>

          <div class="form-group">
            <div class="col-sm-12">
              <p>Subir un archivo csv (delimitado por comas) con las siguientes columnas de datos (codigo_producto, nombre_producto, precio_producto, stock, id_categoria, ubicacion, msrp, xmayor, tienda, total & size) con la lista de articulos que se le desean dar entrada al almacen.</p>
              <a href="files/ejem_lis_import.csv" download="ejem_lis_import.csv">Descargar Ejemplo </a>
            </div>
          </div>
         
      </div>
      <div class="modal-footer">

        <input type="hidden" name="product_list" value="product_list">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
		    <button type="submit" class="btn btn-primary" id="guardar_lista">Generar</button>
      </div>
    </div>

  </div>
</div> 
 </form>
 <!-- MOSTAR IMAGEN CARGANDO-->
