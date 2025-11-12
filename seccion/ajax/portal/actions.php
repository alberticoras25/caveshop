<?php
    session_start();
    error_reporting(E_ERROR);
    include_once("../../../sistema/motor/conexionSitio.php");
    include_once("../../../sistema/motor/globales.php");
    conectarSistema();
    $valAction = "true";
    $newRow = $newSubRow = $alert = $txtReturn = '';
    $idReturn = 0;
    $valReturn = $valSubReturn = false;

    switch($_POST["catTipo"])
    {
        case '0':
            switch($_POST["action"])
            {
                case 'getBulks':
                    unset($_SESSION['per_tables']);
                    //PERMISOS TABLA PERFIL
                    liberar_bd();
                    $selectPermisosTablasPerfil = 'CALL sp_sistema_select_permisos_tablas_perfil('.$_SESSION['idPerfil'].');';
                    $permisosTablasPerfil = consulta($selectPermisosTablasPerfil);
                    while($perTabPerf = siguiente_registro($permisosTablasPerfil))
                    {
                        $_SESSION['per_tables'][] = array('idPer' => $perTabPerf["id"], 'valor' => 1);
                    }
                break;
                case 'getSessionVar':
                    session_start();
                    if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800))
                    {
                        // last request was more than 30 minutes ago
                        session_unset();     // unset $_SESSION variable for the run-time
                        session_destroy();   // destroy session data in storage
                    }
                    $_SESSION['LAST_ACTIVITY'] = time();
                break;
                case 'setSessionConnect':
                    session_start();
                    $_SESSION["reConnect"] = 1;
                break;
                case 'setSessionReConnect':
                    session_start();
                    $_SESSION["reConnect"] = 0;
                    $_SESSION["txtRePassword"] = $_POST["txtRePassword"];
                    $_SESSION["connect"] = 1;
                break;
                case 'setSessionInit':
                    session_start();
                    session_unset();
                    session_destroy();
                break;
            }
        break;
    }

    echo json_encode(array("valAction"=>$valAction, "alert"=>$alert, "idReturn"=>$idReturn, "txtReturn"=>$txtReturn, "newRow"=>$newRow, "newSubRow"=>$newSubRow));