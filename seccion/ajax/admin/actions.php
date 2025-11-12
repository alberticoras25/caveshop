<?php
    session_start();
    error_reporting(E_ERROR);
    include_once("../../../sistema/motor/conexionSitio.php");
    include_once("../../../sistema/motor/globales.php");
    conectarSistema();
    $valAction = "true";
    $newRow = $newSubRow = $alert = $txtReturn = '';
    $idReturn = 0;

	$server = $_SERVER['SERVER_NAME'];
	if($server == "localhost")
		$domain = "http://localhost/proyectos/caveshop/";
	else
		$domain = "https://portal.caveshop.com.mx/";

    switch($_POST["catTipo"])
    {
        case 'admin':
			switch($_POST["action"])
			{
				case 'register':
					$fecha = date("d-m-Y H:i:s");
					$logUser = strtoupper($_POST['logUser']);
					$pswd = strtoupper($_POST['pswd']);

					liberar_bd();
					$selectLoginUsuario =  "CALL sp_sistema_select_usuario_login('".$logUser."');";
					$loginUsuario = consulta($selectLoginUsuario);
					$ctaloginUsuario = cuenta_registros($loginUsuario);
					if($ctaloginUsuario == 0)
					{
						liberar_bd();
						$insertUsuarioId = ' CALL sp_sistema_insert_usuario("'.utf8_desconvert($logUser).'",
                                                                            "'.utf8_desconvert($_POST["nomUser"]).'",
                                                                            "'.utf8_desconvert($pswd).'", "'.utf8_desconvert($pswd).'",
                                                                            3, 1, "'.todayComplete().'");';

						$insertUsuario = consulta($insertUsuarioId);

						if($insertUsuario)
						{
							$insertUser = siguiente_registro($insertUsuario);
							$idReturn = $idUser = $insertUser["idUser"];

							//INSERTAMOS NUEVOS DATOS DEFAULT USUARIO
							liberar_bd();
							$insertDatosUsuario = 'CALL sp_sistema_insert_datos_usuario('.$idUser.', "'.currentDateComplate().'");';
							$insertDatUser = consulta($insertDatosUsuario);

							//UPDATE CORREO TELEFONO
							liberar_bd();
							$updUser = 'UPDATE datos_usuario
										SET
											correo_datos_usuario = "'.utf8_desconvert($_POST["correo"]).'",
											telefono_datos_usuario = "'.$_POST["telefono"].'"
										WHERE id_usuario = '.$idUser;

							$upd = consulta($updUser);

							//CAMBIO DE ESTATUS DEL USUARIO
							liberar_bd();
							$updateStsUser = ' CALL sp_sistema_update_estatus_usuario('.$idUser.', 2, 1);';
							$updStsUser = consulta($updateStsUser);

							$registration_date = date('Y-m-d H:i:s');
							$maxdate = date('Y-m-d H:i:s', strtotime($registration_date . ' +3 day'));
							$salt = uniqid(mt_rand() , true);
							$token = sha1($registration_date . md5($salt));

							//GUARDAMOS LA NOTIFICACION DE ENVIO
							liberar_bd();
							$insertNotiCorreo = 'CALL sp_sistema_insert_check_notificacion_correo(1, '.$idUser.', "'.$token.'", "'.$registration_date.'", "'.$maxdate.'", 1);';
							$notiCorreo = consulta($insertNotiCorreo);

							include_once("../../../clases/PHPMailer/PHPMailerAutoload.php");

							//CORREOS ENVIO NOTIFICACION
							liberar_bd();
							$selectCorreos = 'CALL sp_sistema_select_correos_id_config(3);';
							$selCorreos = consulta($selectCorreos);
							while($correos = siguiente_registro($selCorreos))
							{
								if($correos["correo"] != "")
								{
									$to = $correos["correo"];

									$mail = new PHPMailer;
									$mail->isSMTP();
									$mail->Host = 'webmail.sonigas.com.mx';
									$mail->Port = 587;
									$mail->SMTPAuth = true;
									$mail->Username = 'bajio.soporte';
									$mail->Password = 'KQ4jFY1;9';
									$mail->setFrom('bajio.soporte@sonigas.com.mx', 'Atención y Soporte Técnico');
									$mail->addAddress($to);
									$mail->Subject = 'Nuevo registo de usuario';
									$mail->isHTML(false);
									$mail->CharSet = 'UTF-8';
									$mail->Body = <<<EOT
Fecha de registro: {$fecha}
Nombre: {$_POST["nomUser"]}
Correo: {$_POST["correo"]}
Teléfono: {$_POST["telefono"]}

Confirmar registro
{$domain}solicitudes.php?type=1&token={$token}

Observaciones:
Registro creado desde el Portal WEB.

Atentamente
Atención y Soporte Técnico
EOT;
									if(!$mail->send())
										$newRow.= "Error: " . $mail->ErrorInfo.' - '.$to;
									else
										$newRow.= "Enviado al responsable - ".$to;
								}
							}

							//ENVIO DE CORREO DE ESPERA
							$to2 = $_POST["correo"];

							$mail2 = new PHPMailer;
							$mail2->isSMTP();
							$mail2->Host = 'webmail.sonigas.com.mx';
							$mail2->Port = 587;
							$mail2->SMTPAuth = true;
							$mail2->Username = 'bajio.soporte';
							$mail2->Password = 'KQ4jFY1;9';
							$mail2->setFrom('bajio.soporte@sonigas.com.mx', 'Atención y Soporte Técnico');
							$mail2->addAddress($to2);
							$mail2->Subject = 'Nuevo registo de usuario';
							$mail2->isHTML(false);
							$mail2->CharSet = 'UTF-8';
							$mail2->Body = <<<EOT
Fecha de registro: {$fecha}
Nombre: {$_POST["nomUser"]}
Correo: {$_POST["correo"]}
Teléfono: {$_POST["telefono"]}

Espere nuestro correo de confirmación en un lapso no mayor a 3 días, de lo contrario vuelva a realizar su solicitud

Observaciones:
Registro creado desde el Portal WEB.

Atentamente
Atención y Soporte Técnico
EOT;
							if(!$mail2->send())
								$newSubRow.= "Error: " . $mail2->ErrorInfo.' - '.$to2;
							else
								$newSubRow.= "Enviado al responsable - ".$to2;

							$valReturn = true;
							$alert = 'Registro realizado existosamente, espere su confirmación';
						}
						else
						{
							$valAction = "false";
							$alert = 'No se pudo agregar el usuario';
						}
					}
					else
					{
						$valAction = "false";
						$alert = 'Ya existe un usuario con este nombre de acceso';
					}
				break;
				case 'logout':
					session_unset();
					session_destroy();
				break;
				case 'config':
					//DATOS DE LA EMPRESA
					liberar_bd();
					$selectDatosEmpresa = '  SELECT
                                                 datEmp.logo_datos_empresa AS logo,
                                                 datEmp.url_cer_datos_empresa AS urlCer,
                                                 datEmp.url_key_datos_empresa AS urlKey
										 	FROM datos_empresa AS datEmp
                                            WHERE datEmp.id_datos_empresa = 1';

					$datosEmpresa = consulta($selectDatosEmpresa);
					$datEmp = siguiente_registro($datosEmpresa);
					$logo = $datEmp["logo"];
					$cer = $datEmp["urlCer"];
					$key = $datEmp["urlKey"];

					//GUARDAMOS AL CONFIGURACION
					if($_FILES["archivo"]["name"] != '')
					{
						$ext = explode(".", $_FILES["archivo"]["name"]);
						$logo = date("YmdHis").".".end($ext);
						$ruta = "../../../sistema/imagenes/empresa/".$logo;
						move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta);
					}

					if($_FILES["archivo2"]["name"] != '')
					{
						$ext = explode(".", $_FILES["archivo2"]["name"]);
						$cer = date("YmdHis").".".end($ext);
						$ruta = "../../../sistema/imagenes/empresa/".$cer;
						move_uploaded_file($_FILES['archivo2']['tmp_name'], $ruta);
					}

					if($_FILES["archivo3"]["name"] != '')
					{
						$ext = explode(".", $_FILES["archivo3"]["name"]);
						$key = date("YmdHis").".".end($ext);
						$ruta = "../../../sistema/imagenes/empresa/".$key;
						move_uploaded_file($_FILES['archivo3']['tmp_name'], $ruta);
					}

					liberar_bd();
					$updateConfig = 'CALL sp_sistema_update_config_empresa( '.$_POST["id_ciudad"].','.$_POST["idRegimen"].', "'.utf8_desconvert($_POST["nombre"]).'",
																			"'.utf8_desconvert($_POST["razon"]).'", "'.utf8_desconvert($_POST["rfc"]).'",
																			"'.utf8_desconvert($_POST["direccion"]).'", "'.utf8_desconvert($_POST["telefono"]).'",
																			"'.utf8_desconvert($_POST["email"]).'", "'.$logo.'", "'.utf8_desconvert($_POST["calle"]).'",
																			"'.utf8_desconvert($_POST["numInt"]).'", "'.utf8_desconvert($_POST["numExt"]).'",
																			"'.utf8_desconvert($_POST["colonia"]).'", "'.utf8_desconvert($_POST["cp"]).'", "'.$cer.'", "'.$key.'",
																			"'.utf8_desconvert($_POST["cpExpide"]).'", "'.utf8_desconvert($_POST["passSellos"]).'",
																			"'.$_POST["base64cerForm"].'", "'.$_POST["base64keyForm"].'",
																			"'.$_POST["serie"].'", "'.$_POST["folio"].'");';
					$sqlAction = consulta($updateConfig);
					if($sqlAction)
					{
						$alert = 'Configuración actualizada exitosamente';
					}
					else
					{
						$valAction = "false";
						$alert = 'No se actualizó la configuración';
					}
				break;
			}

			if($valReturn)
			{
			}
		break;
		case 'users':
			//PREMISOS DE ACCIONES
			liberar_bd();
			$selectPermisosAcciones = 'CALL sp_sistema_select_permisos_acciones_usuario_modulo('.$_SESSION["idUser"].', 11702);';
			$permisosAcciones = consulta($selectPermisosAcciones);
			while($acciones = siguiente_registro($permisosAcciones))
			{
				switch(utf8_convert($acciones["accion"]))
				{
					case 'Modificación':$btnEdita = true;break;
					case 'Eliminación':$btnElimina = true;break;
					case 'Información de contacto':$btnInfo = true;break;
					case 'Cambio de estatus':$btnChangeSts = true;break;
					case 'Kardex':$btnKardex = true;break;
				}
			}

			switch($_POST["action"])
			{
				case 'new':
					$logUser = mb_convert_case($_POST['logUser'], MB_CASE_UPPER, "UTF-8");
					$pswd = mb_convert_case($_POST['pswd'], MB_CASE_UPPER, "UTF-8");

					liberar_bd();
					$selectLoginUsuario =  "CALL sp_sistema_select_usuario_login('".$logUser."');";
					$loginUsuario = consulta($selectLoginUsuario);
					$ctaloginUsuario = cuenta_registros($loginUsuario);
					if($ctaloginUsuario == 0)
					{
						liberar_bd();
						$insertUsuarioId = ' CALL sp_sistema_insert_usuario("'.utf8_desconvert($logUser).'",
                                                                            "'.utf8_desconvert($_POST["nomUser"]).'",
                                                                            "'.utf8_desconvert($pswd).'",
                                                                            '.$_POST["id_perfil"].', '.$_SESSION["idUser"].',
                                                                            "'.todayComplete().'", "'.$_POST["idUserRef"].'");';

						$insertUsuario = consulta($insertUsuarioId);

						if($insertUsuario)
						{
							$insertUser = siguiente_registro($insertUsuario);
							$idReturn = $idCatAdmon = $insertUser["idUser"];

							//INSERTAMOS NUEVOS DATOS DEFAULT USUARIO
							liberar_bd();
							$insertDatosUsuario = 'CALL sp_sistema_insert_datos_usuario('.$idCatAdmon.', "'.currentDateComplate().'");';
							$insertDatUser = consulta($insertDatosUsuario);

							$src = 'default.jpg';
							//GUARDAMOS EL DOCUMENTO
							if ($_FILES["archivo"]["name"] != '')
							{
								if ($_FILES["archivo"]["error"] == 0)
								{
									$ext = explode(".", $_FILES["archivo"]["name"]);
									$src = date("YmdHis").".".end($ext);
									$ruta = "../../../sistema/imagenes/usuarios/".$src;
									move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta);
								}
							}

							//ACTUALIZAMOS DATOS DEL USUARIO
							liberar_bd();
							$updateUser = 'CALL sp_sistema_update_datos_usuario_less(	'.$idCatAdmon.', "'.utf8_desconvert($_POST["calle"]).'",
																						"'.utf8_desconvert($_POST["numExt"]).'", "'.utf8_desconvert($_POST["numInt"]).'",
																						"'.utf8_desconvert($_POST["colonia"]).'", "'.$_POST["cp"].'",
																						"'.strtolower($_POST["email"]).'", "'.$_POST["telefono"].'",
																						"'.$src.'", '.$_POST["id_ciudad"].',
																						"'.utf8_desconvert($_POST["aP"]).'", "'.utf8_desconvert($_POST["aM"]).'");';
							$updateU = consulta($updateUser);

							//REDES SOCIALES
							$chkRedes = json_decode($_POST["chkRedes"]);
							foreach($chkRedes as $value2)
							{
								$tipo = $value2->{'tipo'};
								$valRed = $value2->{'valRed'};

								//INSERTAMOS LAS REDES SOCIALES
								liberar_bd();
								$insertRedSocial = 'CALL sp_sistema_insert_red_social_usuario(  '.$tipo.', '.$idCatAdmon.', "'.utf8_desconvert($valRed).'",
                                                                                    			'.$_SESSION["idUser"].');';
								$insRedSoc = consulta($insertRedSocial);
							}

							$chkMod = array_values(array_sort($_POST['chkMod'], 'idMod', SORT_ASC));
                            foreach($chkMod as $value)
                            {
                                extract($value);
                                //GUARDAMOS EL PERMISO DE MODULO
                                liberar_bd();
                                $insertPermisos = "CALL sp_sistema_insert_permiso_modulo_usuarios(".$idCatAdmon.", ".$idMod.")";
                                $insertPer = consulta($insertPermisos);
                            }

                            $chkSubMod = array_values(array_sort($_POST['chkSubMod'], 'idSubMod', SORT_ASC));
                            foreach($chkSubMod as $value1)
                            {
                                extract($value1);
                                //GUARDAMOS EL PERMISO DE MODULO
                                liberar_bd();
                                $insertPermisos = "CALL sp_sistema_insert_permiso_modulo_usuarios(".$idCatAdmon.", ".$idSubMod.")";
                                $insertPer = consulta($insertPermisos);
                            }

                            $chkSubSubMod = array_values(array_sort($_POST['chkSubSubMod'], 'idSubSubMod', SORT_ASC));
                            foreach($chkSubSubMod as $value2)
                            {
                                extract($value2);
                                //GUARDAMOS EL PERMISO DE MODULO
                                liberar_bd();
                                $insertPermisos = "CALL sp_sistema_insert_permiso_modulo_usuarios(".$idCatAdmon.", ".$idSubSubMod.")";
                                $insertPer = consulta($insertPermisos);
                            }

                            $chkSubSubSubMod = array_values(array_sort($_POST['chkSubSubSubMod'], 'idSubSubSubMod', SORT_ASC));
                            foreach($chkSubSubSubMod as $value5)
                            {
                                extract($value5);
                                //GUARDAMOS EL PERMISO DE MODULO
                                liberar_bd();
                                $insertPermisos = "CALL sp_sistema_insert_permiso_modulo_usuarios(".$idCatAdmon.", ".$idSubSubSubMod.")";
                                $insertPer = consulta($insertPermisos);
                            }

                            $chkAccSubSubMod = array_values(array_sort($_POST['chkAccSubSubMod'], 'idAccSubSubMod', SORT_ASC));
                            foreach($chkAccSubSubMod as $value3)
                            {
                                extract($value3);
                                //GUARDAMOS EL PERMISO DE ACCION
                                liberar_bd();
                                $insertPermisosAccion = "CALL sp_sistema_insert_permiso_accion_usuario(".$idCatAdmon.", ".$idAccSubSubMod.")";
                                $insertPerAcci = consulta($insertPermisosAccion);
                            }

                            $chkAccSubMod = array_values(array_sort($_POST['chkAccSubMod'], 'idAccSubMod', SORT_ASC));
                            foreach($chkAccSubMod as $value4)
                            {
                                extract($value4);
                                //GUARDAMOS EL PERMISO DE ACCION
                                liberar_bd();
                                $insertPermisosAccion = "CALL sp_sistema_insert_permiso_accion_usuario(".$idCatAdmon.", ".$idAccSubMod.")";
                                $insertPerAcci = consulta($insertPermisosAccion);
                            }

                            $chkAccSubSubSubMod = array_values(array_sort($_POST['chkAccSubSubSubMod'], 'idAccSubSubSubMod', SORT_ASC));
                            foreach($chkAccSubSubSubMod as $value6)
                            {
                                extract($value6);
                                //GUARDAMOS EL PERMISO DE ACCION
                                liberar_bd();
                                $insertPermisosAccion = "CALL sp_sistema_insert_permiso_accion_usuario(".$idCatAdmon.", ".$idAccSubSubSubMod.")";
                                $insertPerAcci = consulta($insertPermisosAccion);
                            }

							$valReturn = true;
							$alert = 'Usuario agregado existosamente';
						}
						else
						{
							$valAction = "false";
							$alert = 'No se pudo agregar al usuario';
						}
					}
					else
					{
						$valAction = "false";
						$alert = 'Ya existe un usuario con este nombre de acceso';
					}
				break;
				case 'edit':
					$idReturn = $idCatAdmon = $_POST["idElem"];

					//DATOS USUARIO
					liberar_bd();
					$selectDatUsuario='CALL sp_sistema_select_datos_usuario('.$idCatAdmon.');';
					$datUsuario = consulta($selectDatUsuario);
					$usu = siguiente_registro($datUsuario);

					$logUser = mb_convert_case($_POST['logUser'], MB_CASE_UPPER, "UTF-8");
					$pswd = mb_convert_case($_POST['pswd'], MB_CASE_UPPER, "UTF-8");

					liberar_bd();
					$selectLoginUsuario = "CALL sp_sistema_select_usuario_loginEditar('".utf8_desconvert($logUser)."', '".$idCatAdmon."');";
					$loginUsuario = consulta($selectLoginUsuario);
					$ctaLoginUsuario = cuenta_registros($loginUsuario);
					if($ctaLoginUsuario == 0)
					{
						liberar_bd();
						$updateUserSystem = 'CALL sp_sistema_update_usuario("'.$logUser.'", "'.utf8_desconvert($_POST["nomUser"]).'",
																			'.$_POST["id_perfil"].', '.$idCatAdmon.', '.$_SESSION["idUser"].', "'.$_POST["idUserRef"].'");';

						$userSystem = consulta($updateUserSystem);

						if($userSystem)
						{
							if($_POST["pswd"] != "")
							{
								//ACTUALIZAMOS LAS CONTRASEÑAS DEL USUARIO
								liberar_bd();
								$updatePassUser = 'CALL sp_sistema_update_pass_user('.$idCatAdmon.', md5("'.utf8_desconvert($pswd).'"));';
								$passUser  = consulta($updatePassUser);
							}

							$src = $usu["imagen"];
							//GUARDAMOS EL DOCUMENTO
							if ($_FILES["archivo"]["name"] != '')
							{
								if ($_FILES["archivo"]["error"] == 0)
								{
									$ext = explode(".", $_FILES["archivo"]["name"]);
									$src = date("YmdHis").".".end($ext);
									$ruta = "../../../sistema/imagenes/usuarios/".$src;
									move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta);
								}
							}

							//ACTUALIZAMOS DATOS DEL USUARIO
							liberar_bd();
							$updateUser = 'CALL sp_sistema_update_datos_usuario_less(	'.$idCatAdmon.', "'.utf8_desconvert($_POST["calle"]).'",
																						"'.utf8_desconvert($_POST["numExt"]).'", "'.utf8_desconvert($_POST["numInt"]).'",
																						"'.utf8_desconvert($_POST["colonia"]).'", "'.$_POST["cp"].'",
																						"'.strtolower($_POST["email"]).'", "'.$_POST["telefono"].'",
																						"'.$src.'", '.$_POST["id_ciudad"].',
																						"'.utf8_desconvert($_POST["aP"]).'", "'.utf8_desconvert($_POST["aM"]).'");';
							$updateU = consulta($updateUser);

							//ELIMINAMOS REDES ACTUALES
							liberar_bd();
							$updateStsRedUser = 'CALL sp_sistema_update_redes_sociales_usuario('.$idCatAdmon.', 0, '.$_SESSION["idUser"].');';
							$sqlAction = consulta($updateStsRedUser);
							if($sqlAction)
							{
								//REDES SOCIALES
								$chkRedes = json_decode($_POST["chkRedes"]);
								foreach($chkRedes as $value2)
								{
									$tipo = $value2->{'tipo'};
									$valRed = $value2->{'valRed'};

									//INSERTAMOS LAS REDES SOCIALES
									liberar_bd();
									$insertRedSocial = 'CALL sp_sistema_insert_red_social_usuario(  '.$tipo.', '.$idCatAdmon.', "'.utf8_desconvert($valRed).'",
																									'.$_SESSION["idUser"].');';
									$insRedSoc = consulta($insertRedSocial);
								}
							}

							liberar_bd();
                            $deletePermisosId = 'CALL sp_sistema_delete_permisos_modulos_usuario('.$idCatAdmon.');';
                            $permisosId = consulta($deletePermisosId);

                            $chkMod = json_decode($_POST["chkMod"]);
                            foreach($chkMod as $value)
                            {
								$idMod = $value->{'idMod'};
                                //GUARDAMOS EL PERMISO DE MODULO
                                liberar_bd();
                                $insertPermisos = "CALL sp_sistema_insert_permiso_modulo_usuarios(".$idCatAdmon.", ".$idMod.")";
                                $insertPer = consulta($insertPermisos);
                            }

                            $chkSubMod = json_decode($_POST["chkSubMod"]);
                            foreach($chkSubMod as $value1)
                            {
								$idSubMod = $value1->{'idSubMod'};
                                //GUARDAMOS EL PERMISO DE MODULO
                                liberar_bd();
                                $insertPermisos = "CALL sp_sistema_insert_permiso_modulo_usuarios(".$idCatAdmon.", ".$idSubMod.")";
                                $insertPer = consulta($insertPermisos);
                            }

                            $chkSubSubMod = json_decode($_POST["chkSubSubMod"]);
                            foreach($chkSubSubMod as $value2)
                            {
								$idSubSubMod = $value2->{'idSubSubMod'};
                                //GUARDAMOS EL PERMISO DE MODULO
                                liberar_bd();
                                $insertPermisos = "CALL sp_sistema_insert_permiso_modulo_usuarios(".$idCatAdmon.", ".$idSubSubMod.")";
                                $insertPer = consulta($insertPermisos);
                            }

							$chkSubSubSubMod = json_decode($_POST["chkSubSubSubMod"]);
                            foreach($chkSubSubSubMod as $value5)
                            {
								$idSubSubSubMod = $value5->{'idSubSubSubMod'};
                                //GUARDAMOS EL PERMISO DE MODULO
                                liberar_bd();
                                $insertPermisos = "CALL sp_sistema_insert_permiso_modulo_usuarios(".$idCatAdmon.", ".$idSubSubSubMod.")";
                                $insertPer = consulta($insertPermisos);
                            }

                            $chkAccSubSubMod = json_decode($_POST["chkAccSubSubMod"]);
                            foreach($chkAccSubSubMod as $value3)
                            {
								$idAccSubSubMod = $value3->{'idAccSubSubMod'};
                                //GUARDAMOS EL PERMISO DE ACCION
                                liberar_bd();
                                $insertPermisosAccion = "CALL sp_sistema_insert_permiso_accion_usuario(".$idCatAdmon.", ".$idAccSubSubMod.")";
                                $insertPerAcci = consulta($insertPermisosAccion);
                            }

                            $chkAccSubMod = json_decode($_POST["chkAccSubMod"]);
                            foreach($chkAccSubMod as $value4)
                            {
								$idAccSubMod = $value4->{'idAccSubMod'};
                                //GUARDAMOS EL PERMISO DE ACCION
                                liberar_bd();
                                $insertPermisosAccion = "CALL sp_sistema_insert_permiso_accion_usuario(".$idCatAdmon.", ".$idAccSubMod.")";
                                $insertPerAcci = consulta($insertPermisosAccion);
                            }

                            $chkAccSubSubSubMod = json_decode($_POST["chkAccSubSubSubMod"]);
                            foreach($chkAccSubSubSubMod as $value6)
                            {
								$idAccSubSubSubMod = $value6->{'idAccSubSubSubMod'};
                                //GUARDAMOS EL PERMISO DE ACCION
                                liberar_bd();
                                $insertPermisosAccion = "CALL sp_sistema_insert_permiso_accion_usuario(".$idCatAdmon.", ".$idAccSubSubSubMod.")";
                                $insertPerAcci = consulta($insertPermisosAccion);
                            }

							$valReturn = true;
							$alert = 'Usuario actualizado existosamente';
						}
						else
						{
							$valAction = "false";
							$alert = 'No se pudo actualizar al usuario';
						}
					}
					else
					{
						$valAction = "false";
						$alert = 'Ya existe un usuario con este nombre de acceso';
					}
				break;
				case 'delete':
				case 'activate':
				case 'inactivate':
					$idReturn = $idCatAdm = $_POST["idElem"];

					switch($_POST["action"])
					{
						case 'delete':
							$txt = "eliminado";
							$txtE = "eliminó";
						break;
						case 'activate':
							$txt = "activado";
							$txtE = "activó";
						break;
						case 'inactivate':
							$txt = "inactivado";
							$txtE = "inactivó";
						break;
					}

					//CAMBIAMOS DE ESTATUS DEL USUARIO
					liberar_bd();
					$updateStsUser = 'CALL sp_sistema_update_sts_usuario('.$idCatAdm.', '.$_POST["sts"].', '.$_SESSION["idUser"].');';
					$sqlAction = consulta($updateStsUser);

					if($sqlAction)
					{
						$valReturn = true;
						$alert = "Usuario ".$txt." exitosamente";
					}
					else
					{
						$valAction = "false";
						$alert = "No se ".$txtE." el usuario";
					}
                break;
			}

			if($valReturn)
			{
				liberar_bd();
				$selectCatalogo = "SELECT
										usuar.id_usuario AS id,
										usuar.login_usuario AS login,
										usuar.password_usuario AS pass,
										CONCAT(COALESCE(usuar.nombre_usuario,''), ' ', COALESCE(usuar.apelllido_paterno_usuario,''), ' ', COALESCE(usuar.apellido_materno_usuario, '')) AS nombre,
										usuar.id_perfil AS idPerf,
										perf.nombre_perfil AS perfil,
										usuar.estado_usuario AS sts,
										usuar.fecha_ultima_conexion_usuario AS dateConect,
										DATE_FORMAT(usuar.fecha_ultima_conexion_usuario,\"%d-%m-%Y %h:%i %p\") AS conexion,
										usuar.idUserRef AS idUR,
										usuarRef.nombre_usuario AS nombreRef,
										usuar.fecha_creacion_usuario AS fecha
									FROM _perfiles AS perf
									INNER JOIN _usuarios AS usuar ON perf.id_perfil = usuar.id_perfil
									LEFT JOIN _usuarios AS usuarRef ON usuar.idUserRef = usuarRef.id_usuario
									WHERE usuar.id_usuario = ".$idCatAdm;

				$catalogo = consulta($selectCatalogo);
				$cat = siguiente_registro($catalogo);

				$valPerf = $valStsActiva = $valStsInactiva = false;
				switch($cat["sts"])
				{
					case 1:
						$estatus = '<span class="badge badge-pill badge-success mb-1">Activo</span>';
						$valStsInactiva = true;
					break;
					case 2:
						$estatus = '<span class="badge badge-pill badge-secondary mb-1">Inactivo</span>';
						$valStsActiva = true;
					break;
				}

				if($_SESSION['idPerfil'] <= 2)
					$valPerf = true;
				else
				{
					if($cat["idUR"] == $_SESSION["idUser"])
						$valPerf = true;
				}

				$newRow.= ' <tr id="'.$idCatAdm.'">
								<td>'.utf8_convert($cat["nombre"]).' ('.utf8_convert($cat["login"]).')</td>
								<td data-order="'.strtotime($cat["fecha"]).'">'.normalize_date($cat["fecha"]).'</td>
								<td>
									<div class="btn-group top-right-button-container" role="group">';
										if($valPerf)
										{
											if($btnEdita)
												$newRow.= ' <button type="button" class="btn btn-primary icon-button" title="Editar" onClick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'edit\', '.$idCatAdm.')">
																<i class="glyph-icon simple-icon-pencil"></i>
															</button> ';

											if($btnChangeSts)
											{
												if($valStsInactiva)
													$newRow.= ' <button type="button" class="btn btn-warning icon-button" title="Inactivar" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'inactivate\', '.$idCatAdm.')">
																	<i class="glyph-icon simple-icon-dislike"></i>
																</button> ';

												if($valStsActiva)
													$newRow.= ' <button type="button" class="btn btn-success icon-button" title="Activar" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'activate\', '.$idCatAdm.')">
																	<i class="glyph-icon simple-icon-like"></i>
																</button> ';
											}

											if($btnElimina)
												$newRow.= ' <button type="button" class="btn btn-danger icon-button" title="Eliminar" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'delete\', '.$idCatAdm.')">
																<i class="glyph-icon simple-icon-trash"></i>
															</button> ';
										}
				$newRow.= '	  	    </div>
								</td>
							</tr>';
			}
		break;
		case 'sales':
			switch($_POST["action"])
			{
				case 'cancelarFactura':
					$idReturn = $idCatAdmon = $_POST["idElem"];

					//DATOS DE LA FACTURA
					liberar_bd();
					$selectFactura = 'CALL sp_sistema_select_datos_factura('.$idCatAdmon.');';
					$factura = consulta($selectFactura);
					$fact = siguiente_registro($factura);
					$urlXml = $fact["urlXml"];
					$urlPdf = $fact["urlPdf"];

					//CANCELAMOS LA FACTURA
					liberar_bd();
					$insertCancela = 'CALL sp_sistema_insert_cancela_factura('.$idCatAdmon.', "'.$_POST["acuse"].'", "'.$_POST["fecha"].'", "'.$urlXml.'", "'.$urlPdf.'", '.$_SESSION["idUser"].');';
					$sqlAction = consulta($insertCancela);

					if($sqlAction)
					{
						$alert = 'Factura cancelada exitosamente';

						liberar_bd();
						$updateFactura = 'CALL sp_sistema_update_factura('.$idCatAdmon.', "", "", "", "", "", "", "", "", "",  2, '.$_SESSION["idUser"].');';
						$updFact = consulta($updateFactura);

						$server = $_SERVER['SERVER_NAME'];
						if($server == "localhost")
						{
							$rootXml = "../../../portal/imagenes/facturacion/";
							$rootPdf = "../../../portal/imagenes/pdf/";
						}
						else
						{
							$rootXml = "/home2/itmoncla/caveshop.com.mx/facturacion/";
							$rootPdf = "/home2/itmoncla/caveshop.com.mx/pdf/";
						}

						$rutaXml = $rootXml.$urlXml;
						$rutaPdf = $rootPdf.$urlPdf;
						unlink($rutaXml);
						unlink($rutaPdf);

						$fileXml = base64_decode($_POST["fileXml"]);
						file_put_contents($rutaXml, $fileXml);
						$filePdf = base64_decode($_POST["filePdf"]);
						file_put_contents($rutaPdf, $filePdf);
					}
					else
					{
						$valAction = "false";
						$alert = 'No se canceló la factura';
					}
				break;
				case 'uploadFiles':
				case 'uploadXml':
				case 'uploadPdf':
					$uploadXml = $uploadPdf = false;
					$valFile = false;

					$server = $_SERVER['SERVER_NAME'];
					if($server == "localhost")
					{
						$rootXml = "../../../portal/imagenes/facturacion/";
						$rootPdf = "../../../portal/imagenes/pdf/";
					}
					else
					{
						$rootXml = "/home2/itmoncla/caveshop.com.mx/facturacion/";
						$rootPdf = "/home2/itmoncla/caveshop.com.mx/pdf/";
					}

					$idReturn = $idCatAdmon = $_POST["idElem"];

					switch($_POST["action"])
					{
						case 'uploadFiles':
							$uploadXml = $uploadPdf = true;
						break;
						case 'uploadXml':
							$uploadXml = true;
						break;
						case 'uploadPdf':
							$uploadPdf = true;
						break;
					}

					if($uploadXml)
					{
						$txtXml = $_POST["txtXml"];
						$rutaXml = $rootXml.$txtXml;
						$fileXml = base64_decode($_POST["fileXml"]);
						if(file_put_contents($rutaXml, $fileXml))
							$valFile = true;
					}

					if($uploadPdf)
					{
						$txtPdf = $_POST["txtPdf"];
						$rutaPdf = $rootPdf.$txtPdf;
						$filePdf = base64_decode($_POST["filePdf"]);
						if(file_put_contents($rutaPdf, $filePdf))
							$valFile = true;
					}

					if($valFile)
					{
						if($uploadXml)
						{
							//GUARDAMOS ARCHIVO XML
							liberar_bd();
							$updateFiles = 'CALL sp_sistema_update_archivo_xml_facturas('.$idCatAdmon.', "'.$txtXml.'", '.$_SESSION["idUser"].');';
							$sqlAction = consulta($updateFiles);
						}

						if($uploadPdf)
						{
							//GUARDAMOS ARCHIVO PDF
							liberar_bd();
							$updateFiles = 'CALL sp_sistema_update_archivo_pdf_facturas('.$idCatAdmon.', "'.$txtPdf.'", '.$_SESSION["idUser"].');';
							$sqlAction = consulta($updateFiles);
						}

						$sqlAction = consulta($updateFiles);
						$alert = 'Archivos guardados exitosamente';
					}
					else
					{
						$valAction = "false";
						$alert = 'No se guardaron los archivos de la factura';
					}
				break;
			}
		break;
		case 'products':
			switch($_POST["action"])
			{
				case 'chktc':
					$selectDet = array_values(array_sort($_POST['selectDet'], 'idprod', SORT_ASC));
					$countSelectDet = count($selectDet);
					if($countSelectDet >= 1)
					{
						//ACTUALIZAMOS TODOS LOS PRODUCTOS
						liberar_bd();
						$updateProdTC = 'CALL sp_sistema_update_productos_tc('.$_SESSION["idUser"].');';
						$sqlAction = consulta($updateProdTC);
						if($sqlAction)
						{
							foreach($selectDet as $value)
							{
								extract($value);
								liberar_bd();
								$updateProducto = 'CALL sp_sistema_update_producto_tc_id('.$idprod.', '.$_SESSION["idUser"].');';
								$updProd = consulta($updateProducto);
							}

							$valReturn = true;
							$alert = 'Productos actualizados exitosamente';
						}
						else
						{
							$valAction = "false";
							$alert = 'Algo ocurrió mal, vuelva a intentarlo mas tarde';
						}
					}
				break;
				case 'editDetail':
					$idReturn = $idCatAdm = $_POST["idElem"];

					//ELIMINAMOS LOS DETALLES ACTUALES
					liberar_bd();
					$deleteSubDetProd = 'CALL sp_sistema_update_estatus_sub_det_prod('.$idCatAdm.', 0, '.$_SESSION["idUser"].');';
					$sqlAction = consulta($deleteSubDetProd);

					if($sqlAction)
					{
						if($_POST["chkSubDet"] == 1)
						{
							//INSERTAMOS EL SUB DETALLE
							liberar_bd();
							$insertSubDetProd = 'CALL sp_sistema_insert_sub_det_prod(	'.$idCatAdm.', "'.utf8_desconvert($_POST["txtImp"]).'", '.$_POST["precioImp"].',
																						'.$_POST["idClaveImp"].', '.$_POST["idUnidadImp"].',
																						"'.utf8_desconvert($_POST["txtTCero"]).'", '.$_POST["precioTC"].',
																						'.$_POST["idClaveTCero"].', '.$_POST["idUnidadTCero"].', '.$_SESSION["idUser"].');';
							$inSubDetProd = consulta($insertSubDetProd);
						}

						$valReturn = true;
						$alert = "Producto actualizado exitosamente";
					}
					else
					{
						$valAction = "false";
						$alert = 'Algo ocurrió mal, vuelva a intentarlo mas tarde';
					}
				break;
			}

			if($valReturn)
			{
			}
		break;
    }

    echo json_encode(array("valAction"=>$valAction, "alert"=>$alert, "idReturn"=>$idReturn, "txtReturn"=>$txtReturn, "newRow"=>$newRow, "newSubRow"=>$newSubRow));