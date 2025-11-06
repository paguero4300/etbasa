<?php
include_once '../header.php';
?>
            <div class="fitem" style="padding-top: 20px; padding-left: 20px"><label>Elegir Fecha</label> <input name="f1" style="width:150px;" class="easyui-datebox"     id="f1" required="true"> </div>
            <div class="fitem" style="padding-top: 20px; padding-left: 20px">
                <a href="javascript:void(0)" class="easyui-linkbutton c5" onclick="getkm()" style="width:90px">Obtener</a>
                <a href="javascript:;" class="easyui-linkbutton" data-options="iconCls:'icon-print'" onclick="$('#datagridkilometraje').datagrid('toExcel','kilometraje.xls')">Exportar</a>
            </div>
            <table id="datagridkilometraje" rownumbers="true" title="Kilometraje" class="easyui-datagrid" style="width:100%;height:100%" fitColumns="true" singleSelect="true" loadMsg="Cargando...">
                <thead>
                    <tr>
                        <!-- <th field="deviceID" width="100">deviceID</th> -->
                        <th field="placa" width="100">Placa</th>
                        <th field="padron" width="100" align="center">Padron</th>
                        <th field="recorrido" width="100"  align="center" >KM Recorrido</th>
                    </tr>
                </thead>
            </table>
    

		<script>
	    function getkm() {
            //var o = $("#padronkm").combobox("getValue"),
            f1 = $("#f1").combobox("getValue");
            if(f1!=="")
            { 
                $("#datagridkilometraje").datagrid({url: "get_km.php?" +"time=" + f1 + "&time2=" + f1})
            }
            else
            {
                $.messager.alert('Sistema','Elija una fecha','error');  
            }
        }
		
	</script>