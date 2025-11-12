<?php
    session_start();
    error_reporting(E_ERROR);
    include_once("../../../sistema/motor/conexionSitio.php");
    include_once("../../../sistema/motor/globales.php");
    conectarSistema();

    switch($_POST["catTipo"])
    {
    }

    $formulario = '	<div class="modal-header divModalGral" id="divModalGral">'.$headerModal.'</div>
					<div class="modal-body">'.$bodyModal.'</div>
					<div class="modal-footer">'.$footerModal.'</div>';

    echo json_encode(array("formulario"=>$formulario));