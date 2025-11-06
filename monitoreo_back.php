<?php
  session_start();
?>  
    <link rel="stylesheet" href="easyui/themes/metro/easyui.css" />
    <link rel="stylesheet" href="easyui/themes/icon.css">
    <link rel="stylesheet" href="easyui/style/metro-black/style.css" />
	<link rel="stylesheet" href="easyui/webfont/css/font-awesome.min.css" />
    <script type="text/javascript" 	src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDj5rCJabWTWyQ4x5pMdnDt0CrCictmRNo"></script>
	<script type="text/javascript"  src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script type="text/javascript" 	src="scripts/maps.js"></script>
    <script type="text/javascript" 	src="scripts/markerwithlabel.js"></script>
    <script type="text/javascript" 	src="easyui/jquery.easyui.min.js"></script>
	<script type="text/javascript"  src="easyui/datagrid-detailview.js"></script>
	<script type="text/javascript"  src="easyui/easyloader.js"></script>
	<script type="text/javascript" src="easyui/easyui-lang-es.js"></script>
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@900&display=swap" rel="stylesheet">

    
    <style type="text/css">
    *{
        margin: 0;
        padding: 0;
    }
    #map-canvas {
		height:100vh;
	}

    #over_map {
        position:absolute;
        background-color: transparent;
        top:60px;
        right:15px;
        z-index: 99;
    }

    .rectangle {
            width:250px;
            height:70%;
            position: fixed;
            top:200px;
            left:10px;
            background:white;
            border-radius:10px;
            border:1px solid #ddd;
            padding:4px 10px 0px 10px;
			box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.2);
			overflow:hidden;
        }


	.labels {
		color: black;
		background-color: white;
		font-family: 'Roboto', sans-serif;
		font-size: 12px;
		font-weight: bold;
		text-align: center;
		width: 35px;
		border: 2px solid black;
		white-space: nowrap;
	}

	.ida {
		color: white;
		background-color: blue;
		font-family: 'Roboto', sans-serif;
		font-size: 12px;
		font-weight: bold;
		text-align: center;
		width: 35px;
		border: 2px solid black;
		white-space: nowrap;
	}


	.vuelta {
		color: white;
		background-color: green;
		font-family: 'Roboto', sans-serif;
		font-size: 12px;
		font-weight: bold;
		text-align: center;
		width: 35px;
		border: 2px solid black;
		white-space: nowrap;
	}

	#overlay{	
		position: fixed;
		top: 0;
		z-index: 100;
		width: 100%;
		height:100%;
		display: none;
		/* background: rgba(0,0,0,0.6); */
	}
	.cv-spinner {
		height: 100%;
		display: flex;
		justify-content: center;
		align-items: center;  
	}
	.spinner {
		width: 40px;
		height: 40px;
		border: 4px #ddd solid;
		border-top: 4px #2e93e6 solid;
		border-radius: 50%;
		animation: sp-anime 0.8s infinite linear;
	}
	@keyframes sp-anime {
		100% { 
			transform: rotate(360deg); 
		}
	}
	.is-hide{
		display:none;
	}
</style>	

<body onload="iniciar();">
<div id="overlay">
	<div class="cv-spinner">
		<span class="spinner"></span>
	</div>
</div>
<div id="map-canvas"></div>

<div id="over_map"> 

<div style="" class="rectangle">
<button  class="trafico" id="trafficToggle">Activar Trafico</button>
 <table id="dg" class="easyui-datagrid" url="crud/vehiculo/get_list.php" pagination="false"
			 fitColumns="true" collapsible="false" singleSelect="true"  style="width:100%;height:100%"
			 multiSort="false"   remoteSort="false">
		<thead>
			<tr>
				<th field="estado" width="3" formatter="getIcono"></th>
				<th field="padron" width="8" sortable="false" ></th>
				<th field="placa" width="10" sortable="false"></th>
				<th field="velocidad" width="9" sortable="false" formatter="getVelocidad"></th>
				
			</tr>

</div>
</div>

<script type='text/javascript'>
function toggleTraffic(){
    if(trafficLayer.getMap() == null){
        trafficLayer.setMap(map);
    } else {
        trafficLayer.setMap(null);             
    }
}
</script>


<style type="text/css">
.datagrid-header,
.datagrid-toolbar,
.datagrid-pager,
.datagrid-footer-inner {
  border-color:white;
 
}


.trafico{
    text-decoration: none;
    padding:5px;
    font-weight:200;
    font-size: 10px;
    color: #ffffff;
    background-color: #2B3C4D;
    border-radius: 2px;
    border: 2px solid #2B3C4D;
}

.trafico:hover{
    color: #1883ba;
    background-color: #ffffff;
  }


.datagrid-header td {
    color:#1976D2;
	font-weight:bold;
}
.datagrid-header td,
.datagrid-body td,
.datagrid-footer td {
  border-color:white;
}


.datagrid-htable,
.datagrid-btable,
.datagrid-ftable {
  color:#212121;
}


.datagrid-row-selected {
  background:#1976D2;
  color:white;
  font-weight: bold;
}


.datagrid-btn-separator {
  float: left;
  height: 24px;
  border-left: 1px solid white;
  border-right: 1px solid white;
  margin: 2px 1px;
}

.datagrid-body {
    margin: 0;
    padding: 0;
    overflow: auto;
    zoom: 1;
}

.panel-header, .panel-body {
    border-color: white;
}


/* width */
::-webkit-scrollbar {
  width: 10px;
}

/* Track */
::-webkit-scrollbar-track {
  background: #f1f1f1;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: #888;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>

<script type="text/javascript">

	grid=setInterval("actualizaGrid();",10*1000);
	function actualizaGrid(){
		$('#dg').datagrid('reload');
		logg("function actualizaGrid()")
	}


	$('#dg').datagrid({
                onClickRow: function(index, row) {
					mapToDev(row.lat.toString(),row.lon.toString());
                }
     });
		 
	 

	 function mapToDev(lat,lon){
        var location = new google.maps.LatLng(lat,lon);
        map.panTo(location);
        map.setZoom(20);
    }
     
	
	getRoute(<?php echo $_SESSION['idruta'];?>);

	function getVelocidad(value, row) {

		if (value>=50){
                return '<span style="color:#512DA8;font-size:0.75em;font-weight:bold;margin-left:2px;text-align:justify">'+value+' km/h </span>';
			} 

		else if (value>=20){
                return '<span style="color:#689F38;font-size:0.75em;font-weight:bold;margin-left:2px;text-align:justify">'+value+' km/h </span>';
			} 
		else if(value>=5){
                return '<span style="color:#FF5722;font-size:0.75em;font-weight:bold;margin-left:2px;text-align:justify">'+value+' km/h </span>';
			}
		else{
			return '<span style="color:#D32F2F;font-size:0.75em;font-weight:bold;margin-left:2px;text-align:justify">'+value+' km/h </span>';
		}
			
		
	}
		
	function getIcono(value, row) {
		row.estado=="c" ? icono="c.png"  : icono="d.png"  ;
		return  '<img src="'+icono+'">';
    }
</script>
</body>
