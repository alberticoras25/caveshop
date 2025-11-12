<?php
    /*require __DIR__ . '/vendor/autoload.php';

    use Automattic\WooCommerce\Client;

    $woocommerce = new Client(
        'https://caveshop.com.mx',
        'ck_4e4414140ddb15b00d81149deede6e53530d9f95',
        'cs_79c31f99449f85888d1922d824d04ae241e70dd7',
        [
            'wp_api' => true,
            'version' => 'wc/v3',
            'query_string_auth' => true
        ]
    );*/

    session_start();
    error_reporting(E_ERROR);
    include_once("../../../sistema/motor/conexionSitio.php");
    include_once("../../../sistema/motor/conexionWP.php");
    include_once("../../../sistema/motor/globales.php");
    conectarSistema();
    conectarWP();
    $valCatalogo = "true";
    $alert = $catalogo = $thTable = $tdTable = '';

    switch($_POST["catTipo"])
    {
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

            liberar_bd();
            $selectUsuarios = "  SELECT
                                    usuar.id_usuario AS id,
                                    usuar.login_usuario AS login,
                                    usuar.password_usuario AS pass,
                                    CONCAT(COALESCE(usuar.nombre_usuario,''), ' ', COALESCE(usuar.apelllido_paterno_usuario,''), ' ', COALESCE(usuar.apellido_materno_usuario, '')) AS nombre,
                                    usuar.id_perfil AS idPerf,
                                    perf.nombre_perfil AS perfil,
                                    usuar.estado_usuario AS sts,
                                    usuar.fecha_ultima_conexion_usuario AS dateConect,
                                    DATE_FORMAT(usuar.fecha_ultima_conexion_usuario,\"%d-%m-%Y %h:%i %p\") AS conexion,
                                    usuar.fecha_creacion_usuario AS fecha
                                FROM _perfiles AS perf
                                INNER JOIN _usuarios AS usuar ON perf.id_perfil = usuar.id_perfil
                                WHERE usuar.estado_usuario <> 0
                                AND usuar.id_perfil <> 1 ";

            $catalogos = consulta($selectUsuarios);

            $catalogo .= '  <div class="col-12 mb-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <table class="data-table tableOrder table-striped nowrap">
                                            <thead>
                                                <tr>
                                                    <th>NOMBRE (USUARIO)</th>
                                                    <th>FECHA ALTA</th>
                                                    <th>ESTATUS</th>
                                                    <th>ACCIONES</th>
                                                </tr>
                                            </thead>
                                            <tbody>';
                                            while($cat = siguiente_registro($catalogos))
                                            {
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

                                                if($_SESSION['idPerfil'] == 1 || $_SESSION['idPerfil'] == 6)
                                                    $valPerf = true;
                                                else
                                                {
                                                    if($cat["idUR"] == $_SESSION["idUser"])
                                                        $valPerf = true;
                                                }

                                                $catalogo.= '<tr id="'.$cat["id"].'">
                                                                <td>'.utf8_convert($cat["nombre"]).' ('.utf8_convert($cat["login"]).')</td>
                                                                <td data-order="'.strtotime($cat["fecha"]).'">'.normalize_date($cat["fecha"]).'</td>
                                                                <td>'.$estatus.'</td>
                                                                <td>
                                                                    <div class="btn-group top-right-button-container" role="group">';
                                                                        if($valPerf)
                                                                        {
                                                                            if($btnEdita)
                                                                                $catalogo.= '   <button type="button" class="btn btn-primary icon-button" title="Editar" onClick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'edit\', '.$cat["id"].')">
                                                                                                    <i class="glyph-icon simple-icon-pencil"></i>
                                                                                                </button> ';

                                                                            if($btnChangeSts)
                                                                            {
                                                                                if($valStsInactiva)
                                                                                    $catalogo.= '   <button type="button" class="btn btn-warning icon-button" title="Inactivar" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'inactivate\', '.$cat["id"].')">
                                                                                                        <i class="glyph-icon simple-icon-dislike"></i>
                                                                                                    </button> ';

                                                                                if($valStsActiva)
                                                                                    $catalogo.= '   <button type="button" class="btn btn-success icon-button" title="Activar" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'activate\', '.$cat["id"].')">
                                                                                                        <i class="glyph-icon simple-icon-like"></i>
                                                                                                    </button> ';
                                                                            }

                                                                            if($btnElimina)
                                                                                $catalogo.= '   <button type="button" class="btn btn-danger icon-button" title="Eliminar" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'delete\', '.$cat["id"].')">
                                                                                                    <i class="glyph-icon simple-icon-trash"></i>
                                                                                                </button> ';
                                                                        }
                                                $catalogo.= '	  	</div>
                                                                </td>
                                                             </tr>';
                                            }
            $catalogo.= '			        </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>';
        break;
        case 'customers':
        case 'products':
        case 'sales':
            switch($_POST["catTipo"])
            {
                case 'customers':
                    $arrayCustomers = array();

                    //CLIENTES EN SISTEMA
                    liberar_bd();
                    $selectClientes = ' SELECT cliente.idClienteWC AS idCli
                                        FROM cliente_wc AS cliente
                                        WHERE cliente.estatus_cliente_wc <> 0 ';

                    $clientes = consulta($selectClientes);
                    while($cliente = siguiente_registro($clientes))
                    {
                        $arrayCustomers[] = $cliente;
                    }

                    $selectCustomers = 'SELECT
                                            CAST(J.meta_value AS UNSIGNED) AS idCli,
                                            B.meta_value AS nombre,
                                            C.meta_value AS apellido,
                                            K.user_email AS correo
                                        FROM MMa9o4IX_posts AS A
                                        LEFT JOIN MMa9o4IX_postmeta B ON A.id = B.post_id  AND B.meta_key = "_billing_first_name"
                                        LEFT JOIN MMa9o4IX_postmeta C ON A.id = C.post_id  AND C.meta_key = "_billing_last_name"
                                        LEFT JOIN MMa9o4IX_postmeta J ON A.id = J.post_id  AND J.meta_key = "_customer_user"
                                        LEFT JOIN MMa9o4IX_users K ON J.meta_value = K.ID
                                        WHERE A.post_type = "shop_order"
                                        GROUP BY idCli;';

                    $customers = consulta_wp($selectCustomers);
                    while($cli = siguiente_registro_wp($customers))
                    {
                        $idCliente = $cli["idCli"];
                        if(!in_multiarray($idCliente, $arrayCustomers, "idCli"))
                        {
                            $nombre = htmlentities($cli["nombre"]);
                            $apellido = htmlentities($cli["apellido"]);
                            $correo = htmlentities($cli["correo"]);

                            //CREAMOS EL CLIENTE
                            liberar_bd();
                            $insertCliente = 'CALL sp_sistema_insert_cliente_wc('.$idCliente.', "'.$nombre.'", "'.$apellido.'", "'.$correo.'", '.$_SESSION["idUser"].');';
                            $insertCli = consulta($insertCliente);
                        }
                    }

                    $thTable.= '<tr>
                                    <th>ID</th>
                                    <th>NOMBRE</th>
                                    <th>APELLIDOS</th>
                                    <th>CORREO</th>
                                </tr>';

                    $selectClientes = ' SELECT
                                            cliente.id_cliente_wc AS id,
                                            cliente.idClienteWC AS idCliente,
                                            cliente.nombre_cliente_wc AS nombre,
                                            cliente.apellido_cliente_wc AS apellido,
                                            cliente.correo_cliente_wc AS correo
                                        FROM cliente_wc AS cliente
                                        WHERE cliente.estatus_cliente_wc <> 0';

                    $clientes = consulta($selectClientes);
                    while($cliente = siguiente_registro($clientes))
                    {
                        $tdTable.= '<tr>
                                        <td>'.$cliente["id"].'</td>
                                        <td>'.html_entity_decode($cliente["nombre"]).'</td>
                                        <td>'.html_entity_decode($cliente["apellido"]).'</td>
                                        <td>'.html_entity_decode($cliente["correo"]).'</td>
                                    </tr>';
                    }
                break;
                case 'products':
                    $arrayProducts = array();
                    $arrayProductos = array();

                    //PRODUCTOS EN SISTEMA
                    liberar_bd();
                    $selectProductos = ' SELECT prod.idProdWC AS idProd
                                         FROM producto_wc AS prod
                                         WHERE prod.estatus_producto_wc <> 0 ';

                    $productos = consulta($selectProductos);
                    while($producto = siguiente_registro($productos))
                    {
                        $arrayProductos[] = $producto;
                    }

                    liberar_bd_wp();
                    $selectProducts = ' SELECT
                                            z.ID AS idProd,
                                            z.post_title AS nombre,
                                            a.meta_value AS sku,
                                            x.meta_value AS precio,
                                            b.meta_value AS precioRegular,
                                            c.meta_value AS precioVenta,
                                            GROUP_CONCAT( f.NAME ORDER BY f.NAME SEPARATOR ", ") AS categorias
                                        FROM MMa9o4IX_posts as z
                                        LEFT JOIN MMa9o4IX_postmeta x ON x.post_id = z.ID AND x.meta_key = "_price"
                                        LEFT JOIN MMa9o4IX_postmeta a ON a.post_id = z.ID AND a.meta_key = "_sku"
                                        LEFT JOIN MMa9o4IX_postmeta b ON b.post_id = z.ID AND b.meta_key = "_regular_price"
                                        LEFT JOIN MMa9o4IX_postmeta c ON c.post_id = z.ID AND c.meta_key = "_sale_price"
                                        LEFT JOIN MMa9o4IX_term_relationships d ON d.object_id = z.ID
                                        LEFT JOIN MMa9o4IX_term_taxonomy e ON d.term_taxonomy_id = e.term_taxonomy_id AND e.taxonomy = "product_cat"
                                        LEFT JOIN MMa9o4IX_terms f ON e.term_id = f.term_id
                                        WHERE z.post_type = "product"
                                        AND z.post_status = "publish"
                                        GROUP BY z.ID
                                        ORDER BY z.post_title ASC';

                    $products = consulta_wp($selectProducts);
                    while($prod = siguiente_registro_wp($products))
                    {
                        $idProducto = $prod["idProd"];
                        if(!in_multiarray($idProducto, $arrayProductos, "idProd"))
                        {
                            $precio = $precioRegular = $precioVenta = 0;
                            $nombre = htmlentities($prod["nombre"]);
                            $sku = $prod["sku"];

                            if($prod["precio"] != "")
                                $precio = $prod["precio"];

                            if($prod["precioRegular"] != "")
                                $precioRegular = $prod["precioRegular"];

                            if($prod["precioVenta"] != "")
                                $precioVenta = $prod["precioVenta"];

                            $categorias = htmlentities($prod["categorias"]);

                            //CREAMOS EL PRODUCTO
                            liberar_bd();
                            $insertProducto = 'CALL sp_sistema_insert_producto_wc(  '.$idProducto.', "'.$nombre.'", "'.$sku.'", '.$precio.', '.$precioRegular.', '.$precioVenta.',
                                                                                    "'.$categorias.'", '.$_SESSION["idUser"].');';
                            $insertProd = consulta($insertProducto);
                        }
                    }

                    //PREMISOS DE ACCIONES
                    liberar_bd();
                    $selectPermisosAcciones = 'CALL sp_sistema_select_permisos_acciones_usuario_modulo('.$_SESSION["idUser"].', 11401);';
                    $permisosAcciones = consulta($selectPermisosAcciones);
                    while($acciones = siguiente_registro($permisosAcciones))
                    {
                        switch(utf8_convert($acciones["accion"]))
                        {
                            case 'Modificación':$btnEdita = true;break;
                        }
                    }

                    $thTable.= '<tr>
                                    <th>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input select-all" name="chkDet" id="chkDet" id="select-all">
                                            <label class="custom-control-label" for="chkDet">TASA CERO</label>
                                        </div>
                                    </th>
                                    <th>ID</th>
                                    <th>NOMBRE</th>
                                    <th>TIPO</th>
                                    <th>SKU</th>
                                    <th>CLAVE SAT</th>
                                    <th>UNIDAD</th>
                                    <th>ACCIONES</th>
                                </tr>';

                    $selectProductos = ' SELECT
                                            producto.id_producto_wc AS id,
                                            producto.idProdWC AS idWC,
                                            producto.id_prod_serv AS idProdServ,
                                            prodServ.clave_prod_serv AS claveProdServ,
                                            prodServ.descripcion_prod_serv AS txtClave,
                                            producto.id_unidad AS idUnid,
                                            unid.clave_unidad AS claveUnid,
                                            unid.nombre_unidad AS txtUnidad,
                                            producto.nombre_producto_wc AS nombre,
                                            producto.sku_producto_wc AS sku,
                                            producto.precio_producto_wc AS precio,
                                            producto.precio_regular_producto_wc AS precioReg,
                                            producto.precio_sale_producto_wc AS precioSale,
                                            producto.categoria_producto_wc AS categorias,
                                            producto.tasa_cero_producto_wc AS tc,
                                            producto.sub_producto_wc AS tipoProd
                                        FROM producto_wc AS producto
                                        LEFT JOIN prod_serv AS prodServ ON producto.id_prod_serv = prodServ.id_prod_serv
                                        LEFT JOIN unidades AS unid ON producto.id_unidad = unid.id_unidad
                                        WHERE producto.estatus_producto_wc <> 0 ';

                    $productos = consulta($selectProductos);
                    while($cat = siguiente_registro($productos))
                    {
                        $clave = $unidad = '';
                        if($cat["idProdServ"] != 0)
                            $clave = '['.utf8_convert($cat["claveProdServ"]).'] '.utf8_convert($cat["txtClave"]);

                        if($cat["idUnid"] != 0)
                            $unidad = '['.utf8_convert($cat["claveUnid"]).'] '.utf8_convert($cat["txtUnidad"]);

                        $chkDet = '';
                        if($cat["tc"] == 1)
                            $chkDet = 'checked';

                        $txtTipo = 'SIMPLE';
                        if($cat["tipoProd"] == 1)
                            $txtTipo = 'COMPUESTO';

                        $tdTable.= '<tr>
                                        <td><input '.$chkDet.' name="chkDet'.$cat["id"].'" id="chkDet'.$cat["id"].'" data-idprod="'.$cat["id"].'" type="checkbox" class="chkDet chkDet'.$cat["id"].'"></td>
                                        <td>'.$cat["idWC"].'</td>
                                        <td>'.html_entity_decode($cat["nombre"]).'</td>
                                        <td>'.$txtTipo.'</td>
                                        <td>'.$cat["sku"].'</td>
                                        <td>'.$clave.'</td>
                                        <td>'.$unidad.'</td>
                                        <td>
                                            <div class="btn-group top-right-button-container" role="group">
                                                <button type="button" class="btn btn-dark icon-button" title="Modificar detalles" onClick="formCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'editDetail\', '.$cat["id"].')">
                                                    <i class="glyph-icon simple-icon-list"></i>
                                                </button>';
                                                if($btnEdita)
                                                    $tdTable.= '<button type="button" class="btn btn-primary icon-button see_sidemenu_r_cat" title="Editar" onClick="muestra_page(\'myModalContent\', \''.$_POST["catTipo"].'\', \'edit\', '.$cat["id"].')">
                                                                    <i class="glyph-icon simple-icon-pencil"></i>
                                                                </button> ';
                        $tdTable.= '	  	</div>
                                        </td>
                                    </tr>';
                    }
                break;
                case 'sales':
                    $arrayOrders = array();
                    $arrayFacturas = array();

                    //VENTAS EN SISTEMA
                    liberar_bd();
                    $selectVentas = 'SELECT sale.id_pedido_wc AS idPedido
                                     FROM factura AS sale
                                     WHERE sale.estatus_factura <> 0 ';

                    $ventas = consulta($selectVentas);
                    while($sale = siguiente_registro($ventas))
                    {
                        $arrayOrders[] = $sale;
                    }

                    liberar_bd_wp();
                    $selectOrders = "select
                                        p.ID as idPedido,
                                        p.post_date AS fechaPedido,
                                        max( CASE WHEN pm.meta_key = '_customer_user' and p.ID = pm.post_id THEN pm.meta_value END ) as idCliente,
                                        max( CASE WHEN pm.meta_key = '_billing_email' and p.ID = pm.post_id THEN pm.meta_value END ) as correo,
                                        max( CASE WHEN pm.meta_key = '_billing_first_name' and p.ID = pm.post_id THEN pm.meta_value END ) as nombre,
                                        max( CASE WHEN pm.meta_key = '_billing_last_name' and p.ID = pm.post_id THEN pm.meta_value END ) as apellido,
                                        max( CASE WHEN pm.meta_key = '_order_total' and p.ID = pm.post_id THEN pm.meta_value END ) as total
                                    from MMa9o4IX_posts AS p
                                    inner join MMa9o4IX_postmeta AS pm on p.ID = pm.post_id
                                    inner join MMa9o4IX_woocommerce_order_items AS oi on p.ID = oi.order_id
                                    where post_type = 'shop_order'
                                    group by p.ID;";

                    $orders = consulta_wp($selectOrders);
                    while($cat = siguiente_registro_wp($orders))
                    {
                        $idPedido = $cat["idPedido"];
                        if(!in_multiarray($idPedido, $arrayOrders, "idPedido"))
                        {
                            $total = $saldo = $cat["total"];
                            $idCliente = $cat["idCliente"];
                            $fechaPedido = $cat["fechaPedido"];
                            $correo = $cat["correo"];
                            $cliente = $cat["nombre"].' '.$cat["apellido"];

                            //CREAMOS LA FACTURA
                            liberar_bd();
                            $insertFactura = 'CALL sp_sistema_insert_factura('.$idPedido.', '.$idCliente.', "'.$cliente.'", "'.$correo.'", '.$total.', '.$total.',
                                                                             "'.$fechaPedido.'", '.$_SESSION["idUser"].');';
                            $insertFact = consulta($insertFactura);
                            $inFact = siguiente_registro($insertFact);
                            $idFact = $inFact["idFact"];

                            //DETALLES DE LA FACTURA
                            liberar_bd_wp();
                            $selectDetails = " select
                                                    p.order_item_id as idItem,
                                                    max( CASE WHEN pm.meta_key = '_product_id' and p.order_item_id = pm.order_item_id THEN pm.meta_value END ) as idProductoWC,
                                                    p.order_item_name as nombre,
                                                max( CASE WHEN pm.meta_key = '_qty' and p.order_item_id = pm.order_item_id THEN pm.meta_value END ) as cantidad,
                                                max( CASE WHEN pm.meta_key = '_line_subtotal' and p.order_item_id = pm.order_item_id THEN pm.meta_value END ) as subtotal,
                                                max( CASE WHEN pm.meta_key = '_line_subtotal_tax' and p.order_item_id = pm.order_item_id THEN pm.meta_value END ) as subTotalImpuestos,
                                                max( CASE WHEN pm.meta_key = '_line_tax' and p.order_item_id = pm.order_item_id THEN pm.meta_value END ) as impuestos,
                                                max( CASE WHEN pm.meta_key = '_tax_class' and p.order_item_id = pm.order_item_id THEN pm.meta_value END ) as claseImpuestos,
                                                max( CASE WHEN pm.meta_key = '_line_total' and p.order_item_id = pm.order_item_id THEN pm.meta_value END ) as total
                                                from MMa9o4IX_woocommerce_order_items as p, MMa9o4IX_woocommerce_order_itemmeta as pm
                                                where order_item_type = 'line_item'
                                                and p.order_id = ".$idPedido."
                                                and p.order_item_id = pm.order_item_id
                                                group by p.order_item_id;";

                            $details = consulta_wp($selectDetails);
                            while($det = siguiente_registro_array_wp($details))
                            {
                                $cantidad = $subtotal = $subTotalImpuestos = $impuestos = $total = 0;

                                if($det["cantidad"] != "")
                                    $cantidad = $det["cantidad"];

                                if($det["subtotal"] != "")
                                    $subtotal = $det["subtotal"];

                                if($det["subTotalImpuestos"] != "")
                                    $subTotalImpuestos = $det["subTotalImpuestos"];

                                if($det["impuestos"] != "")
                                    $impuestos = $det["impuestos"];

                                if($det["total"] != "")
                                    $total = $det["total"];

                                $nombre = htmlentities($det["nombre"]);

                                liberar_bd();
                                $insertDetalleFactura = 'CALL sp_sistema_insert_detalle_factura('.$idFact.', '.$det["idItem"].', '.$det["idProductoWC"].',
                                                                                                "'.$nombre.'", '.$cantidad.', '.$subtotal.', '.$subTotalImpuestos.',
                                                                                                '.$impuestos.', "'.utf8_desconvert($det["claseImpuestos"]).'", '.$total.', '.$_SESSION["idUser"].');';
                                $insertDetFact = consulta($insertDetalleFactura);
                            }
                        }
                    }

                    //CHECAMOS FILTROS
                    $iparr = explode(" - ", $_POST["fechaReporte"]);
                    $iparr[0] = str_replace('/',"-",$iparr[0]);
                    $iparr[1] = str_replace('/',"-",$iparr[1]);
                    $fechaIniFormat = normalize_date2($iparr[0]);
                    $fechaFinFormat = normalize_date2($iparr[1]);
                    $fechaIni = $fechaIniFormat.' 00:00:00';
                    $fechaFin = $fechaFinFormat.' 23:59:59';

                    //PREMISOS DE ACCIONES
                    liberar_bd();
                    $selectPermisosAcciones = 'CALL sp_sistema_select_permisos_acciones_usuario_modulo('.$_SESSION["idUser"].', 17301);';
                    $permisosAcciones = consulta($selectPermisosAcciones);
                    while($acciones = siguiente_registro($permisosAcciones))
                    {
                        switch(utf8_convert($acciones["accion"]))
                        {
                            case 'Descargar factura':$btnDownload = true;break;
                            case 'Cancelar factura':$btnCancelar = true;break;
                        }
                    }

                    $thTable.= '<tr>
                                    <th>ACCIONES</th>
                                    <th>ID PEDIDO</th>
                                    <th>FECHA</th>
                                    <th>CLIENTE<br>CORREO</th>
                                    <th>FORMA DE PAGO<br>METODO DE PAGO<br>UUID</th>
                                    <th>TOTAL</th>
                                    <th>ESTATUS</th>
                                </tr>';

                    /*while($cat = siguiente_registro_wp($orders))
                    {
                        $idPedido = $cat["idPedido"];

                        //REVISAMOS SI EXISTE
                        liberar_bd();
                        $selectFactura = 'CALL sp_sistema_select_pedido_sys_id_wc('.$idPedido.');';
                        $factura = consulta($selectFactura);
                        $ctaFactura = cuenta_registros($factura);
                        if($ctaFactura == 0)
                        {
                            $total = $saldo = $cat["total"];
                            $idCliente = $cat["idCliente"];
                            $fechaPedido = $cat["fechaPedido"];
                            $correo = $cat["correo"];
                            $cliente = $cat["nombre"].' '.$cat["apellido"];

                            //CREAMOS LA FACTURA
                            liberar_bd();
                            $insertFactura = 'CALL sp_sistema_insert_factura('.$idPedido.', '.$idCliente.', "'.$cliente.'", "'.$correo.'", '.$total.', '.$total.',
                                                                             "'.$fechaPedido.'", '.$_SESSION["idUser"].');';
                            $insertFact = consulta($insertFactura);
                        }
                    }*/

                    //ESTATUS
                    $selectEstatus = array_values(array_sort($_POST['selectEstatus'], 'idSts', SORT_ASC));
                    $countSelectEstatus = count($selectEstatus);
                    if($countSelectEstatus >= 1)
                    {
                        $i = 1;
                        foreach($selectEstatus as $value)
                        {
                            $conect = ' OR ';
                            if($i ==  $countSelectEstatus)
                                $conect = '';

                            extract($value);
                            $sqlSts.= ' sale.estatus_factura = '.$idSts.$conect;
                            $i++;
                        }

                        $sqlEstatus = ' AND ('.$sqlSts.') ';
                    }

                    liberar_bd();
                    $selectVentas = 'SELECT
                                         sale.id_factura AS id,
                                         sale.id_pedido_wc AS idPedido,
                                         sale.id_cliente_wc AS idCliente,
                                         sale.nombre_cliente_wc AS nombreCliente,
                                         sale.correo_cliente_wc AS correoCliente,
                                         sale.uuid_factura AS uuid,
                                         sale.id_facturama AS idFacturama,
                                         sale.serie_facturama AS serie,
                                         sale.folio_facturama AS folio,
                                         sale.talon_folios AS talon,
                                         sale.motivo,
                                         sale.acuseXmlBase64,
                                         sale.cancelationDate,
                                         sale.idForma,
                                         sale.idMetodo,
                                         sale.total_factura AS total,
                                         sale.saldo_factura AS saldo,
                                         sale.fecha_factura AS fecha,
                                         sale.fecha_wc AS fechaWC,
                                         sale.estatus_factura AS estatus,
                                         formaP.clave_forma_pago AS claveForma,
                                         formaP.descripcion_forma_pago AS txtForma,
                                         metodoP.clave_metodo_pago AS claveMetodo,
                                         metodoP.descripcion_metodo_pago AS txtMetodo
                                    FROM factura AS sale
                                    LEFT JOIN formas_pago AS formaP ON sale.idForma = CONVERT(formaP.clave_forma_pago using utf8) collate utf8_general_ci
                                    LEFT JOIN metodos_pago AS metodoP ON sale.idMetodo = CONVERT(metodoP.clave_metodo_pago using utf8) collate utf8_general_ci
                                    WHERE sale.estatus_factura <> 0
                                    AND sale.fecha_wc <= "'.$fechaFin.'"
                                    AND sale.fecha_wc >= "'.$fechaIni.'"
                                    '.$sqlEstatus;

                    $ventas = consulta($selectVentas);
                    while($sale = siguiente_registro($ventas))
                    {
                        $idFact = $sale["id"].'_'.$sale["idFacturama"].'_'.$sale["folio"];
                        $txtForma = $txtMetodo = $uuid = '';
                        if($sale["idForma"] != '')
                        {
                            $txtForma = '   <button title="Forma" type="button" class="btn btn-success btn-xs btn-block">
                                                ['.utf8_convert($sale["claveForma"]).']'.utf8_convert($sale["txtForma"]).'
                                            </button>';
                        }

                        if($sale["idMetodo"] != '')
                        {
                            $txtMetodo = '  <button title="Metodo" type="button" class="btn btn-success btn-xs btn-block">
                                                ['.utf8_convert($sale["claveMetodo"]).']'.utf8_convert($sale["txtMetodo"]).'
                                            </button>';
                        }

                        $valActions = false;
                        switch($sale["estatus"])
                        {
                            case 1:
                                $idFact = $sale["idFacturama"].'//'.$sale["id"];
                                $estatus = '<span class="badge badge-pill badge-success mb-1">FACTURADA</span>';
                                $valActions = true;

                                $uuid = '<button title="UUID" type="button" class="btn btn-success btn-xs btn-block">'.$sale["uuid"].'</button>';
                            break;
                            case 2:
                                $estatus = '<span class="badge badge-pill badge-warning mb-1">PENDIENTE</span>';
                            break;
                            case 3:
                                $estatus = '<span class="badge badge-pill badge-warning mb-1">CANCELADA</span>';
                            break;
                        }

                        $tdTable.= '<tr>
                                        <td>
                                            <div class="btn-group top-right-button-container" role="group">';
                                                if($valActions)
                                                {
                                                    if($btnDownload)
                                                        $tdTable.= '<button type="button" class="btn btn-dark icon-button" title="Descargar factura" onClick="actionIntoPage(\'\', \''.$_POST["catTipo"].'\', \'descargar\', \''.$idFact.'\')">
                                                                        <i class="glyph-icon simple-icon-cloud-download"></i>
                                                                    </button> ';

                                                    if($btnCancelar)
                                                        $tdTable.= '<button type="button" class="btn btn-danger icon-button" title="Cancelar factura" onClick="actionCatalogo(\'divFormCatalogo\', \''.$_POST["catTipo"].'\', \'cancelar\', \''.$idFact.'\')">
                                                                        <i class="glyph-icon iconsminds-close"></i>
                                                                    </button> ';
                                                }
                        $tdTable.= '	  	</div>
                                        </td>
                                        <td>'.$sale["idPedido"].'</td>
                                        <td>'.normalize_date_complete($sale["fechaWC"]).'</td>
                                        <td>
                                            <button title="Cliente" type="button" class="btn btn-success btn-xs btn-block">
                                                '.utf8_convert($sale["nombreCliente"]).'
                                            </button>
                                            <button title="Correo" type="button" class="btn btn-success btn-xs btn-block">
                                                '.utf8_convert($sale["correoCliente"]).'
                                            </button>
                                        </td>
                                        <td>'.$txtForma.$txtMetodo.$uuid.'</td>
                                        <td>$ '.number_format($sale["total"], 2).'</td>
                                        <td>'.$estatus.'</td>
                                    </tr>';
                    }
                break;
            }

            $catalogo .= '  <div class="col-12 mb-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <table class="data-table tableOrder table-striped nowrap">
                                            <thead>'.$thTable.'</thead>
                                            <tbody>'.$tdTable.'</tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>';
        break;
    }

    echo json_encode(array("valCatalogo"=>$valCatalogo, "alert"=>$alert, "catalogo"=>$catalogo));