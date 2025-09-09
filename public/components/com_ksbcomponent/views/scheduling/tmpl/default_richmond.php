

<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>
<script src="/repairfs/media/com_ksbcomponent/js/tabulator.js"></script> 

<!-- Todo: remove repairfs for live site and replace with appropriate ../../../../ -->

<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">

<?php 
use Joomla\CMS\Factory;
$app = Factory::getApplication();

?>

<h1>Richmond Service Center</h1>

<p id="msgbox" style="color: darkred; margin: 25px;"></p>
               
<div class="full-table-container">
    <div style="margin-top: 20px; margin-bottom:10px">
        
        <button class="btn" id="export-btn" style="float:right">Export Results</button>
    </div>  
        
    <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
            <table id="capacityTable" class="table-striped table-borderless"></table>
    </div>        
</div>

<script>
    var table;

    jQuery(document).ready(function(){

        table = new Tabulator('#capacityTable',{
            height: '60%',
            layout: 'fitColumns',
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
            columns:[
                {
                    width: 130, hozAlign: "center", formatter: printButton , headerSort: false, 
                    cellClick: function(e, cell) {
                        edit(e, cell);
                    }
                },
                {title: "CO #", field: "co_num", headerFilter: true, headerSort:true, width: 125},
                {title: "CO Line", field: "co_line", width:120},
                {title: "Status", field:"line_stat", headerFilter:true, width:180},
                {title: "Due Date", field: "due_date", headerFilter: true, width: 120, accessor:date_accessor},
                {title: "Customer Name", field:"cust_name", headerFilter: true, width: 300},
                {title: "Customer PO", field:"cust_po",headerFilter:true, headerSort:false, width: 120},
                {title: "Division", field:"division",headerFilter:true, headerSort:false, width:200},
                {title: "Actual Hours", field:"act_hours_formatted", headerFilter: true, width: 150, accessorDownload:float_accessor},
                {title: "Planned Hours", field:"planned_hours_formatted", headerFilter: true, width:150, accessorDownload: float_accessor},
                {title: "Time Still Needed", field:"time_needed_formatted", headerFilter: true, width:150, accessorDownload: float_accessor},
                {title: "Pump Manufacturer", field:"pump_manu", headerFilter: false, width:200},
                {title: "Pump Model", field:"pump_model",headerFilter:false,headerSort:true, width:150},
                {title: "Pump Type", field:"pump_type", headerFilter:false,headerSort:true, width:120},
                {title: "Item", field:"cim_item", headerFilter:false, headerSort:true, width:300},
                {title: "Description", field:"description", headerFilter:false, headerSort:true, width:300},
                {title: "Value", field:"value", headerFilter:false, headerSort: true, width:120, accessorDownload: float_accessor},
                {title: "Customer PO Rcvd Date", field:"cust_po_rcvd", headerFilter:false, headerSort:true, width:120},
                {title: "Parts Rcvd Date", field:"parts_rcvd_date", headerFilter:false, headerSort: true, width:120},
                {title: "Created By", field:"takenby_createdby",headerFilter:false, headerSort:true, width:120},
                {title: "Scheduled", field:"scheduled", width:120}
            ],
            pagination: "local",
            paginationSize: 12,
            index: "co_num",
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Scheduling.getCapacity&format=json&loc=RICH')); ?>",
            ajaxResponse:function(url,params,response){
                return response.data
            },
            ajaxError:function(error){
                console.log(error);
                error.json().then(function(data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips:true,
        });
    });

    document.getElementById("export-btn").addEventListener("click", function(){
        exportTable("RichmondServiceCenter", table);
    });

</script>