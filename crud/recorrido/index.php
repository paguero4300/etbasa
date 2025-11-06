<?php
include_once '../header.php';
?>

    	<div class="fitem" style="padding-top: 20px; padding-left: 20px"> <label>Elegir Vehiculo:</label>
            <select name="gps" id="gps" style="width:100px;" class="easyui-combobox" >
            </select> 
		</div>
        <div class="fitem" style="padding-top: 20px; padding-left: 20px"> <label>Fecha Inicio:</label> <input name="fechaInicio" style="width:150px;" class="easyui-datetimebox" validType="" id="fechaInicio" required="true"> </div>
        <div class="fitem" style="padding-top: 20px; padding-left: 20px"> <label>Fecha Fin:</label> <input name="fechaFin" style="width:150px;" class="easyui-datetimebox" validType="" id="fechaFin" required="true"> </div>
        <div class="fitem" style="padding-top: 20px; padding-left: 20px">
            <a href="javascript:void(0)"   class="easyui-linkbutton" data-options="iconCls:'icon-more'"  onclick="getRecorrido()">Ver Recorrido</a>
            <a href="javascript:void(0)"  class="easyui-linkbutton"  data-options="iconCls:'icon-search'" onclick="getMapa()" >Ver en Mapa</a>
            <a href="javascript:;" class="easyui-linkbutton" data-options="iconCls:'icon-print'" onclick="$('#datagridReccorrido').datagrid('toExcel','recorrido.xls')">Exportar</a>


        </div>
        <table id="datagridReccorrido" title="Recorrido del Vehiculo" class="easyui-datagrid" style="width:100%;height:100%" fitColumns="true" singleSelect="true" loadMsg="Cargando...">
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

		<script>
		$('#gps').combobox({
            url:'gps.php',
            valueField:'idgps',
            textField:'padron'
		});
		
		function getRecorrido() {
            var o = $("#gps").combobox("getValue"),
                e = $("#fechaInicio").combobox("getValue"),
                c = $("#fechaFin").combobox("getValue");
            $("#datagridReccorrido").datagrid({
                url: "get_reccorido.php?unitID=" + o + "&time=" + e + "&time2=" + c
            })
		}
		
		
        function getMapa() {			
			var ruta = "recorrido.php?unitID=" + $("#gps").combobox("getValue") + "&time=" + $("#fechaInicio").combobox("getValue") + "&time2=" + $("#fechaFin").combobox("getValue");
            window.open(ruta, "_blank")
        }
		
	</script>