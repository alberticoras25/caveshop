<?php
	session_start();
	error_reporting(E_ERROR);
	include_once("../../../sistema/motor/conexionSitio.php");
	include_once("../../../sistema/motor/globales.php");
	conectarSistema();
	$valCount = $reseteRet = 'true';
	$retLista = '';
	$valDefault = true;
	$selectedDef = 'selected';
	$valSel = 0;

	switch($_POST["list"])
	{
		case "citiesEdos":
			$defaultOption = 'SELECCIONE UNA CIUDAD';
			$errorOption = '';
			$idElement = $_POST["idElement"];
			$selectLista = 'CALL sp_sistema_lista_ciudades_edoId('.$idElement.');';
		break;
	}

	/*if($valDefault)
		$retLista = '<option value="0" selected>'.$defaultOption.'</option>';*/

	liberar_bd();
	$lista = consulta($selectLista);
	$ctaLista = cuenta_registros($lista);
	if($ctaLista != 0)
	{
		while ($li = siguiente_registro($lista))
		{
			$validateExp = true;
			$selected = $txtComplement = "";
			$idLi = $li["id"];
			$nombre = $li["nombre"];
			switch($_POST["list"])
			{
			}

			if($validateExp)
				$retLista .= '<option '.$selected.' value="'.$idLi.'">'.utf8_convert($nombre).$txtComplement.'</option>';
		}
	}
	else
		$valCount = 'false';

	if($valDefault)
	{
		/*if($selected != "")
			$selectedDef = '';
		else
			$selectedDef = 'selected';*/

		$retLista = '<option value="0" '.$selectedDef.'>'.$defaultOption.'</option>'.$retLista;
	}

	echo json_encode(array("retLista"=>$retLista, "valCount"=>$valCount, "errorOption"=>$errorOption, "reseteRet"=>$reseteRet, "valSel"=>$valSel));
