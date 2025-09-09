<?php
date_default_timezone_set('America/New_York');
?>
<script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.2.5/pdfobject.min.js" integrity="sha512-K4UtqDEi6MR5oZo0YJieEqqsPMsrWa9rGDWMK2ygySdRQ+DtwmuBXAllehaopjKpbxrmXmeBo77vjA2ylTYhRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<img src="<?php echo JRoute::_('/media/com_ksbcomponent/images/KRT.png'); ?>" alt="KRT" style="width: 150px; float:left; margin: 20px">
<a class="btn btn-stock-config" href="/images/downloads/Inventory/KSB_Config_Table_KRT.pdf" target="_blank">KRT Stock Configuration Table</a>
<a class="btn btn-stock-config" href="/images/downloads/Inventory/Pump_Equivalents_Cross-Check_for_KRT_CMHC-KRT_and_ARX.xlsx" target="_blank">Pump Equivalents</a>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jBox/1.3.3/jBox.all.min.css" integrity="sha512-nFY49gtmPRBEmtfDD+M5eJynOp9Pmdvr95Ck9iDvUt7VH7VByO5/E25MB/hzgSix8RFM6AlulSHuUteAhGqI4A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jBox/1.3.3/jBox.min.js" integrity="sha512-XzceybCZuZTsEMbV/C1DbKSHwmO/iQ7qC7RHVs2ZPWMAQeoL8KGwBWptO4bemVpNPP8hI5w+oB+8xTyqq9o5aw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<h1>Stock Availability: KRT</h1>
<h3>Current as of: <?php echo date("F j, Y, g:i A T"); ?></h3>
<?php echo $this->introParagraphs; ?>
<div class="full-table-container">
    <div id="orders-table" class="table-striped table-borderless"></div>
</div>

<div style="display: none;  height: 70vh; z-index: 9999" id="jbox-content">
</div>

<script>
    function openCurvePdf(url, title) {
        PDFObject.embed(url, "#jbox-content");
        jbox.setTitle("Curve Preview: " + title + ' (<a href="' + url + '" target="_blank">Open in New Tab</a>)');
        jbox.open();
    }

    var jbox = new jBox('Modal', {
        title: 'Curve Preview',
        width: "60vw",
        overlay: false,
        content: $("#jbox-content"),
        draggable: 'title',
        repositionOnOpen: false,
        repositionOnContent: false,
        position: {
            x: 'right',
            y: 'bottom',
        },
    });

    function getArrivalColumnTitle(startDaysAway, endDaysAway) {
        var startDate = new Date();
        var endDate = new Date();
        startDate.setDate(startDate.getDate() + startDaysAway);
        endDate.setDate(endDate.getDate() + endDaysAway);
        return "Avail Qty Arriving  <br />"
            + startDate.toLocaleDateString("en-US", {day: 'numeric', month: 'numeric'})
            + "-"
            + endDate.toLocaleDateString("en-US", {day: 'numeric', month: 'numeric'});
    }

    function curveLinkFormatter(cell, data, type, params, component) {
        if (cell.getRow().getTreeParent()) { // don't show curve for parts rows
            return "";
        }
        const link = cell.getData()['curveLink'];
        if (link) {
            return '<img style="height:35px" alt="Curve" src="/media/com_ksbcomponent/images/curve_preview_enabled.png"/>';
        } else {
            return '<img alt="Curve" style="height:35px" src="/media/com_ksbcomponent/images/curve_preview_disabled.png"/>';
        }
    }

    var table;
    $(document).ready(function() {
        table = new Tabulator('#orders-table', {
            height: '100%',
            layout: "fitColumns",
            columnHeaderVertAlign:"bottom",
            placeholder:"No Data Available",
            columns: [
                {title: "Ident Number", minWidth: 275, field: "Ident Numb", headerFilter: true, headerFilterPlaceholder:"Filter..."},
                {title: "Product Description", minWidth: 320, field: "Description", headerFilter: true, headerFilterPlaceholder:"Filter..."},
                {title: "Curves", field: "curveLink", width: 100, formatter: curveLinkFormatter, hozAlign: "center", headerHozAlign: "center", headerhozAlign: "center", headerHozAlign: "center", headerSort: false, cellClick:function(e, cell) {
                    var url = cell.getRow().getData()['curveLink'];
                    if (url) {
                        url += "#view=FitV"; // expands width to viewport
                        openCurvePdf(url, cell.getRow().getData()['Description']);
                    }
                }},
                {title: "Pump Code", field: "pump code", width: 100, headerFilter: true, headerFilterPlaceholder:"Filter..."},
                {title: "Motor Code", field: "motor code", width: 103, headerFilter: true, headerFilterPlaceholder:"Filter..."},
                {title: "HP", field: "HP", width: 65, headerFilter: true, headerFilterPlaceholder:"Filter...", headerHozAlign: "center", hozAlign: "center", headerFilterFunc: "starts", formatter:"money", formatterParams:{ precision: 1 }},
                {title: "Avail Qty Now", field: "Avail Qty", width: 70, hozAlign: "center", headerHozAlign: "center", headerhozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(0, 14), width: 113, field: "0-14Days", hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(15, 30), field: "15-30Days", width: 90, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(31, 45), field: "31-45Days", width: 90, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(46, 60), field: "46-60Days", width: 90, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(61, 75), field: "61-75Days", width: 90, hozAlign: "center", headerHozAlign: "center",  headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(76, 90), field: "76-90Days", width: 90, hozAlign: "center", headerHozAlign: "center",  headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(91, 105), field: "91-105Days", width: 90, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
            ],
            index: 'Ident Numb',
            dataTree: true,
            dataTreeCollapseElement: '<div class="arrow-down"></div>',
            dataTreeExpandElement: '<div class="arrow-right"></div>',
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Inventory.getKrts&format=json')); ?>",
            ajaxResponse:function(url, params, response) {
                // because we are async loading children later, we need to put a dummy value in now
                response.data.forEach(function(row) {
                   if (row.has_parts === 'yes') {
                       row._children = [{"Ident Numb": "Loading..."}];
                   }
                });
                return response.data; //return the data property of a response json object
            },
            ajaxError:function(error){
                console.log(error);
                error.json().then(function (data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips: true,
            dataTreeStartExpanded: false,
            dataTreeFilter:false,
            dataTreeRowExpanded: function(row, level){
                // don't load data twice
                if (row.getTreeChildren()[0].getData()['Ident Numb'] !== 'Loading...') {
                    return;
                }
                var partsUrl = "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Inventory.getKrtParts&format=json')); ?>";
                partsUrl += "&pumpCode=" + row.getData()['pump code'];
                partsUrl += "&motorCode=" + row.getData()['motor code'];

                $.getJSON(partsUrl)
                    .done(function(response) {
                        row.getTreeChildren().forEach(function(child, i) {
                            if (i !== 0) {
                                child.delete();
                            }
                        });

                        response.data.forEach(function(partData) {
                            row.addTreeChild(partData, false);
                        });
                        row.getTreeChildren()[0].delete();
                    })
                    .fail(function(err) {
                        row.addTreeChild({"Ident Numb": "Load Failed"}, false);
                        row.getTreeChildren()[0].delete();
                    });
            }
        });
    });
</script>
