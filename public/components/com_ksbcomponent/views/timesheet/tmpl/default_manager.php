
<!-- <script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> -->


<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>



<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">



<div class="full-table-container">
    <div class="loader" style="margin-auto; margin-top:10px;" hidden></div>
        <h1>Manage Timesheets</h1>
        <table id="submittedTimesheets" class="table-striped table-borderless"></table>
        <h1> Timesheets With Errors </h1>
        <table id="errorTimesheets" class="table-striped table-bordeless"></table>
</div>

<script>

    var approveButton = function(cell, formatterParams, onRendered)
    {
        return "<button>Approve</button>";
    }
    var denyButton = function(cell, formatterParams, onRendered)
    {
        return"<button>Deny</button>";
    }
    var editButton = function(cell, formatterParams, onRendered)
    {
        return"<button>Edit</button>";
    }
    var table;
    var tableErrors;
    jQuery(document).ready(function(){
        table = new Tabulator('#submittedTimesheets', {
            height: '50%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder:"No submitted timesheets available",
            columns: [
                {width:75, hozAlign: "center", formatter: approveButton, headerSort: false, cellClick:approveTimesheet},
                {width:75, hozAlign: "center", formatter: denyButton, headerSort: false, cellClick:denyTimesheet},
                {width:75, hozAlign: "center", formatter: editButton, headerSort: false, cellClick: editTimesheet},
                {title: "Service Job No", field: "job_num", headerFilter: true, width:120 }
                ,{title: "Overall Hours", field:"overall_hrs", headerFilter:true, width:120}
                ,{title: "Customer Name", field:"cust_name", headerFilter: true, width:200}
                ,{title: "Contact Name", field:"contact_name", headerFilter: true, width:200} 
                ,{title: "Address", field:"contact_name", headerFilter:true, width:200}
                ,{title: "Site Location", field:"site_loc", headerFilter:true, width:200}
                ,{title: "Pump Type", field:"pump_type", headerFilter:true, width:120}
                ,{title: "Serial No", field:"serial_num", headerFilter:true, width:120}
               

            ],
            pagination:"local",
            paginationSize:7,
            index: 'timesheetId',
            dataTree: true,
            ajaxURL:"<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=Timesheet.getSubmittedTimesheets&format=json'));?>",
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

        tableErrors = new Tabulator('#errorTimesheets', {
            height: '50%',
            width: '50%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder:"No posted timesheet errors",
            columns: [
                {title: "Service Job No", field: "job", headerFilter: true, width:120 }
               ,{title: "Status", field:"stat", headerFilter:true, width:120}
               ,{title: "Message", field:"errorMessage", headerFilter: true, width:200}
               ,{title: "Date", field:"trans_date", headerFilter: true, width:200}              

            ],
            pagination:"local",
            paginationSize:12,
            index: 'timesheetId',
            dataTree: true,
            ajaxURL:"<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=Timesheet.getErroredTimesheets&format=json'));?>",
            ajaxResponse:function(url,params,response){
                return response.data;
            },
            ajaxError:function(error){
                error.json().then(function(data){
                    Joomla.renderMessages({error:[data.message]});
                });
            },
            tooltips:true
        })
    });

    var editTimesheet = function(e,cell)
    {
        const timesheetId = cell.getRow().getData().timesheetId;
        const job_num = cell.getRow().getData().job_num
        if(job_num == '5004' || job_num == '5022')
        {
            window.location.href=`richmond-field-service-center/create-timesheet?view=timesheet&layout=edithome&id=${timesheetId}&mngr=true`
        }
        else 
        {
            window.location.href=`richmond-field-service-center/create-timesheet?view=timesheet&layout=edit&id=${timesheetId}&mngr=true`
        }
        
    }

    var approveTimesheet = function(e,cell)
    {
        const timesheetId = cell.getRow().getData().timesheetId;
        window.location.href=`<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=Timesheet.approve&id='));?>${timesheetId}`
    }

    var denyTimesheet = function(e,cell)
    {
        const timesheetId = cell.getRow().getData().timesheetId;
        window.location.href=`<?php echo(JRoute::_('index.php?option=com_ksbcomponent&task=Timesheet.deny&id='));?>${timesheetId}`

    }
</script>
