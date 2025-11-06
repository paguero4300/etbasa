<div class="container">
    <!-- Selector de Vehículo -->
    <div class="row" style="padding-top: 20px;">
        <div class="input-field col s12">
            <select name="gps" id="gps">
                <!-- Opciones del select -->
            </select>
            <label>Elegir Vehículo:</label>
        </div>
    </div>

    <!-- Campo de Texto para Mensaje -->
    <div class="row">
        <div class="input-field col s12">
            <textarea name="mensaje" id="mensaje" class="materialize-textarea"></textarea>
            <label for="mensaje">Mensaje</label>
        </div>
    </div>

    <!-- Botón para Enviar, Centrado -->
    <div class="row">
        <div class="col s12 center-align">
            <button id="botonEnviarEnModal" class="btn waves-effect waves-light" type="button">Enviar Mensaje
                <i class="material-icons right">send</i>
            </button>
        </div>
    </div>
</div>
