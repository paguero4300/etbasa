<?php
include_once '../header.php';
?>

        <div class="fitem" style="padding-top: 20px; padding-left: 20px">
            <label>Padron:</label>
            <select name="gps" id="gps" style="width:80px;" class="easyui-combobox"> </select>
            <label>Fecha:</label>
            <input name="fecha" style="width:90px;" class="easyui-datebox" validType="" id="fecha" required="true">
            <a href="javascript:void(0)" class="easyui-linkbutton" onclick="obtener()" style="width:90px">Buscar</a>
        </div>
        <table id="datagrid_viajes" title="Viajes realizados" class="easyui-datagrid" style="width:100%;height:100%" fitColumns="true" singleSelect="true" loadMsg="Cargando...">
            <thead>
                <tr>
                    <th field="idviaje" width="100">ID Viaje</th>
                    <th field="terminal" width="100">Terminal</th>
                    <th field="f_viaje" width="100">Fecha Viaje</th>
                    <th field="h_salida" width="100">Hora Salida</th>
                    <th field="h_llegada" width="100">Hora Llegada</th>
                </tr>
            </thead>
    </table>


	<script type="text/javascript">
		$('#gps').combobox({
            url:'gps.php',
            valueField:'padron',
            textField:'padron'
        });

        function obtener() {
            var a = $("#gps").combobox("getValue"),
                e = $("#fecha").combobox("getValue");
            $("#datagrid_viajes").datagrid({
                url: "get_viajes.php?padron="+ a + "&fecha=" + e,
                view: detailview,
                detailFormatter: function(a, e) {
                    return '<div style="padding:2px"><table id="ddv-' + a + '"></table></div>'
                },
                onExpandRow: function(a, e) {
                    $("#ddv-" + a).datagrid({
                        url: "detalle_viaje.php?idviaje=" + e.idviaje,
                        fitColumns: !0,
                        singleSelect: !0,
                        rownumbers: !0,
                        loadMsg: "Cargando",
                        height: "auto",
                        columns: [
                            [{
                                field: "nombre_reloj",
                                title: "Reloj",
                                width: 200
                            }, {
                                field: "h_programada",
                                title: "Hora Programada",
                                width: 100,
                                align: "center"
                            }, {
                                field: "h_marcada",
                                title: "Hora Marcada",
                                width: 100,
                                align: "center"
                            }, {
                                field: "minutos",
                                title: "Diferencia",
                                width: 100,
                                align: "center"
                            }]
                        ],
                        onResize: function() {
                            $("#datagrid_viajes").datagrid("fixDetailRowHeight", a)
                        },
                        onLoadSuccess: function() {
                            setTimeout(function() {
                                $("#datagrid_viajes").datagrid("fixDetailRowHeight", a)
                            }, 0)
                        }
                    }), $("#datagrid_viajes").datagrid("fixDetailRowHeight", a)
                }
            })
        }

	</script>
