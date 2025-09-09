<script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"
        integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<div class="full-table-container">
    <div style="text-align: right; margin-top: 10px; margin-bottom: 10px">
        <label>
            Search by Order # or PO:
            <input style="border: 1px solid #aaa; border-radius: 3px; padding: 5px; background-color: transparent; margin-left: 3px;"
                   id="orders-search" placeholder="Order Number / PO Number"/>
        </label>
    </div>
    <div id="orders-table"></div>
</div>

<script>
    function ordersMatcher(data, filterParams) {
        //data - the data for the row being filtered
        //filterParams - params object passed to the filter
        //RegExp - modifier "i" - case insensitve

        var match = false;
        const regex = RegExp(filterParams.value, 'i');

        if (regex.test(data["KSB Order #"]) == true
            || regex.test(data["Customer PO #"]) == true
            || data.isChild) {
            match = true;
        }
        return match;
    }

    var table;
    $(document).ready(function () {
        table = new Tabulator('#orders-table', {
            height: '100%',
            columnHeaderVertAlign: "bottom",
            layout: "fitDataFill",
            columns: [
                // order level columns
                {title: "KSB Affil #", field: "KSB Affil #", width: 140},
                {title: "KSB Order #", field: "KSB Order #"},
                {title: "Customer PO #", field: "Customer PO #", width: 150},
                {
                    title: "Order Date",
                    field: "Order Date",
                    width: 105,
                    sorter: "date",
                    sorterParams: {format: "MM/DD/YYYY"}
                },
                {title: "Order Manager", field: "Order Manager", width: 140},
                {title: "Credit Hold", field: "Credit Hold", width: 100},
                {title: "Stopped", field: "Stopped", width: 115},
                // order item level columns
                {title: "KSB Order Line #", field: "KSB Order Line #", width: 100, headerSort: false},
                {title: "Due Date", field: "Due Date", width: 105, headerSort: false},
                {title: "Revised Due Date", field: "Revised Due Date", width: 115, headerSort: false},
                {title: "Qty Ordered", field: "Qty Ordered", width: 115, headerSort: false},
                {title: "Last Ship Date", field: "Last Ship Date", width: 125, headerSort: false},
                {title: "Qty Shipped to Date", field: "Qty Shipped to Date", width: 145, headerSort: false},
                {title: "Description", width: 370, field: "Description", width: 440, headerSort: false},
                {
                    title: "All Shipping Information",
                    field: "All Shipping Information",
                    formatter: 'textarea',
                    width: 440,
                },
            ],
            ajaxURL: "<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=OrderStatus.getSupremeServOrderNumbers&format=json')); ?>",
            ajaxResponse: function (url, params, response) {
                // because we are async loading children later, we need to put a dummy value in now
                response.data.forEach(function (row) {
                    row._children = [{"KSB Affil #": "Loading...", isChild: true}];
                });
                if (response.message) {
                    Joomla.renderMessages({Error: [response.message]});
                }
                return response.data; // return the data property of a response json object
            },
            ajaxError: function (error) {
                console.log(error);
                error.json().then(function (data) {
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips: true,
            // dynamic loading line items fun
            index: "KSB Order #",
            dataTree: true,
            dataTreeCollapseElement: '<div class="arrow-down"></div>',
            dataTreeExpandElement: '<div class="arrow-right"></div>',
            dataTreeStartExpanded: false,
            dataTreeRowExpanded: function (row, level) {
                // don't load data twice
                if (row.getTreeChildren()[0].getData()['KSB Affil #'] !== 'Loading...') {
                    return;
                }
                var orderItemsUrl = "<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=OrderStatus.getSupremeServOrderItemsByOrderNumber&format=json')); ?>";
                orderItemsUrl += "&orderNumber=" + row.getData()["KSB Order #"];

                $.getJSON(orderItemsUrl)
                    .done(function (response) {
                        row.getTreeChildren().forEach(function (child, i) {
                            if (i !== 0) {
                                child.delete();
                            }
                        });

                        response.data.forEach(function (orderItemData) {
                            // looks better to hide values already in parent in children rows
                            delete orderItemData["KSB Order #"];
                            delete orderItemData["KSB Affil #"];
                            delete orderItemData["Customer PO #"];
                            delete orderItemData["Order Date"];
                            delete orderItemData["Order Manager"];
                            delete orderItemData["Credit Hold"];
                            delete orderItemData["Stopped"];
                            orderItemData.isChild = true; // cheap trick to make children work on custom matchOrderNumber filter
                            row.addTreeChild(orderItemData, false);
                        });
                        row.getTreeChildren()[0].delete();
                    })
                    .fail(function (err) {
                        row.addTreeChild({'KSB Affil #': "Load Failed"}, false);
                        row.getTreeChildren()[0].delete();
                    });
            }
        });

        const input = document.getElementById("orders-search");
        input.addEventListener("keyup", function () {
            table.setFilter(ordersMatcher, {value: input.value});
            if (input.value === " ") {
                table.clearFilter();
            }
        });
    });
</script>
