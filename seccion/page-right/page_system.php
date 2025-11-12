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
		case '0':
			switch($_POST["action"])
			{
				case 'priceChecker':
				case 'priceChange':
					switch($_POST["action"])
					{
						case 'priceChecker':
							$txtModal = "Checador de precios";
						break;
						case 'priceChange':
							$txtModal = "Cambio de precios";
							$btnSave = '<button id="btnSavePrice" style="display:none;" type="button" class="btn btn-dark" onclick="action_page_system(\''.$_POST["divCarga"].'\', '.$_POST["catTipo"].',  \'savePrices\', '.$_POST["idElem"].')">Guardar</button>';
						break;
					}

					$catalogo = '	<div class="modal-header">
										<h5 class="modal-title">'.$txtModal.'</h5>
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
									</div>
									<div class="modal-body">
										<div class="alertModal" id="alertModal"></div>
										<div class="form-group col-md-12">
											<label for="tipoSearch">Tipo:</label>
											<div>
												<div class="custom-control custom-radio">
													<input checked="" type="radio" name="tipoSearch" id="tipoSearch1" value="1" class="custom-control-input">
													<label class="custom-control-label" for="tipoSearch1">C&oacute;digo</label>
												</div>
												<div class="custom-control custom-radio">
													<input type="radio" name="tipoSearch" id="tipoSearch2" value="2" class="custom-control-input">
													<label class="custom-control-label" for="tipoSearch2">Lista</label>
												</div>
											</div>
										</div>
										<div class="form-group col-md-12" id="divCodigoSearch">
											<label for="method3">De barras, SKU:</label>
											<div class="input-group mb-3">
												<input type="text" class="form-control" id="codePrice" name="codePrice">
												<div class="input-group-append">
													<button title="Buscar" class="btn btn-dark default" type="button" onclick="action_page_system(\'divSearch\', '.$_POST["catTipo"].', \''.$_POST["action"].'\', 0)">
														<i class="simple-icon-magnifier"></i></span>
													</button>
												</div>
											</div>
										</div>
										<label class="form-group has-float-label col-md-12" id="divListaSearch" style="display:none;">
											<select id="idProdPrice" name="idProdPrice" style="width:100% !important" class="selectProduct btn-system"></select>
											<span>Lista de art&iacute;culos</span>
										</label>
										<div class="divSearch" id="divSearch" style="display:none;"></div>
										<div class="table-responsive" id="divListaSearch" style="display:none;"></div>
									</div>
									<div class="modal-footer">
										'.$btnSave.'
										<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
									</div>';
				break;
			}
		break;
	}

	echo json_encode(array("catalogo"=>$catalogo, "valAction"=>$valAction, "alert"=>$alert, "idReturn"=>$idReturn, "txtReturn"=>$txtReturn));
?>