<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/tooltip.scss"/>
<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>

<?php 

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\HTML\HTMLHelper;

$allRates = $this->rates;
$item = $this->sqeById;

$this->form->bind($item);

$visitData = array();
$conceptData = array();
$daysData = array();
$ratesData = array();
$hoursData = array();
$totalsData = array();
$total_hrsData = array();

foreach($item[1] as $key => $val)
{
    foreach($val as $keyName => $value)
    {
        if(substr($keyName,0,7) == 'concept' && $keyName != 'concept_seq')
        {
            array_push($conceptData, $value);
        }
        if(substr($keyName, 0, 10) == 'num_visits')
        {
            array_push($visitData, $value);
        } 
        if(substr($keyName,0,4) == 'days')
        {
            array_push($daysData, $value);
        } 
        if(substr($keyName,0,4) == 'rate' && $keyName != 'rate_type')
        {
            array_push($ratesData, $value);
        } 
        if(substr($keyName,0,5) == 'hours')
        {
            array_push($hoursData, $value);
        } 
        if(substr($keyName,0,9) == 'total_hrs')
        {
            array_push($total_hrsData, $value);
        }
        else if(substr($keyName,0,5) == 'total')
        {
            array_push($totalsData, $value);
        }
    }
   
}


foreach($conceptData as $conceptName => $val)
{
    $conceptValue = $conceptName + 1;

    $concept = new SimpleXMLElement(
    '<field name="concept_'.$conceptValue .'" type="list" label="concept" class="inputbox">
    <option value ="travel_to_reg">Supervision Services @ Regular Rate (Travel To)</option>
    <option value ="travel_to_ot">Supervision Services @ Overtime Rate (Travel To)</option>
    <option value ="travel_to_prem">Supervision Services @ Premium Rate (Travel To)</option>

    <option value ="lbr_reg">Supervision Services @ Regular Rate (Labor)</option>
    <option value ="lbr_ot">Supervision Services @ Overtime Rate (Labor)</option>
    <option value ="lbr_prem">Supervision Services @ Premium Rate (Labor)</option>
            
    <option value ="travel_from_reg">Supervision Services @ Regular Rate (Travel From)</option>
    <option value ="travel_from_ot">Supervision Services @ Overtime Rate (Travel From)</option>
    <option value ="travel_from_prem">Supervision Services @ Premium Rate (Travel From)</option>

    <option value="rate_vib_equip">Vibration Equipment Day One </option>
    <option value="rate_vib_equip_2">Vibration Equipment Additional Days </option>
    <option value="rate_las_equip">Laser Alignment Equipment Day One </option>
    <option value="rate_las_equip_2">Laser Alignment Equipment Additional Days </option>
    </field>');
    $concept -> addAttribute('value', $val);
    $this -> form ->setField($concept);
    
    $tempArray = array("concept_$conceptValue" => $val);
    $this->form ->bind($tempArray);

}

foreach($visitData as $visitName => $val)
{
    $visitCounter = $visitName + 1;
    $visit = new SimpleXMLElement('<field name="num_visits_'.$visitCounter .'" type = "number" label="Visit" class="inputbox80" />');
    $visit -> addAttribute('value', $val);
    $this -> form -> setField($visit);

    $tempArray = array("num_visits_$visitCounter" => $val);
    $this->form->bind($tempArray);
}

foreach($daysData as $daysName => $val)
{
    $daysCounter = $daysName + 1; 
    $days = new SimpleXMLElement('<field name="days_'.$daysCounter .'" type ="text" label="Days" class="inputbox80"/>');
    $days -> addAttribute('value', $val);
    $this ->form -> setField($days);

    $tempArray = array("days_$daysCounter" => $val);
    $this->form->bind($tempArray);
}

foreach($ratesData as $ratesName => $val)
{
    $ratesCounter = $ratesName + 1; 
    $rates = new SimpleXMLElement('<field name="rate_'.$ratesCounter .'" type="rate" label="Rate" class="inputbox80"/>');
    $rates -> addAttribute('value', $val);
    $rates -> addAttribute('readonly', true);
    $this ->form -> setField($rates);

    $tempArray = array("rate_$ratesCounter" => $val);
    $this->form->bind($tempArray);
}

foreach($hoursData as $hoursName => $val)
{
    $hoursCounter = $hoursName + 1; 
    $hours = new SimpleXMLElement('<field name="hours_'.$hoursCounter .'" type="number" label="Hours" class="inputbox80"/>');
    $hours -> addAttribute('value', $val);
    $this->form->setField($hours);

    $tempArray = array("hours_$hoursCounter" => $val);
    $this->form->bind($tempArray);
}

foreach($totalsData as $totalName => $val)
{
    $totalsCounter = $totalName + 1;
    $totals = new SimpleXMLElement('<field name="total_'.$totalsCounter.'" type="number" label="Total" class="inputbox80 total"/>');
    $totals -> addAttribute('value', $val);
    $this ->form -> setField($totals);

    $tempArray = array("total_$totalsCounter" => $val);
    $this->form->bind($tempArray);
}

foreach($total_hrsData as $totalHrsName => $val)
{
    $totalHrsCounter = $totalHrsName + 1; 
    $total_hrs = new SimpleXMLElement('<field name="total_hrs_'.$totalHrsCounter .'" type="number" label="Total Hours" class="inputbox80 total_hrs"/>');
    $total_hrs -> addAttribute('value', $val);
    $total_hrs -> addAttribute('readonly', true);
    $this ->form -> setField($total_hrs);

    $tempArray = array("total_hrs_$totalHrsCounter" => $val);
    $this->form->bind($tempArray);
}

?>

<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=servicequoteestimate');?>"
method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">

<?=HTMLHelper::_('form.token');?>
<input type="hidden" name="option" value="com_ksbcomponent">
<input type="hidden" name="task" value=""/>
<input type="hidden" name="boxchecked" value="0"/>

<div class="d-lg-flex flex-row">

    <div class="p-3 flex-column" style="width:280px;">
        <?=$this->renderSaveToolbar();?>
    </div>

    <div class="p-3 flex-fill">
        <h1>Service Quote Estimate</h1>

        <p> Edit SQE: <?php echo $item['estimate_num'];?></p>

        <?= include('form.php');?>
    </div>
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
var allRates = <?php echo json_encode($allRates);?>;

jQuery(document).ready(function(){
    
    //refresh table on button click 
    $('#refreshButton').click(function(){
        refreshTable();
    })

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
        calculateRowTotal(tr, rate,pay_rate);

        //update grand total
        calculateGrandTotal();            
    });

    var dayCounter = $("#days_Table tr").length; 
    $("#addDay").click(function(event){
        event.preventDefault();
        
        addNewDay(dayCounter);

        dayCounter++;
    });
})
</script>