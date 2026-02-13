<?php
/* -------------------------
  Autor: FNunezBV
  Web: www.FNunezBV.com.ar
  Mail: fnunezbv@FNunezBV.com.ar
  --------------------------- */
session_start();
if (!isset($_SESSION['user_login_status']) and $_SESSION['user_login_status'] != 1) {
    header(header: "location: login.php");
    exit;
}

/* Connect To Database */
require_once("class/db.php"); //Contiene las variables de configuracion para conectar a la base de datos
require_once("class/conexion.php"); //Contiene funcion que conecta a la base de datos

$active_mainmenu = "";
$active_turnos = "";
$active_pacientes = "active";
$active_consultas = "";
$active_usuarios = "";
$title = "Agenda Podologo | Pacientes";

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <?php include "head.php"; ?>
</head>

<body>
    <?php
    include "navbar.php";
    ?>
    <div class="container">
        <div class="panel panel-info">
            <div class="panel-heading">
                <div class="btn-group pull-right">
                    <button type='button' class="btn btn-info" data-toggle="modal" data-target="#myModal"><span
                            class="glyphicon glyphicon-plus"></span> Nuevo Paciente</button>
                </div>
                <h4><i class='glyphicon glyphicon-search'></i> Buscar Pacientes</h4>
            </div>
            <div class="panel-body text-bg-danger p-3">
                <?php
                include "modal/registro_paciente.php";
                include "modal/editar_paciente.php";
                // include("modal/cambiar_estadoPac.php");
                ?>
                <form class="form-horizontal" role="form" id="datos_asientos">

                    <div class="form-group row">
                        <label for="q" class="col-md-2 control-label">Pacientes:</label>
                        <div class="col-md-5">
                            <input type="text" class="form-control" id="q" placeholder="Nombre paciente o N° Celular" onkeyup='load ( 1 );'>
                        </div>

                        <div class="col-md-3">
                            <button type="button" class="btn btn-default" onclick='load ( 1 );'>
                                <span class="glyphicon glyphicon-search"></span> Buscar</button>
                            <span id="loader"></span>
                        </div>

                    </div>

                </form>
                <div id="resultados"></div><!-- Carga los datos ajax -->
                <div class='outer_div'></div><!-- Carga los datos ajax -->

            </div>
        </div>

    </div>
    <!--    <hr>-->
    <?php
    include "footer.php";
    ?>
    <script type="text/javascript" src="js/pacientes.js">
    </script>
</body>

</html>
<script>
    $('#guardar_paciente').submit(function (event) {
        $('#guardar_datospaciente').attr('disabled', true);

        var parametros = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: 'ajax/nuevo_paciente.php',
            data: parametros,
            beforeSend: function (objeto) {
                $('#resultados_ajax').html('Mensaje: Cargando...');
            },
            success: function (datos) {
                $('#resultados_ajax').html(datos);
                $('#guardar_datospaciente').attr('disabled', false);
                load(1);
            },
        });
        event.preventDefault();
    });

    $('#editar_paciente').submit(function (event) {
        $('#actualizar_datos2').attr('disabled', true);

        var parametros = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: 'ajax/editar_paciente.php',
            data: parametros,
            beforeSend: function (objeto) {
                $('#resultados_ajax2').html('Mensaje: Cargando...');
            },
            success: function (datos) {
                $('#resultados_ajax2').html(datos);
                $('#actualizar_datos2').attr('disabled', false);
                load(1);
            },
        });
        event.preventDefault();
    });

    $('#editar_password').submit(function (event) {

        $('#actualizar_datos3').attr('disabled', true);

        var parametros = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: 'ajax/editar_password.php',
            data: parametros,
            beforeSend: function (objeto) {
                $('#resultados_ajax3').html('Mensaje: Cargando...');
            },
            success: function (datos) {
                $('#resultados_ajax3').html(datos);
                $('#actualizar_datos3').attr('disabled', false);
                load(1);
            },
        });
        event.preventDefault();
    });

    function get_user_id(id) {
        alert("id="+id);
        $('#user_id_mod').val(id);
    }

    function obtener_datos(id) {
        alert("obtener datos id="+id);
        var ApelNom = $('#ApelNom' + id).val();
        var Domicilio = $('#Domicilio' + id).val();
        var IdCelular = $('#IdCelular' + id).val();
        var Activo = $('#Activo' + id).val();

        $('#modCli_id').val(id);
        $('#ApelNomPaci').val(ApelNom);
        $('#DomicilioPaci').val(Domicilio);
        $('#IdCelularPaci').val(IdCelular);
        $('#ActivoPaci').val(Activo);
    }
</script>