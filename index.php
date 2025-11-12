<?php
	ini_set('display_errors', false);
	ini_set('upload_max_filesize', '128M');
	ini_set('memory_limit', '200M');
	ini_set('date.timezone', 'America/Mexico_City');
	session_start();
	include_once("sistema/motor/conexionSitio.php");
	conectarSistema();
	include_once("sistema/motor/globales.php");

	$log = 'Log';
	if(isset($_SESSION["idUser"]) && $_SESSION["idUser"] != "")
		$log = 'True';

	$sistema = '<!DOCTYPE html>
				<html lang="es">
					<head>
						<meta charset="UTF-8">
						<title>Portal :: Cave Shop</title>
						<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
						<link rel="shortcut icon" href="img/icono.jpg">
						'	.linktag('sistema/css/vendor/bootstrap-datepicker3.min.css')
							.linktag('sistema/assets/plugins/daterange/daterangepicker.css')
							.linktag('sistema/font/iconsmind-s/css/iconsminds.css')
							.linktag('sistema/font/simple-line-icons/css/simple-line-icons.css')
							.linktag('sistema/font/font-awesome/css/fontawesome-all.css')
							.linktag('sistema/font/font-awesomeNew/css/font-awesome.css')
							.linktag('https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css')
							.linktag('https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.9/dist/css/bootstrap-select.min.css')
							.linktag('https://cdn.datatables.net/searchpanes/2.0.0/css/searchPanes.dataTables.min.css')
							.linktag('https://cdn.datatables.net/select/1.3.4/css/select.dataTables.min.css')
							.linktag('sistema/css/vendor/perfect-scrollbar.css')
							.linktag('sistema/css/vendor/bootstrap.min.css')
							.linktag('sistema/css/vendor/bootstrap.rtl.only.min.css')
							.linktag('sistema/css/vendor/fullcalendar.min.css')
							.linktag('sistema/css/vendor/bootstrap-float-label.min.css')
							.linktag('sistema/css/vendor/select2.min.css')
							.linktag('sistema/css/vendor/select2-bootstrap.min.css')
							.linktag('sistema/css/vendor/dropzone.min.css')
							.linktag('sistema/css/vendor/bootstrap-tagsinput.css')
							.linktag('sistema/css/vendor/component-custom-switch.min.css')
							.linktag('sistema/css/vendor/perfect-scrollbar.css')
							.linktag('sistema/css/vendor/nouislider.min.css')
							.linktag('sistema/css/vendor/bootstrap-stars.css')
							.linktag('sistema/css/vendor/cropper.min.css')
							.linktag('sistema/assets/plugins/timedropper/timedropper.css')
							.linktag('sistema/vendor/plugins/colorpicker/css/bootstrap-colorpicker.min.css')
							.linktag('sistema/css/vendor/smart_wizard.min.css')
							.linktag('sistema/css/main.css')
							.linktag('https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css')
							.linktag('https://npmcdn.com/flatpickr/dist/themes/dark.css')
							.linktag('https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.26/sweetalert2.css')
							.linktag('https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/style.css')
							.linktag('sistema/css/vendor/glide.core.min.css')
							.linktag('https://cdn.datatables.net/fixedcolumns/4.1.0/css/fixedColumns.dataTables.min.css')
							.linktag('sistema/css/vendor/baguetteBox.min.css')
							.linktag("sistema/assets/plugins/flexSlider/css/flexslider.css").'
							<link href="https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.css" media="all" rel="stylesheet" type="text/css" />
							<link href="https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.brighttheme.css" media="all" rel="stylesheet" type="text/css" />
							<link href="https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.buttons.css" media="all" rel="stylesheet" type="text/css" />
					</head>
					<body id="app-container" class="background menu-default show-spinner">
						<div class="fixed-backgroundSol fixed-backgroundSol'.$log.'"></div>
						<nav class="navbar fixed-top">
							<div class="d-flex align-items-center navbar-left"></div>
							<a class="navbar-logo" href="javascript:;" onclick="location.reload();">
								<span class="logo d-none d-xs-block"></span>
								<span class="logo-mobile d-block d-xs-none"></span>
							</a>
							<div class="navbar-right">
								<div class="header-icons d-inline-block align-middle">
									<div class="position-relative d-inline-block"></div>
									<button class="header-icon btn btn-empty d-none d-sm-inline-block" type="button" id="fullScreenButton">
										<i class="simple-icon-size-fullscreen"></i>
										<i class="simple-icon-size-actual"></i>
									</button>
								</div>
								<div class="user d-inline-block">
									<button class="btn btn-empty p-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<span class="name">'.$_SESSION['usuario'].'</span>
									</button>
								</div>
							</div>
						</nav>
						<div class="menu"></div>
						<main>
							<div class="container-fluid h-100">
								<div class="container h-100 mt-5 pt-5">
									<div class="row h-100">
										<div class="col-12">
											<div class="card h-100 mb-4" style="background: rgba(255,255,255, 0.8) !important;">
												<div class="card-body">
													<h1 id="txtSeccion"></h1>
													<nav class="breadcrumb-container d-none d-sm-block d-lg-inline-block" aria-label="breadcrumb">
														<ol class="breadcrumb pt-0">
															<li class="breadcrumb-item">
																<a href="javascript:void(0);" id="txtAccion"></a>
															</li>
															<li class="breadcrumb-item">
																<a href="javascript:void(0);" id="txtSubAccion"></a>
															</li>
														</ol>
													</nav>
													<div class="separator mb-5"></div>
													<div class="row divFormCatalogo" id="divFormCatalogo"></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="modal fade modal-right myModal" id="exampleModalRight" role="dialog" aria-labelledby="exampleModalRight" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content myModalContent" id="sidebar_right_content"></div>
								</div>
							</div>
							<div id="modalSystem" class="modal fade in" data-keyboard="false" data-backdrop="static">
								<div class="modal-dialog modal-lg">
									<div class="modal-content" id="divModalInfo"></div>
								</div>
							</div>
						</main>
						'.scripttag("https://code.jquery.com/jquery-3.5.1.js")
						.scripttag("sistema/js/vendor/bootstrap.bundle.min.js")
						.scripttag("sistema/js/vendor/moment.min.js")
						.scripttag("sistema/js/vendor/fullcalendar.min.js")
						.scripttag("https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js")
						.scripttag("sistema/js/vendor/perfect-scrollbar.min.js")
						.scripttag("sistema/js/vendor/bootstrap-notify.min.js")
						.scripttag("sistema/js/vendor/select2.full.js")
						.scripttag("sistema/js/vendor/bootstrap-datepicker.js")
						.scripttag("sistema/assets/plugins/daterange/daterangepicker.js")
						.scripttag("sistema/js/vendor/dropzone.min.js")
						.scripttag("sistema/js/vendor/bootstrap-tagsinput.min.js")
						.scripttag("sistema/js/vendor/nouislider.min.js")
						.scripttag("sistema/js/vendor/jquery.barrating.min.js")
						.scripttag("sistema/js/vendor/cropper.min.js")
						.scripttag("sistema/js/vendor/typeahead.bundle.js")
						.scripttag("sistema/js/vendor/mousetrap.min.js")
						.scripttag("sistema/js/dore-plugins/select.from.library.js")
						.scripttag("https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js")
						.scripttag("https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js")
						.scripttag("https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js")
						.scripttag("https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.js")
						.scripttag("https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.confirm.js")
						.scripttag("https://cdnjs.cloudflare.com/ajax/libs/pnotify/3.2.1/pnotify.buttons.js")
						.scripttag('https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.9/dist/js/bootstrap-select.min.js')
						.scripttag('https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.26/sweetalert2.all.js')
						.scripttag("sistema/js/dore.script.js")
						.scripttag("sistema/script/sistema/globales.js")
						.scripttag("sistema/script/sistema/sistema.js")
						.scripttag("sistema/js/scripts.js")
						.scripttag("sistema/script/sistema/jquery.numeric.js")
						.scripttag("sistema/script/sistema/sessionTimeout.js")
						.scripttag("sistema/script/sistema/gralLogin.js")
						.scripttag('sistema/assets/plugins/keyboardJS/dist/keyboard.js')
						.scripttag('sistema/assets/plugins/timedropper/timedropper.js')
						.scripttag('sistema/js/vendor/bootstrap-datepicker.js')
						.scripttag("sistema/assets/plugins/form-colorpicker/js/bootstrap-colorpicker.min.js")
						.scripttag("sistema/script/sistema/gralSistema.js")
						.scripttag("https://cdn.jsdelivr.net/npm/flatpickr")
						.scripttag("https://npmcdn.com/flatpickr/dist/l10n/es.js")
						.scripttag("https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js")
						.scripttag("sistema/js/vendor/baguetteBox.min.js")
						.scripttag("sistema/js/vendor/glide.min.js")
						.scripttag("sistema/js/jQuery.MultiFile.min.js")
						.scripttag("sistema/js/vendor/jquery.smartWizard.min.js")
						.scripttag("https://cdn.datatables.net/searchpanes/2.0.0/js/dataTables.searchPanes.min.js")
						.scripttag("https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js")
						.scripttag("https://cdn.datatables.net/select/1.3.4/js/dataTables.select.min.js")
						.scripttag("sistema/script/sistema/moduloAdmin.js")
						.scripttag("sistema/assets/plugins/flexSlider/js/jquery.flexslider.js")
						.scripttag("sistema/assets/plugins/mask/jquery.mask.js").'
						<!--scripttag("recursos/js/lib/facturama.api.multiemisor.js")
						.scripttag("recursos/js/lib/certificates.js")-->
					</body>
				</html>';

	echo $sistema;