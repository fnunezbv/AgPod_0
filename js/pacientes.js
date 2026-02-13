$(document).ready(function () {
  load(1);
});

function load(page) {
  var q = $("#q").val();
  $("#loader").fadeIn("slow");
  $.ajax({
    url: "./ajax/buscar_pacientes.php?action=ajax&page=" + page + "&q=" + q,
    beforeSend: function (objeto) {
      $("#loader").html('<img src="./img/ajax-loader.gif"> Cargando...');
    },
    success: function (data) {
      $(".outer_div").html(data).fadeIn("slow");
      $("#loader").html("");
    },
    error: function (xhr, status, error) {
      console.error("❌ Error en AJAX:", status, error);
      console.error("Código HTTP:", xhr.status);
      console.error("Respuesta del servidor:", xhr.responseText);

      if (status === "timeout") {
        alert("La solicitud tardó demasiado. Intenta nuevamente.");
      } else if (xhr.status === 404) {
        alert("Recurso no encontrado.");
      } else if (xhr.status === 500) {
        alert("Error interno del servidor.");
      } else {
        alert("Ocurrió un error inesperado.");
      }
    }
  });
}

function eliminar(id, nomepac, estado) {
  var q = $("#q").val();
  var accion = estado;
  if (estado === "Desactivar") {
    estado = "N";
  } else {
    estado = "S";
  }

  bootbox.confirm({
    message:
      "Confirma " +
      accion +
      " al paciente? " +
      "<br> Nro: <b>" +
      id +
      " - a " +
      nomepac +
      "-" +
      estado +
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
          url: "./ajax/buscar_pacientes.php",
          data: { id: id, estado: estado },
          beforeSend: function (objeto) {
            $("#resultados").html("Mensaje: Cargando...");
          },
          success: function (datos) {
            $("#resultados").html(datos);
            load(1);
          },
        });
      }
    },
  });
}
