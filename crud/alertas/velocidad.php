<?php
include_once '../header.php';
?>
<link rel="stylesheet" href="jquery.modalLink.css">
<script src="//code.jquery.com/jquery.min.js"></script>
<script src="jquery.modallink.js"></script>

     <table id="tblAlertas" title="" class="easyui-datagrid" style="width:100%;height:100%" url="get_velocidad.php" rownumbers="true"fitColumns="true" singleSelect="true" loadMsg="Nuevas Alertas..." 
     data-options="collapsible:true, remoteSort:false, multiSort:true,autoRowHeight:false,pageSize:50">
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
    </table>


	<script type="text/javascript">
    function formatDetail(value,row){
        var href='mapa.php?latitud='+row.latitud+'&longitud='+row.longitud;return'<a target="_blank" href="'+href+'">Link</a>';
     }
    </script>
