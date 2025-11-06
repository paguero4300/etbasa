<?php
    session_start();
  if(!isset($_SESSION['usr_id'])){
    header("location:login.php");
  }

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Plataforma de Rastreo</title>
    <link rel="stylesheet" type="text/css" href="css/icons.css" />
	<link rel="stylesheet" 				type="text/css" 				href="http://www.jeasyui.com/easyui/themes/material/easyui.css">
	<link rel="stylesheet" 				type="text/css"				href="http://www.jeasyui.com/easyui/themes/icon.css">
	<script type="text/javascript" 									src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCxN6uKquKaqrpmrB0TsIvDn4eIzVvEJWI"></script>
	<script type="text/javascript"  								src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
	<script type="text/javascript" 		defer="defer" 					src="js/markerwithlabel.js"></script>
	<script type="text/javascript" 		defer="defer"					src="js/maps.js"></script>
	<script type="text/javascript" 		src="js/bootstrap.min.js"></script>
	<script type="text/javascript" 	    src="js/jquery.easyui.min.js"></script>
    	<script type="text/javascript" 	    src="js/datagrid-detailview.js"></script>



	<script type="text/javascript">

	var alertas_gps=[{text:'ACTUALIZAR',iconCls:'icon-reload',handler:function(){$('#datagrid_alertas').datagrid('reload');}},{text:'Auto',iconCls:'icon-lock',handler:function(){actualizar2();}}];function actualizar_alerta()
	{$.messager.confirm('Actualizar informacion?','Desea activar esta opcion?',function(r){if(r){auto_moni=setInterval(function(){$('#datagrid_alertas').datagrid('reload');},1*10000);}
	else
	{clearInterval(auto_moni);}});}

	function formatDetail(value,row){var href='mapa.php?unitID='+row.gps+'&time='+row.fecha_inicio+'&time2='+row.fecha_fin+'&padron='+row.padron+'&fec='+row.fecha_alerta;return'<a target="_blank" href="'+href+'">Link</a>';}

    function open_recorrido(){$('#recorrido').window('open');$('#datagridReccorrido').datagrid('reload');}

   function getRecorrido(){var o=$("#padronGps").combobox("getValue"),e=$("#fechaInicio").combobox("getValue"),c=$("#fechaFin").combobox("getValue");$("#datagridReccorrido").datagrid({url:"procesos/get_reccorido.php?unitID="+o+"&time="+e+"&time2="+c})}

   function getMapa(){var o="mapa.php?unitID="+$("#padronGps").combobox("getValue")+"&time="+$("#fechaInicio").combobox("getValue")+"&time2="+$("#fechaFin").combobox("getValue");window.open(o,"_blank")}

   function open_alertas(){$('#alertas').window('open');$('#datagrid_alertas').datagrid('reload');}
   function open_relojes(){$('#viajes').window('open');$('#datagrid_viajes').datagrid('reload');}

   function open_despacho()
   {

      $('#w').window('open');
        $('#dg_des').datagrid('reload');
      $('#dg_notdes').datagrid('reload');


   }

	function open_monitoreo(){$("#monitoreo").window("open");$("#datagrid_monitoreo").datagrid("reload");}


    var toolbar=[{text:"ACTUALIZAR",iconCls:"icon-reload",handler:function(){$("#datagrid_monitoreo").datagrid("reload")}},{text:"Auto",iconCls:"icon-lock",handler:function(){actualizar()}}];function actualizar(){$.messager.confirm("Actualizar informacion?","Desea activar esta opcion?",function(a){a?auto_moni=setInterval(function(){$("#datagrid_monitoreo").datagrid("reload")},1e4):clearInterval(auto_moni)})}

    function actgrupo(){
                setInterval(function(){ cargarInfo(); },1*10000);
    }



   function sentido_ida(){
             window.open('http://149.56.109.224/pesquero/ida.php','_blank');
    }

    function sentido_vuelta(){
 		window.open('http://149.56.109.224/pesquero/vuelta.php','_blank');

      }




    function obtener(){var a=$("#padron_gps").combobox("getValue"),e=$("#fecha").combobox("getValue");$("#datagrid_viajes").datagrid({url:"procesos/get_viajes.php?padron="+a+"&fecha="+e,view:detailview,detailFormatter:function(a,e){return'<div style="padding:2px"><table id="ddv-'+a+'"></table></div>'},onExpandRow:function(a,e){$("#ddv-"+a).datagrid({url:"procesos/detalle_viaje.php?idviaje="+e.idviaje,fitColumns:!0,singleSelect:!0,rownumbers:!0,loadMsg:"Cargando",height:"auto",columns:[[{field:"nombre_reloj",title:"Reloj",width:200},{field:"h_programada",title:"Hora Programada",width:100,align:"center"},{field:"h_marcada",title:"Hora Marcada",width:100,align:"center"},{field:"minutos",title:"Diferencia",width:100,align:"center"}]],onResize:function(){$("#datagrid_viajes").datagrid("fixDetailRowHeight",a)},onLoadSuccess:function(){setTimeout(function(){$("#datagrid_viajes").datagrid("fixDetailRowHeight",a)},0)}}),$("#datagrid_viajes").datagrid("fixDetailRowHeight",a)}})}


    function verificar(){
                setInterval(function(){ verificar_alertas(); },1*10000);
    }

   function verificar_alertas()
    {

         document.getElementById("alerta").onclick = alerta;
         var alerta = document.getElementById("alerta");

        $.ajax({
        type: "GET",
        url: "procesos/getAlertas.php",
        async: !0,
        success: function(datos) {
            var dataJson = eval(datos);

            for (var i in dataJson) {
                 //alert(dataJson[i].total);
                 if(dataJson[i].total>0)
                 {
                    alerta.play();
                    $.messager.show({
                     title:'Alertas',
                     msg:'Hay alertas por revisar..',
                    showType:'slide',
                    style:{
                    right:'',
                    top:document.body.scrollTop+document.documentElement.scrollTop,
                    bottom:''
                     }
            });
                 }
            }

        }
        });
    }






   </script>


<script type='text/javascript'>
    $(function(){







    $('#dgVehiculo').datagrid({
			    onClickRow: function(index,row){
                    cargarVehiculo(row.f_padron.toString());
			      }
		      });

    $('#padron_gps').combobox({url: 'procesos/get_padron_gps.php',valueField: 'padron',textField: 'padron'
    });
    $('#datagrid_alertas').datagrid({onClickRow: function(index,row){$.get("procesos/actualiza_alerta.php?alerta="+row.codalerta);$('#datagrid_alertas').datagrid('reload');}});
    $('#datagrid_alertas').datagrid({rowStyler:function(index,row){
	if (row.estado_alerta=='Revisado'){
                  return 'color:red;';
              }
              else if (row.estado_alerta=='No Revisado'){
		return 'color:green';
               }
              else
              {
                  return 'color:black;';
               }

              }

          });


});

</script>







<style type="text/css">

#fm{margin:0;padding:10px 30px}.ftitle{font-size:14px;font-weight:700;padding:5px 0;margin-bottom:10px;border-bottom:1px solid #ccc}.fitem{margin-bottom:5px}.fitem label{display:inline-block;width:180px}.fitem input{width:160px}form{margin:0;padding:0}.dv-table td{border:0}.dv-table input{border:1px solid #ccc}.icon-filter{background:url(filter.png) center center no-repeat}.wrapper-dropdown{position:relative;width:100px;padding:10px;margin:0 auto;background:#000;color:#fff;outline:0;cursor:pointer;font-weight:700;font-size:10px}

 #map-canvas, #map_canvas {height: 100%;}
#over_map {position:absolute;background-color:transparent;}
</style>



</head>
<body class="easyui-layout" onload="cargarMapa();verificar();" >
	<div data-options="region:'north',split:true" style="height:50px;background:#F8F8F8;padding:2px">

		<div class="easyui-panel" style="padding:1px;">
			<a id="btn-home" href="index.php" class="easyui-linkbutton" data-options="plain:true">Principal</a>
			<a href="#" class="easyui-menubutton" data-options="menu:'#mm1',iconCls:'icon-edit'">Informacion</a>
			<a href="#" class="easyui-menubutton" data-options="menu:'#mm2',iconCls:'icon-help'">Opciones</a>
			<a href="#" class="easyui-menubutton" data-options="menu:'#mm3',iconCls:'icon-help'">Sentidos</a>
			 <a id="btn-home" href="logout.php" class="easyui-linkbutton" data-options="plain:true" tyle="left:120px;" >Salir</a>
		</div>
		<div id="mm1" style="width:150px;">
            <div onClick="open_despacho()">Despacho</div>
			<div onClick="open_alertas()">Alertas</div>
			<div onClick="open_relojes()">Relojes</div>
			<div class="menu-sep"></div>
			<div onClick="open_monitoreo()">Estado GPS</div>
			<div onClick="open_recorrido()">Recorrido</div>
		</div>
		<div id="mm2" style="width:100px;">
			<div onClick="actgrupo()" >Update(10sgds)</div>
			<div id="trafficToggle">Trafico</div>

		</div>

		<div id="mm3" style="width:100px;">
			<div onClick="sentido_ida()" >IDA</div>
			<div onClick="sentido_vuelta()">VUELTA</div>

		</div>



	</div>

    <audio id="alerta" src="alerta.mp3"></audio>

	<div data-options="region:'west',split:true,title:'VEHICULOS'" style="width:101px">

	 <table class="easyui-datagrid"  id="dgVehiculo" style="width:700px;height:100px;"
            data-options="singleSelect:true,collapsible:true,fitColumns:true,url:'procesos/loadDevice.php',method:'get'">
        <thead>
            <tr>
                <th data-options="field:'f_padron',width:100">Placa</th>
                <th data-options="field:'f_placa',width:100">Padron</th>

        </thead>
    </table>

	</div>


<div id="alertas" class="easyui-window" title="Alertas GPS" data-options="modal:true,closed:true" style="width:100%;height:100%;padding:10px;">
   <table id="datagrid_alertas" title="" class="easyui-datagrid" style="width:100%;height:100%" url="procesos/get_alertas.php" rownumbers="true"fitColumns="true" singleSelect="true" loadMsg="Nuevas Alertas..." data-options="collapsible:true, remoteSort:false, multiSort:true, autoRowHeight:false,pageSize:50, toolbar:alertas_gps ">
      <thead >
         <tr>
            <th field="padron" width="50" data-options="sortable:true" align="center" >Padron</th>
            <th field="descripcion_alerta" width="50" data-options="sortable:true" align="center" >Tipo</th>
	    <th field="velocidad" width="50" data-options="sortable:true" align="center" >Velocidad.</th>
            <th field="fecha_alerta" width="40" data-options="sortable:true" align="center" >Fecha Y Hora</th>
            <th field="estado_alerta" width="50" data-options="sortable:true" align="center">Estado</th>
            <th field="detail" width="50" formatter="formatDetail">Ver Enlace</th>
         </tr>
      </thead>
   </table>
</div




<div id="viajes" class="easyui-window" title="Relojes" data-options="modal:true,closed:true" style="width:100%;height:100%;padding:10px;">

</div>


                 <div id="monitoreo" class="easyui-window" title="Estado GPS" data-options="modal:true,closed:true" style="width:100%;height:100%;padding:10px;"> <table id="datagrid_monitoreo" title="" class="easyui-datagrid" style="width:100%;height:100%" url="procesos/get_monitoreo.php" rownumbers="true" fitColumns="true" singleSelect="true" loadMsg="Actualizando Monitoreo..." data-options="collapsible:true, remoteSort:false, multiSort:true, toolbar:toolbar " > <thead > <tr> <th field="placa" width="100" data-options="sortable:true" >Placa</th> <th field="padron" width="100" data-options="sortable:true" >Padron</th> <th field="chip" width="100" data-options="sortable:true" >Chip</th> <th field="fec_hora" width="100" data-options="sortable:true">Fecha Hora</th> <th field="estado" width="100" data-options="sortable:true">Estado</th> <th field="time_min" width="100" data-options="sortable:true">Minutos</th> <th field="velocidad" width="100" data-options="sortable:true">Velocidad</th> </tr></thead> </table> </div>

               <div id="recorrido" class="easyui-window" title="RECORRIDO DEL VEHICULO" data-options="modal:true,closed:true" style="width:100%;height:100%;padding:10px;">
                    <div class="fitem"> <label>Elegir Vehiculo:</label>
                                    <select name="padronGps"  id="padronGps" style="width:100px;" class="easyui-combobox"
                                        data-options="valueField: 'idgps',
                                                    textField: 'padron',
                                                    url: 'procesos/get_padron_rec.php'" >
                    </select> </div>
                    <div class="fitem"> <label>Fecha Inicio:</label> <input name="fechaInicio" style="width:150px;" class="easyui-datetimebox" validType="" id="fechaInicio" required="true"> </div>
                    <div class="fitem"> <label>Fecha Fin:</label> <input name="fechaFin" style="width:150px;" class="easyui-datetimebox" validType="" id="fechaFin" required="true"> </div>
                    <div class="fitem"> <a href="javascript:void(0)" class="easyui-linkbutton" onclick="getRecorrido()" style="width:90px">Buscar</a> </div>
                    <div class="fitem"> <a href="javascript:void(0)" class="easyui-linkbutton" onclick="getMapa()" style="width:90px">Ver en Mapa</a> </div>
                    <table id="datagridReccorrido" title="Tracking de Unidades" class="easyui-datagrid" style="width:100%;height:100%" fitColumns="true" singleSelect="true" loadMsg="Cargando...">
                        <thead>
                            <tr>
                                <th field="Timestamp_date" width="100">Fecha</th>
                                <th field="Timestamp_time" width="100">Hora</th>
                                <th field="StatusCode_desc" width="100">Estado</th>
                                <th field="GPSPoint" width="100">Ubicacion</th>
                                <th field="Speed" width="100">Velocidad</th>
                                <th field="Altitude" width="100">Altitud</th>
                                <th field="Odometer" width="100">Odometro</th>
                                <th field="Address" width="500">Direccion</th>
                            </tr>
                        </thead>
                    </table>
                </div>



 <div id="w" class="easyui-window" title="DESPACHO DEL DIA"
                         data-options="modal:true,closed:true,iconCls:'icon-man'" style="width:100%;height:100%;padding:10px;">

      <div style="padding:5px 0;">

      <a href="#" class="easyui-linkbutton" id="act" data-options="iconCls:'icon-reload'" style="width:250px">Refrescar</a>


      <select id="cbobase" class="easyui-combobox" name="state" style="width:200px;">
      	<option value="A">A</option>
      	<option value="B">B</option>
      </select>

       <a href="#" class="easyui-linkbutton" id="filtrar" data-options="iconCls:'icon-filter'" style="width:100px">Filtrar</a>
      </div>



      <table id="dg_des" title="UNIDADES DESPACHADAS" class="easyui-datagrid" style="width:100%;height:100%;padding:10px;"
            data-options="url: 'procesos/get_des2.php',method: 'get',fitColumns: true,singleSelect: true,rownumbers: true,
                               showFooter: 'false'
                               "
                               autoRowHeight="false"
                               >
                            <thead>
                                <tr>
                                    <th field="padron" width="20">PAD</th>
                                    <th field="placa" width="40">PLACA</th>
                                    <th field="nvuelta" width="20">VUELTA</th>
                                    <th field="nterminal" width="20">DESDE</th>
                                    <th field="hora" width="30">HORA</th>
                                    <th field="conductor" width="100">CONDUCTOR</th>
                                    <th field="cobrador" width="100">COBRADOR</th>

                                </tr>
                            </thead>
                        </table>

                        <table id="dg_notdes" title="UNIDADES NO DESPACHADAS" class="easyui-datagrid" style="width:100%;height:100%;padding:10px;"
                               url="procesos/get_notdes.php"
                               toolbar="#toolbar"
                               rownumbers="true" fitColumns="true" singleSelect="true">
                            <thead>
                                <tr>
                                    <th field="padron" width="20">PAD</th>
                                    <th field="placa" width="20">PLACA</th>
                                    <th field="nterminal" width="20"></th>
                                    <th field="hora" width="30"></th>
                                    <th field="conductor" width="100"></th>
                                    <th field="cobrador" width="100"></th>
                                </tr>
                            </thead>
                        </table>
        </div>



    </div>
	   <div data-options="region:'center',border:false", style="height:50px;background:#FFFFFF;padding:2px;">

       <div id="map-canvas"></div>


    </div>




</body>
</html>
