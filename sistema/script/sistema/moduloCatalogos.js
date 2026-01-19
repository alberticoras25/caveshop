var newCfdi;
 var clientUpdate;
 var idVenta;
 var folio = "";
 var serie = "";
 var base64cer = "";
 var base64key = "";
 var passSellos = "";
 var rfcFact = "";
 var cliente = "";
 var cp = "";
 var rfc = "";
 var razon = "";
 var regimen = "";
 var base = "";
 var items = [];
 var iddet = 0;
 var clave = "",
 unidad = "",
 codeInt = "",
 txtDesc = "",
 txtunidad = "",
 precio = "",
 cantidad = "",
 subtotal = "";
 var descuento = "",
 impuesto = "",
 total = "";
 var inpTotal = "";
 var idForma = "";
 var idMetodo = "";
 var txtForma = "";
 var txtMetodo = "";
 var idUso = "";
 var cpFact = "";
 var logo = "";
 var razonFact = "";
 var idRegFact = "";
 var correo = "";
 var correoIssue = "";
 var listMails = [];
 
 var idFacturama = "";
 var serieFacturama = "";
 var folioFacturama = "";
 var talonFacturama = "";
 var uuidFacturama = "";
 
 var fileXml = '';
 var filePdf = '';
 var txtXml = '';
 var txtPdf = '';

$(document).ready(function ()
{
    var catTable, catSubTable, catSubRepTable, currentOrder, currentSubOrder, currentSubRepOrder = '';
    var x = [];
    modulo = parseInt(sessionStorage.getItem("modulo"));

    formCatalogo('divFormCatalogo', 'mi-factura', 'inicio', 0);
});

function cargaCatalogo(divCarga, catTipo, idElem)
{
    var continueForm = true;
    var formData = {};
    formData["divCarga"] = divCarga;
    formData["catTipo"] = catTipo;
    formData["idElem"] = idElem;

    switch (catTipo)
    {
        case 'mi-factura':

        break;
    }

    if (continueForm)
    {
        $("." + divCarga).html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
        $.post("seccion/ajax/catalogos/catalogs.php", formData,
                function (valData)
                {
                    if (valData.valCatalogo == "false")
                        alert(valData.alert);
                    else
                        $("." + divCarga).html(valData.catalogo);

                }, 'json').done(function (valData)
        {
            btnShowModalCat();
            dateRangePicker("fechaReporte");
            resetSelectGral("selectSerch");

            switch (catTipo)
            {
                case 'mi-factura':

                break;
            }

            scrollTopSite("");
        });
    }
}

function busqueda_Catalogo(className, tipo)
{
    var divNav = '';
    className = typeof className !== 'undefined' ? className : '';
    tipo = typeof tipo !== 'undefined' ? tipo : '.';

    if (className != "")
        divNav = tipo + className;

    var ref_this = $(".nav-tabs" + divNav + " li.nav-item a.active");
    eval($(ref_this).attr("onclick"));
}

function formCatalogo(divCarga, catTipo, form, idElem)
{
    var scrollTop = false;
    var formData = {};
    formData["divCarga"] = divCarga;
    formData["catTipo"] = catTipo;
    formData["idElem"] = idElem;
    formData["form"] = form;

    switch (catTipo)
    {
        case 'mi-factura':
            switch (form)
            {
                case 'inicio':
                break;
            }
        break;
    }

    $("." + divCarga).html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
    $.post("seccion/ajax/catalogos/formCatalogs.php", formData,
    function (valData)
    {
        if (valData.valCatalogo == "false")
            alert(valData.alert);
        else
        {
            $("." + divCarga).html(valData.formulario);
            switch (catTipo)
            {
                case 'mi-factura':
                    switch (form)
                    {
                        case 'inicio':
                            resetSelectGral("selectForm");
                            clearAutoComplete("inpAC", ".");

                            $("#folio").blur(function ()
                            {
                                var folio = $("#folio").val();
                                if (folio != '')
                                    actionCatalogo('', catTipo, 'searchOrder', 0);
                            });

                            $("#folio").keyup(function ()
                            {
                                $(".inpTotales").val(0);
                                $('#divPedido').html("");
                            });
                        break;
                    }
                break;
            }
        }

        if (scrollTop)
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

    switch (catTipo)
    {
        case 'mi-factura':
            switch (action)
            {
                case 'searchOrder':
                    var folioPedido = $("#folio").val();
                    if (folioPedido == "")
                    {
                        showAlert(2, "Capture el folio del pedido", "folio", "#");
                        return false;
                    }
                    formData["folio"] = folioPedido;

                    continuePost = true;
                break;
                case 'generate':
                    var valSelectClaves = true;
                    var valSelectUnidades = true;

                    let valSellos = true;

                    var folioPedido = $("#folio").val();
                    if (folioPedido == "")
                    {
                        showAlert(2, "Capture el folio del pedido", "folio", "#");
                        return false;
                    }

                    items = [];
                    $(".trDetalle").each(function ()
                    {
                        /*const clave = $("#clave" + iddet).val();
                        if (clave == 0)
                            valSelectClaves = false;

                        const codeInt = $("#codeInt" + iddet).val();
                        const txtDesc = $("#txtDesc" + iddet).val();
                        const txtunidad = $("#txtunidad" + iddet).val();
                        const unidad = $("#unidad" + iddet).val();
                        if (unidad == 0)
                            valSelectUnidades = false;

                        const descuento = numeral($("#descuento" + iddet).val()).value();*/
                        
                        /*if (descuento)
                         total += parseFloat(descuento);*/
                        
                        /*var tipoDet = parseInt($("#tipoDet" + iddet).val());
                        if (tipoDet == 1)
                        {
                            let precioSI = precio / 1.16;
                            let subtotal = precioSI * cantidad;

                            precioSI = numeral(precioSI).format("#.##");
                            subtotal = numeral(subtotal).format("#.##");
                            const impuesto = numeral(total - subtotal).format("#.##");

                            items.push({
                                ProductCode: clave,
                                IdentificationNumber: codeInt,
                                Description: txtDesc,
                                Unit: txtunidad,
                                UnitCode: unidad,
                                UnitPrice: precioSI,
                                Quantity: cantidad,
                                Subtotal: subtotal,
                                Discount: descuento,
                                TaxObject: "02",
                                Taxes: [
                                    {
                                        Total: impuesto,
                                        Name: "IVA",
                                        Base: subtotal,
                                        Rate: 0.16,
                                        IsRetention: false,
                                    },
                                ],
                                Total: total,
                            });
                        }
                        else
                        {
                            let precioSI = precio;
                            let subtotal = precioSI * cantidad;

                            precioSI = numeral(precioSI).format("#.##");
                            subtotal = numeral(subtotal).format("#.##");
                            const impuesto = 0.00;

                            items.push({
                                ProductCode: clave,
                                IdentificationNumber: codeInt,
                                Description: txtDesc,
                                Unit: txtunidad,
                                UnitCode: unidad,
                                UnitPrice: precioSI,
                                Quantity: cantidad,
                                Subtotal: subtotal,
                                Discount: descuento,
                                TaxObject: "02",
                                "Taxes": [
                                    {
                                        "Name": "IVA Exento",
                                        "Rate": 0,
                                        "Total": 0,
                                        "Base": subtotal,
                                        "IsRetention": false,
                                        "IsFederalTax": true
                                    },
                                ],
                                Total: total,
                            });
                        }*/
                        
                        const iddet = $(this).data("iddet");
                        const codeInt = $("#idProdWC" + iddet).val();
                        const cantidad = $("#cantidad" + iddet).val();
                        let total = parseFloat($("#total" + iddet).val()).toFixed(2);
                        const precio = total / cantidad;
                        let precioSI = precio;
                        precioSI = numeral(precioSI).format("#.##");
                        
                        items.push({
                            "CodigoProducto": codeInt,
                            "Cantidad": cantidad,
                            "Precio": precioSI,
                            "Almacen": "1",
                        });
                    });

                    if (items.length == 0)
                    {
                        showAlert(2, "Capture un folio del pedido válido", "idForma", "#");
                        return false;
                    }

                    rfc = $("#txtRFC").val();
                    if (rfc === "")
                    {
                        showAlert(2, "Capture su RFC", "txtRFC", "#");
                        return false;
                    }

                    regimen = $("#regimen").val();
                    if (regimen == 0)
                    {
                        showAlert(2, "Seleccione su régimen fiscal", "folio", "#");
                        return false;
                    }
                    else
                        regimen = $("#regimen").find(":selected").data("sat");
                    
                    regimen = regimen.toString();
                    
                    idUso = $("#idUso").val();
                    if (idUso == 0)
                    {
                        showAlert(2, "Seleccione el uso del CFDI", "folio", "#");
                        return false;
                    }
                    else
                        idUso = $("#idUso").find(":selected").data("sat");

                    cp = $("#txtCP").val();
                    if (cp === "")
                    {
                        showAlert(2, "Capture su código postal", "txtCP", "#");
                        return false;
                    }

                    let valEmail = true;
                    listMails = [];
                    correo = $("#correo").val();
                    if (correo !== "")
                    {
                        var txtCorreoArr = correo.split(",");
                        $.each(txtCorreoArr, function (i, val)
                        {
                            val = val.trim();
                            if (!validateEmail(val))
                               
                                valEmail = false;
                            else
                               
                                listMails.push(val);
                        });

                        if (valEmail === false)
                        {
                            showAlert(2, "Algunos correos no son válidos", "correo", "#");
                            return false;
                        }
                        else
                        {
                            correo = listMails.join(",");
                            $("#correo").val(correo);
                        }
                    }
                    
                    /*
                    if (valSelectClaves === false)
                    {
                        showAlert(2, "Error en las claves de los productos");
                        return false;
                    }

                    if (valSelectUnidades === false)
                    {
                        showAlert(2, "Error en las unidades de los productos");
                        return false;
                    }

                    base64cer = $("#base64cer").val();
                    if (base64cer === "")
                        valSellos = false;

                    base64key = $("#base64key").val();
                    if (base64key === "")
                        valSellos = false;

                    passSellos = $("#passSellos").val();
                    if (passSellos === "")
                        valSellos = false;

                    rfcFact = $("#rfcCsd").val();
                    
                    razon = $("#txtRS").val();
                    if (razon === "")
                    {
                        showAlert(2, "Capture su razón social", "txtRS", "#");
                        return false;
                    }
                    
                    idForma = parseInt($("#idForma").val());
                    if (idForma == 0)
                    {
                        showAlert(2, "Seleccione la forma de pago", "idForma", "#");
                        return false;
                    }
                    else
                    {
                        idForma = $("#idForma").find(":selected").data("sat");
                        txtForma = idForma;
                    }

                    idMetodo = $("#idMetodo").val();
                    if (idMetodo == "")
                    {
                        showAlert(2, "Seleccione el método de pago", "folio", "#");
                        return false;
                    }
                    else
                    {
                        //idMetodo = $("#idMetodo").find(":selected").data("sat");
                        txtMetodo = idMetodo;
                    }
                    
                    correoIssue = $("#correoIssue").val().trim();
                    if (correoIssue === "" || !validateEmail(correoIssue))
                    {
                        showAlert(2, "Correo del emisor no válido", "folio", "#");
                        return false;
                    }

                    idVenta = $("#idVentaActual").val();
                    cpFact = $("#cpFact").val();
                    logo = $("#logo").val();
                    razonFact = $("#razonFact").val();
                    idRegFact = $("#idRegFact").val();*/
                    
                    var idVentaActual = $("#idVentaActual").val();
                    var nombreCliente = $("#nombreCliente").val();
                    var idCliWC = $("#idCliWC").val();
                    var fechaPedido = $("#fechaPedido").val();
                    
                    var postData = {
                                    "Encabezado": 
                                    {
                                        "nombrecliente": nombreCliente,
                                        "RFC": rfc,
                                        "REGIMEN": regimen,
                                        "CP": cp,
                                        "codCte": idCliWC,
                                        "Correo": correo,
                                        "fechaDocto": fechaPedido,
                                        "tipodecambio": "1.0000",
                                        "UsoCFDI": idUso
                                    },
                                    "Movimientos": items,
                                };
                        
                    var dataString = JSON.stringify(postData);
                    formData["dataString"] = dataString;
                    formData["idVentaActual"] = idVentaActual;
                        
                    continuePost = true;
                    /*debugger;
                    var settings = 
                    {
                        "url": "https://www.crm.seconad.com:6000/webhook/",
                        "method": "POST",
                        "timeout": 0,
                        "headers": {
                          "token": "GPq8zquD&&q77V%nKtJ%4#8qsPywLD%k&",
                          "Content-Type": "application/json"
                        },
                        "data": JSON.stringify(
                        {
                            "Encabezado": 
                            {
                                "nombrecliente": nombreCliente,
                                "RFC": rfc,
                                "REGIMEN": regimen,
                                "CP": cp,
                                "codCte": idCliWC,
                                "Correo": correo,
                                "fechaDocto": fechaPedido,
                                "tipodecambio": "1.0000",
                                "UsoCFDI": idUso
                            },
                            "Movimientos": items,
                        }),
                      };

                      $.ajax(settings).done(function (response) 
                      {
                          debugger;
                          console.log(response);
                      });*/

                    /*newCfdi = {
                        Serie: serie,
                        Currency: "MXN",
                        ExpeditionPlace: cpFact,
                        Folio: folio,
                        CfdiType: "I",
                        PaymentForm: idForma,
                        PaymentMethod: idMetodo,
                        LogoUrl: logo,
                        Issuer: {Rfc: rfcFact, Name: razonFact, FiscalRegime: idRegFact},
                        Receiver:
                        {
                            Rfc: rfc,
                            Name: razon,
                            CfdiUse: idUso,
                            FiscalRegime: regimen,
                            TaxZipCode: cp,
                        },
                        Items: items,
                    };

                    testCRUDCfdiMultiEmisor40();*/
                break;
                case 'updateFactura':
                    var form_data = new FormData();
                    form_data.append('idElem', idVenta);
                    form_data.append('divCarga', divCarga);
                    form_data.append('catTipo', catTipo);
                    form_data.append('action', action);

                    form_data.append('txtXml', txtXml);
                    form_data.append('fileXml', fileXml);
                    form_data.append('txtPdf', txtPdf);
                    form_data.append('filePdf', filePdf);

                    form_data.append('idFact', idFacturama);
                    form_data.append('serie', serieFacturama);
                    form_data.append('folio', folioFacturama);
                    form_data.append('talon', talonFacturama);
                    form_data.append('uuid', uuidFacturama);
                    form_data.append('txtForma', txtForma);
                    form_data.append('txtMetodo', txtMetodo);

                    showLoading();
                    $.ajax
                    ({
                        url: 'seccion/ajax/catalogos/actions.php',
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
                                /*$("."+divCarga).html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
                                 $("."+divCarga).html("");
                                 formCatalogo('divFormCatalogo', 'mi-factura', 'inicio', 0);*/
                                setTimeout(function ()
                                {
                                    location.reload(true);
                                }, 2000);
                            }
                        }
                    });

                    /*formData["id"] = idVenta;
                     formData["idFact"] = idFacturama;
                     formData["serie"] = serieFacturama;
                     formData["folio"] = folioFacturama;
                     formData["talon"] = talonFacturama;
                     formData["uuid"] = uuidFacturama;
                     formData["txtForma"] = txtForma;
                     formData["txtMetodo"] = txtMetodo;
                     
                     continuePost = true;*/
                break;
            }
        break;
    }

    if (continuePost)
    {
        disableButtonSys();
        $.post("seccion/ajax/catalogos/actions.php", formData,
        function (valData)
        {
            if (valData.valAction == "false")
            {
                enableButtonSys();
                showAlert(2, valData.alert, "divHead", "#");
                switch (catTipo)
                {
                }
            }
            else
            {
                switch (catTipo)
                {
                    case 'mi-factura':
                        switch (action)
                        {
                            case 'searchOrder':
                                reloadPost = false;

                                var split = valData.newRow.split('_');
                                $("#inpSubTotal").val(split[0]);
                                $("#inpDescuento").val(split[1]);
                                $("#inpImpuestos").val(split[2]);
                                $("#inpTotal").val(split[3]);
                                $("#idVentaActual").val(valData.idReturn);
                                $('#divPedido').html(valData.txtReturn);

                                new DataTable('#tablePedido', {
                                    paging: false,
                                    responsive: true,
                                    scrollY: 300,
                                    dom: 'Plfrtip',
                                    searchPanes: {
                                        initCollapsed: true,
                                        cascadePanes: true,
                                    },
                                    aLengthMenu: [[25, 50, 100, -1],
                                        ['25 renglones', '50 renglones', '100 renglones', 'Todos']],
                                    "iDisplayLength": -1,
                                    language:
                                    {
                                        paginate:
                                        {
                                            previous: "<i class='fas fa-angle-left'></i>",
                                            next: "<i class='fas fa-angle-right'></i>"
                                        },
                                        "lengthMenu": "Muestra _MENU_ registros por página",
                                        "zeroRecords": "No se encontraron registros",
                                        "info": "Mostrando página _PAGE_ de _PAGES_",
                                        "infoEmpty": "No se encontraron registros",
                                        "infoFiltered": "(Filtrado para _MAX_ registros totales)",
                                        search: "_INPUT_",
                                        searchPlaceholder: "BUSCAR...",
                                        /*"url": "//cdn.datatables.net/plug-ins/1.10.12/i18n/Spanish.json",
                                         search: "_INPUT_",
                                         searchPlaceholder: "Buscar...",
                                         lengthMenu: "Muestra _MENU_ renglones"*/
                                        searchPanes: {
                                            title: {
                                                _: 'Filtros seleccionados - %d',
                                                0: 'No hay filtros seleccionados',
                                                1: 'Un filtro seleccionado'
                                            },
                                            clearMessage: 'Limpiar todo',
                                            showMessage: 'Mostrar todo',
                                            collapseMessage: 'Ocultar todo',
                                            emptyMessage: '<i><b>VACÍO</b></i>',
                                        },
                                    },
                                });
                            break;
                            case 'generate':
                                setTimeout(function ()
                                {
                                    location.reload(true);
                                }, 2000);
                            break;
                        }
                    break;
                }

                if (reloadPost)
                {
                    $("." + divCarga).html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
                    $("." + divCarga).html("");
                }

                if (scrollTop)
                    scrollTopSite("");

                showAlert(1, valData.alert, "divHead", "#");
                enableButtonSys();
            }
        }, 'json').done(function (valData)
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

    switch (catTipo)
    {
    }

    $("#sidebar_right_content").html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
    $.post("seccion/page-right/page_catalogos.php", formData,
            function (valData)
            {
                $("#sidebar_right_content").html(valData.catalogo);
                switch (catTipo)
                {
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

    switch (catTipo)
    {
    }

    if (continuePost)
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
                        $("#sidebar_right_content").html('<div style="height:100px !important; width:100px !important;" id="cargando"></div>');
                        switch (catTipo)
                        {
                        }

                        if (clearToggle)
                        {
                            sidebarRightHide();
                            showAlert(1, valData.alert, "divHead", "#");
                        }

                        if (scrollTop)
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

    switch (repTipo)
    {
        case 'mi-factura':
            switch (action)
            {
                case 'getNextFolio':
                    continuePost = true;
                break;
            }
        break;
    }

    if (continuePost)
    {
        disableButtonSys();
        $.post("seccion/ajax/catalogos/actions.php", formData,
                function (valData)
                {
                    if (valData.valAction == "false")
                    {
                        enableButtonSys();
                        showAlert(2, valData.alert, "divModalHead", "#");
                        switch (action)
                        {
                        }
                    }
                    else
                    {
                        switch (repTipo)
                        {
                            case 'mi-factura':
                                switch (action)
                                {
                                    case 'getNextFolio':
                                        reloadPost = false;
                                        json = JSON.parse(JSON.stringify(valData.txtReturn));
                                        folio = json[0].folio;
                                        serie = json[0].serie;
                                        talonFacturama = json[0].talon;

                                        actionCatalogo('', repTipo, 'generate', 0);
                                    break;
                                }
                            break;
                        }

                        if (chargePost)
                            cargaCatalogo('divCatalogo', repTipo, 0);

                        enableButtonSys();
                    }
                }, 'json');
    }
}

function actionPrintPage(divCarga, catTipo, form, idElem)
{
    scrollTopSite("");
    var continuePrint = false;
    var formData = {};
    formData["form"] = form;
    formData["idElem"] = idElem;
    formData["catTipo"] = catTipo;

    var actionClose = '';
    switch (form)
    {
    }

    if (continuePrint)
    {
        $("div." + divCarga).html('<div style="height:200px !important; width:200px !important;" id="cargando"></div>');
        $.post("seccion/ajax/reportes/printPdf.php", formData,
                function (valData)
                {
                    if (valData.valReporte == "false")
                        alert(valData.alert);
                    else
                    {
                        switch (form)
                        {
                        }
                    }
                }, 'json');
    }
}

function testCRUDCfdiMultiEmisor40()
{
    var cfdi;
    Facturama.Cfdi.Create3(
        newCfdi,
        function (result)
        {
            cfdi = result;
            idFacturama = cfdi.Id;
            serieFacturama = cfdi.Serie;
            folioFacturama = cfdi.Folio;
            var taxStamp = cfdi.Complement.TaxStamp;
            uuidFacturama = taxStamp.Uuid;

            if (correo !== "")
            {
                Facturama.Cfdi.Send("?cfdiType=issuedLite&cfdiId=" + idFacturama + "&email=" + correo + "&issuerEmail=" + correoIssue,
                        function (result)
                        {
                            console.log("envio", result);
                        });
            }

            txtXml = rfcFact + '_' + folioFacturama + '.xml';
            txtPdf = rfcFact + '_' + folioFacturama + '.pdf';

            Facturama.Cfdi.Download("xml", "issuedLite", idFacturama, function (result)
            {
                fileXml = result.Content;
            });

            Facturama.Cfdi.Download("pdf", "issuedLite", idFacturama, function (result)
            {
                filePdf = result.Content;
            });

            actionCatalogo('', 'mi-factura', 'updateFactura', 0);
        },
        function (error)
        {
            /*if (error && error.responseJSON)
             {
             var mensaje = error.responseJSON.Message;
             showAlert(2, mensaje, 5000);
             }*/
            if (error && error.responseJSON)
            {
                var mensaje = error.responseJSON.Message;
                var ModelState = error.responseJSON.ModelState;
                var txtMsj = '';
                $.each(ModelState, function (index, value)
                {
                    //console.log('My array has at position ' + index + ', this value: ' + value);
                    txtMsj += value + '\n';
                });
                showAlert(2, mensaje + '\n' + txtMsj);
            }
        }
    );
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
    if (window.navigator && window.navigator.msSaveOrOpenBlob)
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