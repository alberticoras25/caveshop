<?php
    session_start();
    error_reporting(E_ERROR);
    include_once("../../../sistema/motor/conexionSitio.php");
    include_once("../../../sistema/motor/globales.php");
    conectarSistema();
    $valCatalogo = "true";
    $alert = $formulario = $txtForm = $txtAccion = '';
    $idReturn = 0;

    switch($_POST["catTipo"])
    {
        case 'mi-factura':
            switch($_POST["form"])
            {
                case 'inicio':
                    //LISTA DE REGIMENES
                    $optRegimenes = '<option value="0">Seleccione un R&eacute;gimen fiscal</option>';
                    liberar_bd();
                    $selectRegimenes = 'SELECT
                                            id_regimen_fiscal AS id,
                                            clave_regimen_fiscal AS clave,
                                            descripcion_regimen_fiscal AS nombre,
                                            fisica_regimen_fiscal AS fisica,
                                            moral_regimen_fiscal AS moral
                                        FROM regimen_fiscal;';

                    $regimenes = consulta($selectRegimenes);
                    while($reg = siguiente_registro($regimenes))
                    {
                        $optRegimenes.= '<option data-sat="'.$reg["clave"].'" value="'.$reg["id"].'">['.$reg["clave"].'] '.$reg["nombre"].'</option>';
                    }

                    //FORMAS DE PAGO
                    $optFormasPago = '<option value="0">Seleccione una forma de pago</option>';
                    liberar_bd();
                    $selectFormasPago = 'SELECT
                                             id_forma_pago AS id,
                                             clave_forma_pago AS clave,
                                             descripcion_forma_pago AS nombre
                                         FROM formas_pago;';

                    $formasPago = consulta($selectFormasPago);
                    while($formas = siguiente_registro($formasPago))
                    {
                        $optFormasPago.= '<option data-sat="'.$formas["clave"].'" value="'.$formas["id"].'">['.$formas["clave"].'] '.$formas["nombre"].'</option>';
                    }

                    //METODOS DE PAGO
                    /*$optMetodosPago = '<option value="0">Seleccione un m&eacute;todo de pago </option>';
                    liberar_bd();
                    $selectMetodosPago = 'SELECT
                                              id_metodo_pago AS id,
                                              clave_metodo_pago AS clave,
                                              descripcion_metodo_pago AS nombre
                                          FROM metodos_pago;';

                    $metodosPago = consulta($selectMetodosPago);
                    while($metodos = siguiente_registro($metodosPago))
                    {
                        $optMetodosPago.= '<option data-sat="'.$metodos["clave"].'" value="'.$metodos["id"].'">['.$metodos["clave"].'] '.$metodos["nombre"].'</option>';
                    }*/

                    //USOS DEL CFDI
                    /*$optUsosCfdi = '<option value="0">Seleccione el uso del CFDI </option>';
                    liberar_bd();
                    $selectUsosCfdi = '  SELECT
                                             id_usocfdi AS id,
                                             clave_usocfdi AS clave,
                                             descripcion_usocfdi AS nombre
                                         FROM usocfdi;';

                    $usosCfdi = consulta($selectUsosCfdi);
                    while($usos = siguiente_registro($usosCfdi))
                    {
                        $optUsosCfdi.= '<option data-sat="'.$usos["clave"].'" value="'.$usos["id"].'">['.$usos["clave"].'] '.$usos["nombre"].'</option>';
                    }*/

                    $formulario .= '<input class="inpTotales" type="hidden" readonly id="idVentaActual" name="idVentaActual" value="0">
                                    <input class="inpTotales" type="hidden" readonly id="inpSubTotal" name="inpSubTotal" value="0">
                                    <input class="inpTotales" type="hidden" readonly id="inpDescuento" name="inpDescuento" value="0">
                                    <input class="inpTotales" type="hidden" readonly id="inpImpuestos" name="inpImpuestos" value="0">
                                    <input class="inpTotales" type="hidden" readonly id="inpTotal" name="inpTotal" value="0">
                                    <input type="hidden" readonly id="idMetodo" name="idMetodo" value="PUE">
                                    <div class="form-group row">
                                        <div class="col-lg-4 p-3">
                                            <label for="folio">Folio del pedido:</label>
                                            <input id="folio" type="text" name="folio" class="form-control inpAC">
                                        </div>
                                    </div>
                                    <div class="row panel-group">
                                        <div class="panel panel-info">
                                            <div class="panel-body" id="divPedido"></div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-4 p-3">
                                            <label for="txtRFC">RFC:</label>
                                            <input id="txtRFC" type="text" name="txtRFC" class="form-control inpAC">
                                        </div>
                                        <div class="col-lg-4 p-3">
                                            <label for="regimen">Régimen fiscal:</label>
                                            <select id="regimen" name="regimen" class="form-control selectForm">
                                                '.$optRegimenes.'
                                            </select>
                                        </div>
                                        <div class="col-lg-4 p-3">
                                            <label for="idUso">Uso CFDI:</label>
                                            <select name="idUso" id="idUso" class="form-control selectForm">
                                                <option value="0">Seleccione el uso del CFDI </option>
                                                <option data-sat="S01" value="23">[S01] Sin efectos fiscales.</option>
                                                <option data-sat="G03" value="4">[G03] Gastos en general</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-4 p-3">
                                            <label for="txtCP">C&oacute;digo Postal:</label>
                                            <input id="txtCP" type="text" name="txtCP" class="form-control inpAC">
                                        </div>
                                        <div class="col-lg-8 p-3">
                                            <label for="correo">Correo:</label>
                                            <input id="correo" type="text" name="correo" class="form-control inpAC">
                                        </div>
                                    </div>
                                    <!--<div class="form-group row">
                                        <div class="col-lg-4 p-3">
                                            <label for="txtRS">Razón Social:</label>
                                            <input id="txtRS" type="text" name="txtRS" class="form-control inpAC">
                                        </div>
                                        <div class="col-lg-4 p-3">
                                            <label for="idForma">Forma de pago:</label>
                                            <select name="idForma" id="idForma" class="form-control selectForm">
                                                '.$optFormasPago.'
                                            </select>
                                        </div>
                                        <div class="col-lg-4 p-3">
                                            <label>Método de pago:</label>
                                            <label><strong>[PUE] Pago en una sola exhibición</strong></label>
                                        </div>
                                        <div class="col-lg-3 p-3">
                                            <label>Comentarios PDF</label>
                                            <textarea rows="4" cols="50" id="comentarios" class="form-control" name="comentarios"></textarea>
                                        </div>
                                    </div>-->
                                    <div class="col-12">
                                        <button onclick="actionIntoPage(\'\', \''.$_POST["catTipo"].'\', \'getNextFolio\', 0)" id="btnSubmit" type="button" class="btn btn-primary">Facturar</button>
                                    </div>
                                    <div class="row mt-5">
                                        <div class="col-12">
                                            <div class="alert alert-success" role="alert">
                                                <h4 class="alert-heading">¡Mensaje importante!</h4>
                                                <p>Revisa bien tus datos antes de concluir el proceso, ya que no se realizan cambios de facturas.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row pt-3">
                                        <div class="col-12">
                                            <div class="alert alert-success divAlert divSuccess" role="alert" style="display: none;">
                                                <span id="spnResp"></span>
                                            </div>
                                            <div class="alert alert-danger divAlert divDanger" role="alert" style="display: none;">
                                                <span id="spnRespError"></span>
                                            </div>
                                        </div>
                                    </div>';
                    break;
            }
            break;
    }

    echo json_encode(array("valCatalogo"=>$valCatalogo, "alert"=>$alert, "formulario"=>$formulario, "txtForm" => $txtForm, "txtAccion" => $txtAccion));