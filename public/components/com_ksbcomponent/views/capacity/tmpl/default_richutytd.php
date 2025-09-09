
<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js" integrity="sha512-dlPw+ytv/6JyepmelABrgeYgHI0O+frEwgfnPdXDTOIZz+eDgfW07QXG02/O8COfivBdGNINy+Vex+lYmJ5rxw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.bare.min.js" integrity="sha512-Sw2tbcu4mJHVlnH751yruaNMwkdynnJA2yOaDDfIqz3NVSch+VC3e6WIVjj5jPk6u+s1Ek4LCrl9Yei7YkkdAQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>



<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">

<link rel="stylesheet" type="text/css" href="../../../media/com_ksbcomponent/css/tables.css"/>

<?php

     $today = getdate();

     $year = $today['year'];
     $month = $today['month'];

     $utdata = $this->utilizationDataYTD; //sends data to utilizationcharts.php
     $officeutdata = $this->officeUtilizationDataYTD; //sends data to utilizationcharts.php
     $range = 'YTD'; //determines range for tables
     $isKpi = false; //toggles correct charts in utilizationcharts.php

?>
   
    <div class ="p-3 flex-fill">

    <h1>Richmond Field Service Center</h1>

        <p id="msgbox" style="color: darkred; margin: 25px;"></p>

        <div style="margin-top: 20px; margin-bottom:20px">            
            <button class="btn" id="export-btn" style="float:right">Export Results</button> 
        </div>  

        <table>
            <tr>
                
                <th class="large-header" colspan="5"> Field Service Utilization Report YTD</th>
            </tr>
            <tr>
                
                <th class="medium-header">Calendar Year: <?php echo ($year);?></th>
                <th class="small-header">From: </th>
                <th class="small-header">January</th>
                <th class="small-header">TO: </th>
                <th class="small-header"><?php echo($month);?> </th>
            </tr>
        </table>
       
        <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="utilizationTable" class="table-striped table-borderless"></table>
        </div>       
        <table>
            <tr>
                <th class="large-header" > Office Utilization <?php echo($year); ?> YTD</th>
            </tr>
        </table>  
        <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="officeTable" class="table-striped table-borderless"></table>
        </div>   
        <table>
            <tr>
                <th class="large-header" > Billable Utilization <?php echo($year); ?> YTD</th>
            </tr>
        </table>  
        <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="billableTable" class="table-striped table-borderless"></table>
        </div>   
    </div>
    <div class = "p-3 flex-column">
        <div class="flex">
            <?php include 'utilizationchartssidebar.php';?>
        </div>
    </div> 





<script>

    function float_accessor(value, data, type, params, column)
    {
        return Number(value);
    }
    //column definition in the columns array

    var table;
    var tableOffice;
    var tableBillable;
    jQuery(document).ready(function(){
           

        table = new Tabulator('#utilizationTable', {
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
          
         
            columns: [
            
                {title: "WEEK", field: "week", headerFilter: true, headerSort:true, width: 125, frozen:true},
                {title: "FSE", field: "FSE", headerFilter:true, width:120, frozen:true},
                {title: "REG TIME", field:"reg_hrs", headerFilter:true, width:180, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "OVERTIME", field: "ot_hrs", headerFilter: true, width: 120, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "PREMIUM", field:"premium_hrs", headerFilter: true, width: 300, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "OFFICE", field:"office",headerFilter:true, headerSort:false, width: 120, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "PAID PTO", field:"pto_hrs", headerFilter: true, width: 150, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "UNPAID PTO", field:"upto_Hrs", headerFilter: true, width:150, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "HOLIDAY", field:"paid_holiday",headerFilter:true, headerSort:false, width:200, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "JOB ORDER", field:"job", headerFilter: true, width:150},
                {title: "COST CENTER", field:"cost_center", headerFilter: false, width:200}
                
 
            ],
            pagination:"local",
            paginationSize:12,
            layout: 'fitColumns',
            index: 'job',
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getCapacityFieldService&format=json&range=ytd')); ?>",
            ajaxResponse:function(url,params, response){
                return response.data
            },
            ajaxError:function(error){
                console.log(error);
                error.json().then(function(data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips: true,
          
        });

        tableOffice = new Tabulator('#officeTable',{
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
          
         
            columns: [
            
                
                {title: "FSE", field: "fse", headerFilter:true, width:120, frozen:true},
                {title: "STATUS", field:"status", headerFilter:true, width:180},
                {title: "TOTAL HRS", field: "total_hrs", headerFilter: true, width: 120, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "PTO HRS", field:"pto", headerFilter: true, width: 300, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "HOLIDAY HRS", field:"holiday",headerFilter:true, headerSort:false, width: 120, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "AVAILABLE HRS", field:"available_hrs", headerFilter: true, width: 150, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "OFFICE HRS", field:"office_hrs", headerFilter: true, width:150, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "OFFICE UT", field:"office_utilization_per",headerFilter:true, headerSort:false, width:200, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "BILLABLE HRS", field:"billable_hrs", headerFilter: true, width:150, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "OT ABS HRS", field:"abs_ot", headerFilter: false, width:200, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor}
 
            ],
            pagination:"local",
            paginationSize:5,
            layout: 'fitColumns',
            index: 'job',
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getOfficeUtFieldService&format=json&range=ytd')); ?>",
            ajaxResponse:function(url,params, response){
                return response.data
            },
            ajaxError:function(error){
                console.log(error);
                error.json().then(function(data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips: true,
        });

        tableBillable = new Tabulator('#billableTable',{
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
          
         
            columns: [
            
                
                {title: "FSE", field: "fse", headerFilter:true, width:120, frozen:true},
                {title: "STATUS", field:"status", headerFilter:true, width:180},
                {title: "AVAILABLE HRS", field:"available_hrs", headerFilter: true, width: 150, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "BILL UT TARGET", field: "bill_ut_target", headerFilter: true, width: 120, formatter:"money", formatterParams:
                    {
                        precision: 2, 
                        symbol: "%",
                        thousand: "",
                        decimal:".",
                        symbolAfter: true

                    }, bottomCalc:"avg", bottomCalcParams:{precision:2}},
                {title: "TAR + OT HRS", field:"target_and_ot", headerFilter: true, width: 300, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "REG HRS", field:"reg_hrs",headerFilter:true, headerSort:false, width: 120, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "OVERTIME HRS", field:"ot_hrs", headerFilter: true, width:150, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "PREMIUM HRS", field:"premium_hrs",headerFilter:true, headerSort:false, width:200, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "BILLABLE HRS", field:"billable_hrs", headerFilter: true, width:150, bottomCalc:"sum", bottomCalcParams:{precision:2}, accessorDownload: float_accessor},
                {title: "BILLABLE UT", field:"billable_utilization", headerFilter: true, width:200, formatter:"money", formatterParams:
                    {
                        precision: 2, 
                        symbol: "%",
                        thousand: "",
                        decimal:".",
                        symbolAfter: true

                    }, bottomCalc:"avg", bottomCalcParams:{precision:2}}
 
            ],
            pagination:"local",
            paginationSize:5,
            layout: 'fitColumns',
            index: 'job',
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getBillableUtFieldService&format=json&range=ytd')); ?>",
            ajaxResponse:function(url,params, response){
                return response.data
            },
            ajaxError:function(error){
                console.log(error);
                error.json().then(function(data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
            tooltips: true,
        });
    });

   

    document.getElementById("export-btn").addEventListener("click",function(e){
        const d = new Date();
        const filename = `YTD_Utilization_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;

        var sheets = {
            "Detailed Utilization": true,
            "Office Utilization": "#officeTable",
            "Billable Utilization": "#billableTable"
        }
        table.download("xlsx",filename, {sheets:sheets});
       
    });

    
</script>
