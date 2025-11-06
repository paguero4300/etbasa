<?php
 include_once '../php/dbconnect.php';
 $sql = "SELECT 
 v.placa,
 v.padron,
 CASE 
     WHEN v.idruta = '25' THEN '4210'
     WHEN v.idruta = '24' THEN 'IM-57'
     ELSE v.idruta 
 END as idruta,
 v.ac_sentido,
 v.ac_hora,
 v.ac_nvuelta,
 FROM_UNIXTIME(lp.timestamp) as fechahora_gps,
 d.simPhoneNumber as telefono_sim,
 CASE 
     WHEN (UNIX_TIMESTAMP() - lp.timestamp) <= 120 THEN 'CONECTADO'
     ELSE 'DESCONECTADO'
 END as estado_conexion,
 CONCAT(
     FLOOR((UNIX_TIMESTAMP() - lp.timestamp) / 3600), 'h ',
     FLOOR(((UNIX_TIMESTAMP() - lp.timestamp) % 3600) / 60), 'm ',
     ((UNIX_TIMESTAMP() - lp.timestamp) % 60), 's'
 ) as tiempo_desconectado
FROM tblvehiculo v
JOIN lastPosition lp ON v.idgps = lp.deviceID
JOIN Device d ON lp.deviceID = d.deviceID AND lp.accountID = d.accountID
WHERE v.t_servidor = 12 
 AND v.estado = 1 
 AND v.eliminado = 1 " .
 (isset($_GET['enRuta']) && $_GET['enRuta'] == 1 ? "AND v.ac_estado = 1" : "") . 
" ORDER BY 
 CASE WHEN (UNIX_TIMESTAMP() - lp.timestamp) <= 120 THEN 1 ELSE 0 END,
 v.padron";

$result = $con->query($sql);
$total = $result->num_rows;
$conectados = 0;
$desconectados = 0;

while($row = $result->fetch_assoc()) {
 if($row['estado_conexion'] == 'CONECTADO') $conectados++;
 else $desconectados++;
}
?>

<div class="container">
 <div class="row">
     <div class="col s12 m4">
         <div class="card blue white-text">
             <div class="card-content center-align">
                 <i class="material-icons large">directions_bus</i>
                 <span class="card-title"><?php echo $total; ?></span>
                 <p>Total Vehículos</p>
             </div>
         </div>
     </div>
     <div class="col s12 m4">
         <div class="card green white-text">
             <div class="card-content center-align">
                 <i class="material-icons large">wifi</i>
                 <span class="card-title"><?php echo $conectados; ?></span>
                 <p>Conectados</p>
             </div>
         </div>
     </div>
     <div class="col s12 m4">
         <div class="card red white-text">
             <div class="card-content center-align">
                 <i class="material-icons large">wifi_off</i>
                 <span class="card-title"><?php echo $desconectados; ?></span>
                 <p>Desconectados</p>
             </div>
         </div>
     </div>
 </div>

 <div class="row">
     <div class="col s12 m6">
         <div class="input-field">
             <i class="material-icons prefix">search</i>
             <input type="text" id="searchBox" onkeyup="filterTable()">
             <label for="searchBox">Buscar vehículo...</label>
         </div>
     </div>
     <div class="col s12 m3">
         <div class="switch" style="margin-top: 25px;">
             <label>
                 Todos
                 <input type="checkbox" id="filtroRuta" onchange="refreshTable()">
                 <span class="lever"></span>
                 En Ruta
             </label>
         </div>
     </div>
     <div class="col s12 m3">
         <button class="btn waves-effect waves-light blue right" style="margin-top: 20px;" onclick="refreshTable()">
             <i class="material-icons left">refresh</i>Actualizar
         </button>
     </div>
 </div>

 <div class="card">
     <div class="card-content">
         <span class="card-title">
             <i class="material-icons left">list</i>
             Estado de Conexión de Vehículos
             <?php if(isset($_GET['enRuta']) && $_GET['enRuta'] == 1) echo " en Ruta"; ?>
         </span>
         
         <div id="tableContent">
             <table class="striped highlight responsive-table">
                 <thead>
                     <tr>
                         <th><i class="material-icons tiny">label</i> Padrón</th>
                         <th><i class="material-icons tiny">directions_bus</i> Placa</th>
                         <?php if(isset($_GET['enRuta']) && $_GET['enRuta'] == 1): ?>
                         <th><i class="material-icons tiny">route</i> Ruta</th>
                         <th><i class="material-icons tiny">trending_up</i> Sentido</th>
                         <th><i class="material-icons tiny">schedule</i> Hora</th>
                         <th><i class="material-icons tiny">repeat</i> Vuelta</th>
                         <?php endif; ?>
                         <th><i class="material-icons tiny">access_time</i> Última Conexión</th>
                         <th><i class="material-icons tiny">phone</i> Teléfono SIM</th>
                         <th><i class="material-icons tiny">router</i> Estado</th>
                         <th><i class="material-icons tiny">timer</i> Tiempo Desconectado</th>
                     </tr>
                 </thead>
                 <tbody>
                     <?php 
                     $result->data_seek(0);
                     while($row = $result->fetch_assoc()): 
                     ?>
                     <tr>
                         <td><strong><?php echo $row['padron']; ?></strong></td>
                         <td><?php echo $row['placa']; ?></td>
                         <?php if(isset($_GET['enRuta']) && $_GET['enRuta'] == 1): ?>
                         <td><?php echo $row['idruta']; ?></td>
                         <td><?php echo $row['ac_sentido']; ?></td>
                         <td><?php echo date('Y-m-d H:i:s', strtotime($row['ac_hora'])); ?></td>
                         <td><?php echo $row['ac_nvuelta']; ?></td>
                         <?php endif; ?>
                         <td><?php echo $row['fechahora_gps']; ?></td>
                         <td>
                             <i class="material-icons tiny">phone</i>
                             <?php echo $row['telefono_sim']; ?>
                         </td>
                         <td>
                             <span class="badge <?php echo $row['estado_conexion'] == 'CONECTADO' ? 'green' : 'red'; ?> white-text">
                                 <i class="material-icons tiny"><?php echo $row['estado_conexion'] == 'CONECTADO' ? 'wifi' : 'wifi_off'; ?></i>
                                 <?php echo $row['estado_conexion']; ?>
                                 <?php 
                                 if($row['estado_conexion'] == 'DESCONECTADO' && 
                                    date('Y-m-d', strtotime($row['ac_hora'])) == date('Y-m-d') && 
                                    date('H', strtotime($row['ac_hora'])) == date('H')) {
                                     echo '<i class="material-icons tiny red-text" title="Desconectado en hora actual">warning</i>';
                                 }
                                 ?>
                             </span>
                         </td>
                         <td>
                             <i class="material-icons tiny">timer</i>
                             <?php echo $row['tiempo_desconectado']; ?>
                         </td>
                     </tr>
                     <?php endwhile; ?>
                 </tbody>
             </table>
         </div>
     </div>
 </div>
</div>

<style>
.card .card-content .card-title {
 font-size: 20px;
 font-weight: 500;
}

.table-container {
 margin-top: 20px;
 overflow-x: auto;
}

table {
 font-size: 14px;
}

table td, table th {
 padding: 15px 5px;
}

.badge {
 padding: 5px 12px;
 border-radius: 4px;
 font-weight: normal;
 display: inline-flex;
 align-items: center;
 gap: 5px;
}

.badge i {
 margin-right: 5px;
}

.badge i.red-text {
 color: #ffeb3b !important; 
 animation: blink 1s infinite;
}

@keyframes blink {
 0% { opacity: 1; }
 50% { opacity: 0; }
 100% { opacity: 1; }
}

.material-icons.tiny {
 font-size: 16px;
 vertical-align: middle;
 margin-right: 5px;
}

.card.blue, .card.green, .card.red {
 border-radius: 8px;
}

.card .material-icons.large {
 font-size: 48px;
 margin-bottom: 10px;
}

.card .card-title {
 margin-bottom: 5px;
 font-weight: bold;
}

#searchBox {
 padding-left: 4rem;
 width: calc(100% - 4rem);
 border-bottom: 1px solid #9e9e9e;
}

.switch label {
 font-size: 1rem;
 color: rgba(0,0,0,0.87);
}

.switch label .lever {
 margin: 0 8px;
}
</style>

<script>
function filterTable() {
 var input = document.getElementById("searchBox");
 var filter = input.value.toLowerCase();
 var table = document.querySelector("table");
 var tr = table.getElementsByTagName("tr");

 for (var i = 1; i < tr.length; i++) {
     var visible = false;
     var tds = tr[i].getElementsByTagName("td");
     
     for (var j = 0; j < tds.length; j++) {
         var td = tds[j];
         if (td) {
             var txtValue = td.textContent || td.innerText;
             if (txtValue.toLowerCase().indexOf(filter) > -1) {
                 visible = true;
                 break;
             }
         }
     }
     tr[i].style.display = visible ? "" : "none";
 }
}

function refreshTable() {
 let enRuta = document.getElementById('filtroRuta').checked;
 
 $.ajax({
     url: 'reportes/estado_conexion.php',
     method: 'GET',
     data: { enRuta: enRuta ? 1 : 0 },
     success: function(data) {
         $('#reportesModal .modal-content').html(data);
         M.toast({html: 'Datos actualizados', classes: 'green'});
     },
     error: function() {
         M.toast({html: 'Error al actualizar', classes: 'red'});
     }
 });
}
</script>
