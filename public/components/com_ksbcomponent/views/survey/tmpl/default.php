
<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>



<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

<script
        src="https://code.jquery.com/ui/1.12.0/jquery-ui.min.js"
        integrity="sha256-eGE6blurk5sHj+rmkfsGYeKyZx3M4bG+ZlFyA7Kns7E="
        crossorigin="anonymous"></script> -->
<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">




    <h1>Existing Survey Responses</h1>

    <p>These are the survey responses.</p>
    <p id="msgbox" style="color: darkred; margin: 25px;"></p>
               
    <div class="full-table-container">
        <div style="margin-top: 20px; margin-bottom:10px">
            
            <button class="btn" id="export-btn" style="float:right">Export Results</button>
        </div>  
            
        <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="surveyTable" class="table-striped table-borderless"></table>
        </div>        
    </div>

<script>
   
    var table;
    $(document).ready(function(){
           

        table = new Tabulator('#surveyTable', {
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
            columns: [
                
                {title: "CO #", field: "CO_NUM", headerFilter: true, width: 140},
                {title: "Sales Category", field: "uf_sales_category", headerFilter: true, width: 140},
                {title: "Completion Date", field: "CompleteDate", width: 150, headerFilter: true},
                {title: "Response Time", field: "Q1", width: 125, align: "center"},
                {title: "Representative", field: "Q2", width: 130},
                {
                    title: "Report",
                    field: "Q3",
                    headerFilter: true,
                    width: 120,
                   
                },
                {title: "Overall Service", field: "Q4", width: 130 },
                {title: "Value", field: "Q5", width: 110},
                {title: "Score", field: "score", width: 110},
                {title: "Comment", field: "Comment", width: 450},
                
        
            ],
            pagination:"local",
            paginationSize:12,
            layout: 'fitColumns',
            index: 'co_num',
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Survey.getSurveys&format=json')); ?>",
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
        const filename = `KSB_Survey_Export_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;
        table.download("xlsx",filename, {sheetName:"Surveys"});
    });

   

</script>
