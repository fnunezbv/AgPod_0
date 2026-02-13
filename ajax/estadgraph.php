<?php

/* -------------------------
  Autor: FNunezBV
  Web: www.FNunezBV.com.ar
  Mail: fnunezbv@FNunezBV.com.ar
  --------------------------- */

header('Content-Type: application/json');

require_once("../config/db.php");
include_once ("../config/conexion.php");

$sqlSelect="SELECT t1.periodo as Periodo,"
        . " (SELECT SUM(t1.haber) FROM asientos t1 WHERE SUBSTRING(t1.IdCta,1,1)='I') AS Ingresos,"
        . " SUM(t1.debe) AS Pagar,"
        . " SUM(t1.haber) AS Pagado,"
        . " ((SELECT SUM(t1.haber) FROM asientos t1 WHERE SUBSTRING(t1.IdCta,1,1)='I')- SUM(t1.haber)) AS Saldo"
        . " FROM asientos t1"
        . " WHERE SUBSTRING(t1.IdCta,1,1)='E'"
        . " GROUP BY 1;";
$result = mysqli_query($con, $sqlSelect);

$data = array();
foreach ($result as $row) {
    $data[] = $row;
}

mysqli_close($con);

echo json_encode($data);
