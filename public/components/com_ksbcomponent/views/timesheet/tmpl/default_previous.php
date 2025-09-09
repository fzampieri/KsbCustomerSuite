<?php 

?>

<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>



<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">

<h1>Previous Timesheets</h1>

<div class="full-table-container">
    <div class="loader" style="margin-auto; margin-top:10px;" hidden> </div>
    <table id="previousTimesheets" class="table-striped table-borderless"></table>
</div>

<script>

    var table;
    jQuery(document).ready(function(){
        table = new Tabulator('#previousTimesheets', {
            height: '100%',
            layout: "fitColumns",
            
            columnHeaderVertAlign: "bottom",
            placeholder:"No previous timesheets available",
            columns: [
                 {title: "Service Job No", field: "job_num", headerFilter: true, width:135}
                ,{title: "Overall Hours", field:"overall_hrs", headerFilter:true, width:135}
                ,{title: "Contact", field: "contact_name", headerFilter: true, width:200}
                ,{title: "Customer Order No", field: "co_num", headerFilter:true, width:120}
                ,{title: "Address", field:"address", headerFilter:true, width:200}
                ,{title: "Site Location", field:"site_loc", headerFilter:true, width:200}
                ,{title: "Pump Type", field:"pump_type", headerFilter:true, width:120}
                ,{title: "Serial No", field:"serial_num", headerFilter:true, width:120}
                
            ],
            pagination:"local",
            paginationSize:12,
            index: 'timesheetId',
            dataTree: true,
            ajaxURL:"<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=Timesheet.getPreviousTimesheets&format=json'));?>",
            ajaxResponse:function(url,params,response){
                return response.data;
            },
            ajaxError:function(error){
                error.json().then(function(data){
                    Joomla.renderMessages({error:[data.message]});
                });
            },
            tooltips:true
        });
    });
</script>
