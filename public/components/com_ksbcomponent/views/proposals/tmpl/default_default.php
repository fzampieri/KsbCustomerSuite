
<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>



<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>


<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">




    <h1>Existing Proposals</h1>

    <p>These are the saved proposals.</p>
    <p id="msgbox" style="color: darkred; margin: 25px;"></p>
               
    <div class="full-table-container">
        <div style="margin-top: 20px; margin-bottom:10px">
            <div>
            <label style="float:left">
            Search for Infor Proposal:
            <input style="border: 1px solid #aaa; border-radius:3px; padding5px; background-color: transparent; margin-left:3px; margin-right:5px;"
                id="id-search" placeholder="Q000015127"/>
            </label>
            <label style="float:left">
            Search for Infor CO #: 
            <input style="border: 1px solid #aaa; border-radius:3px; padding 5px; background-color: transparent; margin-left:3px;"
                id = "co-search" placeholder="115693"/>
            </label>
            </div>
            <button class="btn" id="export-btn" style="float:right">Export Results</button>
        </div>  
            
        <div class="loader" style="margin:auto; margin-top: 10px" hidden></div>
                <table id="proposalTable" class="table-striped table-borderless"></table>
        </div>        
    </div>

<script>
   
    var printButton = function(cell,formatterParams,onRendered)
    {
        
        return "<button>Edit</button>";
        
    }

    var editProposal = function(e, cell)
    {
        const proposalId = cell.getRow().getData().proposalKey;
        window.location.href = 'edit-proposals?proposalKey=' + proposalId;
        console.log(proposalId);
    }

    function estNumListMatcher(data,filterParams)
    {
        const idList = filterParams.value.split(/[,;\s]+/);
        console.log(idList);
        console.log(data);
        return idList.includes(data["est_num"]);
    }

    function coNumListMatcher(data,filterParams)
    {
        const idList = filterParams.value.split(/[,;\s]+/);
        console.log(idList);
        console.log(data);
        return idList.includes(data["co_num"]);
    }

    function date_accessor(value, data, type, params, column)
    {
        return new Date(Date.parse(value));
    }

    function float_accessor(value, data, type, params, column)
    {
        return Number(value);
    }

    //column definition in the columns array

    var table;
    $(document).ready(function(){
           

        table = new Tabulator('#proposalTable', {
            height: '90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "bottom",
            placeholder: "No Data Available",
            columns: [
                {
                    width: 65, hozAlign: "center", formatter: printButton , headerSort: false, 
                    cellClick:editProposal
                },
                {title: "RFQ Date", field: "rfq_date", headerFilter: true, width: 120, accessor: date_accessor},
                {title: "Proposal Date", field: "proposal_date", headerFilter: true, width: 120, accessor:date_accessor},
                {title: "Proposal #", field: "prop_num", width: 120, headerFilter: true},
                {title: "Resp", field: "resp", width: 120, headerFilter: true, headerSort: false},
                {title: "Division", field: "division", width: 85, headerFilter: true},
                {
                    title: "State",
                    field: "state",
                    headerFilter: true,
                    width: 90,
                   
                },
                {title: "RM", field: "rm", headerFilter:true,  width: 130 },
                {title: "Customer Type", headerFilter:true, field: "cust_type", width: 165},
                {title: "Customer Name", field: "cust_name", headerFilter: true, width: 190},
                {title: "Serial #", field: "serial_num", width: 140},
                {title: "Ident #", field: "ident_num", width: 140},
                {title: "Pump Model", field: "pump_model", width: 110},
                {title: "Pump Size", field: "pump_size", width: 110},
                {title: "KSB Factory", field: "ksb_factory", width: 115},
                {title: "General Description", field: "gen_description", width: 400},
                {title: "Amount", field: "amount", width: 120,  accessor:float_accessor},
                {title: "Status", field: "status", width: 140},
                {title: "Comments", field: "comments", width: 350},
                {title: "PO Date", field: "cust_po_date", width: 120},
                {title: "PO #", field: "po_num", width:140},
                {title: "PO Amount", field: "po_amount", width:125, accessor: float_accessor},
                {title: "Infor Prop #", field:"est_num",width:125},
                {title: "CO #", field:"co_num", width:125},
                {title: "Line Items", field:"line_items", width:125}
        
            ],
            pagination:"local",
            paginationSize:12,
            layout: 'fitColumns',
            index: 'proposalKey',
            dataTree: true,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Proposals.getProposals&format=json')); ?>",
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
        const filename = `KSB_Proposal_Export_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;
        table.download("xlsx",filename, {sheetName:"Proposals"});
    });

    document.getElementById("id-search").addEventListener("keyup", _.debounce(function(e)
    {
        table.setFilter(estNumListMatcher, {value:e.target.value});
        if(e.target.value=== "")
        {
            table.clearFilter();
        }
    }, 500));

    document.getElementById("co-search").addEventListener("keyup", _.debounce(function(e)
    {
        table.setFilter(coNumListMatcher, {value:e.target.value});
        if(e.target.value==="")
        {
            table.clearFilter();
        }
    }, 500));

   

</script>
