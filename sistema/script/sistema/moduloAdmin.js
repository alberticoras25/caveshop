var modulo = '';
var csdArray = [];
var fileXml = '';
var filePdf = '';
var txtXml = '';
var txtPdf = '';
var acuseFact = '';
var fechaFact = '';

$(document).ready(function()
{
	var catTable, catSubTable, catSubRepTable, currentOrder, currentSubOrder, currentSubRepOrder = '';
	var x = [];
	if(typeof history.pushState === "function")
	{
		history.pushState("jibberish", null, null);
		window.onpopstate = function () {
			history.pushState("newjibberish", null, null);
			// Handle the back (or forward) buttons here
			// Will NOT handle refresh, use onbeforeunload for this.
		};
	}
	else
	{
		var ignoreHashChange = true;
		window.onhashchange = function ()
		{
			if (!ignoreHashChange) {
				ignoreHashChange = true;
				window.location.hash = Math.random();
				// Detect and redirect change here
				// Works in older FF and IE9
				// * it does mess with your hash symbol (anchor?) pound sign
				// delimiter on the end of the URL
			}
			else
			{
				ignoreHashChange = false;
			}
		};
	}

	formCatalogo('divFormCatalogo', 'admin', 'inicio', 0);
});

function cargaCatalogo(divCarga, catTipo, idElem)
{
	var continueForm = true;
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["idElem"] = idElem;

	switch(catTipo)
	{
		case 'users':
		break;
		case 'customers':
		break;
		case 'products':
		break;
		case 'sales':
			var fechaReporte = $('#fechaReporte').val();
			formData["fechaReporte"] = fechaReporte;

			var selectEstatus = new Array();
			$("#idSitFil :selected").each(function ()
			{
				selectEstatus.push({idSts: $(this).val()});
			});
			formData.selectEstatus = selectEstatus;
		break;
	}

	if(continueForm)
	{
		$("."+divCarga).html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
		$.post("seccion/ajax/admin/catalogs.php", formData,
		function (valData)
		{
			if (valData.valCatalogo == "false")
				alert(valData.alert);
			else
				$("."+divCarga).html(valData.catalogo);

		}, 'json').done(function(valData)
		{
			btnShowModalCat();
			resetSelectGral("selectSerch");

			switch(catTipo)
			{
				case 'users':
				case 'customers':
				case 'products':
					catTable = resetNewDataTable2("tableOrder", 0, 0, "desc", "btnShowModal", "", "divCatalogo");

					switch(catTipo)
					{
						case 'products':
							$('table input.select-all').click(function(event)
							{
								if(this.checked)
									$(".chkDet").prop('checked', true);
								else
									$(".chkDet").prop('checked', false);
							});
						break;
					}
				break;
				case 'sales':
					catTable = resetNewDataTable2("tableOrder", 0, 1, "desc", "btnShowModal", "", "divCatalogo");
				break;
			}

			scrollTopSite("");
		});
	}
}

function busqueda_Catalogo(className, tipo)
{
	var divNav = '';
	className = typeof className !== 'undefined' ?  className : '';
	tipo = typeof tipo !== 'undefined' ?  tipo : '.';

	if(className != "")
		divNav = tipo + className;

	var ref_this = $(".nav-tabs"+divNav+" li.nav-item a.active");
	eval($( ref_this ).attr("onclick"));
}

function formCatalogo(divCarga, catTipo, form, idElem)
{
	var scrollTop = false;
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["idElem"] = idElem;
	formData["form"] = form;

	switch(catTipo)
	{
		case 'admin':
			switch(form)
			{
				case 'inicio':
				break;
				case 'config':
				break;
				case 'users':
				break;
				case 'customers':
				break;
				case 'products':
				break;
				case 'sales':
				break;
			}
		break;
		case 'users':
			switch(form)
			{
				case 'catalogo':
				break;
			}
		break;
		case 'products':
			switch(form)
			{
				case 'editDetail':
				break;
			}
		break;
	}

	$("."+divCarga).html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
	$.post("seccion/ajax/admin/formCatalogs.php", formData,
	function (valData)
	{
		if (valData.valCatalogo == "false")
		 showAlert(2, valData.alert);
		else
		{
			$("."+divCarga).html(valData.formulario);
			switch(catTipo)
			{
				case 'admin':
					switch(form)
					{
						case 'inicio':
							setTimeout(function()
							{
								$('.flexslider').flexslider(
								{
									animation: "slide",
									smoothHeight: true
								});

								baguetteBox.run('.gallery');
							}, 1000);

							$("#btnEnvio").click(function()
							{
								action_page_login('', 0, 'login');
							});

							$("#txtPassword").keypress(function(event)
							{
								var keycode = (event.keyCode ? event.keyCode : event.which);
								if(keycode == "13")
									action_page_login('', 0, 'login');

							});
						break;
						case 'config':
							resetSelectGral("selectForm");
							clearAutoComplete("inpAC", ".");
							$('#id_estado').change(function()
							{
								showLoading();
								var idEdoCli = $("#id_estado").val();
								if(idEdoCli != 0)
									selectListId(idEdoCli, "#", "citiesEdos", "id_ciudad");
								else
									resetSelectValueZero('id_ciudad', '#', '1', 'SELECCIONE UNA CIUDAD');
							});

							showFileTxt("archivo", "#");
							showFileTxt("archivo2", "#");
							showFileTxt("archivo3", "#");

							isInt("inpInt", ".");

							var archivo2 = document.querySelector('#archivo2');
							archivo2.onchange = function ()
							{
								var file = archivo2.files[0],
								reader = new FileReader();
								reader.onloadend = function ()
								{
									var base64String = reader.result.replace(/^data:.+;base64,/, '');
									$('#base64cerForm').val(base64String);
								};
								reader.readAsDataURL(file);
							};

							var archivo3 = document.querySelector('#archivo3');
							archivo3.onchange = function ()
							{
								var file = archivo3.files[0],
								reader = new FileReader();
								reader.onloadend = function ()
								{
									var base64String = reader.result.replace(/^data:.+;base64,/, '');
									$('#base64keyForm').val(base64String);
								};
								reader.readAsDataURL(file);
							};

							Facturama.Certificates.List(function (result)
							{
								csdArray = result;
							});
						break;
						case 'users':
						case 'customers':
						case 'products':
							cargaCatalogo('divCatalogo', form, idElem);
						break;
						case 'sales':
							multiSelectGral("idSitFil", "#", "SELECCIONE EL ESTATUS", "SELECCIONADOS TODOS", "SELECCIONAR TODOS", "ESTATUS SELECCIONADOS");
							dateRangePicker("fechaReporte");
							cargaCatalogo('divCatalogo', form, idElem);
						break;
					}

					$("#txtSeccion").html(valData.txtForm);
				break;
				case 'users':
					switch(form)
					{
						case 'new':
						case 'edit':
							resetSelectGral("selectForm");
							clearAutoComplete("inpAC", ".");
							$('#id_estado').change(function()
							{
								showLoading();
								var idEdoCli = $("#id_estado").val();
								if(idEdoCli != 0)
									selectListIdModal(idEdoCli, "#", 'citiesEdos', 'id_ciudad', 'exampleModalRight');
								else
									resetSelectValueZero('id_ciudad', '#', '1', 'SELECCIONE UNA CIUDAD');
							});

							showFileTxt("archivo", "#");

							switch(form)
							{
								case 'new':
									clearValue("inpAC", ".");
								break;
							}
						break;
					}
				break;
				case 'products':
					switch(form)
					{
						case 'editDetail':
							$(".classGralNum").numeric(".");
							searchSelectGral("selectClavesImp", ".", "../seccion/ajax/listas/jsonAllClaves.php", 3, "SELECCIONE UNA CLAVE");
							searchSelectGral("selectUnidadesImp", ".", "../seccion/ajax/listas/jsonAllUnidades.php", 3, "SELECCIONE UNA UNIDAD");
							searchSelectGral("selectClavesTC", ".", "../seccion/ajax/listas/jsonAllClaves.php", 3, "SELECCIONE UNA CLAVE");
						 	searchSelectGral("selectUnidadesTC", ".", "../seccion/ajax/listas/jsonAllUnidades.php", 3, "SELECCIONE UNA UNIDAD");

							$("input[name='chkSubDet']:radio").change(function ()
							{
								$("#divSubDet").css("display", "none");
								$(".inpDetails").val("");
								//destroySelectMainModal('selectSearch', '.', '0', 'sidebar_right_content');

								var chkSubDet = parseInt($("input[name='chkSubDet']:checked").val());
								if(chkSubDet == 1)
									$("#divSubDet").css("display", "block");
							});
						break;
					}
				break;
			}

			$("#txtAccion").html(valData.txtAccion);
		}

		if(scrollTop)
			scrollTopSite("");

	}, 'json');
}

function actionCatalogo(divCarga, catTipo, action, idElem)
{
	var scrollTop = false;
	var continuePost = false;
	var reloadPost = true;
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["action"] = action;
	formData["idElem"] = idElem;

	switch(catTipo)
	{
		case 'admin':
			switch(action)
			{
				case 'logout':
					if(confirm("Desea cerrar su sesión"))
						continuePost = true;
				break;
				case "clear":
					location.reload();
				break;
				case 'config':
					var form_data = new FormData();
					form_data.append('idElem', idElem);
					form_data.append('divCarga', divCarga);
					form_data.append('catTipo', catTipo);
					form_data.append('action', action);

					var archivo = $('#archivo').val();
					if(archivo != "")
					{
						var validImage = ['png', 'jpg', 'jpeg', 'gif'];
						var extension = $("#archivo").prop('files')[0].type.split('/')[1];
						if(validImage.indexOf(extension) == -1)
						{
							showAlert(2, "Adjunte un archivo válido [png, jpg, jpeg, gif]", "divHead", "#");
							return false;
						}
						else
						{
							var archivo = $('#archivo').prop('files')[0];
							form_data.append('archivo', archivo);
						}
					}

					var nombre = $("#nombre").val();
					if(nombre == "")
					{
						showAlert(2, "Capture el nombre", "nombre", "#");
						return false;
					}
					form_data.append('nombre', nombre);

					var email = $("#email").val();
					if(email == "")
					{
						showAlert(2, "Capture un correo", "email", "#");
						return false;
					}
					else if(!validateEmail(email))
					{
						showAlert(2, "Capture un correo válido", "email", "#");
						return false;
					}
					form_data.append('email', email);

					var direccion = $("#direccion").val();
					var telefono = $("#telefono").val();
					var rfc = $("#rfc").val();
					/*var listRfc = '';
					var valRfc = false;
					for(var k = 0; k < csdArray.length; k++)
					{
						listRfc = csdArray[k]["Rfc"];
						if(rfc === listRfc)
							valRfc = true;
					}*/

					var razon = $("#razon").val();
					var idRegimen = $("#idRegimen").val();
					var calle = $("#calle").val();
					var numExt = $("#numExt").val();
					var numInt = $("#numInt").val();
					var colonia = $("#colonia").val();
					var cp = $("#cp").val();
					var id_ciudad = $("#id_ciudad").val();
					var cp = $("#cp").val();
					form_data.append('direccion', direccion);
					form_data.append('telefono', telefono);
					form_data.append('rfc', rfc);
					form_data.append('razon', razon);
					form_data.append('idRegimen', idRegimen);
					form_data.append('calle', calle);
					form_data.append('numExt', numExt);
					form_data.append('numInt', numInt);
					form_data.append('colonia', colonia);
					form_data.append('cp', cp);
					form_data.append('id_ciudad', id_ciudad);
					form_data.append('cp', cp);

					var archivo2 = $('#archivo2').val();
					if(archivo2 != "")
					{
						/*var validCer = ['x-x509-ca-cert'];
						var extensionCer = $("#archivo2").prop('files')[0].type.split('/')[1];
						if(validCer.indexOf(extensionCer) == -1)
						{
							showAlert(2, "Adjunte un archivo válido [cer]", "divHead", "#");
							return false;
						}
						else
						{*/
							var archivo2 = $('#archivo2').prop('files')[0];
							form_data.append('archivo2', archivo2);
						//}
					}

					var archivo3 = $('#archivo3').val();
					if(archivo3 != "")
					{
						/*var validKey = ['x-iwork-keynote-sffkey'];
						var extensionKey = $("#archivo3").prop('files')[0].type.split('/')[1];
						if(validKey.indexOf(extensionKey) == -1)
						{
							showAlert(2, "Adjunte un archivo válido [key]", "divHead", "#");
							return false;
						}
						else
						{*/
							var archivo3 = $('#archivo3').prop('files')[0];
							form_data.append('archivo3', archivo3);
						//}
					}

					var base64cerForm = $("#base64cerForm").val();
					var base64keyForm = $("#base64keyForm").val();
					var passSellos = $("#passSellos").val();
					var cpExpide = $("#cpExpide").val();
					form_data.append('base64cerForm', base64cerForm);
					form_data.append('base64keyForm', base64keyForm);
					form_data.append('passSellos', passSellos);
					form_data.append('cpExpide', cpExpide);

					var continueSerie = false, continueFolio = false;

					var oldSerie = $("#oldSerie").val();
					var serie = $("#serie").val();
					if(serie != "" && serie != oldSerie)
					{
						if(confirm("¿Desea actualizar la serie de facturación?"))
							continueSerie = true;
					}
					form_data.append('serie', serie);

					var oldFolio = $("#oldFolio").val();
					var folio = $("#folio").val();
					if(folio != "" && folio != oldFolio)
					{
						if(confirm("¿Desea actualizar el folio de facturación?"))
							continueFolio = true;
					}
					form_data.append('folio', folio);

					disableButtonSys();
					$.ajax
					({
						type: 'POST',
						url:"seccion/ajax/admin/actions.php",
						data: form_data,
						contentType: false,
						cache: false,
						processData:false,
						dataType: "json",
						success: function(valData)
						{
							if (valData.valAction == "false")
							{
								enableButtonSys();
								showAlert(2, valData.alert, "divHead", "#");
							}
							else
							{
								formCatalogo('divFormCatalogo', catTipo, action, 0);
								showAlert(1, valData.alert, "divHead", "#");
								enableButtonSys();
							}
						}
					});
				break;
			}
		break;
		case 'users':
			switch(action)
			{
				case 'close':
					$("." + divCarga).html("");
					formCatalogo('divFormCatalogo', 'admin', catTipo, 0);
					scrollTopSite("");
				break;
				case 'new':
				case 'edit':
					var form_data = new FormData();
					form_data.append('idElem', idElem);
					form_data.append('divCarga', divCarga);
					form_data.append('catTipo', catTipo);
					form_data.append('action', action);

					var archivo = $('#archivo').val();
					if(archivo != "")
					{
						var validImage = ['png', 'jpg', 'jpeg', 'gif'];
						var extension = $("#archivo").prop('files')[0].type.split('/')[1];
						if(validImage.indexOf(extension) == -1)
						{
							showAlert(2, "Adjunte un archivo válido [png, jpg, jpeg, gif]", "divModalHead", "#");
							return false;
						}
						else
						{
							var archivo = $('#archivo').prop('files')[0];
							form_data.append('archivo', archivo);
						}
					}

					var nomUser = $("#nomUser").val();
					if(nomUser == "")
					{
						showAlert(2, "Capture el nombre de usuario", "nomUser", "#");
						return false;
					}
					form_data.append('nomUser', nomUser);

					var id_perfil = $("#id_perfil").val();
					var idUserRef = 0;
					if(id_perfil == 0)
					{
						showAlert(2, "Seleccione el perfil del usuario", "id_perfil", "#");
						return false;
					}
					else
					{
						if(id_perfil != 6)
						{
							if(id_perfil == 2)
							{
								idUserRef = $("#idUserAdmin").val();
								if(idUserRef == 0)
								{
									showAlert(2, "Seleccione el administrador responsable", "idUserAdmin", "#");
									return false;
								}
							}
							else if(id_perfil == 5)
							{
								idUserRef = $("#idUserPromo").val();
								if(idUserRef == 0)
								{
									showAlert(2, "Seleccione el promotor responsable", "idUserPromo", "#");
									return false;
								}
							}
						}
					}
					form_data.append('id_perfil', id_perfil);
					form_data.append('idUserRef', idUserRef);

					var email = $("#email").val();
					if(email == "")
					{
						showAlert(2, "Capture el correo", "email", "#");
						return false;
					}
					else if(!validateEmail(email))
					{
						showAlert(2, "Capture un correo válido", "email", "#");
						return false;
					}
					form_data.append('email', email);

					var id_estado = parseInt($("#id_estado").val());
					var id_ciudad = parseInt($("#id_ciudad").val());
					if(id_estado == 0)
					{
						showAlert(2, "Seleccione el estado", "divModalHead", "#");
						return false;
					}
					else if(id_ciudad == 0)
					{
						showAlert(2, "Seleccione la ciudad", "divModalHead", "#");
						return false;
					}
					form_data.append('id_ciudad', id_ciudad);

					var logUser = $("#logUser").val();
					if(logUser == "")
					{
						showAlert(2, "Capture el usuario de acceso", "logUser", "#");
						return false;
					}
					form_data.append('logUser', logUser);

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
							form_data.append('pswd', pswd);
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
								form_data.append('pswd', pswd);
							}
						break;
					}

					/*var chkRedes = [];
					$(".valRed").each(function()
					{
						var valRed = $(this).val();
						if(valRed != "")
						{
							var tipo = parseInt($(this).data("tipo"));
							chkRedes.push({tipo:tipo, valRed:valRed});
						}
					});
					form_data.append("chkRedes", JSON.stringify(chkRedes));*/

					if($('.inpMod:checked').length <= 0)
					{
						showAlert(2, "Seleccione los permisos del usuario", "divAlert", "#");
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
									chkSubSubSubMod.push({idMod:split[1], idSubMod:split[2], idSubSubMod:split[3], idSubSubSubMod:split[4]});
								break;
								case 10:
									chkAccSubSubSubMod.push({idMod:split[1], idSubMod:split[2], idSubSubMod:split[3], idSubSubSubMod:split[4], idAccSubSubSubMod:split[5]});
								break;
							}
						}
					});

					form_data.append("chkMod", JSON.stringify(chkMod));
					form_data.append("chkSubMod", JSON.stringify(chkSubMod));
					form_data.append("chkSubSubMod", JSON.stringify(chkSubSubMod));
					form_data.append("chkSubSubSubMod", JSON.stringify(chkSubSubSubMod));
					form_data.append("chkAccSubSubMod", JSON.stringify(chkAccSubSubMod));
					form_data.append("chkAccSubMod", JSON.stringify(chkAccSubMod));
					form_data.append("chkAccSubSubSubMod", JSON.stringify(chkAccSubSubSubMod));
					form_data.append("chkTab", JSON.stringify(chkTab));
					form_data.append("chkSubTab", JSON.stringify(chkSubTab));
					form_data.append("chkAccSubTab", JSON.stringify(chkAccSubTab));

					var aP = $("#aP").val();
					var aM = $("#aM").val();
					var calle = $("#calle").val();
					var numExt = $("#numExt").val();
					var numInt = $("#numInt").val();
					var colonia = $("#colonia").val();
					var cp = $("#cp").val();
					var telefono = $("#telefono").val();
					form_data.append('aP', aP);
					form_data.append('aM', aM);
					form_data.append('calle', calle);
					form_data.append('numExt', numExt);
					form_data.append('numInt', numInt);
					form_data.append('colonia', colonia);
					form_data.append('cp', cp);
					form_data.append('telefono', telefono);

					showLoading();
					$.ajax
					({
						url: 'seccion/ajax/admin/actions.php',
						type: 'POST',
						cache: false,
						contentType: false,
						processData: false,
						data: form_data,
						dataType: "json",
						success: function (valData)
						{
							if (valData.valAction == "false")
							{
								enableButtonSys();
								showAlert(2, valData.alert, "divModalHead", "#");
							}
							else
							{
								enableButtonSys();
								showAlert(1, valData.alert, "divHead", "#");
								formCatalogo('divFormCatalogo', 'admin', 'users', 0);
							}
						}
					});
				break;
				case 'delete':
				case 'activate':
				case 'inactivate':
					switch(action)
					{
						case 'delete':
							var msj = "eliminar";
							var sts = 0;
						break;
						case 'activate':
							var msj = "activar";
							var sts = 1;
						break;
						case 'inactivate':
							var msj = "inactivar";
							var sts = 2;
						break;
					}

					if(confirm('Desea '+msj+' el usuario'))
					{
						continuePost = true;
						formData["sts"] = sts;
					}
				break;
			}
		break;
		case 'sales':
			switch(action)
			{
				case 'cancelar':
					if(confirm("Desea cancelar la factura"))
					{
						var idSplit = idElem.split('//');
						var idFact = idSplit[0];
						idElem = parseInt(idSplit[1]);

						Facturama.Cfdi.Cancel(idFact+"?motive=02" , function(result)
						{
							cfdi = result;
							acuseFact = cfdi.AcuseXmlBase64;
							fechaFact = cfdi.CancelationDate;

							Facturama.Cfdi.Download("xml", "issuedLite", idFact, function(resultFile)
							{
								fileXml = resultFile.Content;
							});

							Facturama.Cfdi.Download("pdf", "issuedLite", idFact, function(resultFile)
							{
								filePdf = resultFile.Content;
							});

							actionCatalogo('', catTipo, 'cancelarFactura', idElem);

						}, function(error)
						{
							/*if (error && error.responseJSON)
							{
								var mensaje = error.responseJSON.Message;
								showAlert(2, mensaje);
							}*/
							if (error && error.responseJSON)
							{
								var mensaje = error.responseJSON.Message;
								var ModelState = error.responseJSON.ModelState;
								var txtMsj = '';
								$.each(ModelState,function(index, value)
								{
									//console.log('My array has at position ' + index + ', this value: ' + value);
									txtMsj+= value+'\n';
								});
								showAlert(2, mensaje+'\n'+txtMsj);
							}
						});
					}
				break;
				case 'cancelarFactura':
					var form_data = new FormData();
					form_data.append('idElem', idElem);
					form_data.append('divCarga', divCarga);
					form_data.append('catTipo', catTipo);
					form_data.append('action', action);

					form_data.append('fileXml', fileXml);
					form_data.append('filePdf', filePdf);
					form_data.append('acuse', acuseFact);
					form_data.append('fecha', fechaFact);

					showLoading();
					$.ajax
					({
						url: 'seccion/ajax/admin/actions.php',
						type: 'POST',
						cache: false,
						contentType: false,
						processData: false,
						data: form_data,
						dataType: "json",
						success: function (valData)
						{
							if (valData.valAction == "false")
							{
								enableButtonSys();
								showAlert(2, valData.alert, "divHead", "#");
							}
							else
							{
								enableButtonSys();
								showAlert(1, valData.alert, "divHead", "#");
								cargaCatalogo('divCatalogo', catTipo, 0);
							}
						}
					});
				break;
			}
		break;
		case 'products':
			switch(action)
			{
				case 'close':
					$("." + divCarga).html("");
					formCatalogo('divFormCatalogo', 'admin', catTipo, 0);
					scrollTopSite("");
				break;
				case 'chktc':
					var selectDet = new Array();
					if($('.chkDet:checked').length == 0)
					{
						showAlert(2, "Seleccione al menos un producto", "divHead", "#");
						return false;
					}

					var idprod = 0;
					$('.chkDet').each(function()
					{
						if(this.checked)
						{
							idprod = $(this).data("idprod");
							selectDet.push({idprod: idprod});
						}
					});
					formData.selectDet = selectDet;

					continuePost = true;
				break;
				case 'editDetail':
					var chkSubDet = parseInt($("input[name='chkSubDet']:checked").val());
					if(chkSubDet == 1)
					{
						var precioImp = $("#precioImp").val();
						if(precioImp == "")
						{
							showAlert(2, "Capture el precio del producto con impuesto", "precioImp", "#");
							return false;
						}
						formData["precioImp"] = precioImp;

						var txtImp = $("#txtImp").val();
						if(txtImp == "")
						{
							showAlert(2, "Capture la descripción del producto con impuesto", "txtImp", "#");
							return false;
						}
						formData["txtImp"] = txtImp;

						var idClaveImp = $("#idClaveImp").val();
						if(idClaveImp == 0)
						{
							showAlert(2, "Seleccione la clave del SAT del producto con impuesto", "idClaveImp", "#");
							return false;
						}
						formData["idClaveImp"] = idClaveImp;

						var idUnidadImp = $("#idUnidadImp").val();
						if(idUnidadImp == 0)
						{
							showAlert(2, "Seleccione la unidad del producto con impuesto", "idUnidadImp", "#");
							return false;
						}
						formData["idUnidadImp"] = idUnidadImp;

						var precioTC = $("#precioTC").val();
						if(precioTC == "")
						{
							showAlert(2, "Capture el precio del producto sin impuesto", "precioTC", "#");
							return false;
						}
						formData["precioTC"] = precioTC;

						var txtTCero = $("#txtTCero").val();
						if(txtImp == "")
						{
							showAlert(2, "Capture la descripción del producto sin impuesto", "txtTCero", "#");
							return false;
						}
						formData["txtTCero"] = txtTCero;

						var idClaveTCero = $("#idClaveTCero").val();
						if(idClaveTCero == 0)
						{
							showAlert(2, "Seleccione la clave del SAT del producto sin impuesto", "idClaveTCero", "#");
							return false;
						}
						formData["idClaveTCero"] = idClaveTCero;

						var idUnidadTCero = $("#idUnidadTCero").val();
						if(idUnidadImp == 0)
						{
							showAlert(2, "Seleccione la unidad del producto sin impuesto", "idUnidadTCero", "#");
							return false;
						}
						formData["idUnidadTCero"] = idUnidadTCero;

						var precio = $("#precio").val();
						var total = parseFloat(precioImp) + parseFloat(precioTC);
						if(parseFloat(precio) !== parseFloat(total))
						{
							showAlert(2, "La suma de los precios es diferente al total del producto", "precio", "#");
							return false;
						}
					}
					formData["chkSubDet"] = chkSubDet;

					continuePost = true;
				break;
			}
		break;
	}

	if(continuePost)
	{
		disableButtonSys();
		$.post("seccion/ajax/admin/actions.php", formData,
		function (valData)
		{
			if (valData.valAction == "false")
			{
				enableButtonSys();
				showAlert(2, valData.alert, "divHead", "#");
				switch(catTipo)
				{
				}
			}
			else
			{
				switch(catTipo)
				{
					case 'admin':
						switch(action)
						{
							case 'logout':
								location.reload();
							break;
						}
					break;
					case 'users':
						switch(action)
						{
							case 'activate':
							case 'inactivate':
								scrollTop = true;
								reloadPost = false;
								currentOrder = editRowTable(valData.idReturn, catTable, valData.newRow);
								catTable = resetNewDataTable2("tableOrder", 0, currentOrder[0][0], currentOrder[0][1], "btnShowModal", "", "divCatalogo");
								checkValSearch(catTable, "");
							break;
							case 'delete':
								scrollTop = true;
								reloadPost = false;
								currentOrder = deleteRowTable(catTable, valData.idReturn);
								catTable = resetNewDataTable2("tableOrder", 0, currentOrder[0][0], currentOrder[0][1], "btnShowModal", "", "divCatalogo");
								checkValSearch(catTable, "");
							break;
						}
					break;
					case 'sales':
						switch(action)
						{
							case 'descargar':
							break;
						}
					break;
					case 'products':
						switch(action)
						{
							case 'chktc':
								scrollTop = true;
								reloadPost = false;
							break;
							case 'editDetail':
								scrollTop = true;
								formCatalogo('divFormCatalogo', 'admin', catTipo, 0);
							break;
						}
					break;
				}

				if(reloadPost)
				{
					$("."+divCarga).html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
					$("."+divCarga).html("");
				}

				if(scrollTop)
					scrollTopSite("");

				showAlert(1, valData.alert, "divHead", "#");
				enableButtonSys();
			}
		}, "json").done(function(valData)
		{
			hideLoading();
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

	switch(catTipo)
	{
	}

	$("#sidebar_right_content").html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
	$.post("seccion/page-right/page_catalogos.php", formData,
	function (valData)
	{
		$("#sidebar_right_content").html(valData.catalogo);
		switch(catTipo)
		{
			case 'users':
				switch(action)
				{
					case 'new':
					case 'edit':
						$("#sidebar_right_content").html(valData.catalogo);
						resetSelectGralModal("selectForm3", "sidebar_right_content");
						clearAutoComplete("inpAC", ".");
						$('#id_estado').change(function()
						{
							showLoading();
							var idEdoCli = $("#id_estado").val();
							if(idEdoCli != 0)
								selectListIdModal(idEdoCli, "#", 'citiesEdos', 'id_ciudad', 'exampleModalRight');
							else
								resetSelectValueZero('id_ciudad', '#', '1', 'SELECCIONE UNA CIUDAD');
						});

						var actonAjx = '';
						$('#id_perfil').change(function()
						{
							showLoading();
							$(".divUsRes").css("display","none");
							var id_perfil = $("#id_perfil").val();
							if(id_perfil == 2 || id_perfil == 3)
							{
								$(".divUsRes").css("display","block");
								if(id_perfil == 2)
								{
									actonAjx = 'userAdmon';
									id_perfil = 1;
								}
								else
								{
									actonAjx = 'userOpera';
									id_perfil = 2;
								}

								selectListIdModal(id_perfil, "#", actonAjx, 'idUserRef', 'exampleModalRight');
							}
							else
								resetSelectValueZero('idUserRef', '#', '1', 'SELECCIONE UN RESPONSABLE');
						});

						showFileTxt("archivo", "#");

						switch(action)
						{
							case 'new':
								clearValue("inpAC", ".");
							break;
						}
					break;
				}
			break;
			case 'products':
				switch(action)
				{
					case 'edit':
						//resetSelectGralModal("selectForm3", "sidebar_right_content");
						searchSelectGral("selectClaves", ".", "../seccion/ajax/listas/jsonAllClaves.php", 3, "SELECCIONE UNA CLAVE");
						searchSelectGral("selectUnidades", ".", "../seccion/ajax/listas/jsonAllUnidades.php", 3, "SELECCIONE UNA UNIDAD");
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
		case 'users':
			switch(action)
			{
				case 'new':
				case 'edit':
					var form_data = new FormData();
					form_data.append('idElem', idElem);
					form_data.append('divCarga', divCarga);
					form_data.append('catTipo', catTipo);
					form_data.append('action', action);

					var nomUser = $("#nomUser").val();
					if(nomUser == "")
					{
						showAlert(2, "Capture el nombre del usuario", "nomUser", "#");
						return false;
					}
					form_data.append('nomUser', nomUser);

					//var idUserRef = 0;
					var id_perfil = $("#id_perfil").val();
					if(id_perfil == 0)
					{
						showAlert(2, "Seleccione el perfil del usuario", "id_perfil", "#");
						return false;
					}
					/*else if(id_perfil == 2 || id_perfil == 3)
					{
						idUserRef = $("#idUserRef").val();
						if(idUserRef == 0)
						{
							showAlert(2, "Seleccione el usuario responsable", "idUserRef", "#");
							return false;
						}
					}*/
					form_data.append('id_perfil', id_perfil);
					//form_data.append('idUserRef', idUserRef);

					var archivo = $('#archivo').val();
					if(archivo != "")
					{
						var validImage = ['png', 'jpg', 'jpeg', 'gif'];
						var extension = $("#archivo").prop('files')[0].type.split('/')[1];
						if(validImage.indexOf(extension) == -1)
						{
							showAlert(2, "Adjunte un archivo válido [png, jpg, jpeg, gif]", "divModalHead", "#");
							return false;
						}
						else
						{
							var archivo = $('#archivo').prop('files')[0];
							form_data.append('archivo', archivo);
						}
					}

					var logUser = $("#logUser").val();
					if(logUser == "")
					{
						showAlert(2, "Capture el usuario de acceso", "logUser", "#");
						return false;
					}
					form_data.append('logUser', logUser);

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
							form_data.append('pswd', pswd);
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
								form_data.append('pswd', pswd);
							}
						break;
					}

					/*var id_estado = parseInt($("#id_estado").val());
					var id_ciudad = parseInt($("#id_ciudad").val());
					if(id_estado == 0)
					{
						showAlert(2, "Seleccione el estado", "divModalHead", "#");
						return false;
					}
					else if(id_ciudad == 0)
					{
						showAlert(2, "Seleccione la ciudad", "divModalHead", "#");
						return false;
					}
					form_data.append('id_ciudad', id_ciudad);*/

					var email = $("#email").val();
					if(email == "")
					{
						showAlert(2, "Capture el correo", "email", "#");
						return false;
					}
					else if(!validateEmail(email))
					{
						showAlert(2, "Capture un correo válido", "email", "#");
						return false;
					}
					form_data.append('email', email);

					var aP = $("#aP").val();
					var aM = $("#aM").val();
					form_data.append('aP', aP);
					form_data.append('aM', aM);
					var telefono = $("#telefono").val();
					form_data.append('telefono', telefono);

					/*var calle = $("#calle").val();
					var numExt = $("#numExt").val();
					var numInt = $("#numInt").val();
					var colonia = $("#colonia").val();
					var cp = $("#cp").val();
					form_data.append('calle', calle);
					form_data.append('numExt', numExt);
					form_data.append('numInt', numInt);
					form_data.append('colonia', colonia);
					form_data.append('cp', cp);*/


					showLoading();
					$.ajax
					({
						url: 'seccion/page-right/actionSistema.php',
						type: 'POST',
						cache: false,
						contentType: false,
						processData: false,
						data: form_data,
						dataType: "json",
						success: function (valData)
						{
							if (valData.valAdmon == "false")
							{
								enableButtonSys();
								showAlert(2, valData.alert, "divModalHead", "#");
							}
							else
							{
								enableButtonSys();
								sidebarRightHide();
								showAlert(1, valData.alert, "divHead", "#");
								scrollTopSite("");

								switch(action)
								{
									case 'new':
										currentOrder = addRowTable(catTable, valData.newRow);
										catTable = resetNewDataTable2("tableOrder", 0, currentOrder[0][0], currentOrder[0][1], "btnShowModal", "", "divCatalogo");
										checkValSearch(catTable, "");
									break;
									case 'edit':
										currentOrder = editRowTable(valData.idReturn, catTable, valData.newRow);
										catTable = resetNewDataTable2("tableOrder", 0, currentOrder[0][0], currentOrder[0][1], "btnShowModal", "", "divCatalogo");
										checkValSearch(catTable, "");
									break;
								}
							}
						}
					});
				break;
			}
		break;
		case 'products':
			switch(action)
			{
				case 'edit':
					var idClave = $("#idClave").val();
					if(idClave == 0)
					{
						showAlert(2, "Seleccione la clave del SAT", "idClave", "#");
						return false;
					}
					formData["idClave"] = idClave;

					var idUnidad = $("#idUnidad").val();
					if(idUnidad == 0)
					{
						showAlert(2, "Seleccione la unidad", "idUnidad", "#");
						return false;
					}
					formData["idUnidad"] = idUnidad;

					continuePost = true;
				break;
			}
		break;
	}

	if(continuePost)
	{
		disableButtonSys();
		$.post("seccion/page-right/actionCatalogos.php", formData,
		function (valData)
		{
			if (valData.valAction == "false")
			{
				enableButtonSys();
				showAlert(2, valData.alert, "divModalHead", "#");
			}
			else
			{
				switch(catTipo)
				{
					case 'users':
						switch(action)
						{
							case 'new':
								currentOrder = addRowTable(catTable, valData.newRow);
								catTable = resetNewDataTable2("tableOrder", 0, currentOrder[0][0], currentOrder[0][1], "btnShowModal", "", "divCatalogo");
								checkValSearch(catTable, "");
							break;
							case 'edit':
								currentOrder = editRowTable(valData.idReturn, catTable, valData.newRow);
								catTable = resetNewDataTable2("tableOrder", 0, currentOrder[0][0], currentOrder[0][1], "btnShowModal", "", "divCatalogo");
								checkValSearch(catTable, "");
							break;
						}

						clearToggle = true;
					break;
					case 'products':
						switch(action)
						{
							case 'edit':
								cargaCatalogo('divCatalogo', catTipo, idElem);
							break;
						}

						clearToggle = true;
					break;
				}

				if(clearToggle)
				{
					sidebarRightHide();
					showAlert(1, valData.alert, "divHead", "#");
				}

				if(scrollTop)
					scrollTopSite("");

				enableButtonSys();
			}
		}, 'json');
	}
}

function actionIntoPage(divCarga, repTipo, action, idElem)
{
	var continuePost = false;
	var chargePost = false;
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["action"] = action;
	formData["idElem"] = idElem;
	formData["catTipo"] = repTipo;

	switch(repTipo)
	{
		case 'admin':
			switch(action)
			{
				case 'config':
					//debugger;
					var rfc = $("#rfc").val();
					if(rfc == "")
					{
						showAlert(2, "Capture su RFC", "divHead", "#");
						return false;
					}

					var listRfc = '';
					var valRfc = false;
					for(var k = 0; k < csdArray.length; k++)
					{
						listRfc = csdArray[k]["Rfc"];
						if(rfc === listRfc)
							valRfc = true;
					}

					var base64cerForm = $("#base64cerForm").val();
					if(base64cerForm == "")
					{
						showAlert(2, "Seleccione su archivo .cer");
						return false;
					}

					var base64keyForm = $("#base64keyForm").val();
				    if(base64keyForm == "")
					{
						showAlert(2, "Seleccione su archivo .key");
						return false;
					}

					var passSellos = $("#passSellos").val();
					if(passSellos == "")
					{
						showAlert(2, "Capture la contraseña de los sellos");
						return false;
					}

					var valCsd = false;
					var newCsd =
					{
						"Rfc": rfc,
						"Certificate": base64cerForm,
						"PrivateKey": base64keyForm,
						"PrivateKeyPassword": passSellos
					};

					if(valRfc)
					{
						Facturama.Certificates.Update(rfc, newCsd, function (result)
						{
							certif = result;
							console.log("Actualizacion csd", result);
							valCsd = true;
						}, function (error)
						{
							if (error && error.responseJSON)
								console.log("errores", error.responseJSON);
						});
					}
					else
					{
						Facturama.Certificates.Create(newCsd, function (result)
						{
							certif = result;
							console.log("Se agrega nuevo RFC y CSD,", result);
							valCsd = true;
						}, function (error)
						{
							if (error && error.responseJSON)
								console.log("errores", error.responseJSON);
						});
					}

					csdArray = [];
					Facturama.Certificates.List(function (result)
					{
						csdArray = result;
					});

					if(valCsd)
						actionCatalogo('divFormCatalogo', repTipo, action, idElem);
				break;
			}
		break;
		case 'users':
			switch(action)
			{
				case 'dellRed':
					var idUserRef = $("#idUserRef").val();
					selectListId(idUserRef, "#", 'redesUser', 'idRed');
					$(".divNewCta").html("");
				break;
			}
		break;
		case 'sales':
			switch(action)
			{
				case 'descargar':
					var idSplit = idElem.split('//');
					var idFact = idSplit[0];
					var folio = parseInt(idSplit[1]);

					var rfcCsd = $("#rfcCsd").val();
					txtXml = rfcCsd+'_'+folio+'.xml';
					txtPdf = rfcCsd+'_'+folio+'.pdf';

					Facturama.Cfdi.Download("xml", "issuedLite", idFact, function(result)
					{
						var blob = converBase64toBlob(result.Content, 'application/xml');
						downloadBlob(blob, txtXml);
						/*fileXml = result.Content;
						actionIntoPage('', repTipo, 'uploadXml', idFactSys);*/
					});

					Facturama.Cfdi.Download("pdf", "issuedLite", idFact, function(result)
					{
						var blob = converBase64toBlob(result.Content, 'application/pdf');
						downloadBlob(blob, txtPdf);
						/*filePdf = result.Content;
						actionIntoPage('', repTipo, 'uploadPdf', idFactSys);*/
					});
				break;
				case 'uploadFiles':
				case 'uploadXml':
				case 'uploadPdf':
					var form_data = new FormData();
					form_data.append('idElem', idElem);
					form_data.append('divCarga', divCarga);
					form_data.append('catTipo', repTipo);
					form_data.append('action', action);

					form_data.append('txtXml', txtXml);
					form_data.append('fileXml', fileXml);
					form_data.append('txtPdf', txtPdf);
					form_data.append('filePdf', filePdf);

					showLoading();
					$.ajax
					({
						url: 'seccion/ajax/admin/actions.php',
						type: 'POST',
						cache: false,
						contentType: false,
						processData: false,
						data: form_data,
						dataType: "json",
						success: function (valData)
						{
							if (valData.valAction == "false")
							{
								enableButtonSys();
								showAlert(2, valData.alert, "divModalHead", "#");
							}
							else
							{
								enableButtonSys();
								showAlert(1, valData.alert, "divHead", "#");
							}
						}
					});
				break;
			}
		break;
	}

	if(continuePost)
	{
		disableButtonSys();
		$.post("seccion/ajax/catalogos/actions.php", formData,
		function (valData)
		{
			if (valData.valAction == "false")
			{
				enableButtonSys();
				showAlert(2, valData.alert, "divModalHead", "#");
				switch(action)
				{
				}
			}
			else
			{
				switch(repTipo)
				{
				}

				if(chargePost)
					cargaCatalogo('divCatalogo', repTipo, 0);

				enableButtonSys();
			}
		}, 'json');
	}
}

function actionPrintPage(divCarga, repTipo, form, idElem)
{
	scrollTopSite("");
	var continuePrint = false;
	var formData = {};
	formData["form"] = form;
	formData["idElem"] = idElem;
	formData["repTipo"] = repTipo;

	var actionClose = '';
	switch(form)
	{
	}

	if(continuePrint)
	{
		$("div."+divCarga).html('<div style="height:200px !important; width:200px !important;" id="cargando"></div>');
		$.post("seccion/ajax/reportes/printPdf.php", formData,
		function (valData)
		{
			if (valData.valReporte == "false")
				showAlert(valData.alert, "divHead", "#");
			else
			{
				switch(form)
				{
				}

				var iFrameJQueryObject = $('<iframe id="pdfPrint" src="'+valData.txtFile+'" style="width:100%; height:500px;"></iframe>');

				$("div."+divCarga).html('<div class="modal-header">'+
										'<h5 class="modal-title">Impresión</h5>'+
										'<button type="button" class="close" data-dismiss="modal" aria-label="Close">'+
										'	<span aria-hidden="true">&times;</span>'+
										'</button>'+
										'</div>'+
										'<div class="modal-body ticketPdf" id="ticketPdf">'+
										'</div>'+
										'<div class="modal-footer">'+
										'	<button type="button" class="btn btn-danger default" data-dismiss="modal">Cerrar</button>'+
										'</div>');

				$('#ticketPdf').append(iFrameJQueryObject);
				iFrameJQueryObject.on('load', function()
				{
					$(this).get(0).contentWindow.print();
				});

				//scrollTopSite("");
			}
		}, 'json');
	}
}

function converBase64toBlob(content, contentType)
{
	contentType = contentType || '';
	var sliceSize = 512;
	var byteCharacters = window.atob(content); //method which converts base64 to binary
	var byteArrays = [];

	for (var offset = 0; offset < byteCharacters.length; offset += sliceSize)
	{
		var slice = byteCharacters.slice(offset, offset + sliceSize);
		var byteNumbers = new Array(slice.length);
		for (var i = 0; i < slice.length; i++)
		{
			byteNumbers[i] = slice.charCodeAt(i);
		}

		var byteArray = new Uint8Array(byteNumbers);
		byteArrays.push(byteArray);
	}

	var blob = new Blob(byteArrays, {type: contentType}); //statement which creates the blob
	return blob;
}

function downloadBlob(blob, name)
{
	if (window.navigator && window.navigator.msSaveOrOpenBlob )
		return window.navigator.msSaveOrOpenBlob(blob);

	// For other browsers:
	// Create a link pointing to the ObjectURL containing the blob.
	const data = window.URL.createObjectURL(blob);

	const link = document.createElement('a');
	link.href = data;
	link.download = name;

	// this is necessary as link.click() does not work on the latest firefox
	link.dispatchEvent(
		new MouseEvent('click', {
			bubbles: true,
			cancelable: true,
			view: window
		})
	);

	setTimeout(() => {
		// For Firefox it is necessary to delay revoking the ObjectURL
		window.URL.revokeObjectURL(data);
	link.remove();
}, 100);
}