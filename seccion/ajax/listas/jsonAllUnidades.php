<?php
    session_start();
    error_reporting(E_ERROR);
    include_once("../../../sistema/motor/conexionSitio.php");
    include_once("../../../sistema/motor/globales.php");
    conectarSistema();
    $json = [];

    //LISTA DE CLAVES
    $selectListaUnidades = "SELECT
                                 unidad.id_unidad AS id,
                                 unidad.clave_unidad AS nombreClave,
                                 unidad.nombre_unidad AS txt
                            FROM unidades AS unidad
                            WHERE  (CONVERT((unidad.clave_unidad) using utf8) LIKE CONCAT('%', CONVERT('".utf8_desconvert($_GET["q"]["term"])."' using utf8), '%')
                                    OR
                                    CONVERT((unidad.nombre_unidad) using utf8) LIKE CONCAT('%', CONVERT('".utf8_desconvert($_GET["q"]["term"])."' using utf8), '%'))
                            ORDER BY nombreClave;";

    $listaUnidades = consulta($selectListaUnidades);
    while($unidad = siguiente_registro($listaUnidades))
    {
        $json[] = ['id'=>$unidad['id'], 'text'=>'['.utf8_convert($unidad["nombreClave"]).'] '.utf8_convert($unidad["txt"])];
    }

    echo json_encode($json, JSON_UNESCAPED_UNICODE);