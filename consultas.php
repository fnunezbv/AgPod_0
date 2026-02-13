<?php
/* -------------------------
  Autor: FNunezBV
  Web: www.FNunezBV.com.ar
  Mail: info@FNunezBV.com.ar
  --------------------------- */
session_start();
if (
    !isset($_SESSION['user_login_status']) and
    $_SESSION['user_login_status'] != 1
) {
    header(header: "location: login.php");
    exit;
}
/* Connect To Database */
require_once "class/db.php"; //Contiene las variables de configuracion para conectar a la base de datos
require_once "class/conexion.php"; //Contiene funcion que conecta a la base de datos

$active_mainmenu = "";
$active_turnos = "";
$active_pacientes = "";
$active_consultas = "active";
$active_usuarios = "";
$title = "Agenda Podologo | Consultas";

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <?php include "head.php"; ?>
</head>

<body><!-- onload="divstatfilt(0)" -->
    <?php
    include "navbar.php";
    ?>
    <div class="container">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h4><i class='glyphicon glyphicon-folder-open'></i> CONSULTAS</h4>
            </div>
            <div class="panel-body">
                <form class="form-horizontal" role="form" id="datos_apis">
                    <div class="form-group row">
                        <label for="q" class="col-md-1 control-label">CONSULTAR:</label>
                        <div class="col-md-2">
                            <select class="form-control input-sm" id="selconsul">
                                <option>Seleccione Consulta</option>
                                <?php
                                $conx = new Conexion();
                                $con = $conx->conectar();
                                $sql = "select m.Id, m.Titulo, m.descTitulo  from mnuconsultas m;";
                                $sql_loteconsul = mysqli_query(mysql: $con, query: $sql);
                                while ($rw = mysqli_fetch_array(result: $sql_loteconsul)) {
                                    $Tabla_a_consultar = $rw["Titulo"];
                                    ?>
                                    <option><?php
                                    echo
                                        $Tabla_a_consultar;
                                    ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <!-- <pre id="log"></pre> -->
                        </div>
                        <div id="Filtros1" style="display: none;">
                            <label for="q" class="col-md-2 control-label">Filtros:</label>

                            <div class="btn-group col-md-3" data-toggle="buttons" id="filtPacientes">
                                <label class="btn btn-primary">
                                    <input type="radio" name="options" id="option1" value="1">Activos
                                </label>
                                <label class="btn btn-primary">
                                    <input type="radio" name="options" id="option2" value="2"> Inactivos
                                </label>
                                <label class="btn btn-primary active">
                                    <input type="radio" name="options" id="option3" value="0" checked> Todos
                                </label>
                            </div>
                            <div class="btn-group col-md-4" data-toggle="buttons" id="filtTurnos">
                                <label class="btn btn-primary">
                                    <input type="radio" name="options" id="option1" value="1" > Cancelados
                                </label>
                                <label class="btn btn-primary">
                                    <input type="radio" name="options" id="option2" value="2"> Pendientes
                                </label>
                                <label class="btn btn-primary active">
                                    <input type="radio" name="options" id="option3" value="0" checked> Todos
                                </label>
                            </div>

                            <div class="col-md-3">
                                <button type="button" class="btn btn-default" onclick='validacall ( this );'>
                                    <span class="glyphicon glyphicon-search"></span> Buscar</button>
                                <span id="loader1"></span>
                            </div>
                        </div>
                    </div>
                    <div id="renderresult" class="mi-caja-fija">
                        <div id="resultados"></div><!-- Carga los datos ajax -->
                        <div class='outer_div'></div><!-- Carga los datos ajax -->

                        <span id="loader"></span>
                    </div>
                    <div class="col-md-1" id="btnproc">
                        <button type="button" class="btn btn-info" onclick='validacall ( this );' id="btnproc">
                            <span id="GFG_Span" class="glyphicon glyphicon-ok-sign"></span> Ejecutar </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <?php
    include "footer.php";
    ?>
    <script type="text/javascript" src="js/VentanaCentrada.js"></script>
    <script type="text/javascript" src="js/consultas_0.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
    <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
</body>

</html>