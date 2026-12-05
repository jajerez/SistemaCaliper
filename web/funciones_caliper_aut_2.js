document.addEventListener("DOMContentLoaded", function () {
  document
    .getElementById("fileInputconfig")
    .addEventListener("change", function (event) {
      const file = event.target.files[0];
      const reader = new FileReader();

      const rutaCompleta = file.name; // Solo disponible en Windows

      if (!rutaCompleta.endsWith(".calconfig")) {
        alert("Por favor, selecciona un archivo con la extensión .calconfig");
        this.value = ""; // Resetea el valor del input
        return;
      }
      // Mostrar la ruta en la consola
      //console.log("Ruta ingresada:", rutaCompleta);

      //const datePicker = document.getElementById('datetimepicker1');
      //const selectedDate = new Date(fileContent.trim());

      reader.onload = function (event) {
        const fileContent = event.target.result;
        const lines = fileContent.split("\n");

        // Filtrar líneas vacías o nulas
        const filteredLines = lines.filter((line) => line.trim() !== "");

        // Construir el objeto de configuración
        const config = {};

        filteredLines.forEach((line, index) => {
          if (index === 0) {
            config.default = line.trim();
          } else {
            // Aquí puedes procesar las líneas restantes según tus necesidades
            // Por ejemplo, separar cada línea por comas y procesar los valores
            const values = line.trim().split(",");

            if (index === 2) {
              //Datos informacion inventario
              const nombreinformacioninventario = values[0]; //nombre Invetario
              const especieinventario = values[1]; //Especie
              const fecha = values[2]; //Especie
              const Observainventario = values[3]; //Especie
              document.getElementById("nombre_inventario").value =
                nombreinformacioninventario;
              document.getElementById("especie").value = especieinventario;
              //document.getElementById('datetimepicker1').value =  fecha;
              document.getElementById("observaciones").value =
                Observainventario;

              const selectedDate = new Date(fecha);
              if (!isNaN(selectedDate.getTime())) {
                // Establecer la fecha en el date picker
                const datePicker = $("#datetimepicker1");
                datePicker.datepicker("setDate", selectedDate);
              } else {
                alert("El archivo contiene una fecha inválida.");
              }
            }
            if (index === 6) {
              //Datos informacion inventario
              const dapMinimoVal = values[0]; //DAP Minimo
              const dapMaximoVal = values[1]; //DAP Maximo

              const aluraTotalMinimo = values[2]; //Altura Total Minimo
              const aluraTotalMaximo = values[3]; //Altura Total Maximo

              const aluraPodaMinimo = values[4]; //Altura Poda Minimo
              const aluraPodaMaximo = values[5]; //Altura Poda Maximo

              const porcPodaMinimo = values[6]; //Porcentaje Poda Minimo
              const porcPodaMaximo = values[7]; //Porcentaje Poda Maximo

              const coefesbeltezMinimo = values[8]; //coeficiente esbeltez Minimo
              const coefesbeltezMaximo = values[9]; //coeficiente esbeltez Maximo

              document.getElementById("dapmin").value = dapMinimoVal;
              document.getElementById("dapmax").value = dapMaximoVal;
              document.getElementById("altmin").value = aluraTotalMinimo;
              document.getElementById("altmax").value = aluraTotalMaximo;
              document.getElementById("altpodmi").value = aluraPodaMinimo;
              document.getElementById("altpodmax").value = aluraPodaMaximo;
              document.getElementById("porpodamin").value = porcPodaMinimo;
              document.getElementById("porpodmax").value = porcPodaMaximo;
              document.getElementById("coefmin").value = coefesbeltezMinimo;
              document.getElementById("coefmax").value = coefesbeltezMaximo;
            }
            if (index === 3) {
              //Datos informacion inventario
              // Verificar la opción del radio button
              const opcion = values[0].trim(); // Opción del radio button
              if (opcion.toLowerCase() === "si") {
                // Marcar el botón de opción "Sí"
                document.getElementById("si1").checked = true;
              } else if (opcion.toLowerCase() === "none") {
                // Marcar el botón de opción "No"
                document.getElementById("no1").checked = true;
              }
            }
            if (index === 4) {
              //Datos informacion inventario
              // Verificar la opción del radio button
              const opcion = values[0].trim(); // Opción del radio button
              if (opcion.toLowerCase() === "si") {
                // Marcar el botón de opción "Sí"
                document.getElementById("si2").checked = true;
              } else if (opcion.toLowerCase() === "none") {
                // Marcar el botón de opción "No"
                document.getElementById("no2").checked = true;
              }
            }
            if (index === 5) {
              //Datos informacion inventario
              // Verificar la opción del radio button
              const opcion = values[0].trim(); // Opción del radio button
              if (opcion.toLowerCase() === "si") {
                // Marcar el botón de opción "Sí"
                document.getElementById("si3").checked = true;
              } else if (opcion.toLowerCase() === "none") {
                // Marcar el botón de opción "No"
                document.getElementById("no3").checked = true;
              }
            }
            console.log(values); // Muestra los valores en la consola
          }
        });

        // Mostrar el objeto de configuración en el HTML
        const configValuesDiv = document.getElementById("fileInputconfig");
        configValuesDiv.textContent = JSON.stringify(config, null, 2);
      };

      reader.readAsText(file);
    });
    // Logica para cargaejemplos
    document.getElementById("cargaejemplos").addEventListener("change", function (event) {
        const file = event.target.files[0];
        const reader = new FileReader();

        reader.onload = function (event) {
            const fileContent = event.target.result;
            document.getElementById("modeloEditable").value = fileContent;
            document.getElementById("modeloaltura").value = fileContent;
            copiarYReemplazarModeloAltura();

        };

        reader.readAsText(file);
        
    });
});

document.addEventListener("DOMContentLoaded", function () {
  // Referencias a los inputs y el botón
  const archivoParcelas = document.getElementById("archivoparcelas");
  const archivoVolumen = document.getElementById("archivovolumen");
  const procesarBtn = document.getElementById("procesarBtn");

  // Función para verificar si el archivo tiene una extensión válida
  function esExtensionValida(file) {
    const validExtensions = ["xls", "xlsx"];
    const fileName = file.name.toLowerCase();
    const fileExtension = fileName.split(".").pop(); // Obtener la extensión
    return validExtensions.includes(fileExtension);
  }

  // Función para verificar si ambos inputs tienen archivos válidos
  function verificarArchivos() {
    let valid = true;

    // Validar archivo de parcelas
    if (
      archivoParcelas.files &&
      archivoParcelas.files.length > 0
    ) {
      if (!esExtensionValida(archivoParcelas.files[0])) {
        alert("El archivo de parcelas debe tener una extensión válida (.xls o .xlsx)");
        valid = false;
      }
    } else {
      valid = false;
    }

    // Validar archivo de volumen
    if (
      archivoVolumen.files &&
      archivoVolumen.files.length > 0
    ) {
      if (!esExtensionValida(archivoVolumen.files[0])) {
        alert("El archivo de volumen debe tener una extensión válida (.xls o .xlsx)");
        valid = false;
      }
    } else {
      valid = false;
    }

    // Habilitar o deshabilitar el botón según las validaciones
    procesarBtn.disabled = !valid;
  }

  // Agregar eventos a ambos inputs
  archivoParcelas.addEventListener("change", verificarArchivos);
  archivoVolumen.addEventListener("change", verificarArchivos);

  // Asegurarse de que el botón esté inicialmente deshabilitado
  procesarBtn.disabled = true;
});


// Función para procesar el archivo de configuración
function processConfigFile(event) {
  const file = event.target.files[0];
  const reader = new FileReader();

  reader.onload = function (event) {
    const configFileContent = event.target.result;
    // Aquí procesas el contenido del archivo configFileContent
    // y muestras la configuración en la página o la utilizas como desees
    console.log("Configuración cargada:", configFileContent);
    alert("Configuración cargada:\n" + configFileContent);
  };

  reader.readAsText(file);
}

// Evento change para el input de archivo
//document.getElementById('configFileInput').addEventListener('change', processConfigFile);

document.addEventListener("DOMContentLoaded", function () {
  document.getElementById("grabaConfig").addEventListener("click", function () {
    // Recopilar los valores del formulario y guardarlos en un objeto
    console.log("primero: ");
    const fileName = "configuracion.calconfig";
    const configData = {
      nombre_inventario: document.getElementById("nombre_inventario").value,
      modeloAltura: document.getElementById("Modeloaltura").value,
      especie: document.getElementById("especie").value,
      observaciones: document.getElementById("observaciones").value,
      opcion1: document.querySelector('input[name="opcion1"]:checked').value,
      opcion2: document.querySelector('input[name="opcion2"]:checked').value,
      opcion3: document.querySelector('input[name="opcion3"]:checked').value,
      dapmin: document.getElementById("dapmin").value,
      dapmax: document.getElementById("dapmax").value,
      altmin: document.getElementById("altmin").value,
      altmax: document.getElementById("altmax").value,
      altpodmi: document.getElementById("altpodmi").value,
      altpodmax: document.getElementById("altpodmax").value,
      porpodamin: document.getElementById("porpodamin").value,
      porpodmax: document.getElementById("porpodmax").value,
      coefmin: document.getElementById("coefmin").value,
      coefmax: document.getElementById("coefmax").value,
      fecha: document.getElementById("datetimepicker1").value,
    };
    const fecha = new Date($("#datetimepicker1").datepicker("getDate"));

    // Formatear la fecha a "Marzo del 2022" o un formato similar
    const opciones = { year: "numeric", month: "long" };
    const fechaFormateada = fecha.toLocaleDateString("es-ES", opciones);

    console.log("configuro: ");
    // Crear un texto plano con los datos de configuración
    let fileContent = "";
    fileContent += fileName + "\n";
    fileContent += configData.modeloAltura + "\n";

    fileContent +=
      configData.nombre_inventario +
      "," +
      configData.especie +
      "," +
      fechaFormateada +
      "," +
      configData.observaciones +
      "\n";
    fileContent += `${configData.opcion1 == "1" ? "si,None" : "None,si"}\n`;
    fileContent += `${configData.opcion2 == "1" ? "si,None" : "None,si"}\n`;
    fileContent += `${configData.opcion3 == "1" ? "si,None" : "None,si"}\n`;
    fileContent +=
      configData.dapmin +
      "," +
      configData.dapmax +
      "," +
      configData.altmin +
      "," +
      configData.altmax +
      "," +
      configData.altpodmi +
      "," +
      configData.altpodmax +
      "," +
      configData.porpodamin +
      "," +
      configData.porpodmax +
      "," +
      configData.coefmin +
      "," +
      configData.coefmax +
      "\n";
    fileContent += "20,1,8" + "\n";
    fileContent += `Producto 1,40.0,5.1,10,1,3,1,m3,1.0\n`;
    fileContent += `Producto 2,30.0,4.1,10,1,3,0,m3,1.0\n`;
    fileContent += `Producto 3,20.0,3.2,10,1,3,0,m3,1.0\n`;
    fileContent += `Producto 4,10.0,2.44,0,1,9,0,m3,1.0\n`;
    fileContent += `Producto 5,0.0,0.0,0,1,9,0,m3,1.0\n`;
    fileContent += `Producto 6,0.0,0.0,0,1,9,0,m3,1.0\n`;
    fileContent += `Producto 7,0.0,0.0,0,1,9,0,m3,1.0\n`;
    fileContent += `Producto 8,0.0,0.0,0,1,9,0,m3,1.0\n`;
    fileContent += `Producto 9,0.0,0.0,0,1,9,0,m3,1.0\n`;
    fileContent += `Producto 10,0.0,0.0,0,1,9,0,m3,1.0\n`;

    fileContent += "Bruce y Schumacher,Pino radiata,Muestra zona Concepcion\n";
    fileContent += "4.5355,-12.7521,17.5378,-8.1364,0.0,0.0,0.0,0.0";

    //console.log('archiv: '+fileContent);
    // Crear un Blob con los datos de configuración
    const blob = new Blob([fileContent], { type: "text/plain" });
    console.log("blob:");
    // Crear un enlace para descargar el archivo
    const a = document.createElement("a");
    console.log("document:");
    a.href = URL.createObjectURL(blob);
    console.log("createObjectURL:");
    a.download = "configuracion.calconfig";
    console.log("download:");
    a.click();
    URL.revokeObjectURL(a.href);
  });
  // Lógica del nuevo botón grabaModelos
  document
    .getElementById("grabamodelos")
    .addEventListener("click", function () {
      // Obtener el contenido del textarea
      const modeloData = document.getElementById("modeloEditable").value;

      // Crear un Blob con los datos del modelo
      const blob = new Blob([modeloData], { type: "text/plain" });

      // Crear un enlace para descargar el archivo
      const a = document.createElement("a");
      a.href = URL.createObjectURL(blob);
      a.download = "modeloEditable.modsit"; // Puedes cambiar el nombre del archivo según prefieras
      console.log("download:");
      a.click();
      URL.revokeObjectURL(a.href); // Liberar el objeto URL creado
    });
});

function enviarFormulario() {
  const nombreInventario = document.getElementById("nombre_inventario").value;

  if (nombreInventario.trim() === "") {
    swal(
      "Advertencia",
      "El campo 'Nombre del Proceso del Inventario' es obligatorio.",
      "warning"
    );
    return false;
  }

  var formData = new FormData(document.querySelector("form"));
  mostrarSpinner();
  $.ajax({
    url: "guardar_datos2.php",
    type: "POST",
    data: formData,
    contentType: false,
    processData: false,
    dataType: "json", // Asegura que esperas JSON
    success: function (response) {
      if (response.status == "success") {
        ocultarSpinner();
        deshabilitarBotonProcesar();
        limpiarArchivos();

        swal({
          title:
            "¡Archivos de inventario y funciones de volumen subidos con exito! Número de proceso:   " +
            response.proceso,
          text: response.message,
          icon: "success",
          buttons: {
            copy: {
              text: "Copiar",
              value: "copy",
            },
            ok: {
              text: "OK",
              value: "ok",
            },
          },
        }).then((value) => {
          switch (value) {
            case "copy":
              copiarAlPortapapeles(response.proceso);
              break;
            default:
            // No hacer nada
          }
        });
      } else {
        ocultarSpinner();
        swal("Alerta", response.message, "warning");
      }
    },
    error: function (xhr) {
      if (xhr.responseText) {
        ocultarSpinner();
        try {
          var err = JSON.parse(xhr.responseText);
          swal("Error", "Hubo un error: " + err.message, "error");
        } catch (e) {
          swal("Error", "Error desconocido: " + xhr.responseText, "error");
        }
      } else {
        swal(
          "Error",
          "Hubo un error al enviar los datos. " +
            xhr.status +
            ": " +
            xhr.statusText,
          "error"
        );
      }
    },
  });
}

(function ($, window, document) {
  // Mostrar la primera pestaña por defecto

  window.openTab = function (tabId) {
    if (typeof window.syncMobileNavForTab === "function") {
      window.syncMobileNavForTab(tabId);
    }

    // Mostrar todas las pestañas temporalmente
    $(".content").css("display", "block");

    // Quitar la clase 'active' de todas las pestañas
    $(".content").removeClass("active");

    // Añadir la clase 'active' solo a la pestaña seleccionada
    $("#" + tabId).addClass("active");

    // Ocultar las pestañas que no están activas
    $(".content").not(".active").css("display", "none");

    // Sección tab9: consulta y organiza la presentación de los resultados 
    if (tabId === "tab9") {
      var processNumber = document.getElementById('numero_proceso_display').value;

      if (usuario != null && usuario != "") {
        processNumber = usuario;
      } else {
        if (event && event.type === 'click' && (event.target.id === 'resultaBtn' || event.target.id === 'ActualizaBtn')) {
            processNumber = document.getElementById('numero_proceso_display').value;
        } else {
            processNumber = prompt("Por favor ingrese el número de proceso:");
        }

        // Valida que exista un número 
        if (!processNumber) {
          swal("Opsss...", "Debe ingresar un número de proceso", "error");
          return;
        }
        // Validar que solo contenga números
         if (!/^\d+$/.test(processNumber)) {
           swal("Error", "El proceso debe contener solo números", "error");
          return;
        }
      }

      var directoryPath2 = "Reportes/" + processNumber;
      mostrarSpinner();
      if ($.fn.DataTable.isDataTable("#table_id")) {
        $("#table_id").DataTable().clear().destroy();
      }
      $.ajax({
        url: "scripts_pestana.php", // URL to the PHP script
        method: "POST",
        data: { directoryPath: directoryPath2 },
        success: function (data) {
          if (data.trim() === "") {
            swal("¡Proceso no encontrado! ", "Asegurese de ser un Usuario o haber ingresado un Número de proceso, válido");
          } else {
            $("#tab9-content").html(data);
            // Muestra la respuesta en el contenido de tab9
            
          }

          // Destruir cualquier instancia existente de DataTables antes de inicializarla

          // Iniciar DataTables responsivo después de cargar los datos dinámicamente
          var dtResultados = $("#table_id").DataTable({
            responsive: {
              details: {
                type: "inline",
              },
            },
            autoWidth: false,
            language: {
              url: "https://cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json",
            },
            lengthMenu: [
              [10, 20, 50, -1],
              [10, 20, 50, "Todos"],
            ],
            order: [[0, "desc"]],
            columnDefs: [
              { responsivePriority: 1, targets: [1, 4] },
              { responsivePriority: 2, targets: [3] },
              { responsivePriority: 3, targets: [2] },
              { responsivePriority: 4, targets: [0] },
              { orderable: false, searchable: false, targets: [4] },
              { className: "dt-center", targets: [0, 4] },
            ],
          });
          dtResultados.columns.adjust();
          if (dtResultados.responsive) {
            dtResultados.responsive.recalc();
          }
          ocultarSpinner();
        },
        error: function () {
          swal("Alerta", "No existe proceso indicado", "success");
          ocultarSpinner();
        },
      });
    }
  };  // FIN Seccion taB9

  $(document).ready(function () {
    // Abre la pestaña 1 por defecto al cargar la página
   
    // Agregar el evento de clic al botón resultaBtn
    //$("#resultaBtn").on("click", function () {
      // Abrir la pestaña 9 cuando se presione el botón
      //openTab("tab9");
    //});
	$("#resultaBtn").on("click", function () {
		// Obtener la tab activa actual
		const activeTabId = $(".tab.active").attr("id"); // Asume que las tabs tienen clase 'tab' y 'active'

		if (activeTabId === "tab9") {
			console.log("Ya estás en la tab9. Actualizando...");
			refreshTabContent("tab9"); // Llama a una función para actualizar el contenido de tab9
		} else {
			console.log("Cambiando a tab9...");
			openTab("tab9"); // Cambia a tab9
		}
	})
  $("#ActualizaBtn").on("click", function () {
		// Obtener la tab activa actual
		const activeTabId = $(".tab.active").attr("id"); // Asume que las tabs tienen clase 'tab' y 'active'

		if (activeTabId === "tab9") {
			console.log("Ya estás en la tab9. Actualizando...");
			refreshTabContent("tab9"); // Llama a una función para actualizar el contenido de tab9
		} else {
			console.log("Cambiando a tab9...");
			openTab("tab9"); // Cambia a tab9
		}
	})
  
  ;

	function refreshTabContent(tabId) {
		// Actualiza el contenido de la tab. Aquí puedes personalizar la lógica.
		const tabContent = $("#" + tabId + "-content"); // Asume que el contenido tiene un id relacionado
		if (tabContent.length) {
			tabContent.html("Contenido actualizado el " + new Date().toLocaleString());
		} else {
			console.log("No se encontró el contenido para actualizar.");
		}
	}
	
  });
})(jQuery, window, document);

function copiarAlPortapapeles(texto) {
  navigator.clipboard.writeText(texto).then(
    function () {
      swal("Copiado", "Número de proceso copiado al portapapeles", "success");
    },
    function (err) {
      swal("Error", "No se pudo copiar el texto", "error");
    }
  );
}
function mostrarSpinner() {
  document.getElementById("overlay").style.display = "block";
  document.getElementById("loadingSpinner").style.display = "block";
}

function ocultarSpinner() {
  document.getElementById("overlay").style.display = "none";
  document.getElementById("loadingSpinner").style.display = "none";
  
  
}
function limpiarArchivos() {
  document.getElementById("archivoparcelas").value = "";
  document.getElementById("archivovolumen").value = "";

  
}
function deshabilitarBotonProcesar() {
  document.getElementById("procesarBtn").disabled = true;
}
