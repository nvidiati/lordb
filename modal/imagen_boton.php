<form class="form-horizontal"  method="post" name="imagen_boton" enctype="multipart/form-data" <?php echo "action='ajax/upload.php?id=".$id_producto."'" ?> >
<!-- Modal -->
<div id="imagen_boton" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h4 class="modal-title">Cambiar imagen de producto</h4>
      </div>
      <div class="modal-body">
          <div class="form-group">
            <label for="fileToUpload" class="col-sm-3 control-label">Buscar imagen</label>
            <div class="col-sm-6">
              <span class="btn btn-primary btn-file" style="width: 150px; ">
              SELECCIONAR...<input type="file" name="fileToUpload" id="fileToUpload" required="" />
              </span>
            </div>
          </div>
         
      </div>
      <div class="modal-footer">
         <input type="hidden" name="imgchange" value="imgchange"> 
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
		    <button type="submit" class="btn btn-primary" value="Upload">Generar</button>
      </div>
    </div>

  </div>
</div> 
 </form>