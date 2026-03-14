<form class="form-horizontal"  method="post">
<!-- Modal -->
<div id="remove-stock" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h4 class="modal-title">Eliminar Stock</h4>
      </div>
      <div class="modal-body">
        
          <div class="form-group">
            <label for="quantity" class="col-sm-2 control-label">Cantidad</label>
            <div class="col-sm-6">
              <input type="number" min="1" name="quantity_remove" class="form-control" id="quantity_remove" value="" placeholder="Cantidad" required="">
              <input type="hidden" name="ubicacion" class="form-control" id="ubicacion" <?php echo 'value="'.$row['ubicacion'].'"'; ?>" >
            </div>
          </div>
          <div class="form-group">
            <label for="reference" class="col-sm-2 control-label">Razon</label>
            <div class="col-sm-6">
              <select class='form-control' name='reference_remove' id='reference_remove' required>
                <option value="tienda" selected="">Bajar para la tienda</option>
                <option value="danado">Dañado</option>
                <option value="otro">Otro...</option>
              </select>
              <input type="text" name="detalle_remove" class="form-control" id="detalle_remove" value="" placeholder="Detalle...">
            </div>
          </div>
          
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
		<button type="submit" class="btn btn-primary">Guardar datos</button>
      </div>
    </div>

  </div>
</div>
</form>