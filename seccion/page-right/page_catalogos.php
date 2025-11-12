<?php
	session_start();
	error_reporting(E_ERROR);
	include_once("../../sistema/motor/conexionSitio.php");
	include_once("../../sistema/motor/globales.php");
	conectarSistema();
	$valAction = "true";
	$alert = $txtReturn = '';
	$idReturn = 0;

	switch($_POST["catTipo"])
	{
		case 'products':
			switch($_POST["action"])
			{
				case 'edit':
					//DATOS DEL PRODUCTO
					liberar_bd();
					$selectProducto = 'CALL sp_sistema_select_datos_producto_wc_id('.$_POST["idElem"].');';
					$producto = consulta($selectProducto);
					$prod = siguiente_registro($producto);
					$id = $prod["idWC"];
					$nombre = html_entity_decode($prod["nombre"]);
					$sku = $prod["sku"];

					$idClave = $prod["idProdServ"];
					if($idClave != 0)
						$optClaves = '<option selected value="'.$prod["idProdServ"].'">['.utf8_convert($prod["claveProdServ"]).'] '.utf8_convert($prod["txtClave"]).'</option>';

					$idUnidad = $prod["idUnid"];
					if($idUnidad != 0)
						$optUnidades = '<option selected value="'.$prod["idUnid"].'">['.utf8_convert($prod["claveUnid"]).'] '.utf8_convert($prod["txtUnidad"]).'</option>';

					$catalogo = '	<div class="modal-header divModalHead" id="divModalHead">
										<h5 class="modal-title">Datos del producto</h5>
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
									</div>
									<div class="modal-body">
										<div class="row mb-2">
											<div class="col-12">
												<h5 class="mb-4 font-weight-bold">Datos del producto</h5>
											</div>
										</div>
										<div class="col-md-12">
											<div class="pb-3">
												<p class="font-weight-medium mb-0">ID:</p>
												<p class="text-muted mb-0 text-small"><strong>'.$id.'</strong></p>
											</div>
										</div>
										<div class="col-md-12">
											<div class="pb-3">
												<p class="font-weight-medium mb-0">SKU:</p>
												<p class="text-muted mb-0 text-small"><strong>'.$sku.'</strong></p>
											</div>
										</div>
										<div class="col-md-12">
											<div class="pb-3">
												<p class="font-weight-medium mb-0">Nombre:</p>
												<p class="text-muted mb-0 text-small"><strong>'.$nombre.'</strong></p>
											</div>
										</div>
										<div class="separator mt-5 mb-3"></div>
										<div class="row mb-2">
											<div class="col-12">
												<h5 class="mb-4 font-weight-bold">Clasificaci&oacute;n</h5>
											</div>
										</div>
										<label class="form-group has-float-label col-md-12">
											<select id="idClave" name="idClave" class="form-control selectClaves" data-width="100%">'.$optClaves.'</select>
											<span>Clave de SAT</span>
										</label>
										<label class="form-group has-float-label col-md-12">
											<select id="idUnidad" name="idUnidad" class="form-control selectUnidades" data-width="100%">'.$optUnidades.'</select>
											<span>Unidad</span>
										</label>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-dark"  onclick="action_page(\''.$_POST["divCarga"].'\', \''.$_POST["catTipo"].'\', \''.$_POST["action"].'\', '.$_POST["idElem"].')">Guardar</button>
										<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
									</div>';
				break;
			}
		break;
	}

	echo json_encode(array("catalogo"=>$catalogo, "valAction"=>$valAction, "alert"=>$alert, "idReturn"=>$idReturn, "txtReturn"=>$txtReturn));