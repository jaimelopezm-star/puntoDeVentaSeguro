/*
 * Date: 06/09/2019
 * Actualizado: 27/05/2020
 * Funciones generales y especificas de javascript
 */
var parentData = {};

$(document).ready(function(){
  
  //Para todas las vistas que tengan fechas con kool agregar atributo readonly
  //$("#fechaDel").attr("readonly", "readonly");
  //$("#fechaAl").attr("readonly", "readonly");

  $(".revisamaxlength").on("keyup",function() {
    var maxLength = $(this).attr("maxlength");
    if(maxLength == $(this).val().length) {
      alertify.warning("No puedes escribir m&aacute;s de " + maxLength +" caracteres")
    }
  })

  
    // Remover caracteres que no reconoce la codificacion
    $('.quitarCaracterNoUTF8').on("change",function(e) {    
      var texto = quitarCaracterNoUTF8($(this).val());
      $(this).val(texto);
	});
  
	//Para poder abrir un modal sobre otro
    $(document).on('show.bs.modal', '.modal', function (event) {
      var zIndex = 1040 + (10 * $('.modal:visible').length);
      $(this).css('z-index', zIndex);
      setTimeout(function() {
          $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
      }, 0);
    });

    $(document).on('hidden.bs.modal', '.modal', function () {
        $('.modal:visible').length && $(document.body).addClass('modal-open');
    });
	
	if($("#vista").length){
		$("nav>li").removeClass("active");
		$("#li_"+$("#vista").val()).addClass("active");
    }
  $('input[name=\"activo\"]').click(function() {
    var v = $(this).val();
    var value = (v == 1) ? '0' : '1';
    $('#activo').val(value);
  });

  // Denfine las notificaciones
  if(typeof tieneAlertify !== "undefined"){
    defineAlertify();
  }

  //initialize all modals
  // $('.modal').modal({
  //   dismissible: false,
  // });

  // Para los listbox
  if($(".duallb").length){
    $(".duallb").bootstrapDualListbox({
        // nonSelectedListLabel: 'Non-selected',
        // selectedListLabel: 'Selected',
        nonSelectedListLabel: '',
        selectedListLabel: '',
        preserveSelectionOnMove: 'movido',
        moveOnSelect: false,
    });
  }

  // Fancy para las ayudas
  if($("#btnAyudaweb").length){
    $("#btnAyudaweb").fancybox({
       autoDimensions: false,
       padding : 30,
       width : 900,
       height : 900,
       autoScale : true,
       closeBtn : true,
       closeClick  : false,
       helpers : {
           overlay : {closeClick: true}
       },
       beforeLoad: function() {
       }
    });
  }

  // Inicializa fancybox
  if($(".btnFancy").length){
    $(".btnFancy").fancybox({
       autoDimensions: false,
       padding : 30,
       width : 900,
       height : 900,
       autoScale : true,
       closeBtn : true,
       closeClick  : false,
       helpers : {
           overlay : {closeClick: true}
       },
       beforeLoad: function() {
         console.log($(this.element));
        parentData.nameid       = $(this.element).data("nameid");
        parentData.originalname = $(this.element).data("originalname");
       },
       afterShow: function () {

      },
      afterClose: function () {
          // validate the eTarget variable
          // console.log(this.element.context.id);
          console.log(parentData);
      }
    });
  }
	
	/*
    //Ejemplo cargar datos con ajax 
    $("#btn_ajax_ejemplo").click(function(){    
	  $("#cont_div_ejemplo").hide();
	  loadingAjax("cont_div_ejemplo");
	  var params = {funct: 'obtDatosEjemplo'};
	  ajaxData(params, function(data){
		  // console.log(data);
		  if(data.success==true){			
		  }
	  });
    });
	*/

  // Inicializa selectores
  //$(".selector").formSelect();

  // ===================
  // ===================

  //Cambio de rol
  $('#idRol').change(function() {
    var idRol = accounting.unformat($(this).val());
    if(idRol==1 || idRol==6){
      $("#sucursalU").removeClass("required");
    }else{
      $("#sucursalU").addClass("required");
    }
  });
  if($("#idRol").length){
    $("#idRol").trigger("change");
  }


  //Calendarios de rango de fecha
  if($("#from").length){
    console.log("comunicados");
    var dateFormat = "dd/mm/yy",
        from = $( "#from" )
          .datepicker({
            // minDate: "+0d",
            defaultDate: "+0d",
            changeMonth: true,
            changeYear: true,
            numberOfMonths: 1,
            buttonImage: '../images/calendar.gif',
            changeYear: true,
          })
          .on( "change", function() {
            to.datepicker( "option", "minDate", getDate( this ) );
          }),
        to = $( "#to" ).datepicker({
          // minDate: "+0d",
          defaultDate: "+1w",
          changeMonth: true,
          changeYear: true,
          numberOfMonths: 1,
          buttonImage: '../images/calendar.gif',
          changeYear: true,
        })
        .on( "change", function() {
          from.datepicker( "option", "maxDate", getDate( this ) );
        });

      function getDate( element ) {
        var date;
        try {
          date = $.datepicker.parseDate( dateFormat, element.value );
        } catch( error ) {
          date = null;
        }

        return date;
      }
  }

  /*
  $('#grid_ejemplo tbody').on('click', 'tr', function() {
    var data = gridBT.row(this).data();
    console.log(data);
  });
  */

}); //Cierre de $(document).ready

//>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
//>>>METODOS ESPECIFICOS FUERA DEL $(document).ready<<<<<<
//>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>

function inicializaFancyGral(){
  if($(".btnFancyBox").length){
    $(".btnFancyBox").fancybox({
      autoDimensions: false,
      padding : 30,
      width : 900,
      height : 900,
      autoScale : true,
      closeBtn : true,
      closeClick  : false,
      helpers : {
       overlay : {closeClick: false}
     },
     beforeLoad: function() {
     }
   });
  }
}

//>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
//>>>>>>>>>>>>>>>>>>>>METODOS GENERALES>>>>>>>>>>>>>>>>>>>>
//>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>

//Opciones del editor tinymce
function opcionesTinymce(params){
  // console.log(params.btnImg);
  if(params.btnImg==true){
      tinymce.init({
      forced_root_block : '',
      selector: params.selector,
      height : params.height,
      // theme: "modern",
      menu: {
        // file: {title: 'File', items:'newdocument restoredraft | preview | print '},
        edit: {title: 'Edit', items: 'undo redo | cut copy paste pastetext | selectall'},
        insert: {title: 'Insert', items: 'link media | image '},
        view: {title: 'View', items: 'preview'},
        format: {title: 'Format', items: 'bold italic underline strikethrough superscript subscript | formats | removeformat'},
        table: {title: 'Table', items: 'inserttable tableprops deletetable | cell row column'},
        tools: {title: 'Tools', items: 'code'},
      },
      toolbar: 'undo redo |  formatselect | bold italic forecolor backcolor  | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | link image',
      plugins: [
        ["textcolor advlist autolink link image lists preview code save contextmenu directionality emoticons paste print "]
      ],
      file_picker_types: 'image',
      image_title: true,
      automatic_uploads: true,
      file_browser_callback_types: 'image',
      file_browser_callback: function(field_name, url, type, win) {
        win.document.getElementById(field_name).value = 'my browser value';
      },
      file_picker_callback: function(callback, value, meta) {
        var input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.onchange = function() {
          var file = this.files[0];
          var reader = new FileReader();
          reader.onload = function () {
            // console.log(file);
            var data = new FormData();
            data.append('file', file);
            $.ajax({
              type: "POST",
              url: '../uploadfiles.php?funct=uploadImagesTinymce',
              data: data,
              cache: false,
              contentType: false,
              processData: false,
              success: function (rponse) {
                // console.log(rponse);
                objJson = JSON.parse(rponse);
                if(objJson.resp==true){
                  // console.log(objJson);
                  callback(objJson.ruta, {alt: ""});
                }
              }
            });
          };
          reader.readAsDataURL(file);
        };
        input.click();
      },
    });
  }else{
    tinymce.init({
      forced_root_block : '',
      selector: params.selector,
      height : params.height,
      // theme: "modern",
      menu: {
        file: {title: 'File'},
        edit: {title: 'Edit', items: 'undo redo | cut copy paste pastetext | selectall'},
        insert: {title: 'Insert', items: 'link media '},
        view: {title: 'View', items: 'preview'},
        format: {title: 'Format', items: 'bold italic underline strikethrough superscript subscript | formats | removeformat'},
        table: {title: 'Table', items: 'inserttable tableprops deletetable | cell row column'},
        tools: {title: 'Tools', items: 'spellchecker code'}
      },
      plugins: [
        ["advlist autolink link lists preview"],
        ["code "],
        ["save contextmenu directionality emoticons paste"]
      ],
      onchange_callback: function(editor) {
      tinyMCE.triggerSave();
      $("#" + editor.id).valid();
    }
    });
  }
}
function cantidadMoneda(cantidad){
  let moneda = parseFloat(cantidad)
  let opciones = { style: 'currency', currency: 'USD' };
  let cantidadConComas = moneda.toLocaleString('en-US', opciones);
  console.log(cantidad);
  return cantidadConComas
}


//Esta funcion aun no la pruebo
function porcentaje(porcentaje) {
  let dato = parseFloat(porcentaje)
  let datoPorcentaje = "$" + dato
  console.log(datoPorcentaje);  
  return datoPorcentaje
}
//metodo para obtener datos por ajax


//metodo para subir imagenes y esperar el collback
function ajaxDataImg(url, data, response){
  $.ajax({
    type: "POST",
    url: url,
    data: data,
    cache: false,
    contentType: false,
    processData: false,
    success: function (rponse) {
      // console.log(rponse);
      response(JSON.parse(rponse));
    },
    error: function () {
      console.log("Error");
    }
  });
}

//metodo para agregar un post dinamico
function postDinamico(url, arrParams, target){
  var form = $('<form/></form>');
  form.attr("action", url);
  form.attr("method", "POST");
  form.attr("style", "display:none;");
  form.attr("enctype", "multipart/form-data");
  if(target!=""){
    form.attr("target", target);
  }

  if(arrParams.length>0){
    $.each(arrParams, function(i,v){
      // console.log(v);
      input = $("<input></input>").attr("type", "hidden").attr("name", v.name).val(v.val);
      form.append(input);
    });

    $("body").append(form);
    // submit form
    form.submit();
    form.remove();
  }
}

//Formatea el campo
function muestraValorMoneda(idInput, valor){
    $("#"+idInput).val(accounting.formatColumn([valor], "$"));
}

//Metodo para agregar campos hidden al post
function agregarInput(target, params){
    $.each(params, function(i,param){
      var input = $("<input>")
               .attr("type", "hidden")
               .attr("name", param.name).val(param.value);
      $(target).append($(input));
    });
}

//sirve para redirecionar y tomar el filtro correspondiente
function obtenervalorfiltro(control){
  var value = control.value;
  if(value!='')
     location.href="catalogos.php?catalog="+value+"";
}

//sirve para redirecionar y tomar el filtro correspondiente
function obtenervalorfiltroCal(control, opcPopup){
  var value = accounting.unformat(control.value);
  var idSuc = accounting.unformat($("#selectSuc").val());
  var opcPopup = accounting.unformat(opcPopup);
  // console.log(opcPopup);

  if(opcPopup>0){
    location.href="calendarioPopup.php?idSuc="+idSuc+"&idP="+value;
  }else{
    if(value!='')
      // location.href="calendario.php?idP="+value+"";
      location.href="calendario.php?idSuc="+idSuc+"&idP="+value;
  }
}

//sirve para redirecionar y tomar el filtro correspondiente
function obtenervalorfiltroSuc(control, opcPopup){
  var value = accounting.unformat(control.value);
  var idCliente = 0;//accounting.unformat($("#selectProsCliente").val());
  var opcPopup = accounting.unformat(opcPopup);
  // console.log(opcPopup);

  if(opcPopup>0){
    location.href="calendarioPopup.php?idSuc="+value+"&idP="+idCliente;
  }else{
    location.href="calendario.php?idSuc="+value+"&idP="+idCliente;
  }
}

//mostrar loading
function loadingAjax(target){
  html = '<div class="loadImg"><img src="../images/loading.gif" height="16" /></div>';
  $("#"+target).html(html);
}

//parar loading
function stopLoading(target){
  $("#"+target).html("");
}

//Metodo para poner loading cuando se presionan los botones que hacen accion sobre la DB
function showLoading(target){
  htmlOriginal = $("#"+target).parent().html();
  html = '<div class="loadImg"><img src="../images/loading.gif" height="16" /></div>';
  $("#"+target).hide();
  $("#"+target).parent().append(html);
    //Se retorna el html original para poder ocultar el loading mas tarde
    return htmlOriginal;
}

//Funcion para ocultar loading. Parametros target=id del elemento con loading, htmlOriginal=html obtenido de showLoading
function hideLoading(target, htmlOriginal){
  //Se agrega el html al padre del elemento target
  $("#"+target).parent().html(htmlOriginal);
}

//Funcion para ocultar loading. Parametros target=id del elemento con loading, htmlOriginal=html obtenido de showLoading
function hideLoading2(target){
  $("#"+target).show();
  $(".loadImg").remove();
}

function mostrarOjo(id){
  if($("#"+id).val())
    $("#eye-"+id).show();
  else
    $("#eye-"+id).hide();
}

function mostrarPassword(id){
  // console.log("pika");
  // $("#"+id).attr('type','text');
  $("#"+id).removeClass('password');
}

function ocultarPassword(id){
  // $("#"+id).attr('type','password');
  $("#"+id).removeClass('password');
  $("#"+id).addClass('password');
}

//Obtener extension de un archivo
function getFileExtension(filename) {
  return (/[.]/.exec(filename)) ? /[^.]+$/.exec(filename)[0] : undefined;
}

//Obtener parametro dada una url
function getParameterByName(name, url) {
  if (!url) url = window.location.href;
  name = name.replace(/[\[\]]/g, "\\$&");
  var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
  results = regex.exec(url);
  if (!results) return null;
  if (!results[2]) return '';
  return decodeURIComponent(results[2].replace(/\+/g, " "));
}

//Configuracion especial de alertify
function defineAlertify(){
    alertify.defaults = {
        // dialogs defaults
        autoReset:true,
        basic:false,
        closable:true,
        closableByDimmer:true,
        frameless:false,
        maintainFocus:true, // <== global default not per instance, applies to all dialogs
        maximizable:true,
        modal:true,
        movable:true,
        moveBounded:false,
        overflow:true,
        padding: true,
        pinnable:true,
        pinned:true,
        preventBodyShift:false, // <== global default not per instance, applies to all dialogs
        resizable:true,
        startMaximized:false,
        transition:'zoom',
        // notifier defaults
        notifier:{
            // auto-dismiss wait time (in seconds)
            delay:4,
            // default position
            position:'top-center',
            // adds a close button to notifier messages
            closeButton: false
          },
        // language resources
        glossary:{
            // dialogs default title
            title:'',
            // ok button text
            ok: 'OK',
            // cancel button text
            cancel: 'Cancelar'
          },
        // theme settings
        theme:{
            // class name attached to prompt dialog input textbox.
            input:'ajs-input',
            // class name attached to ok button
            ok:'ajs-ok',
            // class name attached to cancel button
            cancel:'ajs-cancel'
          }
        };
 }
  
//Mostrar alerta de mensajes personalizados
function msgAlertify(msj, msjPer, tipo){
  if(msj!=""){
    msj = msj;
  }else{
    msj = msjPer;
  }
  switch (tipo) {
      case 1: alertify.success(msj); break;
      case 2: alertify.error(msj); break;
      case 3: alertify.warning(msj);break;
  }
}

function reseteaFormulario(idForm){
  console.log(idForm);
    $("label.error").hide();
    $("label.valid").hide();

    $("input").removeClass("error");
    $("select").removeClass("error");
    $("textarea").removeClass("error");
    $('#'+idForm)[0].reset();
}

//obtener la fecha actual con formato (d/m/Y)
function getCurrentDate(ctr){
    var d = new Date();

    var month = d.getMonth()+1;
    var day = d.getDate();

    var horas= (d.getHours()>=10) ?d.getHours() :'0'+d.getHours();
    var minutos = (d.getMinutes()>=10) ?d.getMinutes() :'0'+d.getMinutes();
    var segundos = d.getSeconds()

    var dateCurrent = ((''+day).length<2 ? '0' : '') + day +'/'+ ((''+month).length<2 ? '0' : '') + month + '/' + d.getFullYear();
    var tiempo = horas + ":" + minutos;// + ":" + segundos;

    if(ctr==1){
      return dateCurrent;
    }
    if(ctr==2){
      return dateCurrent+" "+tiempo;
    }
}

//function para descargar el archivo
function descargarArchivo(rutaArchivo,nivel){
   if(nivel==1){
       filephp = "../download_file.php?pathfile="+rutaArchivo;
   }
   window.open(filephp, "_blank");
   // location.href=filephp;
}



function cerrarSesion(){
  localStorage.setItem("menu","");
  location.href = "../admin/logout.php";
}

//funcion para inicializar el grid bootstrap correctamente
function initGridBT(){
   $('#grid_bootstrap').DataTable({
        searching: false,
        dom: 'Bfrtip',
        bInfo : true,
        responsive: true,
        "language": {
            "url": "../js/Spanish.json"
        },
        aaSorting: []
    });
}

function limpiaUrl(url){
  var res = url.replace("https://", "");
  res = res.replace("http://", "");
  res = res.replace("'", "");
  res = res.replace("\"", "");

  return res;
}

function limpiaFieldUrl(input){
  var url = input.value;
  var res = url.replace("https://", "");
  res = res.replace("http://", "");
  $("#"+input.id).val(res);
}

//Recarga la misma pagina pero sin parametros
function limpiarBusqueda(){
  var link = location.protocol+'//'+location.host+location.pathname;
  location.href=link;
}

function limpiarBusquedaHist(){
  var link = location.protocol+'//'+location.host+location.pathname;
  var idRaiz=$("#idRaiz").val();
  link=link+"?idRaiz="+idRaiz;
  location.href=link;
}

var valorConfig = "";
function abrirEditarConfig(idConfig, nombre){
  $("#idConfiguracion").val(idConfig);
  valorConfig = nombre;

  tinymce.remove('#valorConfig');
  var params = {funct: 'obtDatosConfiguracion', idConfiguracion:idConfig};

  ajaxData(params, function(data){
    // console.log(data);
    if(data.success){
      $("#divTextAreaConfig").html('<textarea class="form-control required" id="valorConfig" name="valorConfig">'+data.datosConf.valor+'</textarea>');

      setTimeout(function(){
        var params = {selector:"#valorConfig", height:"230", btnImg:false};
        opcionesTinymce(params);
        // hideLoading('btnGuardarConfig', htmlOriginal);
      }, 1000);
    }
  });
}

function guardarConfiguracion(){
    tinyMCE.triggerSave();

    if(tinyMCE.get('valorConfig').getContent() != ""){
        var urlDel = '../ajaxcall/ajaxFunctions.php?funct=guardarConfiguracion';
        var data = new FormData();

        // console.log($("#idConfiguracion").val());
        // console.log(valorConfig);
        // console.log(tinyMCE.get('valorConfig').getContent());
        // return false;

        var contenido = tinyMCE.get('valorConfig').getContent();
        contenido = $.base64.encode(contenido);
        data.append('idConfiguracion', $("#idConfiguracion").val());
        data.append('nombreConf', valorConfig);
        data.append('valor',  contenido);
        ajaxDataPost(urlDel, data, function(data){
          parent.$.fancybox.close();
          // console.log(data);
             if(data.success){
                if(data.res > 0){
                  alertify.success("Se han guardado los cambios");
                  configsGrid.refresh();
                  configsGrid.commit();
              //inicializaFancyGral();
              location.reload();
                }
                else{
                  alertify.warning('No hay cambios que guardar');
                }
             }
        });
    }
    else{
      parent.$.fancybox.close();
      alertify.error('Debe escribir un valor para la configuracion');
    }
}

function editarAyuda(vista){
    if(vista != ""){
         var params = {
          funct: 'mostrarAyuda',
          alias:  vista,
        };

        var htmlOriginal = showLoading('btnGuardarAyuda');
         ajaxData(params, function(data){
          // console.log(data);
            if(data.success){
              var htmltextarea = '<textarea name="contenidoAyuda" id="contenidoAyuda" rows="6" class="form-control contenidoAyuda" required="">'+data.descripcion+'</textarea>';

              $("#divContenidoAyuda").html(htmltextarea);
              $("#contenidoAyuda").val(data.descripcion);
               console.log(data.descripcion);
                tinymce.init({
                      selector: ".contenidoAyuda",
                      theme: "modern",
                      plugins: [
                          ["advlist autolink link image lists preview hr pagebreak"],
                          ["searchreplace wordcount visualblocks visualchars code media"],
                          ["save contextmenu directionality emoticons paste"]
                      ],
                      setup: function (editor) {
                          editor.on('change', function () {
                              editor.save();
                          });
                      }
                   });
            }
            hideLoading('btnGuardarAyuda', htmlOriginal);
         });
    }
    else{
        // var htmltextarea = '<textarea class="form-control" id="contenidoAyuda"></textarea>';

        // $("#divContenidoAyuda").html(htmltextarea);
        alertify.error("Por favor seleccione una ayuda.");
    }
}

function guardarAyuda(){
    tinymce.triggerSave();
    $('#question_html').val(tinyMCE.get('contenidoAyuda').getContent());

    if( $("#ayudas").val() != "" &&  tinyMCE.get('contenidoAyuda').getContent() != ""){
        // var params = {
        //   funct: 'guardarAyuda',
        //   alias:  $("#ayudas").val(),
        //   contenido: tinyMCE.get('contenidoAyuda').getContent()
        // };
        var urlDel = '../ajaxcall/ajaxFunctions.php?funct=guardarAyuda';
        var formElement = document.getElementById("formPorCotizar");
        var data = new FormData();
        data.append('alias', $("#ayudas").val());
        data.append('contenido', tinyMCE.get('contenidoAyuda').getContent());
        var htmlOriginal = showLoading('btnGuardarAyuda');

        ajaxDataPost(urlDel, data, function(data){
          hideLoading('btnGuardarAyuda', htmlOriginal);
          if(data.success){
            alertify.success("Cambios guardados correctamente");
          }
          else{
            alertify.success("No hay cambios que guardar");
          }
        });
    }
    else{
      alertify.error("Por favor seleccione una ayuda y escriba su contenido.");
    }
}

function mostrarAyuda(vista){
    //Obtener ayuda
    //PENDIENTE

    var params = {
          funct: 'mostrarAyuda',
          alias:  vista,
        };

         ajaxData(params, function(data){
            console.log(data);
              if(data.success){
                  var tituloAyuda = data.titulo;
                  var contenidoAyuda = data.descripcion;
                  console.log(tituloAyuda);
                  console.log(contenidoAyuda);
                  //Mostrar ayuda
                  $("#tituloAyuda").html("<img src='../images/icon_ayuda.png' width='25px'>Ayuda "+tituloAyuda);
                  $("#contenidoAyudaM").html(data.descripcion);
              }
              else{
                $("#tituloAyuda").html("Error");
                $("#contenidoAyudaM").html("No es posible cargar la ayuda en este momento");
              }
        });
}




const validateForm = function(idForm, idTarget, response){
  // console.log(idForm, idTarget);
  $.validator.setDefaults({
    ignore: []
  });

  let validator = $("#"+idForm).validate({
    errorClass: "invalid form-error",
    errorElement: 'div',
    errorPlacement: function(error, element) {
      error.appendTo(element.parent());
    }
  });

  if($("#"+idForm).valid()){
    response(true);
  }else{
    response(false);
    hideLoading3(idTarget);
   
    validator.focusInvalid();
    return false;
  }
}

function hideLoading3(target){
  $("#"+target).show();
  $(".loadImg").remove();
}


// Función para formatear números con comas como separadores de miles
function formatNumberWithCommas(value) {
  return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Función para eliminar las comas antes de enviar el dato al backend
function removeCommas(value) {
  return value.replace(/,/g, "");
}