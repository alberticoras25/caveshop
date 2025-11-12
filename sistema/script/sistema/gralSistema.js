$(document).ready(function()
{
	modulo = parseInt(sessionStorage.getItem("modulo"));
	$('.see_sidemenu_r_system').on('click', function()
	{
		sidebarRightToggle();
	});

	//CHECADOR DE PRECIOS
	/*keyboardJS.bind("shift+p", function(e)
	{
		$("#codigoProd").blur();
		sidebarRightToggle();
		muestra_page_system("", 0, "priceChecker", 0);
	});

	//CHECADOR DE PRECIOS
	keyboardJS.bind("shift+w", function(e)
	{
		$("#codigoProd").blur();
		sidebarRightToggle();
		muestra_page_system("", 0, "priceChange", 0);
	});

	//CERRAR SIDEBAR
	keyboardJS.bind('shift+x', function(e)
	{
		$("#codigoProd").blur();
		action_page_system("", 0, "closeSideBar", 0);
	});*/
});

function muestra_page_system(divCarga, catTipo, action, idElem)
{
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["action"] = action;
	formData["idElem"] = idElem;
	$("#sidebar_right_content").html('<div style="height:200px !important; width:200px !important;" id="cargando"></div>');
	$.post("../seccion/page-right/page_system.php", formData,
	function (valData)
	{
		switch(catTipo)
		{
			case 0:
				switch(action)
				{
					case 'priceChecker':
					case 'priceChange':
						$("#sidebar_right_content").html(valData.catalogo);
						$('.close_sidemenu_r_system').on('click', function ()
						{
							sidebarRightTogglePos();
						});

						//resetSelectGral("selectFormSystem");
						switch(action)
						{
							case 'priceChecker':
								searchSelectGral("idProdPrice", "#", "../seccion/ajax/listas/jsonAllProduct.php", 3, "SELECCIONE EL PRODUCTO");
							break;
							case 'priceChange':
								searchSelectGral("idProdPrice", "#", "../seccion/ajax/listas/jsonProduct.php", 3, "SELECCIONE EL PRODUCTO");
							break;
						}

						$(".classGralNumSystem").numeric(".");
						$('input[type=radio][name=tipoSearch]').change(function ()
						{
							$("#divSearch").html("");
							//$("#idProdPrice").html("");
							destroySelectMainSearch("idProdPrice", "#", "../seccion/ajax/listas/jsonProduct.php", 3, "SELECCIONE EL PRODUCTO");
							//$("#divListaSearch.select2-selection.select2-selection--single").html('<span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-idProd-container"><span class="select2-selection__rendered" id="select2-idProd-container" role="textbox" aria-readonly="true"><span class="select2-selection__placeholder">SELECCIONE EL PRODUCTO</span></span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span>');

							$("#btnSavePrice").css("display","none");
							if(this.value == 2)
							{
								$("#divCodigoSearch").css("display","none");
								$("#divListaSearch").css("display","block");
								//selectListId(0, ".", 'productos', 'classProductosSearch');
							}
							else if(this.value == 1)
							{
								$("#divListaSearch").css("display","none");
								$("#divCodigoSearch").css("display","block");
								//resetSelectValueZero('classProductosSearch', '.', 1, 'Seleccione un producto');
							}
						});

						$("#codePrice").keypress(function(event)
						{
							var keycode = (event.keyCode ? event.keyCode : event.which);
							if(keycode == "13")
							{
								action_page_system('divSearch', catTipo, action, 0);
								return false;
							}
						});

						$('#idProdPrice').change(function()
						{
							var idProdPrice = parseInt($("#idProdPrice").val());
							if(idProdPrice != 0)
								action_page_system('divSearch', catTipo, action, 0);
							else
								$("#divSearch").html("");
						});

						$("#codePrice").focus();
					break;
				}
			break;
		}

	}, 'json');
}

function action_page_system(divCarga, catTipo, action, idElem)
{
	var continuePost = false;
	var clearToggle = false;
	var formData = {};
	formData["divCarga"] = divCarga;
	formData["catTipo"] = catTipo;
	formData["idElem"] = idElem;
	formData["action"] = action;

	switch(catTipo)
	{
		case 0:
			switch(action)
			{
				case 'priceChange':
				case 'priceChecker':
					$("."+divCarga).html("");
					$("."+divCarga).css("display","none");
					var tipoSearch = parseInt($('input[type=radio][name=tipoSearch]:checked').val());
					if(tipoSearch == 1)
					{
						var idCodePrice = $("#codePrice").val();
						if(idCodePrice == "")
						{
							showAlert(2, "Capture el código del producto", "codePrice", "#", true, "input-group");
							return false;
						}
					}
					else
					{
						var idCodePrice = $("#idProdPrice").val();
						if(idCodePrice == 0)
						{
							showAlert(2, "Seleccione el producto", "idProdPrice", "#", true, "form-group");
							return false;
						}
					}
					formData["tipoSearch"] = tipoSearch;
					formData["idCodePrice"] = idCodePrice;

					continuePost = true;
				break;
				case 'clearCapt':
					$("#codePrice").val("");
					$("#idProdPrice").html("");
					$("#divListaSearch.select2-selection.select2-selection--single").html('<span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-idProd-container"><span class="select2-selection__rendered" id="select2-idProd-container" role="textbox" aria-readonly="true"><span class="select2-selection__placeholder">SELECCIONE EL PRODUCTO</span></span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span>');
					//destroySelectMain("idProdPrice", "#");
				break;
				case 'savePrices':
					formData["idElem"] = $("#idProdChange").val();
					var costoProducto = $("#costoProductoMod").val();
					if(costoProducto == "")
						costoProducto = 0;
					formData["costoProducto"] = costoProducto;

					var precioGeneral = $("#precioGeneralMod").val();
					if(precioGeneral == "")
					{
						showAlert(2, "Capture el precio general", "precioGeneralMod", "#", true, "card");
						return false;
					}
					formData["precioGeneral"] = precioGeneral;

					var precioProd = [];
					$(".precioProductoMod").each(function()
					{
						var idtipo = $(this).data("idtipo");
						var valPrecioProd = $(this).val();
						if(valPrecioProd == "")
							valPrecioProd = precioGeneral;

						precioProd.push({idtipo:idtipo, valPrecioProd:valPrecioProd});
					});
					formData.precioProd = precioProd;

					if(confirm('Desea actualizar los precios de esta producto'))
						continuePost = true;
					else
						return false;
				break;
				case 'closeSideBar':
					sidebarRightHide();
					//sidebarRightTogglePos();
				break;
				case 'generateOA':
					if(confirm('Desea generar el respaldo para offAdmin'))
					{
						showLoading();
						continuePost = true;
					}
				break;
			}
		break;
	}

	if(continuePost)
	{
		$.post("../seccion/page-right/actionSystem.php", formData,
		function (valData)
		{
			if(valData.valAdmon == "false")
			{
				showAlert(2, valData.alert, "alertModal", "#");
				switch(catTipo)
				{
					case 0:
						switch(action)
						{
							case 'priceChecker':
								$("#divSearch").html("");
								action_page_system('', catTipo, 'clearCapt', 1);
							break;
							case 'priceChange':
								$("#divSearch").html("");
								$("#btnSavePrice").css("display","none");
								action_page_system('', catTipo, 'clearCapt', 1);
							break;
							case 'generateOA':
								hideLoading();
							break;
						}
					break;
				}
			}
			else
			{
				switch(catTipo)
				{
					case 0:
						switch(action)
						{
							case 'priceChecker':
								$("."+divCarga).html(valData.txtReturn);
								$("."+divCarga).css("display","block");
								action_page_system('', catTipo, 'clearCapt', 1);
							break;
							case 'priceChange':
								$("."+divCarga).html(valData.txtReturn);
								$("."+divCarga).css("display","block");
								$("#btnSavePrice").css("display","block");
								action_page_system('', catTipo, 'clearCapt', 1);
							break;
							case 'savePrices':
								showAlert(2, "Precios actualizados", "alertModal");
								clearToggle = true;
							break;
							case 'generateOA':
								hideLoading();
								$("."+divCarga).html(valData.txtReturn);
							break;
						}
					break;
				}

				if(clearToggle)
					sidebarRightHide();

				scrollTopSite("");
			}
		}, 'json');
	}
}

