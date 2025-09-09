<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/tooltip.scss"/>
<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>
<?php 

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\HTML\HTMLHelper;

$this->form->setValue('team_loc', null,'RICH');
$rates = $this->rates;

?>

<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=servicequoteestimate');?>"
method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">

<?=HTMLHelper::_('form.token');?>
<input type="hidden" name="option" value="com_ksbcomponent">
<input type="hidden" name="task" value=""/>
<input type="hidden" name="boxchecked" value="0"/>

<div class="d-lg-flex flex-row">

    <div class="p-3 flex-column" style="width:280px;">
        <?=$this->renderCreateToolbar();?>
    </div>

    <div class="p-3 flex-fill">
        <h1>Service Quote Estimate</h1>

        <p> Create a new service quote for a customer </p>

        <?= include('form.php');?>
</div>


<?php echo JHtml::_('form.token');?>
</form>


<script 
        src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" 
        crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/js/bootstrap.bundle.min.js" integrity="sha512-ToL6UYWePxjhDQKNioSi4AyJ5KkRxY+F1+Fi7Jgh0Hp5Kk2/s8FD7zusJDdonfe5B00Qw+B8taXxF6CFLnqNCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script
src="../../media/com_ksbcomponent/js/calculate-row-totals.js"
></script>
<script
src="../../media/com_ksbcomponent/js/add-day-row.js"
></script>

<script>
   var allRates = <?php echo json_encode($rates);?>;
    
    jQuery(document).ready(function(){
        //initialize tooltip for refresh button 
        // $(function() {
        //     $('[data-bs-toggle="tooltip"]').tooltip()
        // });

        
       //refresh table on button click
        $('#refreshButton').click(function(){
            refreshTable();
        });

        $('#jform_expenses').change(function(){
            //recalculate the grand total 
            calculateGrandTotal();
        })    

        $("#days_Table").change(function(event){
            //get changing row
            var tr = $(event.target).closest('tr');

            var tableRow = tr.index();

            //get current rate_type
            var rate_type = $('#jform_rate_type').val();
           
            //determine the pay rate from the concept selected for the given row
            var pay_rate = getPayRate(tr, tableRow);

            //determine the rate from the provided pay_rate and rate_type
            var rate = getRate(pay_rate, rate_type);        
            //set the rate values
            setRate(tr, tableRow, rate);

            //determine and set the total for the provided row
            calculateRowTotal(tr, rate, pay_rate);

            //update grand total
            calculateGrandTotal();            
        });

        var dayCounter = 2;
        $("#addDay").click(function(event){
            event.preventDefault();
            
            addNewDay(dayCounter);

            dayCounter++;
        });
    });

</script>