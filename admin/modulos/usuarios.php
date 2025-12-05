<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Administrar usuarios
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Usuarios</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">

        <div class="card">

            <div class="card-header">
                <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarUsuario">
                    Agregar usuario
                </button>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped tablas">
                    <thead>
                        <tr>
                            <th style="width: 15px;">#</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Foto</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Ultimo login</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php

                        $item = null;
                        $valor = null;

                        $usuarios = UsuariosController::ctrMostrarUsuarios($item, $valor);


                        foreach ($usuarios as $key => $usuario) {
                            //print_r($usuario);exit();

                            //Skip superadmin
                            if ($usuario["rol"] == "Super Administrador") {
                                continue;
                            }

                            echo '<tr>
                                    <td>' . $usuario["idUsuario"] . '</td>
                                    <td>' . $usuario["nombreUsuario"] . '</td>
                                    <td>' . $usuario["email"] . '</td>';

                            if (!isset($usuario["url"]) || $usuario["url"] == "") {

                                echo '<td>
                                            <img src="images/anonymous.png" class="img-thumbnail" width="40px">
                                        </td>';
                            } else {

                                echo '<td>
                                            
                                             <img src="' . $usuario["url"] . '" class="img-thumbnail" width="40px" onclick="verImagenEnGrandeUsuarios(\'' . $usuario["url"] . '\')">
                                        </td>';
                            }

                            echo '<td>' . $usuario["rol"] . '</td>';

                            //TODO Pasar este codigo para que en cuanto cambie, actualizar el diseño de este y no solo cuando esta en tabal completa.
                            //Crear una varia que contenga el valor de y cargarla antes de que este un if ?
                            if ($usuario["estatusUsuario"] == 1) {

                                echo '<td>
                                        <button class="btn btn-success btn-xs" id="btnActivarDesactivar_' . $usuario["idUsuario"] . '" onclick = "activarDesactivarUsuario(\'' . $usuario["idUsuario"] . '\',\'0\')">
                                            Activado
                                        </button>
                                        <br>
                                    </td>';
                            } else {

                                echo 
                                            '<td>
                                                <button class="btn btn-danger btn-xs" id="btnActivarDesactivar_' . $usuario["idUsuario"] . '" onclick = "activarDesactivarUsuario(\'' . $usuario["idUsuario"] . '\', \'1\')">
                                                    Desactivado
                                                </button>
                                                <br>
                                            </td>';
                            }


                            echo '<td>' . $usuario["ultimoLogin"] . '</td>

                                            <td>

                                                <div class="btn-group">

                                                    <button class="btn btn-warning btnEditarUsuario" onclick="btnEditarUsuario(\'' . $usuario["idUsuario"] . '\')" data-toggle="modal" data-target="#modalEditarUsuario">
                                                        <i class="fa-solid fa fa-pen"></i>
                                                    </button>

                                                    <button class="btn btn-danger" onclick="eliminarUsuario(\'' . $usuario["idUsuario"] . '\', \'' . $usuario["url"] . '\', \'' . $usuario["idFotosUsuarios"] . '\')">
                                                        <i class="fa-solid fa fa-trash"></i>
                                                    </button>

                                                </div>

                                            </td>

                                        </tr>
                                    ';
                        }

                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</div>

<!-- -------------------------------------------------------------------------- -->
<!--                                  ADD USER                                  -->
<!-- -------------------------------------------------------------------------- -->

<div class="modal fade" id="modalAgregarUsuario" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Formulario con ID para la validación -->
            <form id="formAgregarUsuario" role="form" method="post" enctype="multipart/form-data">

                <!-- Encabezado del modal -->
                <div class="modal-header">
                    <h4 class="modal-title">Agregar usuario</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Cuerpo del modal -->
                <div class="modal-body">
                    <div class="card-body">
                        <!-- ENTRADA PARA EL NOMBRE -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                                </div>
                                <input name="nuevoNombre" id="nuevoNombre" class="form-control" type="text" placeholder="Nombre" required>
                                <input name="idUsuario" id="idUsuario" value="<?php echo $_SESSION['id']; ?>" type="hidden">
                            </div>
                        </div>

                        <!-- ENTRADA PARA EL EMAIL -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                </div>
                                <input name="nuevoEmail" id="nuevoEmail" class="form-control" type="email" placeholder="Correo electrónico" onchange="validarUsuarioExistente(this)" required>
                            </div>
                        </div>

                       <!-- ENTRADA PARA EL PASSWORD -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                </div>
                                <input name="nuevoPassword" id="nuevoPassword" class="form-control password-field" type="password" placeholder="Ingresar contraseña" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('nuevoPassword', this)">
                                        <i class="fa fa-eye-slash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>


                      <!-- ENTRADA PARA EL PERFIL -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-users"></i></span>
                                </div>
                                <select name="nuevoRol" id="nuevoRol" class="form-control" required>
                                    <option value="">-- Selecciona el rol --</option>
                                    <?php 
                                    $CategoriaRol = UsuariosController::ctrCategoriaRolController(null, null);
                                    foreach ($CategoriaRol as $rol) { ?>
                                        <option value="<?php echo $rol['idRol']; ?>"><?php echo $rol['rol']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>


                        <!-- ENTRADA PARA LA FOTO -->
                        <div class="form-group">
                            <div class="panel">SUBIR FOTO</div>
                            <input name="nuevaFoto" id="nuevaFoto" class="form-control nuevaFoto" type="file" accept=".png, .jpg, .jpeg">
                            <p class="help-block">Peso máximo 2MB</p>
                            <img src="images/anonymous.png" class="img-thumbnail previsualizar" width="100px">
                        </div>
                    </div>
                </div>

                <!-- Footer del modal -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-primary" onclick="validarYAgregarUsuario();">Agregar Usuario</button>
                </div>

            </form>
        </div>
    </div>
</div>


<!-- -------------------------------------------------------------------------- -->
<!--                                  EDIT USER                                 -->
<!-- -------------------------------------------------------------------------- -->

<div class="modal fade" id="modalEditarUsuario" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form role="form" method="post" enctype="multipart/form-data" id="formEditarUsuario">

                <!--========================================
                            ENCABEZADO DEL MODAL
                =========================================-->

                <div class="modal-header">
                    <h4 class="modal-title">Editar usuario</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!--========================================
                            CUERPO DEL MODAL
                =========================================-->

                <div class="modal-body">
                    <div class="card-body">

                        <!-- ENTRADA PARA EL NOMBRE-->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                                </div>
                                <input name="editaridUsuario" id="editaridUsuario" class="form-control input-lg" type="hidden" value="">
                                <input name="editarNombre" id="editarNombre" class="form-control input-lg" type="text" placeholder="Nombre" required>
                            </div>
                        </div>

                        <!-- ENTRADA PARA EL USUARIO-->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-key"></i></span>
                                </div>
                                <input name="editarEmail" id="editarEmail" class="form-control input-lg" type="text" placeholder="Correo electrónico" readonly>
                            </div>
                        </div>

                    <!-- ENTRADA PARA EL PASSWORD-->
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fa fa-lock"></i>
                                </span>
                            </div>
                            <input name="editarPassword" id="editarPassword" class="form-control input-lg password-field" type="password" placeholder="Nueva contraseña (dejar vacío para no cambiar)">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('editarPassword', this)">
                                    <i class="fa fa-eye-slash"></i>
                                </button>
                            </div>
                            <input type="hidden" id="passwordActual" name="passwordActual" value="">
                        </div>
                        <small class="form-text text-muted">Dejar vacío si no deseas cambiar la contraseña</small>
                    </div>




                        <!-- ENTRADA PARA EL PERFIL-->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-users"></i></span>
                                </div>

                                <select name="editarRol" id="editarRol" class="form-control input-lg" required>
                                    <option value="">-- Selecciona el rol --</option>
                                    <?php 
                                    $CategoriaRol = UsuariosController::ctrCategoriaRolController(null, null);
                                    foreach ($CategoriaRol as $rol) { ?>
                                        <option value="<?php echo $rol['idRol']; ?>"><?php echo $rol['rol']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <!-- ENTRADA PARA LA FOTO-->
                        <div class="form-group">
                            <div class="panel">SUBIR FOTO</div>
                            <input name="editarFoto" id="editarFoto" class="form-control input-lg nuevaFoto" type="file">
                            <p class="help-block">Peso máximo 2MB</p>
                            <img src="images/anonymous.png" class="img-thumbnail previsualizar" width="100px">
                            <input type="hidden" id="fotoActual" name="fotoActual" value="">
                        </div>

                        <input type="hidden" name="idEditarFotoUsuario" id="idEditarFotoUsuario">
                    </div>
                </div>

                <!--========================================
                            FOOTER DEL MODAL
                =========================================-->

                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-primary" onclick="editarUsuario();">Guardar usuario</button>
                </div>

            </form>
        </div>
    </div>
</div>





<script>

        $(document).ready(function() {
        // Inicializar DataTable cuando la ventana haya terminado de cargar
        $(window).on('load', function () {
            $('.tablas').DataTable().columns.adjust().draw();
        });
 
    
    });
</script>