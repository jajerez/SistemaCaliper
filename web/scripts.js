// scripts.js
// Este Script se encarga de arministrar la selección del modelo de altura que será usado en el proceso
// Escrito por Juan Andrés Jerez B, Mayo 2024
// Colaboración Juan Carlos Jerez T.

function openTab(tabId) {
    const tabs = document.querySelectorAll('.content');
    tabs.forEach(tab => {
        tab.style.display = 'none';
    });

    document.getElementById(tabId).style.display = 'block';
}
function editamodelo() {
    document.getElementById("modeloEditable").disabled = false;
    document.getElementById("evaluamodelo").disabled = true;
}

function cargaejemplo() {
    document.getElementById("modeloEditable").value = '34.28 * (1 - (1 - (H/34.28)**(1/1.74))**(20/Edad))**1.74';
}

document.getElementById('tab1').style.display = 'block';



function editamodelo() {
     document.getElementById("modeloEditable").disabled = false;
     document.getElementById("evaluamodelo").disabled = true;
 }

 function cargaejemplo() {
     document.getElementById("modeloEditable").value = '34.28*(1-(1-(H/34.28)**(1/1.74))**(20/Edad))**1.74';
     
 }

$(document).ready(function(){
   $('#datetimepicker1').datepicker({
         format: 'yyyy-mm-dd', // Ajusta el formato de fecha según tus necesidades
         autoclose: true,
         todayHighlight: true
      }).datepicker('setDate', new Date()); // Establece la fecha actual por defecto

   $('#datetimepicker1 .input-group-addon').on('click', function(){
       $('#datetimepicker1 input').focus(); // Enfocar en el campo de entrada al hacer clic en el icono
   });
});



// Obtener el elemento select
const selectElement = document.getElementById('Modeloaltura');

// Obtener el elemento label
const labelElement = document.getElementById('modeloalturasel');
const labelElement2 = document.getElementById('modeloalturasel2');

// Agregar un event listener para el cambio en el select
selectElement.addEventListener('change', function() {

// Obtener el texto de la opción seleccionada
const selectedOptionText = this.options[this.selectedIndex].text;

// Actualizar el texto del label con el texto de la opción seleccionada
labelElement.textContent = selectedOptionText;
labelElement2.textContent = selectedOptionText;
});

document.addEventListener('DOMContentLoaded', function() {
var selectElement = document.getElementById('Modeloaltura');
var labelElement = document.getElementById('modeloalturasel2');

// Asigna el texto de la opción seleccionada al label
labelElement.innerText = selectElement.options[selectElement.selectedIndex].text;

// Opcional: Si quieres que el label se actualice también al cambiar la selección
selectElement.addEventListener('change', function() {
labelElement.innerText = this.options[this.selectedIndex].text;
});
});

(function($, window, document) {
// Mostrar la primera pestaña por defecto

window.openTab = function(tabId) {


// Mostrar todas las pestañas temporalmente
$('.content').css('display', 'block');

// Quitar la clase 'active' de todas las pestañas
$('.content').removeClass('active');

// Añadir la clase 'active' solo a la pestaña seleccionada
$('#' + tabId).addClass('active'); 

// Ocultar las pestañas que no están activas
$('.content').not('.active').css('display', 'none');



if (tabId === 'tab9') {
    
    var directoryPath2 = "Reportes/";
   
   if ($.fn.DataTable.isDataTable('#table_id')) {
                  $('#table_id').DataTable().clear().destroy();
            }         
   $.ajax({
       url: "scripts_pestana.php", // URL to the PHP script 
       method: "POST",
       data2: { directoryPath: directoryPath2 },
       success: function(data) {
           $('#tab9-content').html(data);
           swal("¡Éxito! ", "success");
           // Destruir cualquier instancia existente de DataTables antes de inicializarla
           

           // Iniciar DataTables después de cargar los datos dinámicamente
           $('#table_id').DataTable({
               "language": {
                   "url": "https://cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
               },
               "lengthMenu": [[10, 20, 50, -1], [10, 20, 50, "Todos"]],
               "order": [[ 0, "desc" ]]
           });
       },
       error: function() { 
           
            swal("Alerta", "Numero de proceso incorrecto o en blanco... Revise.","success");
       }
   });
}
};
})(jQuery, window, document);


 
function sincronizarModeloAltura() {
    const modeloAltura = document.getElementById('modeloalturaseleciona').value;
    const modeloAltura2 = document.getElementById('Modeloaltura');
    //sincronizarImagen();
    modeloAltura2.value = modeloAltura;
}

function sincronizarModeloAltura2() {
    const modeloAltura = document.getElementById('Modeloaltura').value;
    const modeloAltura2 = document.getElementById('modeloalturaseleciona');
    //sincronizarImagen();
    
    modeloAltura2.value = modeloAltura;
}

function sincronizarImagen() {
    const modeloAltura = document.getElementById('Modeloaltura').value;
    const graficoContainer = document.getElementById('graficoContainer');

    let imagenSrc = '';

    switch (modeloAltura) {
        case '1':
            imagenSrc = 'imagenes/image001.png';
            break;
        case '2':
            imagenSrc = 'imagenes/image001.png';
            break;
        case '3':
            imagenSrc = 'imagenes/image001.png';
            break;
        case '4':
            imagenSrc = 'imagenes/image001.png';
            break;
        case '5':
            imagenSrc = 'imagenes/image001.png';
            break;
        case '6':
            imagenSrc = 'imagenes/image001.png';
            break;
        case '7':
            imagenSrc = 'imagenes/image001.png';
            break;
        case '8':
            imagenSrc ='imagenes/image001.png';
            break;
        case '9':
            imagenSrc = 'imagenes/image001.png';
            break;
        default:
            imagenSrc = '';
            break;
    }

    if (imagenSrc) {
        graficoContainer.innerHTML = `<img src="${imagenSrc}" class="img-fluid" alt="Gráfico del modelo seleccionado">`;
    } else {
        graficoContainer.innerHTML = '';
    }
}

document.getElementById("modeloEditable").addEventListener("blur", eliminarEspacios);
document.getElementById("modeloEditable").addEventListener("focus", eliminarEspacios);
document.getElementById("modeloEditable").addEventListener("keydown", validarContenido);
document.getElementById("modeloEditable").addEventListener("change", validarContenido);


document.getElementById("modeloaltura").addEventListener("blur", eliminarEspacios);
document.getElementById("modeloaltura").addEventListener("focus", eliminarEspacios);
document.getElementById("modeloaltura").addEventListener("keydown", validarContenido);




function eliminarEspacios() {
    var textarea = document.getElementById("modeloEditable");
    textarea.value = textarea.value.replace(/\s+/g, '').replace(/,/g, '.');
    copiarYReemplazarModeloAltura();
}

function validarContenido(e) {
    const allowedKeys = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '.', '(', ')'];
    const ctrlKey = e.ctrlKey || e.metaKey;

    if (!allowedKeys.includes(e.key) && !['Backspace', 'ArrowLeft', 'ArrowRight', 'Delete'].includes(e.key) && !(ctrlKey && ['a', 'c', 'v'].includes(e.key.toLowerCase()))) {
        e.preventDefault();
    }
}
function copiarYReemplazarModeloAltura() {
    const modeloEditable = document.getElementById("modeloEditable").value;

    // Verificación de existencia y reemplazo condicional
    let modeloAltura = modeloEditable;


    
    if (modeloEditable.includes('Edad')) {
        modeloAltura = modeloAltura.replace(/Edad/g, 'X');
    }
    if (modeloEditable.includes('H')) {
        modeloAltura = modeloAltura.replace(/H/g, 'S');
    }
    if (modeloEditable.includes('Ec')) {
        modeloAltura = modeloAltura.replace(/Ec/g, 'Y');
    }

    modeloAltura = modeloAltura.replace(/Y/g, 'Edad');
    modeloAltura = modeloAltura.replace(/X/g, 'Ec');
    
    const modeloAlturaTextarea = document.getElementById("modeloaltura");
    if (modeloAlturaTextarea) {
        modeloAlturaTextarea.value = modeloAltura;
       
    } else {
        console.error("Elemento modeloAltura no encontrado");
    }
}
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('expertModeButton').onclick = function() {
        document.getElementById('modeSelectionPopup').style.display = 'none';
    };

    document.getElementById('demoModeButton').onclick = function() {
        document.getElementById('modeSelectionPopup').style.display = 'none';
        document.getElementById('demoDownloadPopup').style.display = 'flex';
        fillDemoData();
    };
    document.getElementById('loginModeButton').onclick = function() {
        window.location.href = 'https://ahusa.cl/auth/login.php';  // Redirección
    };

    function fillDemoData() {
       

		// Llenar los campos de texto
		document.getElementById('nombre_inventario').value = 'Inventario Forestal de Demostración';
		document.getElementById('especie').value = 'Pino Radiata';
		document.getElementById('fechainventario').value 		= '2024-07-10';
        $('#datetimepicker1').datepicker({
            dateFormat: 'yyyy-mm-dd' // Formato de fecha
        });
		document.getElementById('modeloalturaseleciona').value = '8';
		document.getElementById('observaciones').value = 'Proceso listo para ejecutar, con el objeto de mostrar las capacidades del sistema de Procesamiento de Inventarios Caliper v2.0';
		
		document.getElementById("si1").checked = true;
		document.getElementById("si2").checked = true;
		document.getElementById("si3").checked = true;
		document.getElementById('modeSelectionPopup').style.display = 'none';
        // Agrega más campos según sea necesario
    }
	document.getElementById('downloadbutton').onclick = function() {
		// Marcar las opciones
		

		// Llenar los campos de texto
		document.getElementById('modeSelectionPopup').style.display = 'none';
		document.getElementById('demoDownloadPopup').style.display = 'none';
		
    };

});

