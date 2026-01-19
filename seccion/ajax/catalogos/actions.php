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
    $valAction = "true";
    $newRow = $newSubRow = $alert = $txtReturn = '';
    $idReturn = 0;

	switch($_POST["catTipo"])
    {
        case 'mi-factura':
			switch($_POST["action"])
			{
				case 'searchOrder':
					$valFactura = false;
					$inpSubTotal = $inpDescuento = $inpImpuestos = $inpTotal = 0;
					$idPedido = $_POST["folio"];

					//BUSCAMOS FOLIO FACTURADO
					liberar_bd();
					$selectDatosFactura = "CALL sp_sistema_select_pedido_sys_id_wc(".$idPedido.");";
					$datosFactura = consulta($selectDatosFactura);
					$ctaDatosFactura = cuenta_registros($datosFactura);
					if($ctaDatosFactura == 0)
					{
						//REVISAMOS SI EXISTE EN WC
						liberar_bd_wp();
						$selectOrder = "select
											p.post_date AS fechaPedido,
											max( CASE WHEN pm.meta_key = '_customer_user' and p.ID = pm.post_id THEN pm.meta_value END ) as idCliente,
											max( CASE WHEN pm.meta_key = '_billing_email' and p.ID = pm.post_id THEN pm.meta_value END ) as correo,
											max( CASE WHEN pm.meta_key = '_billing_first_name' and p.ID = pm.post_id THEN pm.meta_value END ) as nombre,
											max( CASE WHEN pm.meta_key = '_billing_last_name' and p.ID = pm.post_id THEN pm.meta_value END ) as apellido,
											max( CASE WHEN pm.meta_key = '_order_total' and p.ID = pm.post_id THEN pm.meta_value END ) as total
										from wpll_posts AS p
										inner join wpll_postmeta AS pm on p.ID = pm.post_id
										inner join wpll_woocommerce_order_items AS oi on p.ID = oi.order_id
										where post_type = 'shop_order'
										and p.ID = ".$idPedido."
										group by p.ID;";

						$order = consulta_wp($selectOrder);
						$ctaOrder = cuenta_registros_wp($order);
						if($ctaOrder == 1)
						{
							$cat = siguiente_registro_wp($order);
							$total = $saldo = $cat["total"];
							$idCliente = $cat["idCliente"];
							$fechaPedido = $cat["fechaPedido"];
							$correo = $cat["correo"];
							$cliente = $cat["nombre"].' '.$cat["apellido"];

							//CREAMOS LA FACTURA
							liberar_bd();
							$insertFactura = 'CALL sp_sistema_insert_factura('.$idPedido.', '.$idCliente.', "'.$cliente.'", "'.$correo.'", '.$total.', '.$total.',
                                                                             "'.$fechaPedido.'", 1);';
							$insertFact = consulta($insertFactura);
							$inFact = siguiente_registro($insertFact);
							$idFactura = $idFact = $inFact["idFact"];
                            
                            //DATOS DE LA FACTURA
                            liberar_bd();
                            $selectFacturaNew = 'CALL sp_sistema_select_datos_factura('.$idFactura.');';
                            $facturaNew = consulta($selectFacturaNew);
                            $factNew = siguiente_registro($facturaNew);
                            
                            $fechaPedido = date("m/d/Y", strtotime($fechaPedido));

							$i = 1;
							$txtReturn.= '  <table id="tablePedido" class="table table-striped table-hover table-wrapper">
  												<thead>
													<tr>
                                                        <th colspan="3">
                                                            Detalles de Pedido #'.$idPedido.'
                                                            <input type="hidden" id="nombreCliente" name="nombreCliente" value="'.$cliente.'"/>
                                                            <input type="hidden" id="idCliWC" name="idCliWC" value="'.$idCliente.'"/>
                                                            <input type="hidden" id="fechaPedido" name="fechaPedido" value="'.$fechaPedido.'"/>
                                                        </th>
                                                    </tr>
													<tr>
														<th>#</th><th>Cantidad</th><th>Producto</th>
													</tr>
												</thead>
												<tbody>';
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
																		from wpll_woocommerce_order_items as p, wpll_woocommerce_order_itemmeta as pm
																		where order_item_type = 'line_item'
																		and p.order_id = ".$idPedido."
																		and p.order_item_id = pm.order_item_id
																		group by p.order_item_id;";

													$details = consulta_wp($selectDetails);
													while($det = siguiente_registro_array_wp($details))
													{
                                                        $idProdWC = 'PROD'.$det["idProductoWC"];
                                                        
														$valSubDet = false;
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
																														'.$impuestos.', "'.utf8_desconvert($det["claseImpuestos"]).'", '.$total.', 1);';
														$insertDetFact = consulta($insertDetalleFactura);
														$inDetFact = siguiente_registro($insertDetFact);
														$idDet = $inDetFact["id"];

														//DATOS DEL DETALLE
														liberar_bd();
														$selectDatosDetalle = 'CALL sp_sistema_select_datos_detalles_factura_id('.$idDet.');';
														$datosDetalle = consulta($selectDatosDetalle);
														$det = siguiente_registro($datosDetalle);
														$idProd = $det["idProd"];
														$codigoInt = 'S/C';
														$cantidad = $det["cantidad"];
														$tasaCero = $det["tasaCero"];
														$subProd = $det["subProd"];

														/*if($subProd == 1)
														{
															$valSubDet = true;
															$pp = $det["precio"];
															$totalDet = $det["total"];
															$totalCalc = $cantidad * $pp;

															//DETALLES IMP Y TC
															liberar_bd();
															$selectDetProd = 'CALL sp_sistema_select_sub_det_prod('.$idProd.');';
															$selDetProd = consulta($selectDetProd);
															$detProd = siguiente_registro($selDetProd);
															$idPImp = $detProd["idPImp"];
															$idPTCero = $detProd["idPTCero"];
															$idUImp = $detProd["idUImp"];
															$idUTCero = $detProd["idUTCero"];
															$txtImp = $detProd["txtImp"];
															$txtUnidadImp = $detProd["txtUnidadImp"];

															$txtTCero = $detProd["txtTCero"];
															$claveImp = $detProd["claveProdServImp"];
															$unidadImp = $detProd["claveUnidImp"];
															$claveTC = $detProd["claveProdServTCero"];
															$unidadTC = $detProd["claveUnidTCero"];
															$txtUnidadTCero = $detProd["txtUnidadTCero"];

															if($totalDet < $totalCalc)
															{
																$precioCalc = $totalDet / $cantidad;

																$propImp = ($detProd["totalImp"] * 100) / $pp;
																$propTC = ($detProd["totalTCero"] * 100) / $pp;
																$propImp = number_format($propImp, 2, '.', '');
																$propTC = number_format($propTC, 2, '.', '');

																$precioImp = ($precioCalc * $propImp) / 100;
																$precioTC = ($precioCalc * $propTC) / 100;
																$precioImp = number_format($precioImp, 2, '.', '');
																$precioTC = number_format($precioTC, 2, '.', '');

																$pp = $precioCalc;
															}
															else
															{
																$precioImp = $detProd["totalImp"];
																$precioTC = $detProd["totalTCero"];
															}

															$sumaImp = ($precioImp * $totalDet) / $pp;
															$sumaTC = ($precioTC * $totalDet) / $pp;
															$subtotalTC = $sumaTC = number_format($sumaTC, 2, '.', '');
															$subtotalImp = $sumaImp/1.16;
															$subtotalImp = number_format($subtotalImp, 2, '.', '');
															$impuestoImp = $sumaImp - $subtotalImp;

															$newPriceImp = $precioImp / $cantidad;
															$newPriceTC = $precioTC / $cantidad;
															$impuestoTC = 0;
														}
														else
														{*/
															$clave = $det["claveProdServ"];
															$unidad = $det["claveUnid"];
															$txtUnid = $det["txtUnid"];
															$newPrice = $det["precio"];
															$total = $det["total"];

															if($tasaCero == 1)
															{
																$subtotal = $total;
																$subtotal = number_format($subtotal, 2, '.', '');
																$impuesto = 0;
															}
															else
															{
																$subtotal = $total/1.16;
																$subtotal = number_format($subtotal, 2, '.', '');
																$impuesto = $total - $subtotal;
															}
															$suma = $total;
														/*}*/

														/*if($valSubDet)
														{
															$txtReturn.= '	<tr>
																				<td>'.$i.'</td>
																				<td></td>
																				<td>'.$det["nombre"].'</td>
																			</tr>
																			<tr class="trDetalle" data-iddet="'.$idDet.'_1">
																				<td>
																					<!--<input type="hidden" id="tipoDet'.$idDet.'_1" name="tipoDet'.$idDet.'_1" value="1">
																					<input type="hidden" id="codeInt'.$idDet.'_1" name="codeInt'.$idDet.'_1" value="'.$codigoInt.'">
																					<input type="hidden" id="cantidad'.$idDet.'_1" name="cantidad'.$idDet.'_1" value="'.$cantidad.'">
																					<input type="hidden" id="precio'.$idDet.'_1" name="precio'.$idDet.'_1" value="'.$newPriceImp.'">
																					<input type="hidden" id="subtotal'.$idDet.'_1" name="subtotal'.$idDet.'_1" value="'.$subtotalImp.'">
																					<input type="hidden" id="impuesto'.$idDet.'_1" name="impuesto'.$idDet.'_1" value="'.$impuestoImp.'">
																					<input type="hidden" id="total'.$idDet.'_1" name="total'.$idDet.'_1" value="'.$sumaImp.'">
																					<input type="hidden" id="clave'.$idDet.'_1" name="clave'.$idDet.'_1" value="'.$claveImp.'">
																					<input type="hidden" id="unidad'.$idDet.'_1" name="unidad'.$idDet.'_1" value="'.$unidadImp.'">
																					<input type="hidden" id="txtunidad'.$idDet.'_1" name="txtunidad'.$idDet.'_1" value="'.$txtUnidadImp.'">
																					<input type="hidden" id="txtDesc'.$idDet.'_1" name="txtDesc'.$idDet.'_1" value="'.html_entity_decode($txtImp).'">-->
																					'.$i.'.1</td>
																				<td>'.$cantidad.'</td>
																				<td>'.$txtImp.'</td>
																			</tr>
																			<tr class="trDetalle" data-iddet="'.$idDet.'_2">
																				<td>
																					<!--<input type="hidden" id="tipoDet'.$idDet.'_2" name="tipoDet'.$idDet.'_2" value="0">
																					<input type="hidden" id="codeInt'.$idDet.'_2" name="codeInt'.$idDet.'_2" value="'.$codigoInt.'">
																					<input type="hidden" id="cantidad'.$idDet.'_2" name="cantidad'.$idDet.'_2" value="'.$cantidad.'">
																					<input type="hidden" id="precio'.$idDet.'_2" name="precio'.$idDet.'_2" value="'.$newPriceTC.'">
																					<input type="hidden" id="subtotal'.$idDet.'_2" name="subtotal'.$idDet.'_2" value="'.$subtotalTC.'">
																					<input type="hidden" id="impuesto'.$idDet.'_2" name="impuesto'.$idDet.'_2" value="'.$impuestoTC.'">
																					<input type="hidden" id="total'.$idDet.'_2" name="total'.$idDet.'_2" value="'.$sumaTC.'">
																					<input type="hidden" id="clave'.$idDet.'_2" name="clave'.$idDet.'_2" value="'.$claveTC.'">
																					<input type="hidden" id="unidad'.$idDet.'_2" name="unidad'.$idDet.'_2" value="'.$unidadTC.'">
																					<input type="hidden" id="txtunidad'.$idDet.'_2" name="txtunidad'.$idDet.'_2" value="'.$txtUnidadTCero.'">
																					<input type="hidden" id="txtDesc'.$idDet.'_2" name="txtDesc'.$idDet.'_2" value="'.html_entity_decode($txtTCero).'">-->
																					'.$i.'.2
																				</td>
																				<td>'.$cantidad.'</td>
																				<td>'.$txtTCero.'</td>
																			</tr>';

															$inpSubTotal = $inpSubTotal + $subtotalImp + $subtotalTC;
															$inpDescuento = $inpDescuento + 0;
															$inpImpuestos = $inpImpuestos + $impuestoImp + $impuestoTC;
															$inpTotal = $inpTotal + $sumaImp + $sumaTC;
														}
														else
														{*/
															$txtReturn.= '	<tr class="trDetalle" data-iddet="'.$idDet.'">
																				<td>
                                                                                    <!--<input type="hidden" id="tipoDet'.$idDet.'" name="tipoDet'.$idDet.'" value="1">
																					<input type="hidden" id="codeInt'.$idDet.'" name="codeInt'.$idDet.'" value="'.$codigoInt.'">
																					<input type="hidden" id="cantidad'.$idDet.'" name="cantidad'.$idDet.'" value="'.$cantidad.'">
																					<input type="hidden" id="precio'.$idDet.'" name="precio'.$idDet.'" value="'.$newPrice.'">
																					<input type="hidden" id="subtotal'.$idDet.'" name="subtotal'.$idDet.'" value="'.$subtotal.'">
																					<input type="hidden" id="impuesto'.$idDet.'" name="impuesto'.$idDet.'" value="'.$impuesto.'">
																					<input type="hidden" id="total'.$idDet.'" name="total'.$idDet.'" value="'.$suma.'">
																					<input type="hidden" id="clave'.$idDet.'" name="clave'.$idDet.'" value="'.$clave.'">
																					<input type="hidden" id="unidad'.$idDet.'" name="unidad'.$idDet.'" value="'.$unidad.'">
																					<input type="hidden" id="txtunidad'.$idDet.'" name="txtunidad'.$idDet.'" value="'.$txtUnid.'">
																					<input type="hidden" id="txtDesc'.$idDet.'" name="txtDesc'.$idDet.'" value="'.html_entity_decode($det["nombre"]).'">-->
                                                                                        
																					<input type="hidden" id="idProdWC'.$idDet.'" name="idProdWC'.$idDet.'" value="'.$idProdWC.'">
                                                                                    <input type="hidden" id="cantidad'.$idDet.'" name="cantidad'.$idDet.'" value="'.$cantidad.'">
                                                                                    <input type="hidden" id="precio'.$idDet.'" name="precio'.$idDet.'" value="'.$newPrice.'">
                                                                                    <input type="hidden" id="total'.$idDet.'" name="total'.$idDet.'" value="'.$suma.'">
                                                                                    <input type="hidden" id="almacen'.$idDet.'" name="almacen'.$idDet.'" value="1">
                                                                                    '.$i.'
																				</td>
																				<td>'.$cantidad.'</td>
																				<td>'.$det["nombre"].'</td>
																			</tr>';

															$inpSubTotal = $inpSubTotal + $subtotal;
															$inpDescuento = $inpDescuento + 0;
															$inpImpuestos = $inpImpuestos + $impuesto;
															$inpTotal = $inpTotal + $total;
														/*}*/

														$i++;
													}
							$txtReturn.= '  	</tbody>
  											</table>';

							$valFactura = true;
						}
						else
						{
							$valAction = "false";
							$alert = 'El folio de pedido no existe';
						}
					}
					else
					{
						$factura = siguiente_registro($datosFactura);
						$idFactura = $factura["id"];
                        $cliente = $factura["nombreCliente"];
                        $fechaPedido = $factura["fechaWC"];
                        $idCliWC = 'CLI'.formatNumberZero($factura["idCliente"], 5);
						switch($factura["estatus"])
						{
							case 1:
								$valAction = "false";
								$alert = 'Este folio del pedido ya fue facturado';
							break;
							case 2:
                                $fechaPedido = date("m/d/Y", strtotime($fechaPedido));
                                
								$valFactura = true;
								$i = 1;
								$txtReturn.= '  <table id="tablePedido" class="table table-striped table-hover table-wrapper">
  													<thead>
														<tr>
                                                            <th colspan="3">
                                                                Detalles de Pedido #'.$idPedido.'
                                                                <input type="hidden" id="nombreCliente" name="nombreCliente" value="'.$cliente.'"/>
                                                                <input type="hidden" id="idCliWC" name="idCliWC" value="'.$idCliWC.'"/>
                                                                <input type="hidden" id="fechaPedido" name="fechaPedido" value="'.$fechaPedido.'"/>
                                                            </th>
                                                        </tr>
														<tr>
															<th>#</th><th>Cantidad</th><th>Producto</th>
														</tr>
													</thead>
													<tbody>';
														//DETALLES DEL PEDIDO
														liberar_bd();
														$selectDetallesFactura = 'CALL sp_sistema_select_detalles_factura_id('.$idFactura.');';
														$detallesFactura = consulta($selectDetallesFactura);
														while($det = siguiente_registro($detallesFactura))
														{
                                                            $idProdWC = 'PROD'.$det["idProdWC"];
                                                            
															$valSubDet = false;
															$idDet = $det["idDet"];
															$idProd = $det["idProd"];
															$codigoInt = 'S/C';
															$cantidad = $det["cantidad"];
															$tasaCero = $det["tasaCero"];
															$subProd = $det["subProd"];

															/*if($subProd == 1)
															{
																$valSubDet = true;
																$pp = $det["precio"];
																$totalDet = $det["total"];
																$totalCalc = $cantidad * $pp;

																//DETALLES IMP Y TC
																liberar_bd();
																$selectDetProd = 'CALL sp_sistema_select_sub_det_prod('.$idProd.');';
																$selDetProd = consulta($selectDetProd);
																$detProd = siguiente_registro($selDetProd);
																$idPImp = $detProd["idPImp"];
																$idPTCero = $detProd["idPTCero"];
																$idUImp = $detProd["idUImp"];
																$idUTCero = $detProd["idUTCero"];
																$txtImp = $detProd["txtImp"];
																$txtUnidadImp = $detProd["txtUnidadImp"];

																$txtTCero = $detProd["txtTCero"];
																$claveImp = $detProd["claveProdServImp"];
																$unidadImp = $detProd["claveUnidImp"];
																$claveTC = $detProd["claveProdServTCero"];
																$unidadTC = $detProd["claveUnidTCero"];
																$txtUnidadTCero = $detProd["txtUnidadTCero"];

																if($totalDet < $totalCalc)
																{
																	$precioCalc = $totalDet / $cantidad;

																	$propImp = ($detProd["totalImp"] * 100) / $pp;
																	$propTC = ($detProd["totalTCero"] * 100) / $pp;
																	$propImp = number_format($propImp, 2, '.', '');
																	$propTC = number_format($propTC, 2, '.', '');

																	$precioImp = ($precioCalc * $propImp) / 100;
																	$precioTC = ($precioCalc * $propTC) / 100;
																	$precioImp = number_format($precioImp, 2, '.', '');
																	$precioTC = number_format($precioTC, 2, '.', '');

																	$pp = $precioCalc;
																}
																else
																{
																	$precioImp = $detProd["totalImp"];
																	$precioTC = $detProd["totalTCero"];
																}

																$sumaImp = ($precioImp * $totalDet) / $pp;
																$sumaTC = ($precioTC * $totalDet) / $pp;
																$subtotalTC = $sumaTC = number_format($sumaTC, 2, '.', '');
																$subtotalImp = $sumaImp/1.16;
																$subtotalImp = number_format($subtotalImp, 2, '.', '');
																$impuestoImp = $sumaImp - $subtotalImp;

																$newPriceImp = $precioImp / $cantidad;
																$newPriceTC = $precioTC / $cantidad;
																$impuestoTC = 0;
															}
															else
															{*/
																$clave = $det["claveProdServ"];
																$unidad = $det["claveUnid"];
																$txtUnid = $det["txtUnid"];
																$newPrice = $det["precio"];
																$total = $det["total"];

																if($tasaCero == 1)
																{
																	$subtotal = $total;
																	$subtotal = number_format($subtotal, 2, '.', '');
																	$impuesto = 0;
																}
																else
																{
																	$subtotal = $total/1.16;
																	$subtotal = number_format($subtotal, 2, '.', '');
																	$impuesto = $total - $subtotal;
																}
																$suma = $total;
															/*}*/

															/*if($valSubDet)
															{
																$txtReturn.= '	<tr>
																					<td>'.$i.'</td>
																					<td></td>
																					<td>'.$det["nombre"].'</td>
																				</tr>
																				<tr class="trDetalle" data-iddet="'.$idDet.'_1">
																					<td>
																						<input type="hidden" id="tipoDet'.$idDet.'_1" name="tipoDet'.$idDet.'_1" value="1">
																						<input type="hidden" id="codeInt'.$idDet.'_1" name="codeInt'.$idDet.'_1" value="'.$codigoInt.'">
																						<input type="hidden" id="cantidad'.$idDet.'_1" name="cantidad'.$idDet.'_1" value="'.$cantidad.'">
																						<input type="hidden" id="precio'.$idDet.'_1" name="precio'.$idDet.'_1" value="'.$newPriceImp.'">
																						<input type="hidden" id="subtotal'.$idDet.'_1" name="subtotal'.$idDet.'_1" value="'.$subtotalImp.'">
																						<input type="hidden" id="impuesto'.$idDet.'_1" name="impuesto'.$idDet.'_1" value="'.$impuestoImp.'">
																						<input type="hidden" id="total'.$idDet.'_1" name="total'.$idDet.'_1" value="'.$sumaImp.'">
																						<input type="hidden" id="clave'.$idDet.'_1" name="clave'.$idDet.'_1" value="'.$claveImp.'">
																						<input type="hidden" id="unidad'.$idDet.'_1" name="unidad'.$idDet.'_1" value="'.$unidadImp.'">
																						<input type="hidden" id="txtunidad'.$idDet.'_1" name="txtunidad'.$idDet.'_1" value="'.$txtUnidadImp.'">
																						<input type="hidden" id="txtDesc'.$idDet.'_1" name="txtDesc'.$idDet.'_1" value="'.html_entity_decode($txtImp).'">
																						'.$i.'.1</td>
																					<td>'.$cantidad.'</td>
																					<td>'.$txtImp.'</td>
																				</tr>
																				<tr class="trDetalle" data-iddet="'.$idDet.'_2">
																					<td>
																						<input type="hidden" id="tipoDet'.$idDet.'_2" name="tipoDet'.$idDet.'_2" value="0">
																						<input type="hidden" id="codeInt'.$idDet.'_2" name="codeInt'.$idDet.'_2" value="'.$codigoInt.'">
																						<input type="hidden" id="cantidad'.$idDet.'_2" name="cantidad'.$idDet.'_2" value="'.$cantidad.'">
																						<input type="hidden" id="precio'.$idDet.'_2" name="precio'.$idDet.'_2" value="'.$newPriceTC.'">
																						<input type="hidden" id="subtotal'.$idDet.'_2" name="subtotal'.$idDet.'_2" value="'.$subtotalTC.'">
																						<input type="hidden" id="impuesto'.$idDet.'_2" name="impuesto'.$idDet.'_2" value="'.$impuestoTC.'">
																						<input type="hidden" id="total'.$idDet.'_2" name="total'.$idDet.'_2" value="'.$sumaTC.'">
																						<input type="hidden" id="clave'.$idDet.'_2" name="clave'.$idDet.'_2" value="'.$claveTC.'">
																						<input type="hidden" id="unidad'.$idDet.'_2" name="unidad'.$idDet.'_2" value="'.$unidadTC.'">
																						<input type="hidden" id="txtunidad'.$idDet.'_2" name="txtunidad'.$idDet.'_2" value="'.$txtUnidadTCero.'">
																						<input type="hidden" id="txtDesc'.$idDet.'_2" name="txtDesc'.$idDet.'_2" value="'.html_entity_decode($txtTCero).'">
																						'.$i.'.2
																					</td>
																					<td>'.$cantidad.'</td>
																					<td>'.$txtTCero.'</td>
																				</tr>';

																$inpSubTotal = $inpSubTotal + $subtotalImp + $subtotalTC;
																$inpDescuento = $inpDescuento + 0;
																$inpImpuestos = $inpImpuestos + $impuestoImp + $impuestoTC;
																$inpTotal = $inpTotal + $sumaImp + $sumaTC;
															}
															else
															{*/
																$txtReturn.= '	<tr class="trDetalle" data-iddet="'.$idDet.'">
																					<td>
																						<!--<input type="hidden" id="tipoDet'.$idDet.'" name="tipoDet'.$idDet.'" value="1">
																						<input type="hidden" id="codeInt'.$idDet.'" name="codeInt'.$idDet.'" value="'.$codigoInt.'">
																						<input type="hidden" id="cantidad'.$idDet.'" name="cantidad'.$idDet.'" value="'.$cantidad.'">
																						<input type="hidden" id="precio'.$idDet.'" name="precio'.$idDet.'" value="'.$newPrice.'">
																						<input type="hidden" id="subtotal'.$idDet.'" name="subtotal'.$idDet.'" value="'.$subtotal.'">
																						<input type="hidden" id="impuesto'.$idDet.'" name="impuesto'.$idDet.'" value="'.$impuesto.'">
																						<input type="hidden" id="total'.$idDet.'" name="total'.$idDet.'" value="'.$suma.'">
																						<input type="hidden" id="clave'.$idDet.'" name="clave'.$idDet.'" value="'.$clave.'">
																						<input type="hidden" id="unidad'.$idDet.'" name="unidad'.$idDet.'" value="'.$unidad.'">
																						<input type="hidden" id="txtunidad'.$idDet.'" name="txtunidad'.$idDet.'" value="'.$txtUnid.'">
																						<input type="hidden" id="txtDesc'.$idDet.'" name="txtDesc'.$idDet.'" value="'.html_entity_decode($det["nombre"]).'">-->
                                                                                            
                                                                                        <input type="hidden" id="idProdWC'.$idDet.'" name="idProdWC'.$idDet.'" value="'.$idProdWC.'">
                                                                                        <input type="hidden" id="cantidad'.$idDet.'" name="cantidad'.$idDet.'" value="'.$cantidad.'">
                                                                                        <input type="hidden" id="precio'.$idDet.'" name="precio'.$idDet.'" value="'.$newPrice.'">
                                                                                        <input type="hidden" id="total'.$idDet.'" name="total'.$idDet.'" value="'.$suma.'">
                                                                                        <input type="hidden" id="almacen'.$idDet.'" name="almacen'.$idDet.'" value="1">
																						'.$i.'
																					</td>
																					<td>'.$cantidad.'</td>
																					<td>'.$det["nombre"].'</td>
																				</tr>';

																$inpSubTotal = $inpSubTotal + $subtotal;
																$inpDescuento = $inpDescuento + 0;
																$inpImpuestos = $inpImpuestos + $impuesto;
																$inpTotal = $inpTotal + $total;
															/*}*/

															$i++;
														}
								$txtReturn.= '  	</tbody>
  												</table>';
							break;
							case 3:
								$valAction = "false";
								$alert = 'Este folio del pedido ya fue facturado y cancelado';
							break;
						}
					}

					if($valFactura)
					{
						$alert = 'Folio válido';
						$idReturn = $idFactura;
						$newRow = $inpSubTotal.'_'.$inpDescuento.'_'.$inpImpuestos.'_'.$inpTotal;
					}
				break;
				case 'getNextFolio':
					$rows = array();
					//DATOS DE FACTURACION
					liberar_bd();
					$selectDatosFacturacion = 'CALL sp_sistema_select_datos_empresa_config();';
					$datosFacturacion = consulta($selectDatosFacturacion);
					$datFact = siguiente_registro($datosFacturacion);

					//BUSCAMOS ULTIMA FACTURA
					liberar_bd();
					$selectLastFactura = 'CALL sp_sistema_select_last_factura();';
					$lastFactura = consulta($selectLastFactura);
					$ctaLastFactura = cuenta_registros($lastFactura);
					if($ctaLastFactura != 0)
					{
						$factura = siguiente_registro($lastFactura);

						if($datFact["folio"] != $factura["talon"])
						{
							$folio = $datFact["folio"];
							$serie = $datFact["serie"];
							$talon = $datFact["folio"];
						}
						else
						{
							$folio = intval($factura["folio"]) + 1;
							$serie = $factura["serie"];
							$talon = $factura["talon"];
						}
					}
					else
					{
						$folio = $datFact["folio"];
						$serie = $datFact["serie"];
						$talon = $datFact["folio"];
					}

					$rows[] = array('folio'=>$folio, 'serie'=>$serie, 'talon'=>$talon);
					$txtReturn = $rows;

					//$txtReturn = $folio.'_'.$serie.'_'.$talon;
				break;
                case 'generate':
                    $curl = curl_init();

                    // Check if initialization had gone wrong*    
                    if ($curl === false) 
                    {
                        $alert = 'Failed to initialize';
                        $valAction = "false";
                    }
                    else
                    {
                        curl_setopt_array($curl, array( CURLOPT_PORT => "6000",
                                                        CURLOPT_URL => "https://crm.seconad.com:6000/webhook/",
                                                        CURLOPT_RETURNTRANSFER => true,
                                                        CURLOPT_ENCODING => "",
                                                        CURLOPT_MAXREDIRS => 10,
                                                        CURLOPT_TIMEOUT => 30,
                                                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                        CURLOPT_CUSTOMREQUEST => "POST",
                                                        CURLOPT_POSTFIELDS => $_POST["dataString"],
                                                        CURLOPT_HTTPHEADER => [
                                                            "Content-Type: application/json",
                                                            "token: GPq8zquD&&q77V%nKtJ%4#8qsPywLD%k&"
                                                          ],
                                                    ));

                        $response = curl_exec($curl);

                        // Check the return value of curl_exec(), too
                        if ($response === false) 
                        {
                            $alert = curl_error($curl);
                            $valAction = "false";
                        }
                        else
                        {
                            //ACTUALIZAMOS FACTURA
                            $updateFactura = 'CALL sp_sistema_update_sts_factura('.$idCatAdmon.', 1);';
                            $sqlAction = consulta($updateFactura);
                            if($sqlAction)
                            {
                                $alert = 'Datos enviados exitosamente, pronto recibirá un correo';
                            }
                            else
                            {
                                $valAction = "false";
                                $alert = 'Error al enviar los datos para su factura';
                            }
                        }
                    }

                    curl_close($curl);
                break;
                case 'generateOld':
                    $curl = curl_init();

                    // Check if initialization had gone wrong*    
                    if ($curl === false) 
                    {
                        $alert = 'Failed to initialize';
                        $valAction = "false";
                    }
                    else
                    {
                        curl_setopt_array($curl, array( CURLOPT_URL => 'https://www.crm.seconad.com:6000/webhook/',
                                                        CURLOPT_RETURNTRANSFER => true,
                                                        CURLOPT_ENCODING => '',
                                                        CURLOPT_MAXREDIRS => 10,
                                                        CURLOPT_TIMEOUT => 0,
                                                        CURLOPT_FOLLOWLOCATION => true,
                                                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                        CURLOPT_CUSTOMREQUEST => 'POST',
                                                        CURLOPT_POSTFIELDS => $_POST["dataString"],
                                                        CURLOPT_HTTPHEADER => array(
                                                              "Content-Type: application/json",
                                                              "Authorization: Bearer GPq8zquD&&q77V%nKtJ%4#8qsPywLD%k&",
                                                        ),
                                                    ));

                        $response = curl_exec($curl);

                        // Check the return value of curl_exec(), too
                        if ($response === false) 
                        {
                            $alert = curl_error($curl);
                            $valAction = "false";
                        }
                        else
                        {
                            //ACTUALIZAMOS FACTURA
                            $updateFactura = 'CALL sp_sistema_update_sts_factura('.$idCatAdmon.', 1);';
                            $sqlAction = consulta($updateFactura);
                            if($sqlAction)
                            {
                                $alert = 'Datos enviados exitosamente, pronto recibirá un correo';
                            }
                            else
                            {
                                $valAction = "false";
                                $alert = 'Error al enviar los datos para su factura';
                            }
                        }
                    }

                    curl_close($curl);
                break;
				case 'updateFactura':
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

					$txtXml = $_POST["txtXml"];
					$rutaXml = $rootXml.$txtXml;
					$fileXml = base64_decode($_POST["fileXml"]);
					file_put_contents($rutaXml, $fileXml);

					$txtPdf = $_POST["txtPdf"];
					$rutaPdf = $rootPdf.$txtPdf;
					$filePdf = base64_decode($_POST["filePdf"]);
					file_put_contents($rutaPdf, $filePdf);

					$idReturn = $idCatAdmon = $_POST['idElem'];
					$idFact = $_POST['idFact'];
					$serie = $_POST['serie'];
					$folio = $_POST['folio'];
					$talon = $_POST['talon'];
					$uuid = $_POST['uuid'];
					$idForma = $_POST['txtForma'];
					$idMetodo = $_POST['txtMetodo'];
					$total = $_POST['inpTotal'];

					//ACTUALIZAMOS FACTURA
					$updateFactura = 'CALL sp_sistema_update_factura(	'.$idCatAdmon.', "'.$idFact.'", "'.$uuid.'", "'.$serie.'", "'.$folio.'", "'.$talon.'", "'.$idForma.'",
																		"'.$idMetodo.'", "'.$txtXml.'", "'.$txtPdf.'", 1, 1);';
					$sqlAction = consulta($updateFactura);
					if($sqlAction)
					{
						$alert = 'Factura generada y enviada exitósamente';
					}
					else
					{
						$valAction = "false";
						$alert = 'Error al guardar datos de la factura';
					}
				break;
			}

			if($valReturn)
			{
			}
		break;
    }

    echo json_encode(array("valAction"=>$valAction, "alert"=>$alert, "idReturn"=>$idReturn, "txtReturn"=>$txtReturn, "newRow"=>$newRow, "newSubRow"=>$newSubRow));