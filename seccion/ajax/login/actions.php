<?php
    ini_set( 'date.timezone', 'America/Mexico_City' );
    session_start();
    error_reporting(E_ERROR);
    include_once("../../../sistema/motor/conexionSitio.php");
    include_once("../../../sistema/motor/globales.php");
    conectarSistema();
    $valAction = "true";
    $alert = $txtReturn = '';
    $idReturn = 0;

    switch($_POST["catTipo"])
    {
        case '0':
            $actualDate = date("d-m-Y");
            $valDate = false;
            switch($_POST["action"])
            {
                case 'changeSuc':
                case 'login':
                    liberar_bd();
                    $selectDatosUSuario = 'CALL sp_login_select_exist_usuario(  "'.utf8_desconvert($_POST['txtUsuario']).'",
                                                                                "'.utf8_desconvert($_POST['txtPassword']).'");';

                    $datosUsuario = consulta($selectDatosUSuario);
                    $ctaDatosUsuario = cuenta_registros($datosUsuario);
                    if($ctaDatosUsuario == 1)
                    {
                        $datUser = siguiente_registro($datosUsuario);
                        $idSucursalActual = $datUser["idSucActual"];

                        if($datUser["chqPass"] == 0)
                        {
                            //CAMBIAMOS EL ESTATUS DE PASSWORD
                            liberar_bd();
                            $updateStsPass = 'CALL sp_sistema_update_estatus_password(  '.$datUser['id'].',
                                                                                        "'.utf8_desconvert(strtolower($_POST['txtUsuario'])).'",
                                                                                        "'.utf8_desconvert(strtolower($_POST['txtPassword'])).'");';

                            $updStsPass = consulta($updateStsPass);
                        }

                        $_SESSION["reConnect"] = $_SESSION["connect"] = 0;
                        $_SESSION["idUser"] = $datUser['id'];
                        $_SESSION[$varIdUser] = $datUser['id'];
                        $_SESSION['token'] = md5(rand().$_SESSION["idUser"]);
                        $_SESSION['usuario'] = utf8_convert($datUser['usuario']);
                        $_SESSION['login'] = utf8_convert($datUser['login']);
                        $_SESSION['tipoUser'] = $datUser['tipoUser'];
                        $_SESSION['idPerfil'] = $datUser['idPerfil'];
                        $_SESSION['perfil'] = $datUser['perfil'];
                        $_SESSION['idSucursalActual'] = $idSucursalActual;

                        //DATOS DEL EMPLEADO
						liberar_bd();
                        $selectDatosEmpledo = 'CALL sp_sistema_select_datos_empleado_usuario('.$_SESSION["idUser"].');';
						$datosEmpleado = consulta($selectDatosEmpledo);
                        $dtsEmp = siguiente_registro($datosEmpleado);
                        $_SESSION['nomVendedorActual'] = utf8_convert($dtsEmp["nombre"]);
                        $_SESSION['idVendedorActual'] = $dtsEmp["idEmp"];

                        //COOKIES
                        //setcookie("idSucursalActual", $_SESSION['idSucursalActual'], time() + (86400 * 30), "/");
                        setcookie("id", $datUser['id'], strtotime("+1 day"), "/", "", "", TRUE);

                        //CTA DE LA SUCURSAL ACTUAL
                        liberar_bd();
                        $datosSucursalActual = 'CALL sp_sistema_select_sucursalId('.$_SESSION['idSucursalActual'].');';
                        $sucursalActual = consulta($datosSucursalActual);
                        $sucAct = siguiente_registro($sucursalActual);
                        $_SESSION['idCtaSistema'] = $sucAct['idCta'];

                        //ALMACEN GENERAL DE LA SUCURSAL
                        liberar_bd();
                        $selectAlmacenGralActual = 'CALL sp_sistema_select_almacen_gral_sucursal('.$_SESSION['idSucursalActual'].');';
                        $almacenGralActual = consulta($selectAlmacenGralActual);
                        $almaAct = siguiente_registro($almacenGralActual);
                        $_SESSION['idAlmacenActual'] = $almaAct["id"];

                        //ACTUALIZAMOS TOKEN DEL USUARIO
                        liberar_bd();
                        $updateToken = 'CALL sp_login_update_token_user('.$_SESSION["idUser"].', "'.$_SESSION["token"].'");';
                        $updateTok = consulta($updateToken);

                        //ACTUALIZAMOS LA ULTIMA CONEXION
                        liberar_bd();
                        $updateConexion = 'CALL sp_sistema_update_ultima_conexion('.$_SESSION["idUser"].');';
                        $updateConect = consulta($updateConexion);
                        $alert = $_SESSION['usuario'];
                    }
                    else
                    {
                        $idReturn = 1;
                        $valAction = "false";
                        $alert = 'Los datos introducidos son incorrectos';
                    }
                break;
                case 'reconnect':
                    session_start();
                    if(isset($_SESSION['login']) && $_SESSION['login'] != "" && isset($_SESSION['idSucursalActual']) && $_SESSION['idSucursalActual'] != "")
                    {
                        $_SESSION["reConnect"] = 0;
                        $_SESSION["connect"] = 1;
                        liberar_bd();
                        $selectDatosUSuario = 'CALL sp_login_select_exist_usuario(  "'.utf8_desconvert(strtolower($_SESSION['login'])).'",
                                                                                    "'.utf8_desconvert(strtolower($_POST['txtRePassword'])).'");';

                        $datosUsuario = consulta($selectDatosUSuario);
                        $ctaDatosUsuario = cuenta_registros($datosUsuario);
                        if($ctaDatosUsuario == 1)
                        {
                            $_SESSION["reConnect"] = $_SESSION["connect"] = 0;
                            $_SESSION['txtRePassword'] = '';
                            $datUser = siguiente_registro($datosUsuario);
                            $_SESSION["idUser"] = $datUser['id'];
                            $_SESSION[$varIdUser] = $datUser['id'];
                            $_SESSION['token'] = md5(rand().$_SESSION["idUser"]);
                            $_SESSION['usuario'] = utf8_convert($datUser['usuario']);
                            $_SESSION['login'] = utf8_convert($datUser['login']);
                            $_SESSION['tipoUser'] = $datUser['tipoUser'];
                            $_SESSION['idPerfil'] = $datUser['idPerfil'];
                            $_SESSION['perfil'] = $datUser['perfil'];
                            $idSucursalActual = $datUser["idSucActual"];
                            $_SESSION['idSucursalActual'] = $idSucursalActual;

                            //$_SESSION['idSucursalActual'] = $_SESSION['idSucursalActual'];
                            //COOKIES
                            setcookie("id", $datUser['id'], strtotime("+1 day"), "/", "", "", TRUE);

                            //setcookie("idSucursalActual", $_SESSION['idSucursalActual'], time() + (86400 * 30), "/");

                            //DATOS DEL EMPLEADO
                            liberar_bd();
                            $selectDatosEmpledo = 'CALL sp_sistema_select_datos_empleado_usuario('.$_SESSION["idUser"].');';
                            $datosEmpleado = consulta($selectDatosEmpledo);
                            $dtsEmp = siguiente_registro($datosEmpleado);
                            $_SESSION['nomVendedorActual'] = utf8_convert($dtsEmp["nombre"]);
                            $_SESSION['idVendedorActual'] = $dtsEmp["idEmp"];

                            //CTA DE LA SUCURSAL ACTUAL
                            liberar_bd();
                            $datosSucursalActual = 'CALL sp_sistema_select_sucursalId('.$_SESSION['idSucursalActual'].');';
                            $sucursalActual = consulta($datosSucursalActual);
                            $sucAct = siguiente_registro($sucursalActual);
                            $_SESSION['idCtaSistema'] = $sucAct['idCta'];

                            //ALMACEN GENERAL DE LA SUCURSAL
                            liberar_bd();
                            $selectAlmacenGralActual = 'CALL sp_sistema_select_almacen_gral_sucursal('.$_SESSION['idSucursalActual'].');';
                            $almacenGralActual = consulta($selectAlmacenGralActual);
                            $almaAct = siguiente_registro($almacenGralActual);
                            $_SESSION['idAlmacenActual'] = $almaAct["id"];

                            //ACTUALIZAMOS TOKEN DEL USUARIO
                            liberar_bd();
                            $updateToken = 'CALL sp_login_update_token_user('.$_SESSION["idUser"].', "'.$_SESSION["token"].'");';
                            $updateTok = consulta($updateToken);

                            //ACTUALIZAMOS LA ULTIMA CONEXION
                            liberar_bd();
                            $updateConexion = 'CALL sp_sistema_update_ultima_conexion('.$_SESSION["idUser"].');';
                            $updateConect = consulta($updateConexion);

                            $alert = $_SESSION['usuario'];
                        }
                        else
                        {
                            $valAction = "false";
                            $alert = 'Los datos introducidos son incorrectos';
                        }
                    }
                    else
                    {
                        $idReturn = 1;
                        $valAction = "false";
                        $alert = 'A pasado mucho tiempo desde que te fuiste, el sistema se reiniciara';
                    }
                break;
            }
        break;
        case '1':
            switch($_POST["action"])
            {
                case 'valToken':
                    if($_SESSION["idUser"] == "x")
                    {
                        $valAction = "close";
                        break;
                    }

                    liberar_bd();
                    $selectTokenUsuario = 'CALL sp_sistema_select_token_usuario('.$_SESSION["idUser"].');';
                    $tokenUsuario = consulta($selectTokenUsuario);
                    $tokenUs = siguiente_registro($tokenUsuario);
                    if($tokenUs["token"] != $_SESSION["token"])
                    {
                        $valAction = "false";
                        $alert = 'Se ha iniciado sesión en otro dispositivo.';
                        break;
                    }
                break;
                case 'closeCorte':
                    $_SESSION["idUser"] = "x";
                    $valAction = "false";
                    $alert = 'Corte realizado. Cerrar para continuar.';
                break;
                case 'printRetiro':
                    $valAction = "true";
                    $alert = 'Favor de ralizar retiro de efectivo.';
                break;
                case 'printHoraRetiro':
                    $valAction = "true";
                    $alert = 'Favor de ralizar retiro de efectivo correspondiente a su horario.';
                break;
            }
        break;
    }

    echo json_encode(array("valAction"=>$valAction, "alert"=>$alert, "idReturn"=>$idReturn, "txtReturn"=>$txtReturn));