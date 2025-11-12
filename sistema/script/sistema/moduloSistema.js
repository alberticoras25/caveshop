$(document).ready(function()
{
	var catTable, catSubTable, catSubRepTable, currentOrder, currentSubOrder, currentSubRepOrder = '';
	var x = [];
	modulo = parseInt(sessionStorage.getItem("modulo"));
	switch(modulo)
	{
		case 10001:
			formCatalogo('divFormCatalogo', modulo, 'edit', 0);
		break;
		default:
			cargaCatalogo('divCatalogo', modulo, 0);
		break;
	}
});

function cargaCatalogo(divCarga, catTipo, idElem)
{
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["idElem"] = idElem;

	switch(catTipo)
	{
		case 11702:
			var selectPerf = new Array();
			$("#idPerfilFil :selected").each(function () {
				selectPerf.push({idPerf: $(this).val()});
			});
			formData.selectPerf = selectPerf;
		break;
	}

	$("."+divCarga).html('<div style="height:200px !important; width:200px !important;" id="cargando"></div>');
	$.post("../seccion/ajax/portal/catalogs.php", formData,
	function (valData)
	{
		if (valData.valCatalogo == "false")
			alert(valData.alert);
		else
			$("."+divCarga).html(valData.catalogo);

	}, 'json').done(function(valData)
	{
		btnShowModalCat();
		dateRangePicker("fechaReporte");

		switch(catTipo)
		{
			case 10002:
				resetNewDataTable2("tableOrder", 0, 0, "desc", "btnShowModal", "");
			break;
			case 11702:
				multiSelectGral("idPerfilFil", "#", "Seleccione los perfiles", "Seleccionados todos", "Seleccionar todos", "Perfiles seleccionados");
				resetNewDataTable2("tableOrder", 0, 0, "desc", "btnShowModal", "");
			break;
		}

		scrollTopSite("");
	});
}

function busqueda_Catalogo()
{
	var ref_this = $(".nav-tabs li.nav-item a.active");
	eval($( ref_this ).attr("onclick"));
}

function formCatalogo(divCarga, catTipo, form, idElem)
{
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["idElem"] = idElem;
	formData["form"] = form;

	switch(catTipo)
	{
		case 11701:
		case 11702:
			switch(form)
			{
				case 'catalogo':
					$(".tabUsuario").html("");
				break;
			}
		break;
		case 10002:
			$(".divFormPrint").html("");
		break;
	}

	$("."+divCarga).html('<div style="height:200px !important; width:200px !important;" id="cargando"></div>');
	$.post("../seccion/ajax/portal/formCatalogs.php", formData,
	function (valData)
	{
		if (valData.valCatalogo == "false")
			alert(valData.alert);
		else
		{
			$("."+divCarga).html(valData.formulario);
			switch(catTipo)
			{
				case 10001:
					switch(form)
					{
						case 'edit':
							newDatePickerSimple('fechaNat');
							clearAutoComplete("inpAC", ".");
							clearValue("inpCont", ".");
							$(".classGralNum").numeric(".");
						break;
					}
				break;
				case 10002:
					switch(form)
					{
						case 'dataRed':
						break;
						case 'close':
							$("." + divCarga).html("");
							cargaCatalogo('divCatalogo', modulo, 0);
						break;
						case 'edit':
							switch(idElem)
							{
								case 1:
									resetSelectGral("selectForm");
									$('#idRed').change(function()
									{
										var idRed = parseInt($("#idRed").val());
										if(idRed != 0)
											formCatalogo('divNewCta', catTipo, 'dataRed', idRed);
										else
											$(".divNewCta").html("");
									});

									isInt("diasMov", "#");
								break;
								case 2:
								case 8:
									$(".classGralNum").numeric(".");
								break;
								case 3:
									$(".classGralNum").numeric(".");
									resetSelectGral("selectForm");
									$('input[type=radio][name=pagoComi]').change(function ()
									{
										$("#comisionGral").val("");
										if(this.value == 2)
										{
											$(".divTipoComi").css("display","block");
											$("input[name=tipoComi][value='1']").prop('checked', true);
											$(".divComiGral").css("display","block");
										}
										else if(this.value == 1)
										{
											$(".valCom").val("");
											$(".divTipoComi").css("display","none");
											$(".divComiGral").css("display","none");
											$(".divComiPerfil").css("display","none");
										}
									});

									$('input[type=radio][name=tipoComi]').change(function ()
									{
										$(".valCom").val("");
										$("#comisionGral").val("");
										if(this.value == 1)
										{
											$(".divComiPerfil").css("display","none");
											$(".divComiGral").css("display","block");
										}
										else if(this.value == 2)
										{
											$(".valCom").numeric(".");
											$(".divComiGral").css("display","none");
											$(".divComiPerfil").css("display","block");
										}
									});

									$('input[type=radio][name=notiRet]').change(function ()
									{
										$("#montoRetiro").val("");
										if(this.value == 1)
										{
											var oldMontoRetiro = $("#oldMontoRetiro").val();
											$("#montoRetiro").val(oldMontoRetiro);
											$(".divCantRet").css("display","block");
										}
										else
										{
											$(".divCantRet").css("display","none");
										}
									});

									$('input[type=radio][name=depositoRet]').change(function ()
									{
										resetSelectValueZero('classCtas', '.', '0', 'Seleccione una institución');
										$(".classTxtCuentas").val("");
										if(this.value == 1)
											$(".divCtaRet").css("display","block");
										else
											$(".divCtaRet").css("display","none");
									});

									timePicker('valNewHora', '#', 'time', ".");
								break;
								case 4:
								break;
								case 6:
									resetSelectGral("selectForm");
									$('input[type=radio][name=localizaCli]').change(function ()
									{
										destroySelectMain("idPaisCli", "#", "0");
										resetSelectValueZero('idEdoCli', '#', '1', 'Seleccione un estado');
										resetSelectValueZero('idCityCli', '#', '1', 'Seleccione una ciudad');
										$("input[name=defineCli][value='1']").prop('checked', true);
										$("#divEdoCli").css("display","none");
										$("#divCityCli").css("display","none");
										if(this.value == 2)
										{
											$("#divPaisCli").css("display","none");
											$(".dirCli").css("display","none");
										}
										else if(this.value == 1)
										{
											$("#divPaisCli").css("display","block");
											$(".dirCli").css("display","block");
										}
									});

									$('input[type=radio][name=defineCli]').change(function ()
									{
										switch(parseInt(this.value))
										{
											case 1:
												$("#divEdoCli").css("display","none");
												$("#divCityCli").css("display","none");
												destroySelectMain("idPaisCli", "#", "0");
												resetSelectValueZero('idEdoCli', '#', '1', 'Seleccione un estado');
												resetSelectValueZero('idCityCli', '#', '1', 'Seleccione una ciudad');
											break;
											case 2:
												$("#divEdoCli").css("display","block");
												$("#divCityCli").css("display","none");
												var idPaisCli = $("#idPaisCli").val();
												if(idPaisCli != 0)
													selectListId(idPaisCli, "#", 'estadosPais', 'idEdoCli');
												else
													resetSelectValueZero('idEdoCli', '#', '1', 'Seleccione un estado');
											break;
											case 3:
												$("#divCityCli").css("display","block");
												var idEdoCli = $("#idEdoCli").val();
												if(idEdoCli != 0)
													selectListId(idEdoCli, "#", 'ciudadesEstado', 'idCityCli');
												else
													resetSelectValueZero('idCityCli', '#', '1', 'Seleccione una ciudad');
											break;
										}
									});

									$('#idPaisCli').change(function()
									{
										var defineCli = parseInt($("input[name='defineCli']:checked").val());
										switch(defineCli)
										{
											case 1:
											break;
											case 2:
												var idPaisCli = $("#idPaisCli").val();
												if(idPaisCli != 0)
													selectListId(idPaisCli, "#", 'estadosPais', 'idEdoCli');
												else
													resetSelectValueZero('idEdoCli', '#', '1', 'Seleccione un estado');
											break;
											case 3:
												var idPaisCli = $("#idPaisCli").val();
												if(idPaisCli != 0)
													selectListId(idPaisCli, "#", 'estadosPais', 'idEdoCli');
												else
													resetSelectValueZero('idEdoCli', '#', '1', 'Seleccione un estado');

												resetSelectValueZero('idCityCli', '#', '1', 'Seleccione una ciudad');
											break;
										}
									});

									$('#idEdoCli').change(function()
									{
										var defineCli = parseInt($("input[name='defineCli']:checked").val());
										switch(defineCli)
										{
											case 1:
											break;
											case 2:
											break;
											case 3:
												var idEdoCli = $("#idEdoCli").val();
												if(idEdoCli != 0)
													selectListId(idEdoCli, "#", 'ciudadesEstado', 'idCityCli');
												else
													resetSelectValueZero('idCityCli', '#', '1', 'Seleccione una ciudad');
											break;
										}
									});

									$('input[type=radio][name=localizaProv]').change(function ()
									{
										destroySelectMain("idPaisProv", "#", "0");
										resetSelectValueZero('idEdoProv', '#', '1', 'Seleccione un estado');
										resetSelectValueZero('idCityProv', '#', '1', 'Seleccione una ciudad');
										$("input[name=defineProv][value='1']").prop('checked', true);
										$("#divEdoProv").css("display","none");
										$("#divCityProv").css("display","none");
										if(this.value == 2)
										{
											$("#divPaisProv").css("display","none");
											$(".dirProv").css("display","none");
										}
										else if(this.value == 1)
										{
											$("#divPaisProv").css("display","block");
											$(".dirProv").css("display","block");
										}
									});

									$('input[type=radio][name=defineProv]').change(function ()
									{
										switch(parseInt(this.value))
										{
											case 1:
												$("#divEdoProv").css("display","none");
												$("#divCityProv").css("display","none");
												destroySelectMain("idPaisProv", "#", "0");
												resetSelectValueZero('idEdoProv', '#', '1', 'Seleccione un estado');
												resetSelectValueZero('idCityProv', '#', '1', 'Seleccione una ciudad');
											break;
											case 2:
												$("#divEdoProv").css("display","block");
												$("#divCityProv").css("display","none");
												var idPaisProv = $("#idPaisProv").val();
												if(idPaisProv != 0)
													selectListId(idPaisProv, "#", 'estadosPais', 'idEdoProv');
												else
													resetSelectValueZero('idEdoProv', '#', '1', 'Seleccione un estado');
											break;
											case 3:
												$("#divCityProv").css("display","block");
												var idEdoProv = $("#idEdoProv").val();
												if(idEdoProv != 0)
													selectListId(idEdoProv, "#", 'ciudadesEstado', 'idCityProv');
												else
													resetSelectValueZero('idCityProv', '#', '1', 'Seleccione una ciudad');
											break;
										}
									});

									$('#idPaisProv').change(function()
									{
										var defineProv = parseInt($("input[name='defineProv']:checked").val());
										switch(defineProv)
										{
											case 1:
											break;
											case 2:
												var idPaisProv = $("#idPaisProv").val();
												if(idPaisProv != 0)
													selectListId(idPaisProv, "#", 'estadosPais', 'idEdoProv');
												else
													resetSelectValueZero('idEdoProv', '#', '1', 'Seleccione un estado');
											break;
											case 3:
												var idPaisProv = $("#idPaisProv").val();
												if(idPaisProv != 0)
													selectListId(idPaisProv, "#", 'estadosPais', 'idEdoProv');
												else
													resetSelectValueZero('idEdoProv', '#', '1', 'Seleccione un estado');

												resetSelectValueZero('idCityProv', '#', '1', 'Seleccione una ciudad');
											break;
										}
									});

									$('#idEdoProv').change(function()
									{
										var defineProv = parseInt($("input[name='defineProv']:checked").val());
										switch(defineProv)
										{
											case 1:
											break;
											case 2:
											break;
											case 3:
												var idEdoProv = $("#idEdoProv").val();
												if(idEdoProv != 0)
													selectListId(idEdoProv, "#", 'ciudadesEstado', 'idCityProv');
												else
													resetSelectValueZero('idCityProv', '#', '1', 'Seleccione una ciudad');
											break;
										}
									});
								break;
								case 7:
									multiSelectGral("idTipCli", "#", "Seleccione los tipos de precio", "Seleccionados todos", "Seleccionar todos", "Tipos de precios seleccionados");

									$('input[type=radio][name=tipo]').change(function ()
									{
										if(this.value == 2)
										{
											$("#divCantPaso").css("display","none");
											$("#divCantPlan").css("display","block");
										}
										else if(this.value == 1)
										{
											$("#divCantPlan").css("display","none");
											$("#divCantPaso").css("display","block");
										}
									});
								break;
								case 9:
									isInt("diasAparta", "#");
								break;
								case 11:
								break;
							}
						break;
						case 'view':
							switch(idElem)
							{
								case 5:
									formCatalogo('divConfigs', catTipo, 'searchConfigs', idElem);
								break;
							}
						break;
						case 'viewCats':
							switch(idElem)
							{
								case 5:
									formCatalogo('divConfigs', catTipo, 'searchCats', idElem);
								break;
							}
						break;
						case 'searchConfigs':
						case 'searchCats':
							switch(idElem)
							{
								case 5:
									resetNewDataTable2("tableReport", 0, 0, "desc", "", "btnShowModal2");
								break;
							}
						break;
						case 'newConfTicket':
						case 'editConfTicket':
							$(".optTicket").on("click", function()
							{
								var name = $(this).attr("name");
								switch(name)
								{
									case 'logo':
										var tipo = 1;
										var opcion = parseInt($("input[name='logo']:checked").val());
									break;
									case 'sucursal':
										var tipo = 2;
										var opcion = parseInt($("input[name='sucursal']:checked").val());
									break;
									case 'direccion':
										var tipo = 3;
										var opcion = parseInt($("input[name='direccion']:checked").val());
									break;
									case 'rfc':
										var tipo = 4;
										var opcion = parseInt($("input[name='rfc']:checked").val());
									break;
									case 'fecha':
										var tipo = 5;
										var opcion = parseInt($("input[name='fecha']:checked").val());
									break;
									case 'numArt':
										var tipo = 6;
										var opcion = parseInt($("input[name='numArt']:checked").val());
									break;
									case 'encargado':
										var tipo = 7;
										var opcion = parseInt($("input[name='encargado']:checked").val());
									break;
									case 'vendedor':
										var tipo = 8;
										var opcion = parseInt($("input[name='vendedor']:checked").val());
									break;
									case 'telefono':
										var tipo = 9;
										var opcion = parseInt($("input[name='telefono']:checked").val());
									break;
									case 'correo':
										var tipo = 10;
										var opcion = parseInt($("input[name='correo']:checked").val());
									break;
									case 'folio':
										var tipo = 11;
										var opcion = parseInt($("input[name='folio']:checked").val());
									break;
									case 'cliente':
										var tipo = 12;
										var opcion = parseInt($("input[name='cliente']:checked").val());
									break;
									case 'redes':
										var tipo = 13;
										var opcion = parseInt($("input[name='redes']:checked").val());
									break;
								}

								actionCatalogo('', catTipo, 'updateCampoGral', tipo+'_'+opcion);

							});

							$("#dimPapel").focusout(function()
							{
								var dimPapel = $("#dimPapel").val();
								if(dimPapel != "")
									actionCatalogo('', catTipo, 'updateDimPapel', dimPapel);
								else
								{
									$("#dimPapel").focus();
									showAlert(2, "Capture el tamaño del papel", "dimPapel", "#");
									return false;
								}
							});

							$("#nombreTicket").focusout(function()
							{
								var nombreTicket = $("#nombreTicket").val();
								if(nombreTicket != "")
									actionCatalogo('', catTipo, 'updateNombreRefTicket', nombreTicket);
								else
								{
									$("#nombreTicket").focus();
									showAlert(2, "Capture el nombre de referencia del ticket", "nombreTicket", "#");
									return false;
								}
							});

							$(".classGralNum").numeric(".");
						break;
					}
				break;
				case 11701:
					switch(form)
					{
						case 'catalogo':
							cargaCatalogo('divCatalogo', catTipo, idElem);
						break;
						case 'close':
							$("." + divCarga).html("");
							cargaCatalogo('divCatalogo', catTipo, 0);
						break;
						case 'new':
						case 'edit':
							setScrollable();
							/*var $myGroup1 = $('#accordioninpanel1');
							$myGroup1.on('show.bs.collapse','.collapse', function() {
								$myGroup1.find('.collapse.in').collapse('hide');
							});

							var $myGroup2 = $('#accordioninpanel2');
							$myGroup2.on('show.bs.collapse','.collapse', function() {
								$myGroup2.find('.collapse.in').collapse('hide');
							});*/
						break;
					}
				break;
				case 11702:
					switch(form)
					{
						case 'catalogo':
							cargaCatalogo('divCatalogo', catTipo, idElem);
						break;
					}
				break;
			}
		}

		scrollTopSite("");
	}, 'json');
}

function actionCatalogo(divCarga, catTipo, action, idElem)
{
	var continuePost = false;
	var chargeCat = false;
	var continueScroll = true;
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["action"] = action;
	formData["idElem"] = idElem;

	switch(catTipo)
	{
		case 10001:
			switch(action)
			{
				case 'edit':
					var nombre = $("#nombre").val();
					if(nombre == "")
					{
						showAlert(2, "Capture su nombre", "nombre", "#");
						return false;
					}
					formData["nombre"] = nombre;

					var usuario = $("#usuario").val();
					if(usuario == "")
					{
						showAlert(2, "Capture el usuario de acceso", "usuario", "#");
						return false;
					}
					formData["usuario"] = usuario;

					var pass = $("#pass").val();
					if(pass != "")
					{
						var pass2 = $("#pass2").val();
						if(pass!=pass2)
						{
							showAlert(2, "Las contraseñas no son iguales", "pass2", "#");
							return false;
						}
						formData["pass"] = pass;
					}

					var email = $("#email").val();
					formData["email"] = email;
					var telefono = $("#telefono").val();
					formData["telefono"] = telefono;
					var calle = $("#calle").val();
					formData["calle"] = calle;
					var numExt = $("#numExt").val();
					formData["numExt"] = numExt;
					var numInt = $("#numInt").val();
					formData["numInt"] = numInt;
					var colonia = $("#colonia").val();
					formData["colonia"] = colonia;
					var cp = $("#cp").val();
					formData["cp"] = cp;
					var fechaNat = $("#fechaNat").val();
					formData["fechaNat"] = fechaNat;

					continuePost = true;
				break;
			}
		break;
		case 10002:
			switch(action)
			{
				case 'close':
					$("." + divCarga).html("");
					cargaCatalogo('divCatalogo', modulo, 0);
				break;
				case 'closeConfTicket':
					$("." + divCarga).html("");
					formCatalogo('divFormCatalogo', modulo, 'view', 5);
				break;
				case 'addRed':
					var valNewCta = $("#valNewCta").val();
					if(valNewCta == "")
					{
						showAlert(2, "Capture la cuenta", "valNewCta", "#", true, "input-group");
						return false;
					}
					formData["valNewCta"] = valNewCta;
					continuePost = true;
				break;
				case 'addHorario':
					var valNewHora = $("#valNewHora").val();
					if(valNewHora == "")
					{
						showAlert(2, "Seleccione el nuevo horario de corte", "valNewHora", "#", true, "input-group");
						return false;
					}
					formData["valNewHora"] = valNewHora;
					continuePost = true;
				break;
				case 'edit':
					switch(idElem)
					{
						case 1:
							var validateRedes = true;
							var chkRedes = [];
							$(".valRed").each(function()
							{
								var valRed = $(this).val();
								if(valRed != "")
								{
									var tipo = parseInt($(this).data("tipo"));
									chkRedes.push({tipo:tipo, valRed:valRed});
								}
								else
									validateRedes = false;
							});

							if(!validateRedes)
							{
								showAlert(2, "Capture todas las cuentas activas", "divRedesSociales", "#");
								return false;
							}
							formData.chkRedes = chkRedes;

							var telefono = $("#telefono").val();
							formData["telefono"] = telefono;
							var email = $("#email").val();
							formData["email"] = email;
							var diasMov = $("#diasMov").val();
							if(diasMov == "")
							{
								showAlert(2, "Capture el número de días de cancelación", "diasMov", "#");
								return false;
							}
							formData["diasMov"] = diasMov;

							/*var chkGarntia = parseInt($("input[name='chkGarntia']:checked").val());
							formData["chkGarntia"] = chkGarntia;*/
							formData["chkGarntia"] = 0;

							continuePost = true;
						break;
						case 2:
							var chkDias = [];
							$(".chkDias").each(function()
							{
								if($(this).is(":checked"))
									var valChk = 1;
								else
									var valChk = 0;

								var iddia = $(this).data("iddia");
								chkDias.push({iddia:iddia, valChk:valChk});
							});

							formData.chkDias = chkDias;

							var maxDesc = $("#maxDesc").val();
							formData["maxDesc"] = maxDesc;
							var porcExtr = $("#porcExtr").val();
							formData["porcExtr"] = porcExtr;
							var periNom = parseInt($("input[name='periNom']:checked").val());
							formData["periNom"] = periNom;
							var chkReloj = parseInt($("input[name='chkReloj']:checked").val());
							formData["chkReloj"] = chkReloj;
							var chkSuc = parseInt($("input[name='chkSuc']:checked").val());
							formData["chkSuc"] = chkSuc;
							continuePost = true;
						break;
						case 3:
							var fondo = $("#fondo").val();
							if(fondo == "")
								fondo = 0;
							formData["fondo"] = fondo;

							var comiTarj = $("#comiTarj").val();
							if(comiTarj == "")
								comiTarj = 0;
							formData["comiTarj"] = comiTarj;

							/*var cambio = parseInt($('input[name=cambio]:checked').val());
							formData["cambio"] = cambio;
							var devol = parseInt($('input[name=devol]:checked').val());
							formData["devol"] = devol;
							var promo = parseInt($('input[name=promo]:checked').val());
							formData["promo"] = promo;*/
							formData["cambio"] = 1;
							formData["devol"] = 0;
							formData["promo"] = 1;
							var pendiente = parseInt($('input[name=pendiente]:checked').val());
							formData["pendiente"] = pendiente;

							var pagoComi = parseInt($('input[name=pagoComi]:checked').val());
							if(pagoComi == 2)
							{
								var tipoComi = parseInt($('input[name=tipoComi]:checked').val());
								if(tipoComi == 1)
								{
									var comisionGral = $("#comisionGral").val();
									if(comisionGral == "")
									{
										showAlert(2, "Capture la cantidad de comisión general", "comisionGral", "#");
										return false;
									}
									formData["comisionGral"] = comisionGral;
								}
								else
								{
									var validateComisiones = true;
									var chkComis = [];
									$(".valCom").each(function()
									{
										var valCom = $(this).val();
										if(valCom != "")
										{
											var idper = parseInt($(this).data("idper"));
											chkComis.push({idper:idper, valCom:valCom});
										}
										else
											validateComisiones = false;
									});

									if(!validateComisiones)
									{
										showAlert(2, "Capture todas las comisiones para los perfiles", "divComiPerfil", "#");
										return false;
									}
									formData.chkComis = chkComis;
								}
								formData["tipoComi"] = tipoComi;
							}
							formData["pagoComi"] = pagoComi;

							var vendedor = parseInt($('input[name=vendedor]:checked').val());
							formData["vendedor"] = vendedor;

							var oldNotiRet = parseInt($("#oldNotiRet").val());
							formData["oldNotiRet"] = oldNotiRet;
							var notiRet = parseInt($('input[name=notiRet]:checked').val());
							if(notiRet == 1)
							{
								var montoRetiro = $("#montoRetiro").val();
								if(montoRetiro == "")
								{
									showAlert(2, "Capture la cantidad general de monto alcanzado para notificación", "montoRetiro", "#");
									return false;
								}
								formData["montoRetiro"] = montoRetiro;
							}
							else
								formData["montoRetiro"] = 0;

							formData["notiRet"] = notiRet;

							/*var depositoRet = parseInt($('input[name=depositoRet]:checked').val());
							if(depositoRet == 1)
							{
								var idCta = parseInt($("#idCta").val());
								var idTjta = parseInt($("#idTjta").val());
								var idCLABE = parseInt($("#idCLABE").val());
							}
							else
							{
								idCta = 0;
								idTjta = 0;
								idCLABE = 0;
							}
							formData["depositoRet"] = depositoRet;*/
							formData["depositoRet"] = 0;
							var idCta = 0;
							var idTjta = 0;
							var idCLABE = 0;
							formData["idCta"] = idCta;
							formData["idTjta"] = idTjta;
							formData["idCLABE"] = idCLABE;

							continuePost = true;
						break;
						case 4:
							var impuesto = parseInt($('input[name=impuesto]:checked').val());
							formData["impuesto"] = impuesto;

							var departamento = parseInt($('input[name=departamento]:checked').val());
							formData["departamento"] = departamento;

							var marca = parseInt($('input[name=marca]:checked').val());
							if(marca == 1)
							{
								if(confirm("Esta acción cambiara todas las marcas de los productos a propias, desea continuar"))
									continuePost = true;
							}
							else
								continuePost = true;

							formData["marca"] = marca;
						break;
						case 6:
							var localizaCli = parseInt($('input[name=localizaCli]:checked').val());
							if(localizaCli == 1)
							{
								var valPaisCli = false;
								var valEdoCli = false;
								var valCityCli = false;

								var defineCli = parseInt($('input[name=defineCli]:checked').val());
								switch(defineCli)
								{
									case 1:
										valPaisCli = true;
									break;
									case 2:
										valPaisCli = true;
										valEdoCli = true;
									break;
									case 3:
										valPaisCli = true;
										valEdoCli = true;
										valCityCli = true;
									break;
								}

								if(valPaisCli)
								{
									var idPaisCli = $("#idPaisCli").val();
									if(idPaisCli == 0)
									{
										showAlert(2, "Seleccione el pais para directorio de clientes", "idPaisCli", "#");
										return false;
									}
									formData["idPaisCli"] = idPaisCli;
								}

								if(valEdoCli)
								{
									var idEdoCli = $("#idEdoCli").val();
									if(idEdoCli == 0)
									{
										showAlert(2, "Seleccione el estado para directorio de clientes", "idEdoCli", "#");
										return false;
									}
									formData["idEdoCli"] = idEdoCli;
								}

								if(valCityCli)
								{
									var idCityCli = $("#idCityCli").val();
									if(idCityCli == 0)
									{
										showAlert(2, "Seleccione la ciudad para directorio de clientes", "idCityCli", "#");
										return false;
									}
									formData["idCityCli"] = idCityCli;
								}

								formData["defineCli"] = defineCli;
							}
							formData["localizaCli"] = localizaCli;

							var localizaProv = parseInt($('input[name=localizaProv]:checked').val());
							if(localizaProv == 1)
							{
								var valPaisProv = false;
								var valEdoProv = false;
								var valCityProv = false;

								var defineProv = parseInt($('input[name=defineProv]:checked').val());
								switch(defineProv)
								{
									case 1:
										valPaisProv = true;
									break;
									case 2:
										valPaisProv = true;
										valEdoProv = true;
									break;
									case 3:
										valPaisProv = true;
										valEdoProv = true;
										valCityProv = true;
									break;
								}

								if(valPaisProv)
								{
									var idPaisProv = $("#idPaisProv").val();
									if(idPaisProv == 0)
									{
										showAlert(2, "Seleccione el pais para directorio de proveedores", "idPaisProv", "#");
										return false;
									}
									formData["idPaisProv"] = idPaisProv;
								}

								if(valEdoProv)
								{
									var idEdoProv = $("#idEdoProv").val();
									if(idEdoProv == 0)
									{
										showAlert(2, "Seleccione el estado para directorio de proveedores", "idEdoProv", "#");
										return false;
									}
									formData["idEdoProv"] = idEdoProv;
								}

								if(valCityProv)
								{
									var idCityProv = $("#idCityProv").val();
									if(idCityProv == 0)
									{
										showAlert(2, "Seleccione la ciudad para directorio de proveedores", "idCityProv", "#");
										return false;
									}
									formData["idCityProv"] = idCityProv;
								}

								formData["defineProv"] = defineProv;
							}
							formData["localizaProv"] = localizaProv;

							continuePost = true;
						break;
						case 7:
							var idConfEti = $("#idConfEti").val();
							formData["idConfEti"] = idConfEti;

							var tipo = parseInt($('input[name=tipo]:checked').val());
							if(tipo == 1)
							{
								var cantidad = parseInt($('input[name=cantidad]:checked').val());
								formData["cantidad"] = cantidad;
							}
							else
							{
								var cantidadHor = $("#cantidadHor").val();
								if(cantidadHor == "" || parseInt(cantidadHor) == 0)
								{
									showAlert(2, "Capture la cantidad de etiquetas en horizontal de la plantilla", "cantidadHor", "#");
									return false;
								}
								formData["cantidadHor"] = cantidadHor;

								var cantidadVer = $("#cantidadVer").val();
								if(cantidadVer == "" || parseInt(cantidadVer) == 0)
								{
									showAlert(2, "Capture la cantidad de etiquetas en vertical de la plantilla", "cantidadVer", "#");
									return false;
								}
								formData["cantidadVer"] = cantidadVer;
							}
							formData["tipo"] = tipo;

							var alto = $("#alto").val();
							if(alto == "")
							{
								showAlert(2, "Capture el alto de la etiqueta", "alto", "#");
								return false;
							}
							formData["alto"] = alto;

							var largo = $("#largo").val();
							if(largo == "")
							{
								showAlert(2, "Capture el ancho de la etiqueta", "largo", "#");
								return false;
							}
							formData["largo"] = largo;

							var orientaPapel = parseInt($('input[name=orientaPapel]:checked').val());
							formData["orientaPapel"] = orientaPapel;

							/*var orientaTexto = parseInt($('input[name=orientaTexto]:checked').val());
							formData["orientaTexto"] = orientaTexto;*/

							var logo = parseInt($('input[name=logo]:checked').val());
							formData["logo"] = logo;

							var nombre = parseInt($('input[name=nombre]:checked').val());
							formData["nombre"] = nombre;

							var cate = parseInt($('input[name=cate]:checked').val());
							formData["cate"] = cate;

							var codInt = parseInt($('input[name=codInt]:checked').val());
							formData["codInt"] = codInt;

							var precioGral = parseInt($('input[name=precioGral]:checked').val());
							formData["precioGral"] = precioGral;

							var selectTipoCli = new Array();
							$("#idTipCli :selected").each(function () {

								selectTipoCli.push({idTipo: $(this).val()});
							});
							formData.selectTipoCli = selectTipoCli;

							continuePost = true;
						break;
						case 8:
							var confiLim = [];
							$(".confiLim").each(function()
							{
								var idConf = $(this).data("idconf");
								var valLim = $(this).val();
								if(valLim == "")
									valLim = 0;

								confiLim.push({idConf:idConf, valLim:valLim});
							});

							formData.confiLim = confiLim;

							continuePost = true;
						break;
						case 9:
							var diasAparta = $("#diasAparta").val();
							if(diasAparta == "")
							{
								showAlert(2, "Capture el número de días de apartado", "diasAparta", "#");
								return false;
							}
							formData["diasAparta"] = diasAparta;

							continuePost = true;
						break;
						case 10:
							var chkAT = parseInt($("input[name='chkAT']:checked").val());
							formData["chkAT"] = chkAT;
							continuePost = true;
						break;
					}
				break;
				case 'restRed':
					if(confirm("Desea eliminar la cuenta social"))
						continuePost = true;
				break;
				case 'restHora':
					if(confirm("Desea eliminar el horario de cortes"))
						continuePost = true;
				break;
				case 'restCamp':
					if(confirm("Desea eliminar este campo del ticket"))
						continuePost = true;
				break;
				case 'addCamp':
					if(idElem == 1)
					{
						var orden = $("#ordenHead").val();
						if(orden == "")
						{
							showAlert(2, "Capture el orden del campo", "msjsHead", "#");
							return false;
						}
						formData["orden"] = orden;

						var etiqueta = $("#etiquetaHead").val();
						formData["etiqueta"] = etiqueta;

						var descr = $("#descrHead").val();
						if(descr == "")
						{
							showAlert(2, "Capture la descripción del campo", "msjsHead", "#");
							return false;
						}
						formData["descr"] = descr;
					}
					else
					{
						var orden = $("#ordenFooter").val();
						if(orden == "")
						{
							showAlert(2, "Capture el orden del campo", "msjsFooter", "#");
							return false;
						}
						formData["orden"] = orden;

						var etiqueta = $("#etiquetaFooter").val();
						formData["etiqueta"] = etiqueta;

						var descr = $("#descrFooter").val();
						if(descr == "")
						{
							showAlert(2, "Capture la descripción del campo", "msjsFooter", "#");
							return false;
						}
						formData["descr"] = descr;
					}

					continuePost = true;
				break;
				case 'addTerm':
					var orden = $("#ordenHead").val();
					if(orden == "")
					{
						showAlert(2, "Capture el orden del término", "msjsHead", "#");
						return false;
					}
					formData["orden"] = orden;

					var etiqueta = $("#etiquetaHead").val();
					formData["etiqueta"] = etiqueta;

					var descr = $("#descrHead").val();
					if(descr == "")
					{
						showAlert(2, "Capture la descripción del término", "msjsHead", "#");
						return false;
					}
					formData["descr"] = descr;

					var chkAdmin = 0;
					if($("#chkAdmin").is(':checked'))
						chkAdmin = 1;

					formData["chkAdmin"] =  chkAdmin;

					continuePost = true;
				break;
				case 'updateDesc':
					var tipo = $("#tipoD"+idElem).val();
					formData["tipo"] = tipo;
					var orden = $("#ordenHead"+idElem).val();
					if(orden == "")
					{
						showAlert(2, "Capture el orden del campo", "ordenHead"+idElem, "#");
						return false;
					}
					formData["orden"] = orden;

					var etiqueta = $("#etiquetaHead"+idElem).val();
					formData["etiqueta"] = etiqueta;

					var descr = $("#descrHead"+idElem).val();
					if(descr == "")
					{
						showAlert(2, "Capture la descripción del campo", "descrHead"+idElem, "#");
						return false;
					}
					formData["descr"] = descr;

					continuePost = true;
				break;
				case 'updateTerm':
					var orden = $("#ordenHead"+idElem).val();
					if(orden == "")
					{
						showAlert(2, "Capture el orden del término", "msjsHead", "#");
						return false;
					}
					formData["orden"] = orden;

					var etiqueta = $("#etiquetaHead"+idElem).val();
					formData["etiqueta"] = etiqueta;

					var descr = $("#descrHead"+idElem).val();
					if(descr == "")
					{
						showAlert(2, "Capture la descripción del término", "msjsHead", "#");
						return false;
					}
					formData["descr"] = descr;

					var chkAdmin = 0;
					if($("#tipoD"+idElem).is(':checked'))
						chkAdmin = 1;

					formData["chkAdmin"] =  chkAdmin;

					continuePost = true;
				break;
				case 'restTerm':
					if(confirm("Desea eliminar el término de la cotización"))
						continuePost = true;
				break;
				case 'cancelDesc':
				case 'updateDimPapel':
				case 'updateCampoGral':
				case 'updateNombreRefTicket':
				case 'cancelTerm':
					continuePost = true;
				break;
				case 'deleteConfTicket':
					if(confirm("Desea eliminar la configuración de tickets"))
						continuePost = true;
				break;
			}
		break;
		case 11701:
			switch(action)
			{
				case 'close':
					$("." + divCarga).html("");
					cargaCatalogo('divCatalogo', modulo, 0);
				break;
				case 'delete':
					if(confirm('Desea eliminar el perfil'))
						continuePost = true;
				break;
				case 'new':
				case 'edit':
					var nombrePerfil = $("#nombrePerfil").val();
					if(nombrePerfil == "")
					{
						showAlert(2, "Capture el nombre del perfil", "nombrePerfil", "#");
						return false;
					}
					formData["nombrePerfil"] = nombrePerfil;

					var isAdmin = parseInt($("input[name=isAdmin]:checked").val());
					formData["isAdmin"] = isAdmin;

					if($('.inpMod:checked').length <= 0)
					{
						if(!confirm("No se seleccionaron permisos/acciones, desea continuar?"))
							return false;
					}

					var chkMod = [];
					var chkSubMod = [];
					var chkSubSubMod = [];
					var chkSubSubSubMod = [];
					var chkAccSubSubMod = [];
					var chkAccSubMod = [];
					var chkAccSubSubSubMod = [];
					var chkTab = [];
					var chkSubTab = [];
					var chkAccSubTab = [];
					$(".inpMod").each(function()
					{
						if($(this).is(":checked"))
						{
							var tipo = parseInt($(this).data("tipo"));
							var split = $(this).attr("id").split('_');
							var idArray = $(this).data("tipo");
							switch(tipo)
							{
								case 1:
									chkMod.push({idMod:split[1]});
									break;
								case 2:
									chkSubMod.push({idMod:split[1], idSubMod:split[2]});
									break;
								case 3:
									chkSubSubMod.push({idMod:split[1], idSubMod:split[2], idSubSubMod:split[3]});
									break;
								case 4:
									chkAccSubSubMod.push({idMod:split[1], idSubMod:split[2], idSubSubMod:split[3], idAccSubSubMod:split[4]});
									break;
								case 5:
									chkAccSubMod.push({idMod:split[1], idSubMod:split[2], idAccSubMod:split[3]});
									break;
								case 6:
									chkTab.push({idTab:split[1]});
									break;
								case 7:
									chkSubTab.push({idTab:split[1], idSubTab:split[2]});
									break;
								case 8:
									chkAccSubTab.push({idTab:split[1], idSubTab:split[2], idAccSubTab:split[3]});
									break;
								case 9:
									debugger;
									chkSubSubSubMod.push({idMod:split[1], idSubMod:split[2], idSubSubMod:split[3], idSubSubSubMod:split[4]});
									break;
								case 10:
									debugger;
									chkAccSubSubSubMod.push({idMod:split[1], idSubMod:split[2], idSubSubMod:split[3], idSubSubSubMod:split[4], idAccSubSubSubMod:split[5]});
									break;
							}
						}
					});

					formData.chkMod = chkMod;
					formData.chkSubMod = chkSubMod;
					formData.chkSubSubMod = chkSubSubMod;
					formData.chkSubSubSubMod = chkSubSubSubMod;
					formData.chkAccSubSubMod = chkAccSubSubMod;
					formData.chkAccSubMod = chkAccSubMod;
					formData.chkAccSubSubSubMod = chkAccSubSubSubMod;
					formData.chkTab = chkTab;
					formData.chkSubTab = chkSubTab;
					formData.chkAccSubTab = chkAccSubTab;

					continuePost = true;
				break;
			}
		break;
		case 11702:
			switch(action)
			{
				case 'delete':
					if(confirm('Desea eliminar el usuario'))
						continuePost = true;
				break;
			}
		break;
	}

	if(continuePost)
	{
		disableButtonSys();
		$.post("../seccion/ajax/portal/actions.php", formData,
		function (valData)
		{
			if (valData.valAction == "false")
			{
				showAlert(2, valData.alert, "divHead", "#");
				switch(catTipo)
				{
					case 10002:
						switch(action)
						{
							case 'addCamp':
								if(idElem == 1)
									$("#ordenHead").val("");
								else
									$("#ordenFooter").val("");
							break;
							case 'updateDesc':
								$("#ordenHead"+idElem).val("");
							break;
						}
					break;
				}
			}
			else
			{
				switch(catTipo)
				{
					case 11701:
					case 11702:
						cargaCatalogo('divCatalogo', catTipo, 0);
					break;
					case 10002:
						switch(action)
						{
							case 'edit':
								showAlert(1, valData.alert+" actualizadas", "divHead", "#");
								if(idElem == 4)
									location.reload();
								else
									cargaCatalogo('divCatalogo', catTipo, 0);
							break;
							case 'addRed':
								selectListId("", "#", 'redesSA', 'idRed');
								$("#divRedesSociales").append(valData.txtReturn);
								$(".divNewCta").html("");
							break;
							case 'restRed':
								selectListId("", "#", 'redesSA', 'idRed');
								$("#red"+idElem).remove();
								$(".divNewCta").html("");
							break;
							case 'addHorario':
								actionIntoPage('clearHour', 1);
								$("#divHorarios").append(valData.txtReturn);
							break;
							case 'restHora':
								actionIntoPage('clearHour', 1);
								$("#hora"+idElem).remove();
							break;
							case 'addCamp':
								$("#"+divCarga).append(valData.txtReturn);
								if(idElem == 1)
									$(".inpNewHead").val("");
								else
									$(".inpNewFooter").val("");
							break;
							case 'cancelDesc':
							case 'updateDesc':
							case 'cancelTerm':
							case 'updateTerm':
								$("#campo"+idElem).html("");
								$("#campo"+idElem).html(valData.txtReturn);
							break;
							case 'restCamp':
								$("#campo"+idElem).remove();
							break;
							case 'updateNombreRefTicket':
							case 'deleteConfTicket':
								formCatalogo('divFormCatalogo', modulo, 'view', 5);
							break;
							case 'addTerm':
								$("#"+divCarga).append(valData.txtReturn);
								$(".inpNewTerm").val("");
								$("#chkAdmin").prop("checked", false);
							break;
							case 'restTerm':
								$("#campo"+idElem).remove();
							break;
						}
					break;
					case 10001:
						formCatalogo('divFormCatalogo', catTipo, 'edit', 0);
						showAlert(1, "Datos del usuario actualizados", "divHead", "#");
					break;
				}

				if(chargeCat)
				{
					$("."+divCarga).html('<div style="height:160px !important; width:160px !important;" id="cargando"></div>');
					$("."+divCarga).html("");
					if($(".divCatalogo .card-body").length != 0)
						cargaCatalogo('divCatalogo', catTipo, 0);
				}

				/*if(continueScroll)
					scrollTopSite("");*/
			}
		}, 'json').done(function(valData)
		{
			enableButtonSys();
		});
	}
}

function muestra_page(divCarga, catTipo, action, idElem)
{
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["action"] = action;
	formData["idElem"] = idElem;
	$("#sidebar_right_content").html('<div style="height:200px !important; width:200px !important;" id="cargando"></div>');
	$.post("../seccion/page-right/page_catalogos.php", formData,
	function (valData)
	{
		$("#sidebar_right_content").html(valData.catalogo);
		$('.close_sidemenu_r').on('click', function ()
		{
			sidebarRightToggle();
		});

		switch(catTipo)
		{
			case 10002:
				switch(action)
				{
					case 'editConfTicket':
						resetSelectGralModal("selectForm", "exampleModalRight");
					break;
				}
			break;
			case 11702:
				switch(action)
				{
					case 'new':
					case 'edit':
						resetSelectGralModal("selectForm", "exampleModalRight");
						clearAutoComplete("inpAC", ".");
						switch(action)
						{
							case 'new':
								clearValue("inpAC", ".");
							break;
						}
					break;
				}
			break;
		}
	}, 'json');
}

function action_page(divCarga, catTipo, action, idElem)
{
	var scrollTop = false;
	var continuePost = false;
	var clearToggle = false;
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["idElem"] = idElem;
	formData["action"] = action;

	switch(catTipo)
	{
		case 10002:
			switch(action)
			{
				case 'editConfTicket':
					var idFormato = parseInt($("#idFormato").val());
					if(idFormato == 0)
					{
						showAlert(2, "Seleccione un formato preasignado para el ticket", "idFormato", "#", true, "form-group");
						return false;
					}
					formData["idFormato"] = idFormato;

					continuePost = true;
				break;
			}
		break;
		case 11702:
			switch(action)
			{
				case 'new':
				case 'edit':
					var nomUser = $("#nomUser").val();
					if(nomUser == "")
					{
						showAlert(2, "Capture el nombre del usuario", "nomUser", "#");
						return false;
					}
					formData["nomUser"] = nomUser;

					var id_perfil = $("#id_perfil").val();
					if(id_perfil == 0)
					{
						showAlert(2, "Seleccione el perfil del usuario", "id_perfil", "#", true, "form-group");
						return false;
					}
					formData["id_perfil"] = id_perfil;

					var idSucGral = $("#idSucGral").val();
					if(idSucGral == 0)
					{
						showAlert(2, "Seleccione la sucursal base", "idSucGral", "#", true, "form-group");
						return false;
					}
					formData["idSucGral"] = idSucGral;

					var changeSuc = 0;
					switch(action)
					{
						case 'new':
							var idSucActual = idSucGral;
						break;
						case 'edit':
							var idSucActual = $("#idSucActual").val();
							if(idSucActual == 0)
							{
								showAlert(2, "Seleccione la sucursal del día", "idSucActual", "#", true, "form-group");
								return false;
							}

							if(idSucGral != idSucActual)
								changeSuc = 1;
						break;
					}
					formData["idSucActual"] = idSucActual;
					formData["changeSuc"] = changeSuc;

					var logUser = $("#logUser").val();
					if(logUser == "")
					{
						showAlert(2, "Capture el usuario de acceso", "logUser", "#");
						return false;
					}
					formData["logUser"] = logUser;

					var pswd = $("#pswd").val();
					switch(action)
					{
						case 'new':
							if(pswd == "")
							{
								showAlert(2, "Capture la contraseña", "pswd", "#");
								return false;
							}

							var pswd_c = $("#pswd_c").val();
							if(pswd!=pswd_c)
							{
								showAlert(2, "Las contraseñas no son iguales", "pswd_c", "#");
								return false;
							}
							formData["pswd"] = pswd;
						break;
						case 'edit':
							if(pswd != "")
							{
								var pswd_c = $("#pswd_c").val();
								if(pswd!=pswd_c)
								{
									showAlert(2, "Las contraseñas no son iguales", "pswd_c", "#");
									return false;
								}
								formData["pswd"] = pswd;
							}
						break;
					}

					continuePost = true;
				break;
			}
		break;
	}

	if(continuePost)
	{
		disableButtonSys();
		$.post("../seccion/page-right/actionSistema.php", formData,
		function (valData)
		{
			if (valData.valAdmon == "false")
			{
				enableButtonSys();
				showAlert(2, valData.alert, "divModalHead", "#");
			}
			else
			{
				switch(catTipo)
				{
					case 10002:
						switch(action)
						{
							case 'editConfTicket':
								formCatalogo('divFormCatalogo', catTipo, 'viewCats', 5);
								clearToggle = true;
							break;
						}
					break;
					case 11702:
						cargaCatalogo('divCatalogo', catTipo, 0);
						clearToggle = true;
					break;
				}

				if(clearToggle)
				{
					sidebarRightHide();
					showAlert(1, valData.alert, "divHead", "#");
				}

				/*if(scrollTop)
					scrollTopSite("");*/

				enableButtonSys();
			}
		}, 'json');
	}
}

function actionIntoPage(action, idElem)
{
	switch(action)
	{
		case 'dellRed':
			selectListId("", "#", 'redesSA', 'idRed');
			$(".divNewCta").html("");
		break;
	}
}