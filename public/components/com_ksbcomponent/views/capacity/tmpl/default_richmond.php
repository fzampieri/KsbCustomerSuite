
<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>



<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">




    <h1>Richmond Service Center</h1>


    <p id="msgbox" style="color: darkred; margin: 25px;"></p>
               
    <div class="full-table-container">
        <div style="margin-top: 20px; margin-bottom:10px">
            
            <button class="btn" id="export-btn" style="float:right">Export Results</button>
        </div>  
            
        <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="proposalTable" class="table-striped table-borderless"></table>
        </div>        
    </div>
<?php

    $results = $this ->getModel() -> ScheduleJobs('RICHMOND', 10, 0) ;
?>
<script>
   
    var printButton = function(cell,formatterParams,onRendered)
    {
       
       
         var status = cell.getData().line_stat;
         var isScheduled = cell.getData().scheduled;
      

        
      
         let script = 'Schedule Job';
         
            if(status === "Complete")
            {
                script = 'View Job';
            }
            else if(isScheduled == 1)
            {
                script = 'Edit Schedule';
            }
            else
            {
                script = 'Schedule Job';
            }
            
            
            return "<button>"+script+"</button>";

    }

    var editProposal = function(e, cell)
    {
        const Id = cell.getData().co_num;
        console.log(Id);
        const Line = cell.getRow().getData().co_line;

        var status = cell.getData().line_stat;
        var isScheduled = cell.getData().scheduled;
        var alias = Id +'-'+ Line + '-100'; 
        
        if(status === "Complete" || isScheduled == 1)  
        {
            window.location.href = 'capacity/richmond-calendar/' + alias; 
        }
        else
        {
            window.location.href ='richmond-event';
           
        }
        
    }
    function date_accessor(value, data, type, params, column)
    {
        var date = new Date(Date.parse(value));
        return date;
        
    
    }

    function float_accessor(value, data, type, params, column)
    {
        return Number(value);
    }
  

    //column definition in the columns array

    var table;
    jQuery(document).ready(function(){
           

        table = new Tabulator('#proposalTable', {
            height: '60%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
            columns: [
                {
                    width: 130, hozAlign: "center", formatter: printButton , headerSort: false, 
                    cellClick:editProposal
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
            pagination:"local",
            paginationSize:12,
            layout: 'fitColumns',
            index: 'co_num',
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getCapacity&format=json&loc=RICH')); ?>",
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

    window.addEventListener('resize',function(){
        table.redraw(true);
    });

    document.getElementById("export-btn").addEventListener("click",function(e){
        const d = new Date();
        const filename = `RichmondServiceCenter_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;
        
        table.download("xlsx",filename, {sheetName:"Richmond_Service_Center"});

        // table.download("xlsx", filename, {
        //     documentProcessing: function(workbook)
        //     {
        //         const worksheet  = XLSX.utils.json_to_sheet(workbook);
        //         //const workbook = XLSX.utils.book_new();
        //         XLSX.utils.book_append_sheet(workbook, worksheet, "Richmond_Edited");

        //         XLSX.writeFile(workbook, filename, {compression: true});

        //     }
        // });

      

    });
</script>