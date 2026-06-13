  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
          <div class="container-fluid">
              <div class="row mb-2">
                  <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                      </ol>
                  </div>
              </div>
          </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">

          <!-- Default box -->
          <div class="card">
              <div class="card-header">
                  <!-- Trigger the modal with a button -->
                  <button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#myModal"><i class="fas fa-plus-square"></i> Nuevo Producto</button>


              </div>
              <div class="card-body">
                  <!-- Modal -->
                  <div class="modal fade" id="myModal" role="dialog">
                      <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                              <div class="modal-header">

                                  <h4 class="modal-title">Crear Producto</h4>
                              </div>
                              <div class="modal-body">
                                  <form method="post">
                                      <div class="card-body">
                                          <div class="row">
    <div class="col-lg-6">

        <div class="input-group mb-3">

            <input type="text" class="form-control" name="crearNombre" id="crearNombre" placeholder="Ingrese nombre del producto" required>
                <div class="input-group-append">
                <span class="input-group-text"><i class="fas fa-person-booth"></i></span>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="input-group mb-3">
           <input type="text" class="form-control" name="crearCBarras" id="crearCBarras" placeholder="Ingrese código de barras" required>
                <div class="input-group-append">
                <span class="input-group-text"><i class="fas fa-barcode"></i></span>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-6">
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="crearPrecio" id="crearPrecio" placeholder="Ingrese precio del producto" required>
                <div class="input-group-append">
                <span class="input-group-text"><i class="fas fa-tag"></i></span>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="crearStock" id="crearStock" placeholder="Ingrese stock del producto" required>
                <div class="input-group-append">
                <span class="input-group-text"><i class="fas fa-boxes"></i></span>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="crearCategoria" id="crearCategoria" placeholder="Ingrese categoría del producto" required>
                <div class="input-group-append">
                <span class="input-group-text"><i class="fas fa-tag"></i></span>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="crearF_Ingreso" id="crearF_Ingreso" placeholder="Ingrese fecha de ingreso" required>
                <div class="input-group-append">
                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-6">
        <div class="input-group mb-3">
        </div>
    </div>
</div>
                                      </div>
                              </div>
                              <div class="modal-footer">
                                  <button type="submit" class="btn btn-primary">Guardar</button>
                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                              <?php
                                $objproductos  = new ControladorProductos();
                                $objproductos->ctrlGuardarProducto();
                                ?>
                              </form>
                          </div>
                      </div>
                  </div>

                  <!-- Tabla para presentar los datos de película -->
                  <table id="tableProductos" class="table table-bordered table-striped">
                      <thead>
                          <tr>
                              <th>Id</th>
                              <th>Nombre</th>
                              <th>Codigo Barras</th>
                              <th>Precio</th>
                              <th>Stock</th>
                              <th>Categoria</th>
                              <th>F_Ingreso</th>
                              <th>ACCIONES</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php
                            $dataproductos = $objproductos->ctrlCargarDatos();
                            foreach ($dataproductos as $key => $value) {
                            ?>
                              <tr>
                                <td><?php echo $value["id_productos"];  ?></td>
                                <td><?php echo $value["nombre"]; ?></td>
                                <td><?php echo $value["codigo_barras"]; ?></td>
                                <td><?php echo $value["precio"];  ?></td>
                                <td><?php echo $value["stock"];  ?></td>
                                <td><?php echo $value["categoria"];  ?></td>
                                <td><?php echo $value["fecha_ingreso"];  ?></td>
                                <td>
                                      <div class="btn-group">
                                          <button class="btn btn-warning"><i class="fas fa-edit"></i></button>
                                          <button class="btn btn-danger"><i class="fas fa-trash-alt" style="color: rgb(0, 0, 0);"></i></button>
                                      </div>
                                  </td>
                              </tr>
                          <?php }  ?>
                      </tbody>
                      <tfoot>
                          <tr>
                              <th>Id</th>
                              <th>Nombre</th>
                              <th>Codigo Barras</th>
                              <th>Precio</th>
                              <th>Stock</th>
                              <th>Categoria</th>
                              <th>F_Ingreso</th>
                              <th>ACCIONES</th>
                          </tr>
                      </tfoot>
                  </table>
              </div>
              <!-- /.card-body -->

          </div>
          <!-- /.card -->

      </section>
      <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->