<?php
	session_start();
	error_reporting(E_ERROR);
	include_once("../../sistema/motor/conexionSitio.php");
	include_once("../../sistema/motor/globales.php");
	include_once("../../clases/attach_mailer/attach_mailer_class.php");
	conectarSistema();
	$valAction = "true";
	$newRow = $newSubRow = $alert = $txtReturn = '';
	$idReturn = 0;
	$valReturn = $valSubReturn = false;

	switch($_POST["catTipo"])
	{
		case 'products':
			switch($_POST["action"])
			{
				case 'edit':
					$idReturn = $idCatAdm = $_POST["idElem"];

					//ACTUALIZAMOS EL PRODUCTO
					liberar_bd();
					$updateProducto = 'CALL sp_sistema_update_producto_wc('.$idCatAdm.', '.$_POST["idClave"].', '.$_POST["idUnidad"].', '.$_SESSION["idUser"].');';
					$sqlAction = consulta($updateProducto);

					if($sqlAction)
					{
						$valReturn = true;
						$alert = "Producto actualizado exitosamente";
					}
					else
					{
						$valAction = "false";
						$alert = "No se actualizó el producto";
					}
				break;
			}
		break;
	}

	echo json_encode(array("valAction"=>$valAction, "alert"=>$alert, "idReturn"=>$idReturn, "txtReturn"=>$txtReturn, "newRow"=>$newRow, "newSubRow"=>$newSubRow));