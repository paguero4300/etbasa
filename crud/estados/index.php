<?php
include_once '../header.php';
?>
    
            <div class="fitem" style="padding-top: 20px; padding-left: 20px">
                <a href="javascript:void(0)" class="easyui-linkbutton c5" onclick="getEstado()" style="width:90px">Obtener</a>
                <a href="javascript:;" class="easyui-linkbutton" data-options="iconCls:'icon-print'" onclick="$('#datagridkilometraje').datagrid('toExcel','estados.xls')">Exportar</a>
            </div>
            <table id="datagridkilometraje" rownumbers="true"  title="Estado GPS" class="easyui-datagrid" style="width:100%;height:100%" fitColumns="true" singleSelect="true" loadMsg="Cargando...">
                <thead>
                    <tr>
                        <!-- <th field="deviceID" width="100">deviceID</th> -->
                        <th field="placa" width="100">Placa</th>
                        <th field="padron" width="100" align="center">Padron</th>
                        <th field="chip" width="100"  align="center" >Chip</th>
                        <th field="fec_hora" width="100"  align="center" >FechHora</th>
                        <th field="estado" width="100"  align="center" >Estados</th>
                        <th field="time_min" width="100"  align="center" >Minutos</th>
                        <th field="velocidad" width="100"  align="center" >Velocidad</th>
                        <th field="fecha_trabajo" width="100"  align="center" >Fc.Despacho</th>
                    </tr>
                </thead>
            </table>
    

		<script>
	    function getEstado() {
                $("#datagridkilometraje").datagrid({url: "get_km.php"});
        }
		
	</script>