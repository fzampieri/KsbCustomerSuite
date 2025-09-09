
<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js" integrity="sha512-L0Shl7nXXzIlBSUUPpxrokqq4ojqgZFQczTYlGjzONGTDAcLremjwaWv5A+EDLnxhQzY5xUZPWLOLqYRkY0Cbw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/helpers.min.js" integrity="sha512-JG3S/EICkp8Lx9YhtIpzAVJ55WGnxT3T6bfiXYbjPRUoN9yu+ZM+wVLDsI/L2BWRiKjw/67d+/APw/CDn+Lm0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js" integrity="sha512-CQBWl4fJHWbryGE+Pc7UAxWMUMNMWzWxF4SQo9CgkJIN1kx6djDQZjh3Y8SZ1d+6I+1zze6Z7kHXO7q3UyZAWw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<style>
    #profitTable td {
        text-align:center;
        vertical-align:middle;
    }
</style>
<?php
    $profitData = $this->profitDataRate;
    $chartData = $this->chartDataRate;

?>
<h1>Intercompany Filtered</h1>

<p id="msgbox" style="color: darkred; margin: 25px;"></p>

<div class="full-table-container">
    <div style="margin-top: 20px; margin-bottom:10px">

        <button class="btn" id="export-btn" style="float:right">Export Results</button>
    </div>

    <div class="loader" style="margin:auto; margin-top:10px" hidden></div>
        <table id="internalTable" class="table-striped table-borderless"></table> 

    <div class="container-fluid">
        <div class="row">
            <div class=" col-lg-6 profit-table-container">
                <h3 class="text-center"> $ Earned </h3>
                <table id="profitTable" class="table table-bordered table-hover table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th></th>
                            <th class="text-center">1.0X</th>
                            <th class="text-center">1.5X</th>
                            <th class="text-center">2.0X</th>
                        </tr>
                    </thead>
                    <tr>
                        <td class="text-right"><b># Hours</b></td>
                        <td id="reg_hrs"><?php echo $profitData['tot_reg_hrs']; ?></td>
                        <td id="ot_hrs"><?php echo $profitData['tot_ot_hrs'] ;?></td>
                        <td id="prem_hrs"><?php echo $profitData['tot_prem_hrs'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>Rate</b></td>
                        <td><?php echo '$'. $profitData['rate_reg'] ;?></td>
                        <td><?php echo '$'. $profitData['rate_ot'] ;?></td>
                        <td><?php echo '$'. $profitData['rate_prem'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>Total</b></td>
                        <td id="ref_prof"><?php echo '$'. $profitData['reg_prof'] ;?></td>
                        <td id="ot_prof"><?php echo '$'. $profitData['ot_prof'] ;?></td>
                        <td id="prem_prof"><?php echo '$'. $profitData['prem_prof'] ;?></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td class="text-right"><b>Total</b></td>
                        <td id="tot_prof"><?php echo '$'. $profitData['tot_prof'] ;?></td>
                </table>

            </div>
            <div class=" col-lg-6 chart-container">
                <canvas id="chartData" width="300" height="350" ></canvas>
            </div>

        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

<script
src="../../media/com_ksbcomponent/js/dashboard-chart.js"
></script>

<script>

function float_accessor(value,data,type,params,column)
{
    return Number(value);
}

var chartData = <?php echo json_encode($chartData);?>;
var profitData = <?php echo json_encode($profitData);?>;

var filtered_label = 'INTERNAL';
var chartTitle = '% ' + filtered_label + ' of Total Profits';

var table;
jQuery(document).ready(function(){

    table = new Tabulator('#internalTable',{
        height: '55%',
        layout: "fitColumns",
        columnHeaderVertAlign: "bottom",
        placeholder: "No Data Available",
        columns:[
            {title: "Month", field:"month_name", headerFilter:true, headerSort:true, width:125},
            {title: "Week", field:"week", headerFilter:true, headerSort:true, width:125},
            {title: "FSE", field:"fse", headerFilter:true, headerSort:true, width:125},
            {title: "1.0X", field:"reg_hrs", width:125},
            {title: "1.5X", field:"ot_hrs", width:125},
            {title: "2.0X", field:"prem_hrs", width:125},
            {title: "Office", field:"office", width:125},
            {title: "PTO", field:"pto", width:125},
            {title: "Holiday", field:"holiday", width:125},
            {title: "Job Order", field:"job_num", headerFilter:true, width:125},
            {title: "Cost Center", field:"cost_center", headerFilter:true, width:125},
            {title: "Code", field:"code", headerFilter:true, width:125},
            {title: "Rate", field:"rate", headerFilter:true, width:125},
            {title: "Bus Unit", field:"bus_unit", headerFilter:true, width:125},
            {title: "Customer", field:"cust_name", headerFilter:true, width:300},
            {title: "City", field:"city", headerFilter:true, width:125},
            {title: "State", field:"state", headerFilter:true, width:125},
            {title: "Serv Type", field:"serv_type", headerFilter:true, width:125},
            {title: "Product", field:"product", headerFilter:true, width:125}
        ],
        pagination:"local",
        paginationSize:10,
        dataTree: true,
        ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getDashboardFiltered&format=json&type=internal&isCode=0')); ?>",
        ajaxResponse:function(url,params,response){
            return response.data
        },
        ajaxError:function(error){
            console.log(error);
            error.json().then(function(data){
                Joomla.renderMessages({error:[data.message]});
            });
        },
        tooltips: true,
    });

    $('#internalTable').change(function(){        
        var tableData = table.getData('active');
        var totals = calculateFilteredTotals(tableData); 

        updateProfitTableValues(totals);
        updateChartValues(totals); 
    
    });
});



document.getElementById("export-btn").addEventListener("click", function(e){
    const d = new Date();
    const filename = `IntercompanyFiltered_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;
    table.download("xlsx",filename,{sheetName:"Intercompany Filtered"});
});
</script>