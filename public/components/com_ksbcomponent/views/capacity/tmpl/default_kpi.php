<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />



<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">

<link rel="stylesheet" type="text/css" href="../../../media/com_ksbcomponent/css/tables.css"/>
<?php

     $today = getdate();

     $year = $today['year'];
     $month = $today['month'];

     $isKpi = true; //toggles charts in utilizationcharts.php

     $kpidata = $this->kpiData; 
  
   

   

?>

<div class ="p-3 flex-fill">
    <h1> Richmond Field Service Center </h1>

    <p id="msgbox" style="color: darkred; margin 25px;"></p>
    <div style="margin-top: 20px; margin-bottom:10px;">
        <button class="btn" id="export-btn" style="float:right">Export Results</button> 
    </div>
    <table>
            <tr>
                
                <th class="large-header" colspan="5"> Field Service Utilization Report - <?php echo($year) ?> KPI BILLABLE HOURS </th>
            </tr>
            <tr>
                
                <th class="medium-header">Calendar Month: <?php echo($month . ' ' .$year);?></th>
                <th class="small-header">From: </th>
                <th class="small-header">January</th>
                <th class="small-header">TO: </th>
                <th class="small-header"><?php echo($month);?> </th>
            </tr>
    </table>
    <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="kpiTable" class="table-striped table-borderless"></table>
    </div>  
    
    <table>
            <tr>
                <th class="large-header" > Field Service Engineer Totals <?php echo($year); ?> YTD</th>
            </tr>
    </table>  

    <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="kpiTotalsTable" class="table-striped table-borderless"></table>
    </div>   

    <table>
            <tr>
                <th class="large-header" > Field Service Engineer Totals Summary <?php echo($year); ?> YTD</th>
            </tr>
    </table>  

    <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="summaryTable" class="table-striped table-borderless"></table>
    </div> 
    <div class = "p-3 flex-column">
        
        <div class="flex">
            <?php include 'utilizationchartssidebar.php';?>
        </div>
    </div>

</div>

<script> 

    function float_accessor(value, data, type, params, column)
    {
        return Number(value);
    }

    var table; 
    var tableTotals;
    var tableSummary;

    jQuery(document).ready(function(){
        table = new Tabulator('#kpiTable', {
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
            groupBy:"fse",
            columns: [
                {title: "FSE", field: "fse", headerFilter: true, width:120, frozen:true},
                {title: "DATA", field: "data", headerFilter: true, width:120, frozen: true},
                {title: "JAN", field: "Jan", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "FEB", field: "Feb", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "MAR", field: "mar", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "APR", field: "apr", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "MAY", field: "may", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "JUN", field: "jun", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "JUL", field: "jul", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "AUG", field: "aug", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "SEP", field: "sep", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "OCT", field: "oct", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "NOV", field: "nov", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "DEC", field: "dec", headerFilter: false, width:120, accessorDownload: float_accessor}
              
            ], 
            pagination: "local",
            paginationSize: 12,
            dataTree:true,
            ajaxURL: "<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getKpi&format=json')); ?>",
            ajaxResponse: function(url, params, response) 
            {
                return response.data
            },
            ajaxError: function(error)
            {
                console.log(error);
                error.json().then(function(data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips: true,
        });

        tableTotals = new Tabulator('#kpiTotalsTable', {
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
            columns: [
                {title: "FSE", field: "fse", headerFilter: true, width:120, frozen:true},
                {title: "JAN", field: "Jan", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "FEB", field: "Feb", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "MAR", field: "mar", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "APR", field: "apr", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "MAY", field: "may", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "JUN", field: "jun", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "JUL", field: "jul", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "AUG", field: "aug", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "SEP", field: "sep", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "OCT", field: "oct", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "NOV", field: "nov", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "DEC", field: "dec", headerFilter: false, width:120, accessorDownload: float_accessor}
              
            ], 
            pagination: "local",
            paginationSize: 12,
            dataTree:true,
            ajaxURL: "<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getKpi&format=json&isTotalsOnly=1')); ?>",
            ajaxResponse: function(url, params, response) 
            {
                return response.data
            },
            ajaxError: function(error)
            {
                console.log(error);
                error.json().then(function(data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips: true,
        });

        tableSummary = new Tabulator('#summaryTable', {
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
            columns: [
                {title: "DESCRIPTION", field: "name", width:300, frozen: true},
                {title: "JAN", field: "jan", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "FEB", field: "feb", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "MAR", field: "mar", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "APR", field: "apr", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "MAY", field: "may", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "JUN", field: "jun", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "JUL", field: "jul", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "AUG", field: "aug", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "SEP", field: "sep", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "OCT", field: "oct", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "NOV", field: "nov", headerFilter: false, width:120, accessorDownload: float_accessor},
                {title: "DEC", field: "dec", headerFilter: false, width:120, accessorDownload: float_accessor}
            ],
            pagination: "local",
            paginationSize: 12,
            ajaxURL: "<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getKpi&format=json&isSummary=1')); ?>",
            ajaxResponse: function(url, params, response) 
            {
                return response.data
            }, 
            ajaxError: function(error)
            {
                console.log(error);
                error.json().then(function(data){
                    Joomla.renderMessages({error: [data.message]});
                });
            }, 
            tooltips:true
        });


    });

    document.getElementById("export-btn").addEventListener("click",function(e){
        const d = new Date();
        const filename = `KPI_Utilization_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;
        
        var sheets = {
            "KPI Details": true,
            "KPI Totals": "#kpiTotalsTable",
            "KPI Summary": '#summaryTable'
        }
        table.download("xlsx",filename, {sheets:sheets});

      

    });

</script>