<?php
/* -------------------------
  Autor: FNunezBV
  Web: www.FNunezBV.com.ar
  Mail: fnunezbv@FNunezBV.com.ar
  --------------------------- */
/* Connect To Database */

include('is_logged.php'); //Archivo verifica que el usario que intenta acceder a la URL esta logueado
require_once("../class/db.php"); //Contiene las variables de configuracion para conectar a la base de datos
require_once("../class/conexion.php"); //Contiene funcion que conecta a la base de datos

$conx = new Conexion();

$action = (isset($_REQUEST['action']) && $_REQUEST['action'] != NULL) ? $_REQUEST['action'] : '';

//echo "Accion = $action";

if (isset($_GET['id'])) {
    $paciente_id = intval(value: $_GET['id']);
    $nuevoestado = $_GET['estado'];

    $sql = "select p.* from paciente p where p.IdPaciente=$paciente_id;"; //p.IdPaciente, p.ApelNom, p.Domicilio, p.IdCelular, p.Activo 
    $count = $conx->numRows(sql: $sql); //$conx->getData(sql: $sql);

    //echo "Encontrado " . $count . " Paciente ".$paciente_id;

    if ($paciente_id != 0 && $count != 0) {
        $sql = "UPDATE paciente SET Activo='$nuevoestado' WHERE IdPaciente='$paciente_id'";
        $cambioestado = $conx->executeInstruction(sql: $sql);
        if ($cambioestado) {
            ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <strong>Aviso!</strong> Datos cambiados exitosamente.
            </div>
            <?php
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <strong>Error!</strong> Lo siento algo ha salido mal intenta nuevamente.
            </div>
            <?php
        }
    } else {
        ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <strong>Error!</strong> No se pudo acceder a este paciente.
        </div>
        <?php
    }
}

if ($action == 'ajax') {
    // escaping, additionally removing everything that could be (html/javascript-) code
    $q = strip_tags(string: $_REQUEST['q'], allowed_tags: ENT_QUOTES);
    $aColumns = ['ApelNom', 'IdCelular']; //Columnas de busqueda
    $sTable = "paciente";
    $sWhere = "";
    if ($_GET['q'] != "") {
        $sWhere = "WHERE (";
        for ($i = 0; $i < count(value: $aColumns); $i++) {
            $sWhere .= $aColumns[$i] . " LIKE '%" . $q . "%' OR ";
        }
        $sWhere = substr_replace(string: $sWhere, replace: "", offset: -3);
        $sWhere .= ')';
    }

    $sWhere .= " order by ApelNom ASC";
    include 'pagination.php'; //include pagination file
    //pagination variables
    $page = (isset($_REQUEST['page']) && !empty($_REQUEST['page'])) ? $_REQUEST['page'] : 1;
    $per_page = 10; //how much records you want to show
    $adjacents = 4; //gap between pages after number of adjacents
    $offset = ($page - 1) * $per_page;
    //Count the total number of row in your table*/
    $numrows = $conx->numRows(sql: "SELECT * FROM $sTable $sWhere");
    $total_pages = ceil(num: $numrows / $per_page);
    $reload = './pacientes.php';
    //main query to fetch the data
    $sql = "SELECT * FROM " . $sTable . " " . $sWhere . " LIMIT " . $offset . "," . $per_page . ";";
    $query = $conx->getData(sql: $sql);
    //loop through fetched data
    if ($numrows > 0) {
        ?>
        <div class="table-responsive">
            <table class="table table-striped" cellpadding="5">
                <tr class="info">
                    <th>ID</th>
                    <th>Aplellidos y Nombres</th>
                    <!-- <th>Domicilio</th> -->
                    <th>Telefono</th>
                    <th>Activo</th>
                    <th><span class="pull-right">Acciones</span></th>

                </tr>
                <?php
                foreach ($query as $row) {
                    $paciente_id = $row['IdPaciente'];
                    $ApelNom = $row['ApelNom'];
                    $domicilio = $row['Domicilio'];
                    $IdCelular = $row['IdCelular'];
                    switch ($row['Activo']) {
                        case 'S':
                            $Activo = 'Si';
                            $gicon = 'chevron-down';
                            $msgact = 'Desactivar';
                            break;
                        case 'N':
                            $Activo = 'No';
                            $gicon = 'chevron-up';
                            $msgact = 'Activar';
                            break;
                        default:
                            $Activo = 'Error';
                            $gicon = 'chevron-down';
                            $msgact = 'ERROR EN ESTADO';
                            break;
                    }
                    ?>

                    <input type="hidden" value="<?php echo $ApelNom; ?>" id="ApelNom<?php echo $paciente_id; ?>">
                    <input type="hidden" value="<?php echo $domicilio; ?>" id="Domicilio<?php echo $paciente_id; ?>">
                    <input type="hidden" value="<?php echo $IdCelular; ?>" id="IdCelular<?php echo $paciente_id; ?>">
                    <input type="hidden" value="<?php echo $Activo; ?>" id="Activo<?php echo $paciente_id; ?>">

                    <tr>
                        <td><?php echo $paciente_id; ?></td>
                        <td><?php echo $ApelNom; ?></td>
                        <!-- <td><?php echo $domicilio; ?></td> -->
                        <td><?php echo $IdCelular; ?></td>
                        <td><?php echo $Activo; ?></td>

                        <td>
                            <span class="pull-right">
                                <a href="#" class='btn btn-default' title='Editar usuario'
                                    onclick="obtener_datos ( '<?php echo $paciente_id; ?>' );" data-toggle="modal"
                                    data-target="#myModal2"><i class="glyphicon glyphicon-edit"></i></a>
                                <a href="#" class='btn btn-default' title="<?php echo $msgact; ?>"
                                    onclick="eliminar ( '<?php echo $paciente_id; ?>','<?php echo $ApelNom; ?>','<?php echo $msgact; ?>' )">
                                    <i class="glyphicon glyphicon-<?php echo $gicon; ?>"></i>
                                </a>
                            </span>
                        </td>

                    </tr>
                    <?php
                }
                ?>
                <tr>
                    <td colspan=9>
                        <span class="pull-right">
                            <?php
                            echo paginate(reload: $reload, page: $page, tpages: $total_pages, adjacents: $adjacents);
                            ?>
                        </span>
                    </td>
                </tr>
            </table>
        </div>
        <?php
    }
} 
?>