<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">

<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />

	<!-- ... tus otros enlaces y scripts ... -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAK9rvhahXGmNQs9KQs-gbx4etmqSiAewo"></script>
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
	<script type="text/javascript" src="scripts/maps.js"></script>
	<script type="text/javascript" src="scripts/markerwithlabel.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@900&display=swap" rel="stylesheet">
	<style type="text/css">
		#map-canvas {
			height: 100vh
		}

		#over_map {
			position: absolute;
			top: 60px;
			right: 15px;
			z-index: 99
		}

		.rectangle {
			width: 250px;
			position: fixed;
			top: 200px;
			left: 10px;
			padding: 0;
			box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.2);
			max-width: 100%
		}

		.card {
			border-radius: 10px;
			height: 70vh;
			overflow: auto;
			max-width: 100%
		}

		.card-content {
			padding: 16px;
			font-size: 14px;
		}

		.card-title {
			padding-left: 50px;
			font-size: 10px;
			/* Reduce el tamaño de la fuente del título */
			display: flex;
			/* Utiliza flex para el alineamiento */
			justify-content: space-between;
			/* Distribuye el espacio entre el título y los botones */
			align-items: center;
			/* Centra verticalmente el contenido */
		}

		/* Contenedores para organizar botones */
		.buttons-container {
			display: flex;
			flex-direction: column;
			gap: 6px;
			margin-top: 8px;
			padding: 5px;
			background-color: rgba(255, 255, 255, 0.1);
			border-radius: 5px;
		}

		.button-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			gap: 3px;
			flex-wrap: wrap;
		}

		.button-group {
			display: flex;
			align-items: center;
			gap: 2px;
			background-color: rgba(255, 255, 255, 0.05);
			padding: 2px 4px;
			border-radius: 4px;
		}

		.button-group-label {
			font-size: 8px;
			color: #555;
			margin-right: 2px;
			font-weight: bold;
			text-transform: uppercase;
			letter-spacing: 0.5px;
		}

		/* Ajustes para botones más compactos */
		.btn-floating.btn-small {
			width: 28px;
			height: 28px;
			line-height: 28px;
			margin-right: 1px;
		}

		.btn-floating.btn-small i {
			font-size: 14px;
			line-height: 28px;
		}

		/* Ajustes para el campo de búsqueda */
		.search-container {
			display: flex;
			align-items: center;
			gap: 5px;
			margin-bottom: 8px;
			padding: 5px;
			background-color: rgba(255, 255, 255, 0.1);
			border-radius: 4px;
		}

		.search-container input {
			height: 28px;
			font-size: 11px;
			margin: 0;
			padding: 0 5px;
		}

		.search-container button {
			height: 28px;
			line-height: 28px;
			padding: 0 8px;
			font-size: 10px;
		}

		#dg th,
		#dg td {
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
			max-width: 100px
		}


		.table-wrapper {
			overflow-x: auto
		}

		.labels,
		.ida24,
		.vuelta24,
		.ida25,
		.vuelta25 {
			font-family: 'Roboto', sans-serif;
			font-size: 12px;
			font-weight: 700;
			text-align: center;
			width: 35px;
			border: 2px solid #000;
			white-space: nowrap;
			border-radius: 4px
		}

		.labels {
			color: #000;
			background-color: #fff
		}

		.ida {
			color: #fff;
			background-color: blue
		}

		.vuelta {
			color: #fff;
			background-color: green
		}

		.ida24 {
			color: #fff;
			background-color: blue;

		}

		.vuelta24 {
			color: #fff;
			background-color: green;

		}

		.ida25 {
			color: #000;
			background-color: yellow;
		}

		.vuelta25 {
			color: #000;
			background-color: orange;

		}





		#toggleUnitsBtn {
			position: fixed;
			top: 210px;
			/* Debes ajustar este valor según dónde quieras que aparezca el botón exactamente */
			left: 5px;
			/* Puedes ajustar este valor para que el botón quede más cerca o más lejos del borde */
			z-index: 100;
			/* Esto asegura que el botón esté por encima de otros elementos */
		}

		/* Reduce el margen derecho de los botones para hacerlos más compactos */
		.btn-floating {
			margin-right: 2px;
		}


		.route-description {
			position: fixed;
			top: 10px;
			right: 10px;
			background-color: white;
			border: 1px solid black;
			padding: 10px;
			box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
			z-index: 1000;
		}

		.route-color {
			width: 20px;
			height: 20px;
			display: inline-block;
			margin-right: 5px;
			border: 1px solid #000;
		}

		.color-blue {
			background-color: blue;
		}

		.color-green {
			background-color: green;
		}

		.color-yellow {
			background-color: yellow;
		}

		.color-orange {
			background-color: orange;
		}

		.icono-verde {
			color: green;
		}
		
		/* Estilos para botones activos */
		.btn-floating.active {
			background-color: #f44336 !important;
		}
		
		.btn-floating.blue {
			background-color: #2196f3 !important;
		}
		
		.btn-floating.red {
			background-color: #f44336 !important;
		}
		
		/* Estilos responsivos para diferentes tamaños de pantalla */
		@media (max-width: 768px) {
			.rectangle {
				width: 200px;
				left: 5px;
			}
			
			.card {
				height: 60vh;
			}
			
			.btn-floating.btn-small {
				width: 24px;
				height: 24px;
				line-height: 24px;
			}
			
			.btn-floating.btn-small i {
				font-size: 12px;
				line-height: 24px;
			}
			
			.button-group-label {
				font-size: 7px;
			}
			
			.search-container input {
				height: 24px;
				font-size: 10px;
			}
			
			.search-container button {
				height: 24px;
				line-height: 24px;
				font-size: 9px;
				padding: 0 5px;
			}
		}
		
		@media (max-width: 480px) {
			.rectangle {
				width: 180px;
			}
			
			.card {
				height: 50vh;
			}
			
			.button-row {
				flex-direction: column;
				align-items: stretch;
			}
			
			.button-group {
				justify-content: center;
				margin-bottom: 3px;
			}
		}
	</style>
</head>

<body onload="iniciar();">
	<div id="overlay">
	</div>
	<div id="map-canvas"></div>
	<div id="over_map">
		<button id="toggleUnitsBtn" class="btn-floating"><i class="material-icons">keyboard_arrow_left</i></button>
		<div class="rectangle">
			<div class="card">
				<div class="card-content">
					<span class="card-title">
						Vehículos
					</span>
					<!-- Contenedor de búsqueda -->
					<div class="search-container">
						<input id="searchPadron" type="text" placeholder="Buscar por padrón...">
						<button id="searchBtn" class="btn waves-effect waves-light">Buscar</button>
					</div>
					
					<!-- Contenedor organizado de botones -->
					<div class="buttons-container">
						<!-- Fila 1: Búsqueda y Filtros -->
						<div class="button-row">
							<div class="button-group">
								<span class="button-group-label">Filtros:</span>
								<a class="btn-floating btn-small waves-effect waves-light" id="trafficToggle" title="Tráfico"><i class="material-icons">traffic</i></a>
								<a class="btn-floating btn-small waves-effect waves-light" id="toggleGrifosLayer" onclick="toggleGrifosLayer()" title="Grifos">
									<i class="material-icons">local_gas_station</i>
								</a>
							</div>
						</div>
						
						<!-- Fila 2: Control de Mapa -->
						<div class="button-row">
							<div class="button-group">
								<span class="button-group-label">Mapa:</span>
								<a class="btn-floating btn-small waves-effect waves-light map-type-btn" id="mapTypeROADMAP" onclick="setMapType('ROADMAP')" title="Mapa Callejero"><i class="material-icons">map</i></a>
								<a class="btn-floating btn-small waves-effect waves-light map-type-btn" id="mapTypeHYBRID" onclick="setMapType('HYBRID')" title="Vista Híbrida"><i class="material-icons">layers</i></a>
								<a class="btn-floating btn-small waves-effect waves-light" id="refreshMap" title="Actualizar"><i class="material-icons">refresh</i></a>
							</div>
						</div>
						
						<!-- Fila 3: Edición y Visibilidad -->
						<div class="button-row">
							<div class="button-group">
								<span class="button-group-label">Ruta:</span>
								<a class="btn-floating btn-small waves-effect waves-light" id="editRouteToggle" title="Editar Ruta"><i class="material-icons">edit</i></a>
								<a class="btn-floating btn-small waves-effect waves-light" id="saveRouteChanges" style="display:none;" title="Guardar Cambios"><i class="material-icons">save</i></a>
							</div>
							<div class="button-group">
								<span class="button-group-label">Modal:</span>
								<a class="btn-floating btn-small waves-effect waves-light green" id="activateModal" title="Activar Modal"><i class="material-icons">visibility</i></a>
								<a class="btn-floating btn-small waves-effect waves-light red" id="deactivateModal" title="Desactivar Modal"><i class="material-icons">visibility_off</i></a>
							</div>
						</div>
					</div>
					<table id="dg" class="striped centered">
						<thead>
							<tr>
								<th>Padron</th>
								<th>Placa</th>
							</tr>
						</thead>
						<tbody>
							<!-- Las filas de datos se llenarán aquí mediante JavaScript -->
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>





	<div class="route-description">
		<div><strong>Descripción de Ruta</strong></div>
		<div>RUTA->1214</div>
		<div><span class="route-color color-blue"></span> IDA</div>
		<div><span class="route-color color-green"></span> VUELTA</div>
		<div>RUTA->1290</div>
		<div><span class="route-color color-yellow"></span> IDA</div>
		<div><span class="route-color color-orange"></span> VUELTA</div>
	</div>

	<!-- Modal de Documentos -->
	<div id="modal-documentos" class="modal">
		<div class="modal-content">
			<h4>Documentos del Vehículo</h4>
			<h5>Padrón: <span id="padron-vehiculo"></span></h5>

			<!-- Tabla de documentos -->
			<div id="tabla-documentos-container">
				<table id="tabla-documentos">
					<thead>
						<tr>
							<th>Tipo</th>
							<th>Número</th>
							<th>Vencimiento</th>
							<th>Estado</th>
							<th>Editar</th>
							<th>Eliminar</th>
						</tr>
					</thead>
					<tbody>
						<!-- Los documentos se cargarán aquí dinámicamente -->
					</tbody>
				</table>
				<button class="btn" onclick="mostrarFormularioAgregar()">Agregar Documento</button>
			</div>

			<!-- Formulario para agregar documento -->
			<div id="formulario-agregar" style="display: none;">
				<h5>Agregar Nuevo Documento</h5>
				<form id="form-agregar-documento">
					<input type="hidden" id="idvehiculo" name="idvehiculo">
					<div class="input-field">
						<select id="tipo_documento" name="tipo_documento" required>
							<option value="" disabled selected>Seleccione el tipo de documento</option>
							<option value="Tarjeta de Propiedad">Tarjeta de Propiedad</option>
							<option value="SOAT">SOAT (Seguro Obligatorio de Accidentes de Tránsito)</option>
							<option value="CITV">Certificado de Inspección Técnica Vehicular (CITV)</option>
							<option value="Autorización de Circulación">Autorización de Circulación</option>
							<option value="Permiso de Operación">Permiso de Operación</option>
						</select>
						<label for="tipo_documento">Tipo de Documento</label>
					</div>
					<div class="input-field">
						<input type="text" id="numero_documento" name="numero_documento" required>
						<label for="numero_documento">Número de Documento</label>
					</div>
					<div class="input-field">
						<input type="date" id="fecha_emision" name="fecha_emision" required>
						<label for="fecha_emision">Fecha de Emisión</label>
					</div>
					<div class="input-field">
						<input type="date" id="fecha_vencimiento" name="fecha_vencimiento" required>
						<label for="fecha_vencimiento">Fecha de Vencimiento</label>
					</div>
					<div class="input-field">
						<textarea id="observaciones" name="observaciones" class="materialize-textarea"></textarea>
						<label for="observaciones">Observaciones</label>
					</div>
					<button type="submit" class="btn">Guardar Documento</button>
					<button type="button" class="btn-flat" onclick="ocultarFormularioAgregar()">Cancelar</button>
				</form>
			</div>

			<div id="formulario-editar" style="display: none;">
				<h5>Editar Documento</h5>
				<form id="form-editar-documento">
					<input type="hidden" id="editar_id" name="id">
					<input type="hidden" id="editar_idvehiculo" name="idvehiculo">
					<div class="input-field">
						<select id="editar_tipo_documento" name="tipo_documento" required>
							<option value="" disabled>Seleccione el tipo de documento</option>
							<option value="Tarjeta de Propiedad">Tarjeta de Propiedad</option>
							<option value="SOAT">SOAT (Seguro Obligatorio de Accidentes de Tránsito)</option>
							<option value="CITV">Certificado de Inspección Técnica Vehicular (CITV)</option>
							<option value="Autorización de Circulación">Autorización de Circulación</option>
							<option value="Permiso de Operación">Permiso de Operación</option>
						</select>
						<label for="editar_tipo_documento">Tipo de Documento</label>
					</div>
					<div class="input-field">
						<input type="text" id="editar_numero_documento" name="numero_documento" required>
						<label for="editar_numero_documento">Número de Documento</label>
					</div>
					<div class="input-field">
						<input type="date" id="editar_fecha_emision" name="fecha_emision" required>
						<label for="editar_fecha_emision">Fecha de Emisión</label>
					</div>
					<div class="input-field">
						<input type="date" id="editar_fecha_vencimiento" name="fecha_vencimiento" required>
						<label for="editar_fecha_vencimiento">Fecha de Vencimiento</label>
					</div>
					<div class="input-field">
						<textarea id="editar_observaciones" name="observaciones" class="materialize-textarea"></textarea>
						<label for="editar_observaciones">Observaciones</label>
					</div>
					<button type="submit" class="btn">Actualizar Documento</button>
					<button type="button" class="btn-flat" onclick="ocultarFormularioEditar()">Cancelar</button>
				</form>
			</div>

			<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
			<script type="text/javascript">
				// Declarar variable global para controlar el modal
				var isModalActive = false;
				
				getRoute();


				function filterTableByPadron(padron) {
					var tbody = $('#dg tbody');
					if (!padron) {
						cargarDatos(); // Carga todos los datos si no hay criterio de búsqueda
						return;
					}
					$.ajax({
						url: 'crud/vehiculo/get_list.php',
						type: 'GET',
						dataType: 'json',
						success: function(data) {
							tbody.empty(); // Limpiar cualquier fila existente
							data.forEach(function(item) {
								if (item.padron.includes(padron)) {
									var tr = $('<tr>');
									tr.append('<td><i class="fas fa-car"></i> ' + item.padron + '</td>');
									tr.append('<td><i class="fas fa-license-plate"></i> ' + item.placa + '</td>');

									// Icono de estado
									var iconoEstado = item.estado === 'c' ? 'fas fa-wifi' : 'fas fa-ban';
									tr.append('<td><i class="' + iconoEstado + '"></i></td>');


									var valordat = parseInt(item.tiene_datero, 10);
									var iconoDatero = valordat === 1 ? 'fas fa-desktop' : '';
									var estiloDatero = valordat === 1 ? ' style="color: green;"' : '';
									tr.append('<td><i class="' + iconoDatero + '"' + estiloDatero + '></i></td>');



									tr.click(function() {
										mapToDev(item.lat.toString(), item.lon.toString());
									});
									tbody.append(tr);
								}
							});
						}
					});
				}

				// Evento para manejar la búsqueda
				$('#searchBtn').click(function() {
					var padron = $('#searchPadron').val();
					filterTableByPadron(padron);
				});


				function mapToDev(lat, lon) {
					var location = new google.maps.LatLng(lat, lon);
					map.panTo(location);
					map.setZoom(20);
				}


				var vehiculoSeleccionadoId;
				var padronSeleccionado;

				function mostrarCRUDDocumentos(idvehiculo, padron) {

					if (!isModalActive) {
						return;
					}



					vehiculoSeleccionadoId = idvehiculo;
					padronSeleccionado = padron;
					$.ajax({
						url: 'crud/documentos/get_documentos.php',
						type: 'GET',
						data: {
							idvehiculo: idvehiculo
						},
						dataType: 'json',
						success: function(documentos) {
							$('#padron-vehiculo').text(padron); // Actualizar el número de padrón en el modal
							$('#modal-documentos').modal('open');
							mostrarTablaDocumentos(documentos);
							$('#idvehiculo').val(idvehiculo);
						}
					});
				}


				function cargarDatos() {
					$.ajax({
						url: 'crud/vehiculo/get_list.php',
						type: 'GET',
						dataType: 'json',
						success: function(data) {
							var tbody = $('#dg tbody');
							tbody.empty(); // Limpiar cualquier fila existente
							data.forEach(function(item) {
								var tr = $('<tr>');
								// Agregar iconos
								tr.append('<td><i class="fas fa-car"></i> ' + item.padron + '</td>');
								tr.append('<td><i class="fas fa-license-plate"></i> ' + item.placa + '</td>');

								// Icono de estado
								var iconoEstado = item.estado === 'c' ? 'fas fa-wifi' : 'fas fa-ban';
								tr.append('<td><i class="' + iconoEstado + '"></i></td>');

								var valordat = parseInt(item.tiene_datero, 10);

								var iconoDatero = valordat === 1 ? 'fas fa-desktop' : '';
								var estiloDatero = valordat === 1 ? ' style="color: green;"' : '';
								tr.append('<td><i class="' + iconoDatero + '"' + estiloDatero + '></i></td>');

								tr.click(function() {
									mapToDev(item.lat.toString(), item.lon.toString());
									mostrarCRUDDocumentos(item.idvehiculo, item.padron);
								});
								tbody.append(tr);
							});
						}
					});
				}


				$('#activateModal').click(function() {
					isModalActive = true;
					M.toast({
						html: 'Modal activado'
					});
				});

				// Manejador para desactivar el modal
				$('#deactivateModal').click(function() {
					isModalActive = false;
					M.toast({
						html: 'Modal desactivado'
					});
				});


				function mostrarTablaDocumentos(documentos) {
					var tabla = $('#tabla-documentos tbody');
					tabla.empty();
					documentos.forEach(function(doc) {
						var tr = $('<tr>');
						tr.append('<td>' + doc.tipo_documento + '</td>');
						tr.append('<td>' + doc.numero_documento + '</td>');
						tr.append('<td>' + doc.fecha_vencimiento + '</td>');

						// Determinar la clase CSS basada en el estado
						var estadoClass = '';
						switch (doc.estado.toLowerCase()) {
							case 'vigente':
								estadoClass = 'estado-vigente';
								break;
							case 'por vencer':
								estadoClass = 'estado-por-vencer';
								break;
							case 'vencido':
								estadoClass = 'estado-vencido';
								break;
							default:
								estadoClass = 'estado-desconocido';
						}

						// Agregar la celda de estado con la clase CSS correspondiente
						tr.append('<td><span class="estado ' + estadoClass + '">' + doc.estado.toUpperCase() + '</span></td>');

						tr.append('<td><button class="btn-small" onclick="editarDocumento(' + doc.id + ')">Editar</button></td>');
						tr.append('<td><button class="btn-small red" onclick="confirmarEliminarDocumento(' + doc.id + ')">Eliminar</button></td>');
						tabla.append(tr);
					});
				}



				function mostrarFormularioAgregar() {
					$('#formulario-agregar').show();
					$('#tabla-documentos').hide();
					$('button[onclick="mostrarFormularioAgregar()"]').hide();
				}

				function ocultarFormularioAgregar() {
					$('#formulario-agregar').hide();
					$('#tabla-documentos').show();
					$('button[onclick="mostrarFormularioAgregar()"]').show();
				}

				// Manejar el envío del formulario
				$('#form-agregar-documento').submit(function(e) {
					e.preventDefault();
					var formData = $(this).serialize();

					$.ajax({
						url: 'crud/documentos/agregar_documento.php',
						type: 'POST',
						data: formData,
						dataType: 'json',
						success: function(response) {
							if (response.success) {
								M.toast({
									html: 'Documento agregado con éxito'
								});
								ocultarFormularioAgregar();
								mostrarCRUDDocumentos(vehiculoSeleccionadoId); // Recargar la lista de documentos
							} else {
								M.toast({
									html: 'Error al agregar documento: ' + response.message
								});
							}
						},
						error: function() {
							M.toast({
								html: 'Error de conexión al agregar documento'
							});
						}
					});
				});


				function editarDocumento(idDocumento) {
					$.ajax({
						url: 'crud/documentos/get_documento.php',
						type: 'GET',
						data: {
							id: idDocumento
						},
						dataType: 'json',
						success: function(documento) {
							$('#editar_id').val(documento.id);
							$('#editar_idvehiculo').val(documento.idvehiculo);
							$('#editar_tipo_documento').val(documento.tipo_documento);
							$('#editar_numero_documento').val(documento.numero_documento);
							$('#editar_fecha_emision').val(documento.fecha_emision);
							$('#editar_fecha_vencimiento').val(documento.fecha_vencimiento);
							$('#editar_observaciones').val(documento.observaciones);

							$('#tabla-documentos-container').hide();
							$('#formulario-editar').show();
							M.updateTextFields();
							$('select').formSelect();
						}
					});
				}


				function ocultarFormularioEditar() {
					$('#formulario-editar').hide();
					$('#tabla-documentos-container').show();
				}


				$('#form-editar-documento').submit(function(e) {
					e.preventDefault();
					var formData = $(this).serialize();

					$.ajax({
						url: 'crud/documentos/editar_documento.php',
						type: 'POST',
						data: formData,
						dataType: 'json',
						success: function(response) {
							if (response.success) {
								M.toast({
									html: 'Documento actualizado con éxito'
								});
								ocultarFormularioEditar();
								mostrarCRUDDocumentos(vehiculoSeleccionadoId, padronSeleccionado);
							} else {
								M.toast({
									html: 'Error al actualizar documento: ' + response.message
								});
							}
						},
						error: function() {
							M.toast({
								html: 'Error de conexión al actualizar documento'
							});
						}
					});
				});

				function confirmarEliminarDocumento(idDocumento) {
					if (confirm('¿Está seguro de que desea eliminar este documento?')) {
						eliminarDocumento(idDocumento);
					}
				}

				function eliminarDocumento(idDocumento) {
					$.ajax({
						url: 'crud/documentos/eliminar_documento.php',
						type: 'POST',
						data: {
							id: idDocumento
						},
						dataType: 'json',
						success: function(response) {
							if (response.success) {
								M.toast({
									html: 'Documento eliminado con éxito'
								});
								mostrarCRUDDocumentos(vehiculoSeleccionadoId, padronSeleccionado);
							} else {
								M.toast({
									html: 'Error al eliminar documento: ' + response.message
								});
							}
						},
						error: function() {
							M.toast({
								html: 'Error de conexión al eliminar documento'
							});
						}
					});
				}





				$('#refreshMap').click(function() {
					map.setZoom(12);
				});

				$(document).ready(function() {
					$('select').formSelect();
					$('.modal').modal();
					cargarDatos();
					setInterval(cargarDatos, 10000);
					
					// Inicializar preferencias guardadas
					initializePreferences();
					
					// Asignar evento al botón de tráfico (eliminado de scripts/maps.js para evitar duplicación)
					$('#trafficToggle').click(function() {
						toggleTraffic();
					});
				});
				
				// Función para inicializar preferencias guardadas
				function initializePreferences() {
					// Restaurar estado del tráfico
					var savedTrafficState = localStorage.getItem('trafficEnabled');
					if (savedTrafficState === 'true') {
						toggleTraffic(); // Activar tráfico si estaba guardado como activo
					}
					
					// Restaurar tipo de mapa
					var savedMapType = localStorage.getItem('mapType');
					// Si el tipo guardado es SATELLITE o TERRAIN, cambiar a ROADMAP por defecto
					if (savedMapType === 'SATELLITE' || savedMapType === 'TERRAIN') {
						savedMapType = 'ROADMAP';
						localStorage.setItem('mapType', 'ROADMAP');
					}
					if (savedMapType && mapTypes[savedMapType]) {
						setMapType(savedMapType);
					} else {
						// Establecer tipo de mapa por defecto y marcar botón correspondiente
						setMapType('ROADMAP');
					}
				}


				var isRectangleHidden = false;
				$('#toggleUnitsBtn').click(function() {
					if (!isRectangleHidden) {
						// Ocultar el rectangle
						$('.rectangle').css('left', '-260px');
						$(this).find('i').text('keyboard_arrow_right');
					} else {
						// Mostrar el rectangle
						$('.rectangle').css('left', '10px');
						$(this).find('i').text('keyboard_arrow_left');
					}
					isRectangleHidden = !isRectangleHidden; // Cambiar el estado
				});


				// Variable para almacenar el estado del tráfico
				var trafficEnabled = false;
				
				function toggleTraffic() {
					if (trafficLayer.getMap() == null) {
						trafficLayer.setMap(map);
						trafficEnabled = true;
						$('#trafficToggle').addClass('red');
						M.toast({
							html: 'Capa de tráfico activada',
							classes: 'green'
						});
					} else {
						trafficLayer.setMap(null);
						trafficEnabled = false;
						$('#trafficToggle').removeClass('red');
						M.toast({
							html: 'Capa de tráfico desactivada',
							classes: 'orange'
						});
					}
					// Guardar preferencia en localStorage
					localStorage.setItem('trafficEnabled', trafficEnabled);
				}
				
				// Variables para los tipos de mapa
				var mapTypes = {
					ROADMAP: google.maps.MapTypeId.ROADMAP,
					HYBRID: google.maps.MapTypeId.HYBRID
				};
				
				var currentMapTypeIndex = 0;
				var mapTypeKeys = Object.keys(mapTypes);
				
				// Función para establecer un tipo de mapa específico
				function setMapType(type) {
					if (mapTypes[type]) {
						map.setMapTypeId(mapTypes[type]);
						currentMapTypeIndex = mapTypeKeys.indexOf(type);
						localStorage.setItem('mapType', type);
						updateMapTypeButtons();
						M.toast({
							html: 'Tipo de mapa: ' + type,
							classes: 'blue'
						});
					}
				}
				
				// Función para ciclar entre los tipos de mapa
				function toggleMapType() {
					currentMapTypeIndex = (currentMapTypeIndex + 1) % mapTypeKeys.length;
					var nextType = mapTypeKeys[currentMapTypeIndex];
					setMapType(nextType);
				}
				
				// Función para actualizar el estado visual de los botones de tipo de mapa
				function updateMapTypeButtons() {
					$('.map-type-btn').removeClass('blue');
					var currentType = mapTypeKeys[currentMapTypeIndex];
					$('#mapType' + currentType).addClass('blue');
				}
			</script>
</body>

<style>
	.estado {
		padding: 5px 10px;
		border-radius: 4px;
		font-weight: bold;
		display: inline-block;
	}

	.estado-vigente {
		background-color: #4CAF50;
		/* Verde */
		color: white;
	}

	.estado-por-vencer {
		background-color: #FFA500;
		/* Naranja */
		color: black;
	}

	.estado-vencido {
		background-color: #F44336;
		/* Rojo */
		color: white;
	}

	.estado-desconocido {
		background-color: #9E9E9E;
		/* Gris */
		color: white;
	}
</style>


</html>