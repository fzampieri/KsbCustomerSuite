<?php
date_default_timezone_set('America/New_York');
?>
<script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script>
<img src="<?php echo JRoute::_('/media/com_ksbcomponent/images/parts.png'); ?>" alt="Spare Parts" style="width: 150px; float:left; margin: 20px">

<h1>Stock Availability: Parts</h1>
<h3>Current as of: <?php echo date("F j, Y, g:i A T"); ?></h3>
<?php echo $this->introParagraphs; ?>

<div class="search-filters" style="margin-bottom: 20px; border: 1px solid #000; padding: 15px; border-radius: 5px;">
    <h4 style="margin-top: 0; margin-bottom: 0px;">Search by pump and motor:</h4>
    <small>All available parts are shown by default.</small>
    <div style="display: flex; gap: 10px; align-items: end;">
        <div>
            <label for="pump-filter">Pump Code:</label>
            <input type="text" id="pump-filter" style="width: 100px;">
        </div>
        <div>
            <label for="motor-filter">Motor Code:</label>
            <input type="text" id="motor-filter" style="width: 100px;">
        </div>
        <div>
            <button style="margin-bottom: 9px;" id="search-button" class="btn btn-primary">Search</button>
        </div>
    </div>
</div>

<div class="full-table-container">
    <table id="orders-table" class="table-striped table-borderless"></table>
</div>

<script>
    function getArrivalColumnTitle(startDaysAway, endDaysAway) {
        var startDate = new Date();
        var endDate = new Date();
        startDate.setDate(startDate.getDate() + startDaysAway);
        endDate.setDate(endDate.getDate() + endDaysAway);
        return "Avail Qty Arriving  <br />"
            + startDate.toLocaleDateString("en-US", {day: 'numeric', month: 'numeric'})
            + " - "
            + endDate.toLocaleDateString("en-US", {day: 'numeric', month: 'numeric'});
    }

    var table;
    $(document).ready(function() {
        table = new Tabulator('#orders-table', {
            height: '100%',
            layout: "fitColumns",
            columnHeaderVertAlign:"bottom",
            placeholder:"No Data Available",
            columns: [
                {title: "Ident Number", width: 160, field: "Ident Numb", headerFilter: true, headerFilterPlaceholder:"Filter..."},
                {title: "Product Description", minWidth: 350, field: "Description", headerFilter: true, headerFilterPlaceholder:"Filter..."},
                {title: "List Price", field: "CLP", width: 111, hozAlign: "right", headerHozAlign: "center", headerSort: false, formatter: "money", formatterParams: {precision: 2}},
                {title: "Avail Qty Now", field: "Avail Qty", width: 70, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(0, 14), width: 111, field: "0-14Days", hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(15, 30), field: "15-30Days", width: 111, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(31, 45), field: "31-45Days", width: 111, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(46, 60), field: "46-60Days", width: 111, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(61, 75), field: "61-75Days", width: 111, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(76, 90), field: "76-90Days", width: 111, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
                {title: getArrivalColumnTitle(91, 105), field: "91-105Days", width: 111, hozAlign: "center", headerHozAlign: "center", headerSort:false, formatter: "money", formatterParams: {precision: 0}},
            ],
            index: 'Ident Numb',
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Inventory.getParts&format=json')); ?>",
            ajaxResponse:function(url, params, response) {
                return response.data; //return the data property of a response json object
            },
            ajaxError:function(error){
                console.log(error);
                error.json().then(function (data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips: true,
        });

        // Add search functionality
        $('#search-button').on('click', function() {
            let pumpCode = $('#pump-filter').val();
            let motorCode = $('#motor-filter').val();
            let url = "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Inventory.getParts&format=json')); ?>";

            if (pumpCode && motorCode) {
                url += '&';
                if (pumpCode) {
                    url += 'pumpCode=' + encodeURIComponent(pumpCode);
                }
                if (motorCode) {
                    if (pumpCode) url += '&';
                    url += 'motorCode=' + encodeURIComponent(motorCode);
                }
                table.setData(url);
            }
        });

        // Add Enter key functionality to both input fields
        $('#pump-filter, #motor-filter').on('keypress', function(e) {
            if (e.which === 13) { // 13 is the Enter key
                $('#search-button').click();
            }
        });
    });
</script>
