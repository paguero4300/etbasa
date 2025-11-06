
<?php
session_start();
$idruta=$_SESSION['idruta'];
?>
<style>
     #map {height: 100%;}
     #route { position: absolute;top:0;left: 0;width: 300px;height: 100vh;background-color: #ffffff;z-index: 22;overflow: scroll;padding:10 10 10 10;}
    textarea {height: 45vh;width: 90%;}
</style>
</head>

<body>
<div id="route">
        <!-- <button id="btn">Clear</button>
        <input type="text" id="input">
        <button id="parse">Ingresar Ubicacion</button> -->

        <div class="easyui-panel" title="Opciones" style="width:100%;max-width:400px;padding:30px 60px;">
        <form id="ff" method="post" action=""  enctype="multipart/form-data" >
            <!-- <div style="margin-bottom:20px">
                <input class="easyui-textbox" id="latitud" name="latitud" style="width:100%" data-options="label:'Latitud:'">
            </div>
            <div style="margin-bottom:20px">
                <input class="easyui-textbox" id="longitud" name="longitud" style="width:100%" data-options="label:'Longitud:'">
            </div> -->
         
        <div style="margin-bottom:20px">
            <input class="easyui-filebox"  label="Archivo:" name="file" id="file" labelPosition="top" data-options="prompt:'Elegir archivo...'" style="width:100%">
        </div>
          
        </form>
        <div style="text-align:center;padding:5px 0">
            <!-- <a href="javascript:void(0)" class="easyui-linkbutton" onclick="parse();" style="width:180px">Ingresar Ubicacion</a> -->
            <a href="javascript:void(0)" class="easyui-linkbutton" onclick="subir();" style="width:180px">Subir Ruta</a>
        </div>

        <div style="text-align:center;padding:5px 0">
            <!-- <a href="javascript:void(0)" class="easyui-linkbutton" onclick="parse();" style="width:180px">Ingresar Ubicacion</a> -->
            <a href="javascript:void(0)" class="easyui-linkbutton" onclick="borrar();" style="width:180px">Borrar Ruta</a>
        </div>
        <br/>
        <a href ="formato.csv"> Formato archivo </a>
    </div>
</div>
        

    <div id="map"></div>
    <script type="text/javascript">
    var poly;
    var map;
    var markers = [];
    var markers2 = [];
    var poly2;


    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            zoom:11,center:{lat: -12.0662,lng: -76.9908}
        });

        var sentido=$('#sentido').val();
        $('#sentido').combobox({onChange:function(valor){
            crearPoly(valor);
        }});
        crearPoly(sentido);
        getRoute(<?php echo $idruta?>);
      
    }


    function getRoute(idruta){
        console.log("function-> getRoute("+idruta+")");
        //var counter		= 0;
        $.ajax({
                type: "POST",
                url: "getroute.php",
                data :{
                    idruta:idruta
                },
            beforeSend: function(xhr){
			    console.log("true");
            },
            success: function(datos){
			console.log("Se Obtuvo Informacion");
            var ajaxData 	= $.parseJSON(datos);
            
            var coordenadas   		= new Array;
            var coordenadas2   		= new Array;
            $.each(ajaxData,function(index,value){
				//counter++;
         
                if (ajaxData[index].sentido==="1")
                {   
                    coordenadas.push(new google.maps.LatLng(ajaxData[index].latitud,ajaxData[index].longitud));
                    var ida = new google.maps.Polyline({
					geodesic: true,
                    path: coordenadas,
                    strokeColor: "blue",
					fillColor: 'blue',
                    strokeOpacity: 1,
					strokeWeight: 2,
					fillOpacity: 1,
                    scale: 1
                    });
                    ida.setMap(map);
                } 
                
                if (ajaxData[index].sentido==="2")
                {
                    coordenadas2.push(new google.maps.LatLng(ajaxData[index].latitud,ajaxData[index].longitud));
                    var vuelta= new google.maps.Polyline({
					geodesic: true,
                    path: coordenadas2,
                    strokeColor: "green",
					fillColor: 'green',
                    strokeOpacity: 1,
					strokeWeight: 2,
					fillOpacity: 1,
                    scale: 1
                    });
                    vuelta.setMap(map);
                }
            
               
                     
			});

		    }   
        });
    }

    
    function crearPoly(sentido)
    {
        switch(sentido)
            {
            case '1': //sentido de ida
                    console.log("Se eligio sentido=>ida");
                    ida = new google.maps.Polyline({strokeColor:"blue",strokeOpacity: 1.0,strokeWeight:3});
                    vuelta=ida;
                    ida.setMap(map);
                    eventoIda=map.addListener('click', addLatLng);
                    break;
            case '2': //sentido de vuelta
                    console.log("Se eligio sentido=>vuelta");
                    vuelta = new google.maps.Polyline({strokeColor:"green",strokeOpacity: 1.0,strokeWeight:3});
                    vuelta.setMap(map);
                    eventoVuelta=map.addListener('click', addLatLng2);
                    google.maps.event.removeListener(eventoIda);
                    break;
              }
    }

    function updatePathUi() {
        var path = ida.getPath();
        var latitud='';
        var longitud='';
        var html = '';
        var sentido=$('#sentido').val();
        path.forEach(function (p) {
            html += p.lat() + ',' + p.lng() + ' ';
            latitud=p.lat();
            longitud=p.lng();
        });
        $.ajax({type:"POST",url: "saveroute.php",data :{latitud:latitud,longitud:longitud,sentido:sentido}}); 
              
    }


    function updatePathUi2() {
        var path2 = vuelta.getPath();
        var latitud='';
        var longitud='';
        var html = '';
        var sentido=$('#sentido').val();
        path2.forEach(function (p2) {
            html += p2.lat() + ',' + p2.lng() + ' ';
            latitud=p2.lat();
            longitud=p2.lng();
        });
        $.ajax({type:"POST",url: "saveroute.php",data :{latitud:latitud,longitud:longitud,sentido:sentido}}); 
              
    }

    function addLatLng(event) {
        console.log("Ingresa envento de ida");
        var path = ida.getPath();
        var pos = event.latLng;
        path.push(pos);

        var marker = new google.maps.Marker({
            position: event.latLng,
            title: '#' + path.getLength(),
            map: map
        });
    
        markers.push(marker);
        
        marker.addListener('click', function () {
            var index = path.indexOf(pos);
            path.removeAt(index);
            marker.setMap(undefined);
            var accion="";
            var sentido=$('#sentido').val();
            path.forEach(function (p) {
                latitud=p.lat();
                longitud=p.lng();
            });
            //eliminamos los puntos actualizados
            $.ajax({
                type: "POST",
                url: "deleroute.php",
                data :{latitud:latitud,longitud:longitud,accion:'2',sentido:sentido}
            });

        });
        updatePathUi();
    }


    function addLatLng2(event2) {
        console.log("Ingresa envento de vuelta");
        var path2 = vuelta.getPath();
        var pos2 = event2.latLng;
        path2.push(pos2);

        var marker2 = new google.maps.Marker({
            position: event2.latLng,
            title: '#' + path2.getLength(),
            map: map
        });
        
        markers2.push(marker2);
        
        marker2.addListener('click', function () {
            var index = path2.indexOf(pos2);
            path2.removeAt(index);
            marker2.setMap(undefined);
            //updatePathUi();
            var latitud="";
            var longitud="";
            var accion="";
            var sentido=$('#sentido').val();
            path2.forEach(function (p) {
                latitud=p.lat();
                longitud=p.lng();
            });
            //eliminamos los puntos actualizados
            $.ajax({
                type: "POST",
                url: "deleroute.php",
                data :{latitud:latitud,longitud:longitud,accion:'2',sentido:sentido}
            });

        });
        updatePathUi2();
    }




    function subir()
    {
      
            var file = $('#file').next().find('.textbox-value')[0].files[0];
            /*
                var file= $('#file').filebox('getValue');
                var ss = name.split('.');
                var ext = ss.pop();
            */
            var formData = new FormData();
            formData.append('file', file);
            $.ajax({
            url : 'import.php',
            type : 'POST',
            data : formData,
            processData: false, 
            contentType: false, 
             success : function(data) {
                var dat=eval(data)
                if(dat=="1")    
                {
                    $.messager.alert('Rutas','Hubo un error al procesar el archivo!','info');
                    $('#file').filebox('clear');   
                }
                else if(dat=="2")
                {
                    $.messager.alert('Rutas','Archivo subido con exito','info');
                    $('#file').filebox('clear');
                }
                else if(dat=="3")
                {
                    $.messager.alert('Rutas','No existe algun archivo!','error');
                    $('#file').filebox('clear');
                }
                else if(dat=="4")
                {
                    $.messager.alert('Rutas','Subir solo archivos CSV!!','error');
                    $('#file').filebox('clear');
                }

            }
        });

    }
    
   


    function borrar(){
            $.messager.confirm('Rutas', 'Seguro de realizar esta accion?', function(r){
                if (r){

                    markers = [];
                    markers2 = [];
                    var accion="";
                    $.ajax({
                            url: "deleroute.php",
                            type: "POST",
                            data :{accion:'1'}
                    });

                    initMap();

                    $.messager.alert('Rutas','Proceso realizado con exito','info');
                   

                }
            });
        }





</script>
<link rel="stylesheet" href="../../easyui/themes/metro/easyui.css" />
<link rel="stylesheet" href="../../easyui/themes/icon.css">
<link rel="stylesheet" href="../../easyui/style/metro-black/style.css" />
<link rel="stylesheet" href="../../easyui/webfont/css/font-awesome.min.css" />
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script type="text/javascript" 	src="../../easyui/jquery.easyui.min.js"></script>
<script type="text/javascript"  src="../../easyui/datagrid-detailview.js"></script>
<script type="text/javascript" src="../../easyui/easyui-lang-es.js"></script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDj5rCJabWTWyQ4x5pMdnDt0CrCictmRNo&callback=initMap">
    </script>

</body>

</html>