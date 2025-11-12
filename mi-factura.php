<?php
    include_once("sistema/motor/conexionSitio.php");
    include_once("sistema/motor/globales.php");
    conectarSistema();
    //DATOS DE FACTURACION
    /*liberar_bd();
    $selectDatosFacturacion = 'CALL sp_sistema_select_datos_empresa_config();';
    $datosFacturacion = consulta($selectDatosFacturacion);
    $datFact = siguiente_registro($datosFacturacion);
    $cpFact = $datFact["cpExpide"];
    $logo = $datFact["logo"];
    $razonFact = $datFact["razon"];
    $idRegFact = $datFact["claveRegimen"];
    $correoIssue = $datFact["correo"];
    $rfcCsd = $datFact["rfc"];
    $base64cer = $datFact["base64cerForm"];
    $base64key = $datFact["base64keyForm"];
    $passSellos = $datFact["passSellos"];*/
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Facturador</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
        <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/js/bootstrap-select.min.js">-->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"/>
        <!--<link rel="stylesheet" href="https://cdn.datatables.net/select/1.3.4/css/select.dataTables.min.css">-->
        <link rel="stylesheet" href="sistema/css/vendor/select2.min.css">
        <link rel="stylesheet" href="sistema/css/vendor/select2-bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.26/sweetalert2.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
        <style>
            .table-wrapper
            {
                max-height: 225px;
                overflow: auto;
                display:inline-block;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <!--<input type="hidden" id="cpFact" name="cpFact" value="<?=$cpFact?>">
            <input type="hidden" id="logo" name="logo" value="https://portal.caveshop.com.mx/sistema/imagenes/empresa/<?=$logo?>">
            <input type="hidden" id="razonFact" name="razonFact" value="<?=$razonFact?>">
            <input type="hidden" id="idRegFact" name="idRegFact" value="<?=$idRegFact?>">
            <input type="hidden" id="correoIssue" name="correoIssue" value="<?=$correoIssue?>">
            <input type="hidden" id="rfcCsd" name="rfcCsd" value="<?=$rfcCsd?>">
            <textarea hidden id="base64cer" name="base64cer"><?=$base64cer?></textarea>
            <textarea hidden id="base64key" name="base64key"><?=$base64key?></textarea>
            <input type="hidden" id="passSellos" name="passSellos" value="<?=$passSellos?>">-->
            <div class="row divFormCatalogo" id="divFormCatalogo"></div>
        </div>
        <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="sistema/script/sistema/jquery.numeric.js"></script>
        <!--<script type="text/javascript" src="recursos/js/lib/facturama.api.multiemisor.js?v=<?= uniqid(); ?>"></script>
        <script type="text/javascript" src="recursos/js/lib/certificates.js?v=<?= uniqid(); ?>"></script>-->
        <script type="text/javascript" src="sistema/js/vendor/select2.full.js"></script>
        <!--<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>-->
        <script type="text/javascript" src="sistema/script/sistema/globales.js?v=<?= uniqid(); ?>"></script>
        <script type="text/javascript" src="sistema/script/sistema/moduloCatalogos.js?v=<?= uniqid(); ?>"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.26/sweetalert2.all.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    </body>
</html>