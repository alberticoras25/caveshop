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
        case 'admin':
            switch($_POST["form"])
            {
                case 'inicio':
                    $txtForm = 'Menú';

                    $arrayModulos = array();
                    //REVISAR LOS PERMISOS CONCEDIDOS
                    liberar_bd();
                    $selectPermisosModulos = 'CALL sp_sistema_select_permisos_usuarios_modulos('.$_SESSION["idUser"].');';
                    $permisosModulos = consulta($selectPermisosModulos);
                    while($pM = siguiente_registro($permisosModulos))
                    {
                        array_push($arrayModulos, $pM["id_modulo"]);
                    }

                    if(isset($_SESSION["idUser"]))
                    {
                        if(in_array(10002, $arrayModulos))
                        {
                            $btnConfig = '   <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="card mb-4 progress-banner progress-bannerMenu progress-banner-close" style="background-image: linear-gradient(to right top, #000, #262626, #4c4c4c) !important;" onclick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'config\', 0)">
                                                    <div class="card-body justify-content-between d-flex flex-row align-items-center">
                                                        <div><p class="lead text-white">Configuraciones</p></div>
                                                        <div><img src="sistema/img/info.gif"></div>
                                                    </div>
                                                </div>
                                            </div>';
                        }

                        if(in_array(11702, $arrayModulos))
                        {
                            $btnUsers = '   <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="card mb-4 progress-banner progress-bannerMenu" onclick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'users\', 0)">
                                                    <div class="card-body justify-content-between d-flex flex-row align-items-center">
                                                        <div><p class="lead text-white">Usuarios</p></div>
                                                        <div><img src="sistema/img/workMan.gif"></div>
                                                    </div>
                                                </div>
                                            </div>';
                        }

                        if(in_array(11301, $arrayModulos))
                        {
                            $btnCustomer = '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="card mb-4 progress-banner progress-bannerMenu progress-banner-tutorial" onclick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'customers\', 0)">
                                                    <div class="card-body justify-content-between d-flex flex-row align-items-center">
                                                        <div><p class="lead text-white">Clientes</p></div>
                                                        <div><img src="sistema/img/client.gif"></div>
                                                    </div>
                                                </div>
                                            </div>';
                        }

                        if(in_array(11401, $arrayModulos))
                        {
                            $btnProductos = '   <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="card mb-4 progress-banner progress-bannerMenu progress-banner-queja" onclick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'products\', 0)">
                                                        <div class="card-body justify-content-between d-flex flex-row align-items-center">
                                                            <div><p class="lead text-white">Productos</p></div>
                                                            <div><img src="sistema/img/products.gif"></div>
                                                        </div>
                                                    </div>
                                                </div>';
                        }

                        if(in_array(17301, $arrayModulos))
                        {
                            $btnSales = '   <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="card mb-4 progress-banner progress-bannerMenu progress-banner-close" style="background-image: linear-gradient(to right top, #1b390e, #38761d, #55b32c) !important;" onclick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'sales\', 0)">
                                                    <div class="card-body justify-content-between d-flex flex-row align-items-center">
                                                        <div><p class="lead text-white">Reporte de facturas</p></div>
                                                        <div><img src="sistema/img/financial.gif"></div>
                                                    </div>
                                                </div>
                                            </div>';
                        }

                        $menu.= $btnConfig.$btnUsers.$btnCustomer.$btnProductos.$btnSales;

                        $formulario = ' <div class="col-12 mb-4 mx-auto my-auto">
                                            <div class="row">
                                                '.$dataNews.'
                                                <div class="col-md-12 col-right mb-4 my-auto">
                                                    <div class="row h-100">
                                                        '.$menu.'
                                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="card mb-4 progress-banner progress-bannerMenu progress-banner-close" onclick="actionCatalogo(\'divFormCatalogo\', \'admin\', \'logout\', 0)">
                                                                <div class="card-body justify-content-between d-flex flex-row align-items-center">
                                                                    <div><p class="lead text-white">Cerrar sesi&oacute;n</p></div>
                                                                    <div><img src="sistema/img/close.gif"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>';
                    }
                    else
                    {
                        $txtForm = 'Inicio de sesión';
                        $formulario = ' <div class="col-12 col-md-6 mx-auto my-auto">
                                            <div class="card auth-card">
                                                <div class="form-side">
                                                    <span class="logo-single"></span>
                                                    <form id="frmAcceso" name="frmAcceso" method="post" action="./">
                                                        <div class="alert alert-success alert-dismissable" id="alertSuccess" style="display: none;">
                                                            <button type="button" class="close" data-hide="alertSuccess">×</button>
                                                            <i class="fa fa-check pr10"></i>
                                                            <span id="txtAlertSuccess"></span>
                                                        </div>
                                                        <div class="alert alert-danger alert-dismissable" id="alertDanger" style="display: none;">
                                                            <button type="button" class="close" data-hide="alertDanger">×</button>
                                                            <i class="fa fa-remove pr10"></i>
                                                            <span id="txtAlertDanger"></span>
                                                        </div>
                                                        <label class="form-group has-float-label mb-4">
                                                            <input name="txtUsuario" id="txtUsuario" class="form-control" />
                                                            <span>Usuario</span>
                                                        </label>
                                                        <div class="special-alerts">
                                                            <div class="alert alert-dark light alert-dismissable" id="alertUsuario" style="display: none;">
                                                                <button type="button" class="close" data-hide="alertUsuario">×</button>
                                                                <i class="fa fa-warning pr10"></i>
                                                                Capture su usuario
                                                            </div>
                                                        </div>
                                                        <label class="form-group has-float-label mb-4">
                                                            <input name="txtPassword" id="txtPassword" class="form-control" type="password" placeholder="" />
                                                            <span>Contrase&ntilde;a</span>
                                                        </label>
                                                        <div class="special-alerts">
                                                            <div class="alert alert-dark light alert-dismissable" id="alertPassword" style="display: none;">
                                                                <button type="button" class="close" data-hide="alertPassword">×</button>
                                                                <i class="fa fa-warning pr10"></i>
                                                                Capture la contrase&ntilde;a
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <!--<a class="btn btn-success btn-lg btn-shadow" href="javascript:void(0);" onclick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'register\', 0)">Crear cuenta</a>-->
                                                            <button type="button" id="btnEnvio" class="btn btn-primary btn-lg btn-shadow">Iniciar sesi&oacute;n</button>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">

                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>';
                    }
                break;
                case 'config':
                    $optCiudades = '<option value="0">SELECCIONE UNA CIUDAD</option>';
                    $idCity = 462;
                    $idEdo = 12;

                    //DATOS DE LA EMPRESA
                    liberar_bd();
                    $selectDatosEmpresa = '  SELECT
                                                 datEmp.idCity AS idCiudad,
                                                 city.nombre_ciudades AS nombreCity,
                                                 city.id_estados AS idEdo,
                                                 edo.nombre_estados AS nombreEdo,
                                                 datEmp.id_regimen_fiscal AS idRegimen,
                                                 regimen_fiscal.clave_regimen_fiscal AS claveRegimen,
                                                 regimen_fiscal.descripcion_regimen_fiscal AS txtRegimen,
                                                 datEmp.nombre_empresa AS nombreEmp,
                                                 datEmp.razon_datos_empresa AS razon,
                                                 datEmp.rfc_datos_empresa AS rfc,
                                                 datEmp.domicilio_datos_empresa AS domicilio,
                                                 datEmp.telefono_datos_empresa AS telefono,
                                                 datEmp.correo_datos_empresa AS correo,
                                                 datEmp.logo_datos_empresa AS logo,
                                                 datEmp.calle_datos_empresa AS calle,
                                                 datEmp.numInt_datos_empresa AS numInt,
                                                 datEmp.numExt_datos_empresa AS numExt,
                                                 datEmp.colonia_datos_empresa AS colonia,
                                                 datEmp.cp_datos_empresa AS cp,
                                                 datEmp.url_cer_datos_empresa AS urlCer,
                                                 datEmp.url_key_datos_empresa AS urlKey,
                                                 datEmp.cp_expide_datos_empresa AS cpExpide,
                                                 datEmp.passSellos_datos_empresa AS passSellos,
                                                 datEmp.baseCer_datos_empresa AS base64cerForm,
                                                 datEmp.baseKey_datos_empresa AS base64keyForm,
                                                 datEmp.serie_datos_empresa AS serie,
                                                 datEmp.folio_datos_empresa AS folio
                                            FROM datos_empresa AS datEmp
                                            LEFT JOIN ciudades AS city ON datEmp.idCity = city.id_ciudades
                                            LEFT JOIN estados AS edo ON city.id_ciudades = edo.id_estados
                                            LEFT JOIN regimen_fiscal ON datEmp.id_regimen_fiscal = regimen_fiscal.id_regimen_fiscal
                                            WHERE datEmp.id_datos_empresa = 1';

                    $datosEmpresa = consulta($selectDatosEmpresa);
                    $datEmp = siguiente_registro($datosEmpresa);
                    $idRegimen = $datEmp["idRegimen"];

                    if($datEmp["idEdo"] != 0)
                        $idEdo = $datEmp["idEdo"];

                    if($datEmp["idCiudad"] != 0)
                        $idCity = $datEmp["idCiudad"];

                    $nombre = utf8_convert($datEmp["nombreEmp"]);
                    $direccion = utf8_convert($datEmp["domicilio"]);
                    $telefono = utf8_convert($datEmp["telefono"]);
                    $email = utf8_convert($datEmp["correo"]);
                    $rfc = utf8_convert($datEmp["rfc"]);
                    $razon = utf8_convert($datEmp["razon"]);
                    $calle = utf8_convert($datEmp["calle"]);
                    $numInt = utf8_convert($datEmp["numInt"]);
                    $numExt = utf8_convert($datEmp["numExt"]);
                    $colonia = utf8_convert($datEmp["colonia"]);
                    $cp = $datEmp["cp"];
                    $passSellos = utf8_convert($datEmp["passSellos"]);
                    $cpExpide = $datEmp["cpExpide"];
                    $base64cerForm = $datEmp["base64cerForm"];
                    $base64keyForm = $datEmp["base64keyForm"];
                    $serie = $datEmp["serie"];
                    $folio = $datEmp["folio"];

                    if($datEmp["logo"] != "")
                    {
                        $imgActual = '	<div class="form-group col-md-3">
                                            <label>Logo Actual</label>
                                            <div class="row gallery">
                                                <div class="col-12">
                                                    <img class="img-fluid" src="sistema/imagenes/empresa/'.$datEmp["logo"].'">
                                                </div>
                                            </div>
                                        </div>';
                    }

                    $btnCer = $btnKey = '<button type="button" class="btn btn-primary mb-1" disabled="">Sin Archivo</button>';
                    if($datEmp["urlCer"] != "")
                        $btnCer = '<a class="btn btn-primary mb-1" href="sistema/imagenes/empresa/'.$datEmp["urlCer"].'" download>Archivo .cer</a>';

                    if($datEmp["urlKey"] != "")
                        $btnKey = '<a class="btn btn-primary mb-1" href="sistema/imagenes/empresa/'.$datEmp["urlKey"].'" download>Archivo .key</a>';

                    //LISTA DE REGIMENES
                    $optRegimenes = '<option value="0">SELECCIONE UN R&Eacute;GIMEN FISCAL</option>';
                    liberar_bd();
                    $selectRegimenes = 'CALL sp_sistema_select_regimen_fiscal();';
                    $regimenes = consulta($selectRegimenes);
                    while($reg = siguiente_registro($regimenes))
                    {
                        $selRegimen = '';
                        if($idRegimen == $reg["id"])
                            $selRegimen = 'selected';

                        $optRegimenes.= '<option '.$selRegimen.' data-sat="'.$reg["clave"].'" value="'.$reg["id"].'">['.$reg["clave"].'] '.$reg["nombre"].'</option>';
                    }

                    //LISTA DE ESTADOS
                    $optEstados = '<option value="0">SELECCIONE UN ESTADO</option>';
                    liberar_bd();
                    $selectListaEstados = 'CALL sp_sistema_lista_estados();';
                    $listaEstados = consulta($selectListaEstados);
                    while($edo = siguiente_registro($listaEstados))
                    {
                        $selEdo = '';
                        if($idEdo == $edo["id"])
                            $selEdo = 'selected';

                        $optEstados.='<option '.$selEdo.' value="'.$edo["id"].'">'.utf8_convert($edo["nombre"]).'</option>';
                    }

                    //LISTA DE CIUDADES
                    liberar_bd();
                    $selectListaCiudades = 'CALL sp_sistema_lista_ciudades_edoId('.$idEdo.');';
                    $listaCiudades = consulta($selectListaCiudades);
                    while($city = siguiente_registro($listaCiudades))
                    {
                        $selCity = '';
                        if($idCity == $city["id"])
                            $selCity = 'selected';

                        $optCiudades.='<option '.$selCity.' value="'.$city["id"].'">'.utf8_convert($city["nombre"]).'</option>';
                    }

                    //ULTIMA FACTURAS EXISTENTES
                    liberar_bd();
                    $selectLastFactura = '  SELECT
                                                 fact.id_factura AS id,
                                                 fact.serie_facturama AS serie,
                                                 fact.folio_facturama AS folio,
                                                 fact.talon_folios AS talon
                                            FROM factura AS fact
                                            WHERE fact.estatus_factura = 1
                                            ORDER BY id DESC
                                            LIMIT 1;';

                    $lastFactura = consulta($selectLastFactura);
                    $ctaLastFactura = cuenta_registros($lastFactura);
                    if($ctaLastFactura == 0)
                    {
                        $divSerieFolio = '  <label class="form-group has-float-label col-md-3">
                                                <input id="oldSerie" type="hidden" readonly name="oldSerie" class="form-control" value="'.$serie.'">
                                                <input id="serie" type="text" name="serie" class="form-control" value="'.$serie.'">
                                                <span>Serie:</span>
                                            </label>
                                            <label class="form-group has-float-label col-md-3">
                                               <input id="oldFolio" type="hidden" readonly name="oldFolio" class="form-control" value="'.$folio.'">
                                                <input id="folio" type="number" name="folio" class="form-control inpInt" value="'.$folio.'">
                                                <span>Folio de comienzo:</span>
                                            </label>';
                    }
                    else
                    {
                        $divSerieFolio = '  <input id="oldSerie" type="hidden" readonly name="oldSerie" value="'.$serie.'">
                                            <input id="serie" type="hidden" readonly name="serie" value="'.$serie.'">
                                            <input id="oldFolio" type="hidden" readonly name="oldFolio" value="'.$folio.'">
                                            <input id="folio" type="hidden" readonly name="folio" value="'.$folio.'">';
                    }

                    $formulario = ' <div class="col-12 mb-4 mx-auto my-auto">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <div class="mb-3">
                                                    <div class="text-zero top-right-button-container">
                                                        <button onclick="formCatalogo(\'divFormCatalogo\', \'admin\', \'inicio\', 0)" type="button" class="btn btn-warning btn-lg top-right-button mr-1 text-dark" style="background-color: #ffd100 !important; border-color: #ffd100  !important;">
                                                            <i class="glyph-icon iconsminds-left"></i> Regresar
                                                        </button>
                                                        <button onclick="actionCatalogo(\'divFormCatalogo\', \'admin\', \'logout\', 0)" type="button" class="btn btn-danger btn-lg top-right-button">
                                                            <i class="glyph-icon simple-icon-logout"></i> Cerrar sesi&oacute;n
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 mb-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-2 font-weight-bold">Datos de la empresa</h5>
                                                                <textarea hidden id="base64cerForm" name="base64cerForm" rows="5">'.$base64cerForm.'</textarea>
                                                                <textarea hidden id="base64keyForm" name="base64keyForm" rows="5">'.$base64keyForm.'</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            '.$imgActual.'
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-md-3">
                                                                <label>Imagen</label>
                                                                <div class="input-group">
                                                                    <div class="custom-file">
                                                                        <input type="file" class="custom-file-input" id="archivo">
                                                                        <label class="custom-file-label" id="lblarchivo" for="archivo">Seleccionar archivo</label>
                                                                    </div>
                                                                    <div class="input-group-append">
                                                                        <button title="Cancelar" type="button" class="btn btn-danger default" onclick="clearFile(\'archivo\', \'#\')"><span class="glyph-icon iconsminds-eraser-2"></span></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control inpAC" id="nombre" name="nombre" value="'.$nombre.'">
                                                                <span>Nombre</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control inpAC" id="direccion" name="direccion" value="'.$direccion.'">
                                                                <span>Direcci&oacute;n</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input maxlength="10" type="text" class="form-control inpAC inpInt" id="telefono" name="telefono" value="'.$telefono.'">
                                                                <span>Tel&eacute;fono/Whatsapp</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control form-controlLower" id="email" name="email" value="'.$email.'" onkeyup="this.value = this.value.toLowerCase();">
                                                                <span>Correo:</span>
                                                            </label>
                                                        </div>
                                                        <div class="separator mt-5 mb-3"></div>
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-4 font-weight-bold">Datos fiscales</h5>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control inpAC" id="rfc" name="rfc" value="'.$rfc.'">
                                                                <span>RFC</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control inpAC" id="razon" name="razon" value="'.$razon.'">
                                                                <span>Razón social</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <select id="idRegimen" name="idRegimen" class="form-control selectForm">
                                                                    '.$optRegimenes.'
                                                                </select>
                                                                <span>Régimen fiscal:</span>
                                                            </label>
                                                        </div>
                                                        <div class="separator mt-5 mb-3"></div>
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-4 font-weight-bold">Direcci&oacute;n fiscal</h5>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control" id="calle" name="calle" value="'.$calle.'">
                                                                <span>Calle:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control" id="numExt" name="numExt" value="'.$numExt.'">
                                                                <span>N&uacute;m. Ext.:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control" id="numInt" name="numInt" value="'.$numInt.'">
                                                                <span>N&uacute;m. Int.:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control" id="colonia" name="colonia" value="'.$colonia.'">
                                                                <span>Colonia:</span>
                                                            </label>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" maxlength="5" class="form-control inpInt" id="cp" name="cp" value="'.$cp.'">
                                                                <span>CP:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <select id="id_estado" name="id_estado" class="form-control selectForm">
                                                                    '.$optEstados.'
                                                                </select>
                                                                <span>Estado:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <select id="id_ciudad" name="id_ciudad" class="form-control selectForm">
                                                                    '.$optCiudades.'
                                                                </select>
                                                                <span>Ciudad:</span>
                                                            </label>
                                                        </div>
                                                        <div class="separator mt-5 mb-3"></div>
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-4 font-weight-bold">Sellos digitales</h5>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-md-3">
                                                                <label>.Cer Actual</label>
                                                                <div class="row">
                                                                    <div class="col-12">'.$btnCer.'</div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label>.Key Actual</label>
                                                                <div class="row">
                                                                    <div class="col-12">'.$btnKey.'</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-md-3">
                                                                <label>Archivo .cer</label>
                                                                <div class="input-group">
                                                                    <div class="custom-file">
                                                                        <input type="file" class="custom-file-input" id="archivo2">
                                                                        <label class="custom-file-label" id="lblarchivo2" for="archivo2">Seleccionar archivo</label>
                                                                    </div>
                                                                    <div class="input-group-append">
                                                                        <button title="Cancelar" type="button" class="btn btn-danger default" onclick="clearFile(\'archivo2\', \'#\')"><span class="glyph-icon iconsminds-eraser-2"></span></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label>Archivo .key</label>
                                                                <div class="input-group">
                                                                    <div class="custom-file">
                                                                        <input type="file" class="custom-file-input" id="archivo3">
                                                                        <label class="custom-file-label" id="lblarchivo3" for="archivo3">Seleccionar archivo</label>
                                                                    </div>
                                                                    <div class="input-group-append">
                                                                        <button title="Cancelar" type="button" class="btn btn-danger default" onclick="clearFile(\'archivo3\', \'#\')"><span class="glyph-icon iconsminds-eraser-2"></span></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-6">
                                                                <input type="password" class="form-control inpAC" id="passSellos" name="passSellos" value="'.$passSellos.'">
                                                                <span>Contrase&ntilde;a de los sellos</span>
                                                            </label>
                                                        </div>
                                                        <div class="separator mt-5 mb-3"></div>
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-4 font-weight-bold">Informaci&oacute;n API Facturama</h5>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" maxlength="5" class="form-control inpInt" id="cpExpide" name="cpExpide" value="'.$cpExpide.'">
                                                                <span>CP. del lugar de expedici&oacute;n:</span>
                                                            </label>
                                                            '.$divSerieFolio.'
                                                        </div>
                                                        <div class="btn-toolbar justify-content-end">
                                                            <button type="button" class="btn btn-dark d-block mt-3" onClick="actionIntoPage(\'\', \''.$_POST["catTipo"].'\', \''.$_POST["form"].'\', '.$_POST["idElem"].')">Guardar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>';
                break;
                case 'users':
                    $txtForm = 'Usuarios';
                    $txtAccion = "Catálogo";

                    //PREMISOS DE ACCIONES
                    liberar_bd();
                    $selectPermisosAcciones = 'CALL sp_sistema_select_permisos_acciones_usuario_modulo('.$_SESSION["idUser"].', 11702);';
                    $permisosAcciones = consulta($selectPermisosAcciones);
                    while($acciones = siguiente_registro($permisosAcciones))
                    {
                        switch(utf8_convert($acciones["accion"]))
                        {
                            case 'Alta':$btnAlta = true;break;
                        }
                    }

                    //LISTA DE PERFILES
                    $optPerf = '';
                    liberar_bd();
                    $selectPerfiles = "CALL sp_sistema_lista_perfiles();";
                    $perfiles = consulta($selectPerfiles);
                    while($per = siguiente_registro($perfiles))
                    {
                        if($per["id"] != 1 && $per["id"] != 3 && $per["id"] != 4)
                            $optPerf .= '<option value="'.$per["id"].'">'.utf8_convert($per["nombre"]).'</option>';
                    }

                    $formulario = ' <div class="col-12 mb-4 mx-auto my-auto">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <div class="mb-3">
                                                    <div class="text-zero top-right-button-container">
                                                        <button onclick="formCatalogo(\'divFormCatalogo\', \'admin\', \'inicio\', 0)" type="button" class="btn btn-warning btn-lg top-right-button mr-1 text-dark" style="background-color: #ffd100 !important; border-color: #ffd100  !important;">
                                                            <i class="glyph-icon iconsminds-left"></i> Regresar
                                                        </button>
                                                        <button onclick="actionCatalogo(\'divFormCatalogo\', \'admin\', \'logout\', 0)" type="button" class="btn btn-danger btn-lg top-right-button">
                                                            <i class="glyph-icon simple-icon-logout"></i> Cerrar sesi&oacute;n
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row divCatFil">
                                            <div class="col-12">
                                                <div class="row divHead" id="divHead"></div>
                                                <div class="card mb-3">
                                                    <div class="card-body">
                                                        <div class="float-left">
                                                            <div class="d-inline-block">
                                                                <h5 class="d-inline font-weight-bold">Acciones</h5>
                                                            </div>
                                                        </div>
                                                        <div class="btn-group float-right">';

                                                        if($btnAlta)
                                                            $formulario.= '<button class="btn btn-primary ml-1 mb-1" type="button" title="Nuevo Usuario" onclick="formCatalogo(\'divFormCatalogo\', \''.$_POST["form"].'\', \'new\', 0)">
                                                                                Nuevo Usuario
                                                                            </button>';

                    $formulario.= '                     </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row divCatalogo"></div>
                                    </div>';
                break;
                case 'login':
                    $formulario = ' <div class="col-12 col-md-6 mx-auto my-auto">
                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <div class="mb-3">
                                                    <div class="text-zero top-right-button-container">
                                                        <button onclick="formCatalogo(\'divFormCatalogo\', \'admin\', \'inicio\', 0)" type="button" class="btn btn-warning btn-lg top-right-button mr-1 text-dark" style="background-color: #ffd100 !important; border-color: #ffd100  !important;">
                                                            <i class="glyph-icon iconsminds-left"></i> Regresar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card auth-card">
                                            <div class="form-side">
                                                <form id="frmAcceso" name="frmAcceso" method="post" action="./">
                                                    <div class="alert alert-success alert-dismissable" id="alertSuccess" style="display: none;">
                                                        <button type="button" class="close" data-hide="alertSuccess">×</button>
                                                        <i class="fa fa-check pr10"></i>
                                                        <span id="txtAlertSuccess"></span>
                                                    </div>
                                                    <div class="alert alert-danger alert-dismissable" id="alertDanger" style="display: none;">
                                                        <button type="button" class="close" data-hide="alertDanger">×</button>
                                                        <i class="fa fa-remove pr10"></i>
                                                        <span id="txtAlertDanger"></span>
                                                    </div>
                                                    <label class="form-group has-float-label mb-4">
                                                        <input name="txtUsuario" id="txtUsuario" class="form-control" />
                                                        <span>Usuario</span>
                                                    </label>
                                                    <div class="special-alerts">
                                                        <div class="alert alert-dark light alert-dismissable" id="alertUsuario" style="display: none;">
                                                            <button type="button" class="close" data-hide="alertUsuario">×</button>
                                                            <i class="fa fa-warning pr10"></i>
                                                            Capture su usuario
                                                        </div>
                                                    </div>
                                                    <label class="form-group has-float-label mb-4">
                                                        <input name="txtPassword" id="txtPassword" class="form-control" type="password" placeholder="" />
                                                        <span>Contrase&ntilde;a</span>
                                                    </label>
                                                    <div class="special-alerts">
                                                        <div class="alert alert-dark light alert-dismissable" id="alertPassword" style="display: none;">
                                                            <button type="button" class="close" data-hide="alertPassword">×</button>
                                                            <i class="fa fa-warning pr10"></i>
                                                            Capture la contrase&ntilde;a
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <a class="btn btn-success btn-lg btn-shadow" href="javascript:void(0);" onclick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'register\', 0)">Crear cuenta</a>
                                                        <button type="button" id="btnEnvio" class="btn btn-primary btn-lg btn-shadow">Iniciar sesi&oacute;n</button>
                                                    </div>
                                                    <div class="row text-justify">
                                                        <div class="col-12 col-md-12 pt-3">
                                                            <p>SI AUN NO ERES USUARIO DALE CLICK EN CREAR CUENTA, REGISTRATE Y UNA VEZ QUE EL SISTEMA VALIDE TUS DATOS PODRAS INGRESAR AL PORTAL</p>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">

                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>';
                break;
                case 'customers':
                    $txtForm = 'Clientes';
                    $txtAccion = "Catálogo";

                    $formulario = ' <div class="col-12 mb-4 mx-auto my-auto">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <div class="mb-3">
                                                    <div class="text-zero top-right-button-container">
                                                        <button onclick="formCatalogo(\'divFormCatalogo\', \'admin\', \'inicio\', 0)" type="button" class="btn btn-warning btn-lg top-right-button mr-1 text-dark" style="background-color: #ffd100 !important; border-color: #ffd100  !important;">
                                                            <i class="glyph-icon iconsminds-left"></i> Regresar
                                                        </button>
                                                        <button onclick="actionCatalogo(\'divFormCatalogo\', \'admin\', \'logout\', 0)" type="button" class="btn btn-danger btn-lg top-right-button">
                                                            <i class="glyph-icon simple-icon-logout"></i> Cerrar sesi&oacute;n
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row divFormCatalogo"></div>
                                        <!--<div class="row divCatFil">
                                            <div class="col-12">
                                                <div class="card mb-4">
                                                    <div class="card-body">
                                                        <div class="float-left">
                                                            <div class="d-inline-block">
                                                                <h5 class="d-inline font-weight-bold">Acciones</h5>
                                                            </div>
                                                        </div>
                                                        <div class="btn-group float-right"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>-->
                                        <div class="row divCatalogo"></div>
                                    </div>';
                break;
                case 'products':
                    $txtForm = 'Productos';
                    $txtAccion = "Catálogo";

                    $formulario = ' <div class="col-12 mb-4 mx-auto my-auto">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <div class="mb-3">
                                                    <div class="text-zero top-right-button-container">
                                                        <button onclick="formCatalogo(\'divFormCatalogo\', \'admin\', \'inicio\', 0)" type="button" class="btn btn-warning btn-lg top-right-button mr-1 text-dark" style="background-color: #ffd100 !important; border-color: #ffd100  !important;">
                                                            <i class="glyph-icon iconsminds-left"></i> Regresar
                                                        </button>
                                                        <button onclick="actionCatalogo(\'divFormCatalogo\', \'products\', \'chktc\', 0)" type="button" class="btn btn-success btn-lg top-right-button mr-1">
                                                            <i class="glyph-icon iconsminds-left"></i> Cambiar Tasa Cero
                                                        </button>
                                                        <button onclick="actionCatalogo(\'divFormCatalogo\', \'admin\', \'logout\', 0)" type="button" class="btn btn-danger btn-lg top-right-button">
                                                            <i class="glyph-icon simple-icon-logout"></i> Cerrar sesi&oacute;n
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row divFormCatalogo"></div>
                                        <!--<div class="row divCatFil">
                                            <div class="col-12">
                                                <div class="card mb-4">
                                                    <div class="card-body">
                                                        <div class="float-left">
                                                            <div class="d-inline-block">
                                                                <h5 class="d-inline font-weight-bold">Acciones</h5>
                                                            </div>
                                                        </div>
                                                        <div class="btn-group float-right"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>-->
                                        <div class="row divCatalogo"></div>
                                    </div>';
                break;
                case 'sales':
                    $txtForm = 'Reporte de Facturas';
                    $txtAccion = "Reporte";

                    $fechaIniFormat = addRangeDate(date("Y-m-d"), "-", 1, "month");
                    $fechaIniDoc = $fechaIniFormat." 00:00:00";
                    $fechaFinFormat = date('Y-m-d');
                    $fechaFinDoc = $fechaFinFormat." 23:59:59";
                    $fechaReporte = normalize_date_filtro($fechaIniFormat).' - '.normalize_date_filtro($fechaFinFormat);

                    //DATOS DE LA EMPRESA
                    liberar_bd();
                    $selectDatosEmpresa = '  SELECT
                                                 datEmp.rfc_datos_empresa AS rfc,
                                                 datEmp.passSellos_datos_empresa AS passSellos,
                                                 datEmp.baseCer_datos_empresa AS base64cerForm,
                                                 datEmp.baseKey_datos_empresa AS base64keyForm
                                            FROM datos_empresa AS datEmp
                                            WHERE datEmp.id_datos_empresa = 1';

                    $datosEmpresa = consulta($selectDatosEmpresa);
                    $datEmp = siguiente_registro($datosEmpresa);

                    $formulario = ' <div class="col-12 mb-4 mx-auto my-auto">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <div class="mb-3">
                                                    <div class="text-zero top-right-button-container">
                                                        <button onclick="formCatalogo(\'divFormCatalogo\', \'admin\', \'inicio\', 0)" type="button" class="btn btn-warning btn-lg top-right-button mr-1 text-dark" style="background-color: #ffd100 !important; border-color: #ffd100  !important;">
                                                            <i class="glyph-icon iconsminds-left"></i> Regresar
                                                        </button>
                                                        <button onclick="actionCatalogo(\'divFormCatalogo\', \'admin\', \'logout\', 0)" type="button" class="btn btn-danger btn-lg top-right-button">
                                                            <i class="glyph-icon simple-icon-logout"></i> Cerrar sesi&oacute;n
                                                        </button>
                                                        <input type="hidden" id="rfcCsd" name="rfcCsd" value="'.$datEmp["rfc"].'">
                                                        <textarea hidden id="base64cer" name="base64cer">'.$datEmp["base64cerForm"].'</textarea>
                                                        <textarea hidden id="base64key" name="base64key">'.$datEmp["base64keyForm"].'</textarea>
                                                        <input type="hidden" id="passSellos" name="passSellos" value="'.$datEmp["passSellos"].'">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row divFormPrint"></div>
                                        <div class="row divFormCatalogo"></div>
                                        <div class="row divCatFil">
                                            <div class="col-12">
                                                <div class="card mb-4">
                                                    <div class="card-body">
                                                        <div class="float-left">
                                                            <div class="d-inline-block">
                                                                <h5 class="d-inline font-weight-bold">Filtro</h5>
                                                            </div>
                                                        </div>
                                                        <div class="btn-group float-right">
                                                            <button type="button" class="btn btn-outline-primary btn-xs ml-1" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                                                <span aria-hidden="true"><i class="iconsminds-filter-2"></i></span>
                                                            </button>
                                                        </div>
                                                        <div class="pt-5 collapse" id="collapseFilter">
                                                            <div class="p-4 border mt-4">
                                                                <div class="form-row">
                                                                     <label class="form-group has-float-label col-md-4">
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend">
                                                                                <div class="input-group-text"><i class="glyph-icon simple-icon-calendar"></i></div>
                                                                            </div>
                                                                            <input type="text" class="form-control time maskedTime fechaReporte" name="fechaReporte" autocomplete="off" id="fechaReporte" value="'.$fechaReporte.'">
                                                                            <div class="input-group-append">
                                                                                <button class="btn btn-danger default" type="button" onclick="clearValue(\'fechaReporte\', \'#\')">
                                                                                   <span class="glyph-icon iconsminds-eraser-2"></span>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                        <span>Fecha de generaci&oacute;n</span>
                                                                    </label>
                                                                    <label class="form-group has-float-label col-md-4">
                                                                        <select id="idSitFil" name="idSitFil" class="form-control" multiple="multiple" data-style="btn-secondary">
                                                                            <option selected value="1">FACTURADA</option>
                                                                            <option selected value="2">PENDIENTE</option>
                                                                        </select>
                                                                        <span>Estatus</span>
                                                                    </label>
                                                                </div>
                                                                <div class="btn-toolbar justify-content-end">
                                                                    <button type="button" class="btn btn-dark btn-xs d-block mt-3" onclick="cargaCatalogo(\'divCatalogo\', \''.$_POST["form"].'\', 0)">Buscar</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row divCatalogo"></div>
                                    </div>';
                break;
            }
        break;
        case 'users':
            switch($_POST["form"])
            {
                case 'new':
                case 'edit':
                    $txtAccion = "Formulario Usuario";
                    $divUsRes = $listAdmin = $listPromo = 'style="display:none;"';
                    $arrayRedes = array();
                    $optCiudades = '<option value="0">SELECCIONE UNA CIUDAD</option>';
                    $idCity = 462;
                    $idEdo = 12;

                    if($_POST["idElem"] != 0)
                    {
                        $idUser = $_POST["idElem"];
                        liberar_bd();
						$selectUsuarioId = "CALL sp_sistema_select_usuario_id(".$idUser.");";
						$usuarioId = consulta($selectUsuarioId);
						$user = siguiente_registro($usuarioId);
						$nomUser = utf8_convert($user["nombre"]);
						$aP = utf8_convert($user["aP"]);
						$aM = utf8_convert($user["aM"]);
						$logUser = utf8_convert($user["login"]);
						$idPerfil = $user["idPerfil"];
                        if($idPerfil != 6)
                        {
                            $divUsRes = '';
                            if($idPerfil == 2)
                                $listAdmin = '';
                            elseif($idPerfil == 5)
                                $listPromo = '';
                        }

						$idUR = $user["idUR"];
						$alertPass = '  <div class="form-row">
                                            <div class="alert alert-warning alert-dismissable col-md-12">
                                                <i class="fa fa-warning pr10"></i>
                                                <strong>Dejar ambos campos en blanco para no modificar la contrase&ntilde;a</strong>
                                            </div>
                                        </div>';

						$txtUsuario = ": ".utf8_convert($user["nombre"]);

						//DATOS USUARIO
						liberar_bd();
						$selectDatUsuario = 'CALL sp_sistema_select_datos_usuario('.$idUser.');';
						$datUsuario = consulta($selectDatUsuario);
						$ctaDatUsuario  =cuenta_registros($datUsuario);
						if($ctaDatUsuario == 0)
						{
							//INSERTAMOS NUEVOS DATOS DEFAULT USUARIO
							liberar_bd();
							$insertDatosUsuario = 'CALL sp_sistema_insert_datos_usuario('.$idUser.', "'.currentDateComplate().'");';
							$insertDatUser = consulta($insertDatosUsuario);

							//DATOS USUARIO
							liberar_bd();
							$selectDatUsuario='CALL sp_sistema_select_datos_usuario('.$idUser.');';
							$datUsuario = consulta($selectDatUsuario);
						}

						$usu = siguiente_registro($datUsuario);
						$email = utf8_convert($usu["correo"]);
						$telefono = $usu["telefono"];
						$calle = utf8_convert($usu["calle"]);
						$numExt = utf8_convert($usu["numExt"]);
						$numInt = utf8_convert($usu["numInt"]);
						$colonia = utf8_convert($usu["colonia"]);
						$cp = '';
						if($usu["cp"] != 0)
							$cp = $usu["cp"];

						$fechaNat = normalize_date_filtro($usu["cumple"]);
						if($usu["cumple"] == "0000-00-00")
							$fechaNat = date("d/m/Y");

						$idCity = $usu["idCity"];
						$idEdo = $usu["idEdo"];

						if($usu["imagen"] != "")
						{
							$typeImg = 1;
							$imgActual = '	<div class="form-group col-md-3">
												<label>Imagen Actual</label>
												<div class="row gallery">
													<div class="col-12">
														<img class="img-fluid" src="sistema/imagenes/usuarios/'.$usu["imagen"].'">
													</div>
												</div>
											</div>';
						}

                        //LISTA DE REDES ACTUALES
                        liberar_bd();
                        $selectRedesUsuario = 'CALL sp_sistema_select_redes_usuario('.$idUser.');';
                        $redesUsuario = consulta($selectRedesUsuario);
                        while($redUser = siguiente_registro($redesUsuario))
                        {
                            $data = array('idRed' => $redUser["idRed"], 'valor' => $redUser["valRed"]);
                            array_push($arrayRedes, $data);
                        }
                    }

                    //LISTA DE ESTADOS
                    $optEstados = '<option value="0">SELECCIONE UN ESTADO</option>';
                    liberar_bd();
                    $selectListaEstados = 'CALL sp_sistema_lista_estados();';
                    $listaEstados = consulta($selectListaEstados);
                    while($edo = siguiente_registro($listaEstados))
                    {
                        $selEdo = '';
                        if($idEdo == $edo["id"])
                            $selEdo = 'selected';

                        $optEstados.='<option '.$selEdo.' value="'.$edo["id"].'">'.utf8_convert($edo["nombre"]).'</option>';
                    }

                    //LISTA DE CIUDADES
                    liberar_bd();
                    $selectListaCiudades = 'CALL sp_sistema_lista_ciudades_edoId('.$idEdo.');';
                    $listaCiudades = consulta($selectListaCiudades);
                    while($city = siguiente_registro($listaCiudades))
                    {
                        $selCity = '';
                        if($idCity == $city["id"])
                            $selCity = 'selected';

                        $optCiudades.='<option '.$selCity.' value="'.$city["id"].'">'.utf8_convert($city["nombre"]).'</option>';
                    }

                     //LISTA DE PERFILES
                    /*$optPerfiles = '<option value="0">SELECCIONE EL PERFIL</option>';
                    liberar_bd();
                    $selectPerfil = "CALL sp_sistema_lista_perfiles();";
                    $perfiles = consulta($selectPerfil);
                    while($per = siguiente_registro($perfiles))
                    {
                        if($per["id"] != 1 && $per["id"] != 3 && $per["id"] != 4)
                        {
                            $selPerfil = '';
                            if($idPerfil == $per["id"])
                                $selPerfil = 'selected';

                            $optPerfiles.= '<option '.$selPerfil.' value="'.$per["id"].'">'.utf8_convert($per["nombre"]).'</option>';
                        }
                    }*/

                    /*$optRespAdmin = $optRespPromo = '<option value="0">SELECCIONE UN RESPONSABLE</option>';
                    //LISTA DE USUARIOS ADMIN
                    liberar_bd();
                    $selectListaRespAdmin = 'CALL sp_sistema_select_lista_usuarios_perfil(6);';
                    $listaRespAdmin = consulta($selectListaRespAdmin);
                    while($respAdmin = siguiente_registro($listaRespAdmin))
                    {
                        if($respAdmin["id"] != $idUser)
                        {
                            $selResp = '';
                            if($idUR == $respAdmin["id"])
                                $selResp = 'selected';
                            elseif($respAdmin["id"] == $_SESSION["idUser"])
                                $selResp = 'selected';

                            $optRespAdmin.='<option '.$selResp.' value="'.$respAdmin["id"].'">'.utf8_convert($respAdmin["nombre"]).'</option>';
                        }
                    }*/

                    /*//LISTA USUARIOS PROMOTORES
                    liberar_bd();
                    $selectListaRespPromo = 'CALL sp_sistema_select_lista_usuarios_perfil(2);';
                    $listaRespPromo = consulta($selectListaRespPromo);
                    while($respPromo = siguiente_registro($listaRespPromo))
                    {
                        if($respPromo["id"] != $idUser)
                        {
                            $selResp = '';
                            if($idUR == $respPromo["id"])
                                $selResp = 'selected';
                            elseif($respPromo["id"] == $_SESSION["idUser"])
                                $selResp = 'selected';

                            $optRespPromo.='<option '.$selResp.' value="'.$respPromo["id"].'">'.utf8_convert($respPromo["nombre"]).'</option>';
                        }
                    }*/

                    //LISTA DE REDES SOCIALES
                   /* $divRedes = '';
                    liberar_bd();
                    $selectListaRedes = 'CALL sp_sistema_selectl_lista_redes_sociales();';
                    $listaRedes = consulta($selectListaRedes);
                    while($red = siguiente_registro($listaRedes))
                    {
                        $icono = '<i class="'.$red["icono"].'"></i>';
                        if($red["id"] == 5)
                            $icono = '<img src="sistema/imagenes/empresa/tiktok_icon_197942.png" class="iconoTikTok">';

                        $valor = '';
                        $valRed = multiSearch($arrayRedes, array('idRed' => $red["id"]));
                        $countRed = count($valRed);
                        if($countRed != 0)
                            $valor = utf8_encode(array_column($valRed, 'valor')[0]);

                        $divRedes.= '   <label class="form-group has-float-label col-md-3" id="red'.$red["id"].'">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">'.$icono.'</div>
                                                </div>
                                                <input data-tipo="'.$red["id"].'" type="text" class="form-control valRed" id="valRed'.$red["id"].'" name="valRed[]" value="'.$valor.'">
                                            </div>
                                            <span>Cta. '.utf8_convert($red["tipo"]).'</span>
                                        </label>';
                    }*/

                    //SECCIONES
                    liberar_bd();
                    $selectModulosPadre = 'CALL sp_sistema_select_lista_modulos_padre();';
                    $modulosPadre = consulta($selectModulosPadre);

                    //REVISAR LOS PERMISOS CONCEDIDOS
                    liberar_bd();
                    $selectPermisosModulos = 'CALL sp_sistema_select_permisos_usuarios_modulos('.$idUser.');';
                    $permisosModulos = consulta($selectPermisosModulos);

                    //PREMISOS DE ACCIONES
                    liberar_bd();
                    $selectPermisosAcciones = 'CALL sp_sistema_select_permisos_acciones_usuario('.$idUser.')';
                    $permisosAcciones = consulta($selectPermisosAcciones);

                    $divPermisos = '';
                    while($modulo = siguiente_registro($modulosPadre))
                    {
                        $checkedParent = '';
                        while($p = siguiente_registro($permisosModulos))
                        {
                            if($p["id_modulo"] == $modulo["id_modulo"])
                                $checkedParent = ' checked="checked" ';
                        }
                        mysqli_data_seek($permisosModulos,0);

                        $divPermisos.='	<div class="col-lg-6 col-sm-12 mb-4">
                                            <div class="card mb-4">
                                                <div class="card-body">
                                                    <div class="float-left">
                                                        <div class="d-inline-block">
                                                            <h6 class="d-inline font-weight-bold color-theme-1">
                                                                <input class="inpMod" '.$checkedParent.' data-tipo="1" type="checkbox" name="modulo_'.$modulo['id_modulo'].'" id="modulo_'.$modulo['id_modulo'].'" onclick="checar_submodulos(this);" value="ok">
                                                                '.utf8_convert($modulo['nombre_modulo']).'
                                                            </h6>
                                                        </div>
                                                    </div>
                                                    <div class="btn-group float-right">
                                                        <button type="button" class="btn btn-outline-primary mb-1 " data-toggle="collapse" data-target="#collapsein'.$modulo['id_modulo'].'" aria-expanded="false" aria-controls="collapsein'.$modulo['id_modulo'].'">
                                                            <span aria-hidden="true"><i class="simple-icon-arrow-down"></i></span>
                                                        </button>
                                                    </div>
                                                    <div class="pt-5 collapse" id="collapsein'.$modulo['id_modulo'].'">
                                                        <div class="scroll divPermisos">';
                                                            //SUBMODULOS HIJO
                                                            liberar_bd();
                                                            $selectModulosHijo = 'CALL sp_sistema_select_modulos_hijo('.$modulo["id_modulo"].')';
                                                            $modulosHijo = consulta($selectModulosHijo);

                                                            while($subMod = siguiente_registro($modulosHijo))
                                                            {
                                                                $checkedSon = '';
                                                                while($p = siguiente_registro($permisosModulos))
                                                                {
                                                                    if($p["id_modulo"] == $subMod["id_modulo"])
                                                                        $checkedSon = ' checked="checked" ';
                                                                }
                                                                mysqli_data_seek($permisosModulos,0);

                                                                $divPermisos.= '<div class="card mb-4">
                                                                                    <div class="card-body">
                                                                                        <div class="float-left">
                                                                                            <div class="d-inline-block">
                                                                                                <h6 class="d-inline font-weight-bold color-theme-2">
                                                                                                    <input class="inpMod" data-tipo="2" '.$checkedSon.' type="checkbox" name="modulo_'.$subMod['id_modulo'].'" id="modulo_'.$modulo['id_modulo'].'_'.$subMod['id_modulo'].'" onclick="checa_padre(this);" value="ok">
                                                                                                    '.utf8_convert($subMod['nombre_modulo']).'
                                                                                                </h6>
                                                                                            </div>
                                                                                        </div>';
                                                                                        //CHECAMOS SI TIENE NIETOS
                                                                                        liberar_bd();
                                                                                        $selectModulosNietos = 'CALL sp_sistema_select_modulos_hijo('.$subMod["id_modulo"].')';
                                                                                        $modulosNietos = consulta($selectModulosNietos);
                                                                                        $ctaModulosNietos = cuenta_registros($modulosNietos);

                                                                                        if($ctaModulosNietos != 0)
                                                                                        {
                                                                                            $divPermisos.= '<div class="btn-group float-right">
                                                                                                                <button type="button" class="btn btn-outline-warning mb-1 " data-toggle="collapse" data-target="#collapsein'.$subMod['id_modulo'].'" aria-expanded="false" aria-controls="collapsein'.$subMod['id_modulo'].'">
                                                                                                                    <span aria-hidden="true"><i class="simple-icon-arrow-down"></i></span>
                                                                                                                </button>
                                                                                                            </div>
                                                                                                            <div class="pt-5 collapse" id="collapsein'.$subMod['id_modulo'].'">';
                                                                                                                while($nietoMod = siguiente_registro($modulosNietos))
                                                                                                                {
                                                                                                                    $checkedParent = '';
                                                                                                                    while($p = siguiente_registro($permisosModulos))
                                                                                                                    {
                                                                                                                        if($p["id_modulo"] == $nietoMod["id_modulo"])
                                                                                                                            $checkedParent = ' checked="checked" ';
                                                                                                                    }
                                                                                                                    mysqli_data_seek($permisosModulos,0);

                                                                                                                    $divPermisos.=' <div class="card mb-4">
                                                                                                                                        <div class="card-body">
                                                                                                                                            <div class="float-left">
                                                                                                                                                <div class="d-inline-block">
                                                                                                                                                    <h7 class="d-inline font-weight-bold color-theme-3">
                                                                                                                                                        <input class="inpMod" data-tipo="3" '.$checkedParent.' type="checkbox" name="modulo_'.$nietoMod['id_modulo'].'" id="modulo_'.$modulo['id_modulo'].'_'.$subMod['id_modulo'].'_'.$nietoMod['id_modulo'].'" onclick="checa_padre(this);" value="ok">
                                                                                                                                                        '.utf8_convert($nietoMod['nombre_modulo']).'
                                                                                                                                                    </h7>
                                                                                                                                                </div>
                                                                                                                                            </div>';
                                                                                                                                            //ACCIONES DEL MODULO
                                                                                                                                            liberar_bd();
                                                                                                                                            $selectAccionesModulo = 'CALL sp_sistem_select_acciones_modulo('.$nietoMod["id_modulo"].');';
                                                                                                                                            $accionesModulo = consulta($selectAccionesModulo);
                                                                                                                                            $ctaAccionesModulo = cuenta_registros($accionesModulo);
                                                                                                                                            if($ctaAccionesModulo != 0)
                                                                                                                                            {
                                                                                                                                                $divPermisos.= '<div class="btn-group float-right">
                                                                                                                                                                    <button type="button" class="btn btn-outline-danger mb-1 " data-toggle="collapse" data-target="#collapseiny'.$nietoMod['id_modulo'].'" aria-expanded="false" aria-controls="collapseiny'.$nietoMod['id_modulo'].'">
                                                                                                                                                                        <span aria-hidden="true"><i class="simple-icon-arrow-down"></i></span>
                                                                                                                                                                    </button>
                                                                                                                                                                </div>
                                                                                                                                                                <div class="pt-5 collapse" id="collapseiny'.$nietoMod['id_modulo'].'">';
                                                                                                                                                                while($acciones = siguiente_registro($accionesModulo))
                                                                                                                                                                {
                                                                                                                                                                    $checkedAccion = '';
                                                                                                                                                                    while($pA = siguiente_registro($permisosAcciones))
                                                                                                                                                                    {
                                                                                                                                                                        if($pA["id_acciones"] == $acciones["id_acciones"])
                                                                                                                                                                            $checkedAccion = ' checked="checked" ';
                                                                                                                                                                    }
                                                                                                                                                                    mysqli_data_seek($permisosAcciones,0);

                                                                                                                                                                    $divPermisos.='<div class="d-flex flex-row mb-3 pb-3 border-bottom color-theme-5">
                                                                                                                                                                                      <input class="inpMod" data-tipo="4" '.$checkedAccion.' type="checkbox" name="accion_'.$acciones['id_acciones'].'" id="modulo_'.$modulo['id_modulo'].'_'.$subMod['id_modulo'].'_'.$nietoMod['id_modulo'].'_'.$acciones['id_acciones'].'" value="ok" onclick="checa_padre(this);">
                                                                                                                                                                                      <span class="pl-3">'.utf8_convert($acciones['nombre_acciones']).'</span>
                                                                                                                                                                                   </div>';
                                                                                                                                                                }
                                                                                                                                                $divPermisos.= '</div>';
                                                                                                                                            }
                                                                                                                                            else
                                                                                                                                            {
                                                                                                                                                //CHECAMOS SI TIENE BISNIETOS
                                                                                                                                                liberar_bd();
                                                                                                                                                $selectModulosBisNietos = 'CALL sp_sistema_select_modulos_hijo('.$nietoMod["id_modulo"].')';
                                                                                                                                                $modulosBisNietos = consulta($selectModulosBisNietos);
                                                                                                                                                $ctaModulosBisNietos = cuenta_registros($modulosBisNietos);

                                                                                                                                                if($ctaModulosBisNietos != 0)
                                                                                                                                                {
                                                                                                                                                    $divPermisos.= '<div class="btn-group float-right">
                                                                                                                                                                        <button type="button" class="btn btn-outline-danger mb-1 " data-toggle="collapse" data-target="#collapsein'.$nietoMod['id_modulo'].'" aria-expanded="false" aria-controls="collapsein'.$nietoMod['id_modulo'].'">
                                                                                                                                                                            <span aria-hidden="true"><i class="simple-icon-arrow-down"></i></span>
                                                                                                                                                                        </button>
                                                                                                                                                                    </div>
                                                                                                                                                                    <div class="pt-5 collapse" id="collapsein'.$nietoMod['id_modulo'].'">';
                                                                                                                                                                        while($bisNietoMod = siguiente_registro($modulosBisNietos))
                                                                                                                                                                        {
                                                                                                                                                                            $checkedParent = '';
                                                                                                                                                                            while($p = siguiente_registro($permisosModulos))
                                                                                                                                                                            {
                                                                                                                                                                                if($p["id_modulo"] == $bisNietoMod["id_modulo"])
                                                                                                                                                                                    $checkedParent = ' checked="checked" ';
                                                                                                                                                                            }
                                                                                                                                                                            mysqli_data_seek($permisosModulos,0);

                                                                                                                                                                            $divPermisos.=' <div class="card mb-4">
                                                                                                                                                                                                <div class="card-body">
                                                                                                                                                                                                    <div class="float-left">
                                                                                                                                                                                                        <div class="d-inline-block">
                                                                                                                                                                                                            <h7 class="d-inline font-weight-bold color-theme-4">
                                                                                                                                                                                                                <input class="inpMod" data-tipo="9" '.$checkedParent.' type="checkbox" name="modulo_'.$bisNietoMod['id_modulo'].'" id="modulo_'.$modulo['id_modulo'].'_'.$subMod['id_modulo'].'_'.$nietoMod['id_modulo'].'_'.$bisNietoMod['id_modulo'].'" onclick="checa_padre(this);" value="ok">
                                                                                                                                                                                                                '.utf8_convert($bisNietoMod['nombre_modulo']).'
                                                                                                                                                                                                            </h7>
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                    </div>';
                                                                                                                                                                                                    //ACCIONES DEL MODULO
                                                                                                                                                                                                    liberar_bd();
                                                                                                                                                                                                    $selectAccionesModulo = 'CALL sp_sistem_select_acciones_modulo('.$bisNietoMod["id_modulo"].');';
                                                                                                                                                                                                    $accionesModulo = consulta($selectAccionesModulo);
                                                                                                                                                                                                    $ctaAccionesModulo = cuenta_registros($accionesModulo);
                                                                                                                                                                                                    if($ctaAccionesModulo != 0)
                                                                                                                                                                                                    {
                                                                                                                                                                                                        $divPermisos.= '<div class="btn-group float-right">
                                                                                                                                                                                                                            <button type="button" class="btn btn-outline-info mb-1 " data-toggle="collapse" data-target="#collapseiny'.$bisNietoMod['id_modulo'].'" aria-expanded="false" aria-controls="collapseiny'.$bisNietoMod['id_modulo'].'">
                                                                                                                                                                                                                                <span aria-hidden="true"><i class="simple-icon-arrow-down"></i></span>
                                                                                                                                                                                                                            </button>
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                        <div class="pt-5 collapse" id="collapseiny'.$bisNietoMod['id_modulo'].'">';
                                                                                                                                                                                                                        while($acciones = siguiente_registro($accionesModulo))
                                                                                                                                                                                                                        {
                                                                                                                                                                                                                            $checkedAccion = '';
                                                                                                                                                                                                                            while($pA = siguiente_registro($permisosAcciones))
                                                                                                                                                                                                                            {
                                                                                                                                                                                                                                if($pA["id_acciones"] == $acciones["id_acciones"])
                                                                                                                                                                                                                                    $checkedAccion = ' checked="checked" ';
                                                                                                                                                                                                                            }
                                                                                                                                                                                                                            mysqli_data_seek($permisosAcciones,0);

                                                                                                                                                                                                                            $divPermisos.='<div class="d-flex flex-row mb-3 pb-3 border-bottom color-theme-5">
                                                                                                                                                                                                                                              <input class="inpMod" data-tipo="10" '.$checkedAccion.' type="checkbox" name="accion_'.$acciones['id_acciones'].'" id="modulo_'.$modulo['id_modulo'].'_'.$subMod['id_modulo'].'_'.$nietoMod['id_modulo'].'_'.$bisNietoMod['id_modulo'].'_'.$acciones['id_acciones'].'" value="ok" onclick="checa_padre(this);">
                                                                                                                                                                                                                                              <span class="pl-3">'.utf8_convert($acciones['nombre_acciones']).'</span>
                                                                                                                                                                                                                                           </div>';
                                                                                                                                                                                                                        }
                                                                                                                                                                                                        $divPermisos.= '</div>';
                                                                                                                                                                                                    }
                                                                                                                                                                            $divPermisos.='     </div>
                                                                                                                                                                                            </div>';
                                                                                                                                                                        }
                                                                                                                                                    $divPermisos.= '</div>';
                                                                                                                                                }
                                                                                                                                            }
                                                                                                                    $divPermisos.='     </div>
                                                                                                                                    </div>';
                                                                                                                }
                                                                                            $divPermisos.= '</div>';
                                                                                        }
                                                                                        else
                                                                                        {
                                                                                            //ACCIONES DEL MODULO
                                                                                            liberar_bd();
                                                                                            $selectAccionesModulo = 'CALL sp_sistem_select_acciones_modulo('.$subMod["id_modulo"].');';
                                                                                            $accionesModulo = consulta($selectAccionesModulo);
                                                                                            $ctaAccionesModulo = cuenta_registros($accionesModulo);
                                                                                            if($ctaAccionesModulo != 0)
                                                                                            {
                                                                                                $divPermisos.= '<div class="btn-group float-right">
                                                                                                                    <button type="button" class="btn btn-outline-warning mb-1 " data-toggle="collapse" data-target="#collapseinz'.$subMod['id_modulo'].'" aria-expanded="false" aria-controls="collapseinz'.$subMod['id_modulo'].'">
                                                                                                                        <span aria-hidden="true"><i class="simple-icon-arrow-down"></i></span>
                                                                                                                    </button>
                                                                                                                </div>
                                                                                                                <div class="pt-5 collapse" id="collapseinz'.$subMod['id_modulo'].'">';
                                                                                                                while($acciones = siguiente_registro($accionesModulo))
                                                                                                                {
                                                                                                                    $checkedAccion = '';
                                                                                                                    while($pA = siguiente_registro($permisosAcciones))
                                                                                                                    {
                                                                                                                        if($pA["id_acciones"] == $acciones["id_acciones"])
                                                                                                                            $checkedAccion = ' checked="checked" ';
                                                                                                                    }
                                                                                                                    mysqli_data_seek($permisosAcciones,0);

                                                                                                                    $divPermisos.='<div class="d-flex flex-row mb-3 pb-3 border-bottom color-theme-4">
                                                                                                                                      <input class="inpMod" data-tipo="5" '.$checkedAccion.' type="checkbox" name="accion_'.$acciones['id_acciones'].'" id="modulo_'.$modulo['id_modulo'].'_'.$subMod['id_modulo'].'_'.$acciones['id_acciones'].'" value="ok" onclick="checa_padre(this);">
                                                                                                                                      '.utf8_convert($acciones['nombre_acciones']).'
                                                                                                                                  </div>';
                                                                                                                }
                                                                                                $divPermisos.= '</div>';
                                                                                            }
                                                                                        }
                                                                $divPermisos.= '    </div>
                                                                                </div>';

                                                            }
                        $divPermisos .='			    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>';
                    }

                    $formulario = ' <div class="col-12 mb-4 mx-auto my-auto">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <div class="mb-3">
                                                    <div class="text-zero top-right-button-container">
                                                        <button onclick="formCatalogo(\'divFormCatalogo\', \'admin\', \'users\', 0)" type="button" class="btn btn-warning btn-lg top-right-button mr-1 text-dark" style="background-color: #ffd100 !important; border-color: #ffd100  !important;">
                                                            <i class="glyph-icon iconsminds-left"></i> Regresar
                                                        </button>
                                                        <button onclick="actionCatalogo(\'divFormCatalogo\', \'admin\', \'logout\', 0)" type="button" class="btn btn-danger btn-lg top-right-button">
                                                            <i class="glyph-icon simple-icon-logout"></i> Cerrar sesi&oacute;n
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 mb-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-2 font-weight-bold">Generales</h5>
                                                                <input type="hidden" readonly id="id_perfil" name="id_perfil" value="6">
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            '.$imgActual.'
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-md-3">
                                                                <label>Imagen</label>
                                                                <div class="input-group">
                                                                    <div class="custom-file">
                                                                        <input type="file" class="custom-file-input" id="archivo">
                                                                        <label class="custom-file-label" id="lblarchivo" for="archivo">Seleccionar archivo</label>
                                                                    </div>
                                                                    <div class="input-group-append">
                                                                        <button title="Cancelar" type="button" class="btn btn-danger default" onclick="clearFile(\'archivo\', \'#\')"><span class="glyph-icon iconsminds-eraser-2"></span></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control inpAC" id="nomUser" name="nomUser" value="'.$nomUser.'">
                                                                <span>Nombre(s)</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control inpAC" id="aP" name="aP" value="'.$aP.'">
                                                                <span>Apellido paterno</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control inpAC" id="aM" name="aM" value="'.$aM.'">
                                                                <span>Apellido materno</span>
                                                            </label>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input maxlength="10" type="text" class="form-control inpAC inpInt" id="telefono" name="telefono" value="'.$telefono.'">
                                                                <span>Tel&eacute;fono/Whatsapp</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control form-controlLower" id="email" name="email" value="'.$email.'" onkeyup="this.value = this.value.toLowerCase();">
                                                                <span>Correo:</span>
                                                            </label>
                                                        </div>
                                                        <div class="separator mt-5 mb-3"></div>
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-4 font-weight-bold">Direcci&oacute;n</h5>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <select id="id_estado" name="id_estado" class="form-control selectForm">
                                                                    '.$optEstados.'
                                                                </select>
                                                                <span>Estado:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <select id="id_ciudad" name="id_ciudad" class="form-control selectForm">
                                                                    '.$optCiudades.'
                                                                </select>
                                                                <span>Ciudad:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control" id="calle" name="calle" value="'.$calle.'">
                                                                <span>Calle:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control" id="numExt" name="numExt" value="'.$numExt.'">
                                                                <span>N&uacute;m. Ext.:</span>
                                                            </label>
                                                        </div>
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control" id="numInt" name="numInt" value="'.$numInt.'">
                                                                <span>N&uacute;m. Int.:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control" id="colonia" name="colonia" value="'.$colonia.'">
                                                                <span>Colonia:</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control numInt" id="cp" name="cp" value="'.$cp.'">
                                                                <span>CP:</span>
                                                            </label>
                                                        </div>
                                                        <div class="separator mt-5 mb-3"></div>
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-4 font-weight-bold">Credenciales de acceso</h5>
                                                            </div>
                                                        </div>
                                                        '.$alertPass.'
                                                        <div class="form-row">
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="text" class="form-control inpAC" id="logUser" name="logUser" value="'.$logUser.'">
                                                                <span>Usuario</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="password" class="form-control inpAC" id="pswd" name="pswd">
                                                                <span>Contrase&ntilde;a</span>
                                                            </label>
                                                            <label class="form-group has-float-label col-md-3">
                                                                <input type="password" class="form-control inpAC" id="pswd_c" name="pswd_c">
                                                                <span>Confirmar contrase&ntilde;a</span>
                                                            </label>
                                                        </div>
                                                        <div class="separator mt-5 mb-3"></div>
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-4 font-weight-bold">Permisos y Acciones a secciones</h5>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div id="accordioninpanel1" class="accordion-group">
                                                                    <div class="row">
                                                                        '.$divPermisos.'
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="btn-toolbar justify-content-end">
                                                            <button type="button" class="btn btn-dark d-block mt-3" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \''.$_POST["form"].'\', '.$_POST["idElem"].')">Guardar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>';
                break;
            }
        break;
        case 'products':
            switch($_POST["form"])
            {
                case 'editDetail':
                    $txtAccion = "Formulario Usuario";

                    //DATOS DEL PRODUCTO
                    liberar_bd();
                    $selectProducto = 'CALL sp_sistema_select_datos_producto_wc_id('.$_POST["idElem"].');';
                    $producto = consulta($selectProducto);
                    $prod = siguiente_registro($producto);
                    $id = $prod["idWC"];
                    $nombre = html_entity_decode($prod["nombre"]);
                    $sku = $prod["sku"];

                    //REVISAMOS SI TIENE SUB DETALLES
                    if($prod["subProd"] == 1)
                    {
                        $chkSubDet = 'checked';
                        $divSubDet = '';

                        liberar_bd();
                        $selectDetProd = 'CALL sp_sistema_select_sub_det_prod('.$_POST["idElem"].');';
                        $selDetProd = consulta($selectDetProd);
                        $detProd = siguiente_registro($selDetProd);

                        $idPImp = $detProd["idPImp"];
                        if($idPImp != 0)
                            $optClavesImp = '<option selected value="'.$detProd["idPImp"].'">['.utf8_convert($detProd["claveProdServImp"]).'] '.utf8_convert($detProd["txtClaveImp"]).'</option>';

                        $idPTCero = $detProd["idPTCero"];
                        if($idPTCero != 0)
                            $optClavesTCero = '<option selected value="'.$detProd["idPTCero"].'">['.utf8_convert($detProd["claveProdServTCero"]).'] '.utf8_convert($detProd["txtClaveTCero"]).'</option>';

                        $idUImp = $detProd["idUImp"];
                        if($idUImp != 0)
                            $optUnidadesImp = '<option selected value="'.$detProd["idUImp"].'">['.utf8_convert($detProd["claveUnidImp"]).'] '.utf8_convert($detProd["txtUnidadImp"]).'</option>';

                        $idUTCero = $detProd["idUTCero"];
                        if($idUTCero != 0)
                            $optUnidadesTCero = '<option selected value="'.$detProd["idUTCero"].'">['.utf8_convert($detProd["claveUnidTCero"]).'] '.utf8_convert($detProd["txtUnidadTCero"]).'</option>';


                        $precioImp = $detProd["totalImp"];
                        $precioTC = $detProd["totalTCero"];
                        $txtImp = utf8_convert($detProd["txtImp"]);
                        $txtTCero = utf8_convert($detProd["txtTCero"]);
                    }
                    else
                    {
                        $chkDet = 'checked';
                        $divSubDet = 'style="display:none;"';
                    }

                    $formulario = ' <div class="col-12 mb-4 mx-auto my-auto">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <div class="mb-3">
                                                    <div class="text-zero top-right-button-container">
                                                        <button onclick="formCatalogo(\'divFormCatalogo\', \'admin\', \'products\', 0)" type="button" class="btn btn-warning btn-lg top-right-button mr-1 text-dark" style="background-color: #ffd100 !important; border-color: #ffd100  !important;">
                                                            <i class="glyph-icon iconsminds-left"></i> Regresar
                                                        </button>
                                                        <button onclick="actionCatalogo(\'divFormCatalogo\', \'admin\', \'logout\', 0)" type="button" class="btn btn-danger btn-lg top-right-button">
                                                            <i class="glyph-icon simple-icon-logout"></i> Cerrar sesi&oacute;n
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 mb-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <h5 class="mb-2 font-weight-bold">Datos del producto</h5>
                                                                <input type="hidden" readonly id="precio" name="precio" value="'.$prod["precio"].'">
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="col-md-3">
                                                                <div class="mb-4">
                                                                    <p class="font-weight-medium mb-0">ID:</p>
                                                                    <p class="text-muted mb-0"><strong>'.$id.'</strong></p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="mb-4">
                                                                    <p class="font-weight-medium mb-0">SKU:</p>
                                                                    <p class="text-muted mb-0"><strong>'.$sku.'</strong></p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="mb-4">
                                                                    <p class="font-weight-medium mb-0">Nombre:</p>
                                                                    <p class="text-muted mb-0"><strong>'.$nombre.'</strong></p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="mb-4">
                                                                    <p class="font-weight-medium mb-0">Precio:</p>
                                                                    <p class="text-muted mb-0"><strong>$'.number_format($prod["precio"],2).'</strong></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-md-3">
                                                                <label for="isAdmin">Tipo:</label>
                                                                <div>
                                                                    <div class="custom-control custom-radio">
                                                                        <input class="form-check-input chkSubDet" type="radio" '.$chkDet.' name="chkSubDet" id="chkSubDet0" value="0">
                                                                        <label class="form-check-label" for="chkSubDet0">Simple</label>
                                                                    </div>
                                                                    <div class="custom-control custom-radio">
                                                                        <input class="form-check-input chkSubDet" type="radio" '.$chkSubDet.' name="chkSubDet" id="chkSubDet1" value="1">
                                                                        <label class="form-check-label" for="chkSubDet1">Compuesto</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="divSubDet" id="divSubDet" '.$divSubDet.'>
                                                            <div class="separator mt-5 mb-3"></div>
                                                            <div class="row mb-2">
                                                                <div class="col-12">
                                                                    <h5 class="mb-4 font-weight-bold">Detalle con impuestos</h5>
                                                                </div>
                                                            </div>
                                                            <div class="form-row">
                                                                <label class="form-group has-float-label col-md-3">
                                                                    <input type="text" class="form-control classGralNum inpDetails" id="precioImp" name="precioImp" value="'.$precioImp.'">
                                                                    <span>Precio</span>
                                                                </label>
                                                                <label class="form-group has-float-label col-md-3">
                                                                    <textarea class="form-control inpDetails" rows="4" name="txtImp" id="txtImp">'.$txtImp.'</textarea>
                                                                    <span>Descripci&oacute;n</span>
                                                                </label>
                                                                <label class="form-group has-float-label col-md-3">
                                                                    <select id="idClaveImp" name="idClaveImp" class="form-control selectSearch selectClavesImp" data-width="100%">'.$optClavesImp.'</select>
                                                                    <span>Clave de SAT</span>
                                                                </label>
                                                                <label class="form-group has-float-label col-md-3">
                                                                    <select id="idUnidadImp" name="idUnidadImp" class="form-control selectSearch selectUnidadesImp" data-width="100%">'.$optUnidadesImp.'</select>
                                                                    <span>Unidad</span>
                                                                </label>
                                                            </div>
                                                            <div class="separator mt-5 mb-3"></div>
                                                            <div class="row mb-2">
                                                                <div class="col-12">
                                                                    <h5 class="mb-4 font-weight-bold">Detalle tasa cero</h5>
                                                                </div>
                                                            </div>
                                                            <div class="form-row">
                                                                <label class="form-group has-float-label col-md-3">
                                                                    <input type="text" class="form-control classGralNum inpDetails" id="precioTC" name="precioTC" value="'.$precioTC.'">
                                                                    <span>Precio</span>
                                                                </label>
                                                                <label class="form-group has-float-label col-md-3">
                                                                    <textarea class="form-control inpDetails" rows="4" name="txtTCero" id="txtTCero">'.$txtTCero.'</textarea>
                                                                    <span>Descripci&oacute;n</span>
                                                                </label>
                                                                <label class="form-group has-float-label col-md-3">
                                                                    <select id="idClaveTCero" name="idClaveTCero" class="form-control selectSearch selectClavesTC" data-width="100%">'.$optClavesTCero.'</select>
                                                                    <span>Clave de SAT</span>
                                                                </label>
                                                                <label class="form-group has-float-label col-md-3">
                                                                    <select id="idUnidadTCero" name="idUnidadTCero" class="form-control selectSearch selectUnidadesTC" data-width="100%">'.$optUnidadesImp.'</select>
                                                                    <span>Unidad</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="btn-toolbar justify-content-end">
                                                            <button type="button" class="btn btn-dark d-block mt-3" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \''.$_POST["form"].'\', '.$_POST["idElem"].')">Guardar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>';
                break;
            }
        break;
    }

    echo json_encode(array("valCatalogo"=>$valCatalogo, "alert"=>$alert, "formulario"=>$formulario, "txtForm" => $txtForm, "txtAccion" => $txtAccion));