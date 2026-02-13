/* ON INIT DOC */
const select = document.querySelector("#selconsul");
select.addEventListener("change", () => {
  if (select.value != "Seleccione Consulta") {
    switch (select.value) {
      case "Pacientes":
        divstatfilt(1);
        break;
      case "Turnos":
        divstatfilt(2);
        break;
      default:
        divstatfilt(0);
        break;
    }
  } else {
    divstatfilt(0);
  }
});
/* Fucntions */
function divstatfilt(sn) {
  switch (sn) {
    case 0:
      document.getElementById("Filtros1").style.display = "none";
      document.getElementById("filtPacientes").style.display = "none";
      document.getElementById("filtTurnos").style.display = "none";
      break;
    case 1:
      document.getElementById("Filtros1").style.display = "block";
      document.getElementById("filtPacientes").style.display = "block";
      document.getElementById("filtTurnos").style.display = "none";
      break;
    case 2:
      document.getElementById("Filtros1").style.display = "block";
      document.getElementById("filtPacientes").style.display = "none";
      document.getElementById("filtTurnos").style.display = "block";
      break;
    default:
      document.getElementById("Filtros1").style.display = "none";
      document.getElementById("filtPacientes").style.display = "none";
      document.getElementById("filtTurnos").style.display = "none";
      break;
  }
}

function validacall() {
  const selected = document.querySelector("#selconsul").value;
  const servicio = validacall_1(selected);
  if (selected != 0) {
    /*---------------------------- Llamar a la consulta indicada ----------------------*/
    bootbox.confirm({
      message:
        "Confirma Consultar " +
        selected +
        "<br> Filtro: <b>" +
        servicio +
        "</b>",
      buttons: {
        confirm: {
          label: "Si",
          className: "btn-success",
        },
        cancel: {
          label: "No",
          className: "btn-danger",
        },
      },
      callback: function (result) {
        if (result) {
          $("#resultados").html("Mensaje: Desactivando...");
          $.ajax({
            type: "GET",
            url: "./ajax/buscar_apis_stat.php",
            data: { id: selected, estado: servicio },
            beforeSend: function (objeto) {
              $("#resultados").html("Mensaje: Cargando...");
            },
            success: function (datos) {
              $("#resultados").html(datos);
              //   load(1);
            },
          });
        }
      },
    });
  }
}

function validacall_1(tablacons) {
  var servicio = document.getElementsByName("options");
  var srvchk = servicio.checked;
  switch (true) {
    case servicio[0].checked:
      var estfiltro = "1";
      if (tablacons == "Pacientes") {
        var estfiltroIt = "Activos";
      } else {
        var estfiltroIt = "Cancelados";
      }
      break;

    case servicio[1].checked:
      var estfiltro = "2";
      if (tablacons == "Pacientes") {
        var estfiltroIt = "Inactivos";
      } else {
        var estfiltroIt = "Pendientes";
      }
      break;

    case servicio[2].checked:
      var estfiltro = "3";
      var estfiltroIt = "Todos";
      break;

    default:
      var estfiltro = "3";
      var estfiltroIt = "Todos";
  }
  return estfiltro + "|" + estfiltroIt;
}

function validacall_2() {
  var servicio = document.getElementsByName("options1");
  switch (true) {
    case servicio[0].checked:
      var estfiltro = "11";
      break;

    case servicio[1].checked:
      var estfiltro = "12";
      break;

    case servicio[2].checked:
      var estfiltro = "13";
      break;

    default:
      var estfiltro = "00";
  }
  if (estfiltro === "11" || estfiltro === "12" || estfiltro === "13") {
    VentanaCentrada(
      "./pdf/documentos/ver_Listado_1.php?id_Lst=" + estfiltro,
      "LISTADO",
      "",
      "1024",
      "768",
      "true",
    );
  }
}
function validacall_2a() {
  var servicio = document.getElementsByName("options2");
  switch (true) {
    case servicio[0].checked:
      var estfiltro = "21";
      break;

    case servicio[1].checked:
      var estfiltro = "22";
      break;

    case servicio[2].checked:
      var estfiltro = "23";
      break;

    default:
      var estfiltro = "00";
  }
  if (estfiltro === "21" || estfiltro === "22" || estfiltro === "23") {
    VentanaCentrada(
      "./pdf/documentos/ver_Listado_1.php?id_Lst=" + estfiltro,
      "LISTADO",
      "",
      "1024",
      "768",
      "true",
    );
  }
}

function validacall_3() {
  var LoteSel = $("#selcuota").val();
  if (LoteSel.indexOf("Selecciona") >= 0) {
    bootbox.alert({
      message: "SELECCIONE UNA CUOTA A LISTAR, POR FAVOR",
      className: "rubberBand animated",
    });
  } else {
    VentanaCentrada(
      "./pdf/documentos/ver_Listado_1.php?id_Lst=C" + LoteSel,
      "LISTADO",
      "",
      "1024",
      "768",
      "true",
    );
  }
}

function validacall_4() {
  //    let periodos = [ "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre" ];
  var LoteSel = $("#selperiodo").val();
  if (LoteSel.indexOf("Selecciona") >= 0) {
    bootbox.alert({
      message: "SELECCIONE UN PERIODO A LISTAR, POR FAVOR",
      className: "rubberBand animated",
    });
  } else {
    VentanaCentrada(
      "./pdf/documentos/ver_Listado_1.php?id_Lst=M" + LoteSel,
      "LISTADO",
      "",
      "1024",
      "768",
      "true",
    );
  }
}
