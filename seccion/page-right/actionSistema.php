<?php
	ini_set( 'date.timezone', 'America/Mexico_City' );
	session_start();
	error_reporting(E_ERROR);
	include_once("../../sistema/motor/conexionSitio.php");
	include_once("../../sistema/motor/globales.php");
	conectarSistema();
	$valAdmon = "true";
	$alert = $txtReturn = '';
	$idReturn = 0;

	switch($_POST["catTipo"])
	{
		case '10002':
			switch($_POST["action"])
			{
				case 'editConfTicket':
					//CAMBIAMOSEL TIPO DE FORMATO
					liberar_bd();
					$updateFormatoTicket = 'CALL sp_sistema_update_formato_ticket('.$_POST["idElem"].', '.$_POST["idFormato"].');';
					$updFomatTicket = consulta($updateFormatoTicket);
				break;
			}
		break;
		case '11702':
			switch($_POST["action"])
			{
				case 'new':
					$logUser = $_POST["logUser"];
					liberar_bd();
					$selectLoginUsuario =  "CALL sp_sistema_select_usuario_login('".utf8_desconvert($logUser)."');";
					$loginUsuario = consulta($selectLoginUsuario);
					$ctaloginUsuario = cuenta_registros($loginUsuario);
					if($ctaloginUsuario == 0)
					{
						liberar_bd();
						$insertUsuarioId = ' CALL sp_sistema_insert_usuario("'.utf8_desconvert(strtolower($logUser)).'",
                                                                            "'.utf8_desconvert($_POST["nomUser"]).'",
                                                                            "'.utf8_desconvert(strtolower($_POST["pswd"])).'",
                                                                            '.$_POST["id_perfil"].',
                                                                            '.$_POST["idSucGral"].',
                                                                            '.$_POST["idSucActual"].',
                                                                            '.$_SESSION["idUser"].');';

						$insertUsuario = consulta($insertUsuarioId);
					}
					else
					{
						$valAdmon = "false";
						$alert = 'Ya existe un usuario con este nombre de acceso';
					}
				break;
				case 'edit':
					$logUser = $_POST["logUser"];
					liberar_bd();
					$selectLoginUsuario = "CALL sp_sistema_select_usuario_loginEditar('".utf8_desconvert($logUser)."', '".$_POST["idElem"]."');";
					$loginUsuario = consulta($selectLoginUsuario);
					$ctaLoginUsuario = cuenta_registros($loginUsuario);
					if($ctaLoginUsuario == 0)
					{
						liberar_bd();
						$updateUserSystem = 'CALL sp_sistema_update_usuario("'.utf8_desconvert(strtolower($logUser)).'",
																			"'.utf8_desconvert($_POST["nomUser"]).'",
																			'.$_POST["id_perfil"].', '.$_POST["idSucGral"].',
																			'.$_POST["idSucActual"].',
																			'.$_POST["idElem"].', '.$_SESSION["idUser"].');';

						$userSystem = consulta($updateUserSystem);

						if($_POST["pswd"] != "")
						{
							//ACTUALIZAMOS LAS CONTRASEÑAS DEL USUARIO
							liberar_bd();
							$updatePassUser = 'CALL sp_sistema_update_pass_user('.$_POST["idElem"].',
																				"'.utf8_desconvert(strtolower($_POST["pswd"])).'");';
							$passUser  = consulta($updatePassUser);
							$alert = $updatePassUser;
						}

						if($_POST["changeSuc"] == 1)
						{
							//CAMBIO DE DIA DE SUCURSAL
							liberar_bd();
							$updateFechaSuc = 'CALL sp_sistema_update_fecha_dia_sucursal('.$_POST["idElem"].');';
							$updFechaSuc = consulta($updateFechaSuc);
						}
					}
					else
					{
						$valAdmon = "false";
						$alert = 'Ya existe un usuario con este nombre de acceso';
					}
				break;
			}
		break;
	}

	echo json_encode(array("valAdmon"=>$valAdmon, "alert"=>$alert, "idReturn"=>$idReturn, "txtReturn"=>$txtReturn));