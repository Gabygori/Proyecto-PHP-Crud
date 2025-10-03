<!-- Modal -->
<div class="modal fade" id="nuevoModal" tabindex="-1" aria-labelledby="nuevoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="nuevoModalLabel">Agregar registro</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="guarda.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="Nombre" class="form-label">Nombre:</label>
                <input type="text" class="form-control" id="Nombre" name="Nombre" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripcion:</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="genero" class="form-label">Genero:</label>
                <select class="form-select" id="genero" name="genero" required>
                    <option value="">Seleccione un género</option>
                    <?php while ($row_genero = $genero->fetch_assoc()) { ?>
                        <option value="<?php echo $row_genero['id']; ?>"><?php echo $row_genero['nombre']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="poster" class="form-label">Poster:</label>
                <input class="form-control" type="file" id="poster" name="poster" accept="image/jpeg" required>
            </div>
            <div class="">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i>Guardar</button>
            </div>
      </div>
    </div>
  </div>
</div>