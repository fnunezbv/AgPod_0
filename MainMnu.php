<?php
/* -------------------------
  Autor: FNunezBV
  Web: www.FNunezBV.com.ar
  Mail: info@FNunezBV.com.ar
  --------------------------- */
session_start();
if (!isset($_SESSION['user_login_status']) and $_SESSION['user_login_status'] == 0) {
    header(header: "location: login.php");
    exit;
}
date_default_timezone_set('America/Argentina/Buenos_Aires');
$active_mainmenu = "active";
$active_turnos = "";
$active_pacientes = "";
$active_consultas = "";
$active_usuarios = "";
$title = "Agenda Podologo | Menu";

include "funciones.php";

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <?php include "head.php"; ?>
</head>

<body id="MenuPPal">
    <?php
    include "navbar.php";
    ?>
    <div class="container" id="contenX">
        <div class="panel panel-info">
            <div class="panel-heading panel-success">
                <h4><i class='glyphicon glyphicon-calendar'></i> TURNOS DEL DÍA <?php echo date("d/m/Y"); ?></h4>
            </div>
            <div class="panel-body text-bg-danger p-3"> <!--panel-body -->
                <div class="table-responsive">
                    <table class="table table-striped" style="width:800px;">
                        <thead>
                            <tr class="info">
                                <th style="width:40px;">HORA</th>
                                <th style="width:350px;">Paciente</th>
                                <th style="width:75px;">Estado</th>
                                <th style="width:55px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $pacientes = ["Ana", "Francisco", "Miriam", "Luis", "Juan", "Miguel", "Angela", "Joaquin", "Iván"];
                            $fecha = new DateTime();
                            // echo "Fecha actual: " . $fecha->format("Y-m-d");
                            for ($i = 1; $i <= 9; $i++) {
                                $fecha->modify(modifier: "+1 hours");
                                ?>
                                <tr>
                                    <td><?php echo $fecha->format("H:i") ?></td>
                                    <td><?php echo $pacientes[$i - 1] ?></td>
                                    <td>Pendiente</td>

                                    <td>
                                        <span class="pull-right">
                                            <a href="#" class='btn btn-default' title='Editar Turno'
                                                onclick="editar_turno ( '<?php echo $user_id; ?>' );" data-toggle="modal"
                                                data-target="#myModal2"><i class="glyphicon glyphicon-edit"></i></a>
                                            <a href="#" class='btn btn-default' title='Cancelar Turno'
                                                onclick="cancelar_turno ( '<? echo $user_id; ?>' )"><i
                                                    class="glyphicon glyphicon-trash"></i>
                                            </a>
                                        </span>
                                    </td>
                                </tr>
                            <?php }
                            ; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel panel-info shadow p-3 mb-5 bg-white rounded col-md-12" style="text-align: center;">
            <span id="loader"></span>
            <div> Estado de Turnos: </div>
        </div>
    </div>
    <?php
    include "footer.php";
    ?>
    <script type="text/javascript" src="js/VentanaCentrada.js"></script>
    <script src="js/feather.min.js"></script>
    <script>
        feather.replace();
    </script>
    <script src="js/Chart.min.js"></script>
    <script src="js/MainMnu.js"></script>
    <!-- <script src="bootstrap-3.3.6/js/feather.min.js"></script> -->
    <script src="js/feather.min.js"></script>
</body>

</html>