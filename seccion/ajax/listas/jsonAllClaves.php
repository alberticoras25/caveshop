<?php
    session_start();
    error_reporting(E_ERROR);
    include_once("../../../sistema/motor/conexionSitio.php");
    include_once("../../../sistema/motor/globales.php");
    conectarSistema();
    $json = [];

    //LISTA DE CLAVES
    $selectListaClaves = "  SELECT
                                clave.id_prod_serv AS id,
                                clave.clave_prod_serv AS nombreClave,
                                clave.descripcion_prod_serv AS txt
                            FROM prod_serv AS clave
                            WHERE  (CONVERT((clave.clave_prod_serv) using utf8) LIKE CONCAT('%', CONVERT('".utf8_desconvert($_GET["q"]["term"])."' using utf8), '%')
                                    OR
                                    CONVERT((clave.descripcion_prod_serv) using utf8) LIKE CONCAT('%', CONVERT('".utf8_desconvert($_GET["q"]["term"])."' using utf8), '%'))
                            ORDER BY nombreClave;";

    $listaClaves = consulta($selectListaClaves);
    while($claves = siguiente_registro($listaClaves))
    {
        $json[] = ['id'=>$claves['id'], 'text'=>'['.utf8_convert($claves["nombreClave"]).'] '.utf8_convert($claves["txt"])];
    }

    echo json_encode($json, JSON_UNESCAPED_UNICODE);