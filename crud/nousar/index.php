
<?php
session_start();
$idruta=$_SESSION['idruta'];
?>

  <style type="text/css">
        #fm {
            margin: 0;
            padding: 10px 30px
        }

        .ftitle {
            font-size: 14px;
            font-weight: 700;
            padding: 5px 0;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc
        }

        .fitem {
            margin-bottom: 5px
        }

        .fitem label {
            display: inline-block;
            width: 180px
        }

        .fitem input {
            width: 160px
        }

        form {
            margin: 0;
            padding: 0
        }

        .dv-table td {
            border: 0
        }

        .dv-table input {
            border: 1px solid #ccc
        }

        .icon-filter {
            background: url(filter.png) center center no-repeat
        }

        .wrapper-dropdown {
            position: relative;
            width: 100px;
            padding: 10px;
            margin: 0 auto;
            background: #000;
            color: #fff;
            outline: 0;
            cursor: pointer;
            font-weight: 700;
            font-size: 10px
        }


    </style>


        <form id="fm" method="post" novalidate>

            <div class="fitem">
                <label>Sentido:</label>
                <select name="sentido" id="sentido" style="width:80px;" class="easyui-combobox" required="true" editable="false">
                    <option value="A">A</option>
                    <option value="B">B</option>
                </select>
            </div>

            <div class="fitem">
                <label>Padron:</label>
                <select name="padronDes" id="padronDes" style="width:80px;" class="easyui-combobox" required="true"> </select>
            </div>

            <div class="fitem">
                <label>Conductor:</label>
                <select name="conductor" id="conductor" style="width:270px; height:40px; " class="easyui-combobox" required="true"> </select>
            </div>

            <div class="fitem">
                <label>Cobrador:</label>
                <select name="cobrador" id="cobrador" style="width:270px;height:40px;" class="easyui-combobox" required="true"> </select>
            </div>


            <div class="fitem">
                <label>Hora:</label>
                <input name="hora" id="hora" type="text" style="width:120px;height:30px;padding-left:50px">
            </div>

        </form>


        <div style="margin:10px;padding-left: 20px;">
            <a href="javascript:void(0)" class="easyui-linkbutton c5" onclick="despachar()" style="width:100px">Despachar</a>
            <a href="#" class="easyui-linkbutton c6" onclick="actualizaGridDespacho()" style="width:100px">Refrescar</a>
        </div>




        <table id="dgriDespacho" title="UNIDADES DESPACHADAS" class="easyui-datagrid" style="width:100%;height:100%;padding:10px;" 
                    data-options="url:'get_des2.php',method: 'get',fitColumns: true,singleSelect: true,rownumbers: true,
                               showFooter: 'false',remoteSort:false, multiSort:true">
            <thead>
                <tr>
                    <th field="padron" width="20" sortable="true">PAD</th>
                    <th field="placa" width="40" sortable="true">PLACA</th>
                    <th field="nvuelta" width="20" sortable="true">VUELTA</th>
                    <th field="nterminal" width="20" sortable="true">DESDE</th>
                    <th field="hora" width="30" sortable="true">HORA</th>
                    <th field="conductor" width="100" sortable="true">CONDUCTOR</th>
                    <th field="cobrador" width="100" sortable="true">COBRADOR</th>

                </tr>
            </thead>
        </table>

    </div>




<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
<link rel="stylesheet" href="../../easyui/themes/metro/easyui.css" />
<link rel="stylesheet" href="../../easyui/themes/icon.css">
<link rel="stylesheet" href="../../easyui/style/metro-black/style.css" />
<link rel="stylesheet" href="../../easyui/webfont/css/font-awesome.min.css" />
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script type="text/javascript" 	src="../../easyui/jquery.easyui.min.js"></script>
<script type="text/javascript"  src="../../easyui/datagrid-detailview.js"></script>
<script type="text/javascript" src="../../easyui/easyui-lang-es.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>




    <script type='text/javascript'>
        $('#hora').timepicker({
            timeFormat: 'HH:mm',
            interval: 1,
            minTime: '0',
            maxTime: '23',
            defaultTime: 'now',
            startTime: 'now',
            dynamic: true,
            dropdown: true,
            scrollbar: true
        });


        $('#padronDes').combobox({
                url: 'get_padron_des.php',
                valueField: 'idvehiculo',
                textField: 'padron'
            });

            $('#conductor').combobox({
                url: 'get_conductor.php',
                valueField: 'idoperador',
                textField: 'n_comp'
            });

            $('#cobrador').combobox({
                url: 'get_cobrador.php',
                valueField: 'idoperador',
                textField: 'n_comp'
            });





     function despachar() {

            $('#fm').form('submit', {
                url: "despachar.php",
                onSubmit: function() {
                    return $(this).form('validate');
                },
                success: function(result) {
                    var result = eval('(' + result + ')');
                    if (result.errorMsg) {
                        $.messager.show({
                            title: 'Sistema',
                            msg: result.errorMsg
                        });
                        $('#dgriDespacho').datagrid('reload');
                    } else {
                        // $('#dlg').dialog('close');        // close the dialog
                        $('#dgriDespacho').datagrid('reload'); // reload the user data
                    }
                }
            });
    }


    function actualizaGridDespacho() {
            $('#dgriDespacho').datagrid('reload');
    }

    </script>


</body>

</html>
