
<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>

<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

               
    <div class="content" >
        
        <h1>Service Quote Estimate Log</h1>


        <p id="msgbox" style="color: darkred; margin: 25px;"></p>
        
        <div style="margin-top: 20px; margin-bottom:10px">            
            <button class="btn" id="export-btn" style="float:right">Export Results</button> 
        </div>  
            
        <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="sqeLogTable" class="table-striped table-borderless"></table>
        </div>         
        
          
    </div>

    <script>
   
   

    // var printButton = function(cell,formatterParams,onRendered)
    // {
       
       
    //      var status = cell.getData().line_stat;
    //      var isScheduled = cell.getData().scheduled;
      

        
      
    //      let script = 'Schedule Job';
         
    //         if(status === "Complete")
    //         {
    //             script = 'View Job';
    //         }
    //         else if(isScheduled == 1)
    //         {
    //             script = 'Edit Schedule';
    //         }
    //         else
    //         {
    //             script = 'Schedule Job';
    //         }
            
            
    //         return "<button>"+script+"</button>";

    // }

    // var editProposal = function(e, cell)
    // {
    //     const Id = cell.getData().co_num;
    //     console.log(Id);
    //     const Line = cell.getRow().getData().co_line;

    //     var status = cell.getData().line_stat;
    //     var isScheduled = cell.getData().scheduled;
    //     var alias = Id +'-'+ Line + '-100'; 
        
    //     if(status === "Complete" || isScheduled == 1)  
    //     {
    //         window.location.href = 'capacity/richmond-calendar/' + alias; 
    //     }
    //     else
    //     {
    //         window.location.href ='richmond-event';
           
    //     }
        
    // }

  

    //column definition in the columns array

    var table;
    jQuery(document).ready(function(){
           

        table = new Tabulator('#sqeLogTable', {
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
         
            columns: [
            
                {title: "ESTIMATE #", field: "estimate_num", headerFilter: true, headerSort:true, width: 140},
                {title: "KSB ID", field: "ksb_id", headerFilter:true, width:120},
                {title: "DATE", field:"date", headerFilter:true, width:125},
                {title: "POC", field: "poc", headerFilter: true, width: 175},
                {title: "RATE", field:"rate", headerFilter: true, width: 175},
                {title: "RATE YEAR", field:"rate_year",headerFilter:true, headerSort:false, width: 120},
                {title: "MARKET", field:"market", headerFilter: true, width: 150},
                {title: "END USER", field:"end_user", headerFilter: true, width:200},
                {title: "PLANT", field:"plant",headerFilter:true, headerSort:false, width:200},
                {title: "LOCATION", field:"location", headerFilter: true, width:200},
                {title: "STATE/PROVINCE", field:"state_province", headerFilter:true, width:125},
                {title: "COUNTRY", field:"country",headerFilter:true,headerSort:true, width:150},
                {title: "PRODUCT", field:"product", headerFilter:true,headerSort:true, width:200},
                {title: "SERVICE", field:"service", headerFilter: true, headerSort:true,width:170},
                {title: "PRICE", field:"price",headerFilter:false,headerSort:true,width:120},
                {title: "TRAVEL HOURS", field:"travel_hrs", headerFilter:false, headerSort:true, width:120},
                {title: "LABOR HOURS", field:"labor_hrs", headerFilter:false, headerSort:true, width:120},
                {title: "TOTAL HOURS", field:"total_hrs", headerFilter:false, headerSort:true, width:120},
                {title: "WON STATUS", field:"won_status", headerFilter: true, headerSort: true, width:120}
            
            ],
            pagination:"local",
            paginationSize:12,
            layout: 'fitColumns',
            index: 'job',
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=ServiceQuoteEstimate.getLog&format=json')); ?>",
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
        
        table.download("xlsx",filename, {sheetName:"Richmond_SQE_Log"});

      

    });

    
</script>
