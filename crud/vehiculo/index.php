<?php
include_once '../header.php';
?>


		<table id="dg" class="easyui-datagrid" url="get_device.php" pagination="true"
			rownumbers="true" fitColumns="true" collapsible="true" singleSelect="true" toolbar="#toolbar" style="width:98%;height:98%"
			 multiSort="true" pageSize="50" pageList="[25,50,100,200,300,400,500]"  remoteSort="false">
		<thead>
			<tr>
				<th field="padron" width="80" sortable="true" >PADRON</th>
				<th field="placa" width="80" sortable="true">PLACA</th>
				<th field="idgps" width="100" sortable="true">ID GPS</th>
			</tr>
		</thead>
		</table>
	


	<div id="toolbar">
		<a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-edit" plain="true" onclick="editUser()">Editar Vehiculo</a>
		<a href="javascript:void(0)" class="easyui-linkbutton" data-options="iconCls:'icon-print'" plain="true" onclick="$('#dg').datagrid('toExcel','vehiculos.xls')">Exportar</a>		
	</div>


	<div id="dlg" class="easyui-dialog" style="width:400px" data-options="closed:true,modal:true,border:'thin',buttons:'#dlg-buttons'">
		<form id="fm" method="post" novalidate style="margin:0;padding:20px 50px">
			<h3>Informacion del Vehiculo</h3>
			<div style="margin-bottom:10px">
				<input name="idvehiculo" class="easyui-textbox" required="true" readonly="true"  label="ID:" style="width:100%">
			</div>
			<div style="margin-bottom:10px">
				<input name="padron" class="easyui-textbox" required="true" readonly="true"  label="PADRON:" style="width:100%">
			</div>
			<div style="margin-bottom:10px">
				<input name="placa" class="easyui-textbox" required="true"  readonly="true"  label="PLACA:" style="width:100%">
			</div>
			<div style="margin-bottom:10px">
				<input name="idgps" class="easyui-textbox"   required="true"  label="GPS:" style="width:100%">
			</div>
		</form>

	</div>
	<div id="dlg-buttons">
		<a href="javascript:void(0)" class="easyui-linkbutton c6" iconCls="icon-ok" onclick="saveUser()" style="width:90px">Guardar</a>
		<a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancelar</a>
	</div>
	
	<script type="text/javascript">
		var url;

		function saveUser(){
			$('#fm').form('submit',{
				url: url,
				onSubmit: function(){
					return $(this).form('validate');
				},
				success: function(result){
					var result = eval('('+result+')');
					if (result.errorMsg){
						$.messager.show({
							title: 'Error',
							msg: result.errorMsg
						});
					} else {
						$('#dlg').dialog('close');		// close the dialog
						$('#dg').datagrid('reload');	// reload the user data
					}
				}
			});
		}





		// $('#dg').datagrid({
    	// 	//pageList: '	[10,20,30,40,50,100]'
		// });
	
		function editUser(){
			var row = $('#dg').datagrid('getSelected');
			if (row){
				$('#dlg').dialog('open').dialog('center').dialog('setTitle','Editar Vehiculo');
				$('#fm').form('load',row);
				url = 'update_device.php?idvehiculo='+row.idvehiculo;
			}
		}
	
	</script>
