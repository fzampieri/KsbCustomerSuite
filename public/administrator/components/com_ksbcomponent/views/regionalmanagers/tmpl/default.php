<?php 
defined('_JEXEC') or die;
?>
<script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script>
<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=regionalmanagers');?>" method="post" id="adminForm" name="adminForm">

<h1>Review Regional Managers </h1>

<div class="full-table-container">
    <div class="loader" style="margin:auto; margin-top:10px" hidden></div>
    <table id="managersTable" class="table table-striped table-borderless"></table>
</div>
<input type="hidden" name="task"/>
<?php echo JHtml::_('form.token');?>
</form>

<script>
    var table; 
    
    var printButton = function(cell, formatterParams, onRendered)
    {
        $buttonType = formatterParams['button_type'];
        $iconClasses = '';
        $buttonClasses = '';
        $redirect = '';
        if($buttonType === "edit")
        {
            $iconClasses = "fa-solid fa-pen-to-square";
            $buttonClasses = 'success';
            $redirect='updateRecord';
        }
        else
        {
            $iconClasses = "fa-solid fa-trash";
            $buttonClasses = 'danger';
            $redirect = 'deleteRecord';
        }
        
        $buttonText = `<button type='button' class= 'btn btn-${$buttonClasses}'><i class='${$iconClasses}'></i></button>`;
        return $buttonText;
    }

    var headerSpacer = function(cell, formatterParams, onRendered)
    {
        var top_line = formatterParams['top_line'];
        var bottom_line = formatterParams['bottom_line'];

        return `${top_line} </br> ${bottom_line}`;
    }

    function editRecord(e,cell)
    {
        var id = cell.getRow().getData().id;
        $('<input>').attr({
            type: 'hidden',
            name: 'jform[id]',
            id: 'jform_id',
            value: id
        }).appendTo('#adminForm');

        Joomla.submitbutton("Regionalmanagers.updateRecordRedirect");
    }

    function deleteRecord(e,cell)
    {
        var id = cell.getRow().getData().id;

        $('<input>').attr({
            type: 'hidden',
            name: 'jform[id]',
            id: 'jform_id',
            value: id
        }).appendTo('#adminForm');

        Joomla.submitbutton("Regionalmanagers.deleteRecordRedirect");

    }

    $(document).ready(function(){
        table = new Tabulator('#managersTable', {
            height:'90%',
            layout: "fitColumns",
            columnHeaderVertAlign: "top",
            placeholder:"No Data Available",
            columns:[
                {
                    title: "Edit", width:85, hozAlign: "center", formatter:printButton, formatterParams:{button_type: "edit"}, headerSort: false, cellClick:editRecord
                },
                {
                    title: "Delete", width:103, hozAlign: "center", formatter:printButton, formatterParams:{button_type: "delete"}, headerSort: false, cellClick:deleteRecord
                },
                {title: "County", field: "county", width: 150, headerFilter: true },
                {title: "State", field: "state", width: 150, headerFilter: true},
                {title: "Zip Code", field: "zip_code", width:150, headerFilter: true},
                {title: "Manager", field: "regional_manager", width:160, headerFilter: true},
                {title: "Manager Phone #", field: "regional_number", width:160, titleFormatter: headerSpacer, titleFormatterParams:{top_line: "Manager", bottom_line: "Phone #"}},
                {title: "Manager Email", field:"regional_email", titleFormatter:headerSpacer, titleFormatterParams:{top_line:"Manager", bottom_line:"Email"}},
                {title: "National Sales Manager", field: "territory_email", titleFormatter:headerSpacer, titleFormatterParams:{top_line:"National", bottom_line:"Sales Manager"}},
                {title: "Application Engineer Email", field: "application_email", titleFormatter:headerSpacer, titleFormatterParams:{top_line:"Application", bottom_line:"Engineer Email"}},
                {title: "Application Type", field: "application_type"}
            ],
            pagination:"local",
            paginationSize:12,
            ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Regionalmanagers.getRecords&format=json', false));?>",
            ajaxResponse:function(url,params,response){
                return response.data
            },
            ajaxError:function(error){
                console.log("There's an error:");
                console.log(error);
                error.json().then(function(data){
                    Joomla.renderMessages({error: [data.message]});
                });
            },
        });
    }, 500);
</script>