<form class="form-horizontal"  method="post" name="picking_boton" enctype="multipart/form-data" onsubmit="ShowLoading()">
<!-- Modal -->
<div id="picking_boton" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h4 class="modal-title">Picking List</h4>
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
              <p>Subir un archivo csv (delimitado por comas) con tres columnas de datos (CODIGO, NAME & QTY) con la lista de articulos que se le desean realizar el picking. Verificar que no hallan articulos DUPLICADOS.</p>
              <a href="files/ejem_picking_list.csv" download="ejem_picking_list.csv">Descargar Ejemplo </a>
            </div>
          </div>
         
      </div>
      <div class="modal-footer">
        <input type="hidden" name="csv" value="csv">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
		    <button type="submit" class="btn btn-primary">Generar</button>
      </div>
    </div>

  </div>
</div> 
 </form>
