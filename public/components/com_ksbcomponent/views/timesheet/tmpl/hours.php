
<?php

defined('_JEXEC') or die('Restricted access');

$days = $allDays[0];

$items = $this->timesheet;

for($i = 0; $i < count($days); $i++)
{
    $date = new SimpleXMLElement('<field name="trans_date'.$days[$i]["wday"].'" type="hidden" label="Date" size="20" class="inputbox80"/>');
    $this->form->setField($date);
    $this->form->setFieldAttribute('trans_date'.$days[$i]["wday"], 'readonly', 'true');

    $holiday = new SimpleXMLElement('<field  name="holiday'.$days[$i]["wday"].'" type="number" hint="0.00" default="0.00" max="8" min="0" step="4" label="Holiday " class="inputbox80"/>');
    $this->form->setField($holiday);

    $reg_hrs = new SimpleXMLElement('<field name="reg_hrs'.$days[$i]["wday"].'"  hint="0.00" min="0" max="8.00"  default="0.00" type="number" label="Regular Hours "  class="inputbox80"/>');
    $this->form->setField($reg_hrs);

    $ot_hrs = new SimpleXMLElement('<field name="ot_hrs'.$days[$i]["wday"].'" hint="0.00" min="0" max="4.00" default="0.00" type="number" label="Overtime Hours "  class="inputbox80"/>');
    $this->form->setField($ot_hrs);
    $this->form->setFieldAttribute('ot_hrs'.$days[$i]["wday"], 'readonly', 'true');

    $sunday_hrs = new SimpleXMLElement('<field name="prem_hrs'.$days[$i]["wday"].'"  hint="0.00" min="0" default="0.00" type="number" label="Sunday Hours " class="inputbox80"/>');
    $this->form->setField($sunday_hrs);
    $this->form->setFieldAttribute('prem_hrs'.$days[$i]["wday"], 'readonly', 'true');

    $holdover_hrs = new SimpleXMLElement('<field name="holdover_hrs'.$days[$i]["wday"].'" hint="0.00" min="0" default="0.00" type="number" label="Holdover Hours "  class="inputbox80"/>');
    $this->form->setField($holdover_hrs);

    $travel_hrs = new SimpleXMLElement('<field name="travel_hrs'.$days[$i]["wday"].'" hint="0.00" min="0" default="0.00" type="number" label="Travel Hours "  class="inputbox80"/>');
    $this->form->setField($travel_hrs);

    $travelOT_hrs = new SimpleXMLElement('<field name="travelOT_hrs'.$days[$i]["wday"].'" hint="0.00" min="0" default="0.00" type="number" label="Travel OT Hours "  class="inputbox80"/>');
    $this->form->setField($travelOT_hrs);
    $this->form->setFieldAttribute('travelOT_hrs'.$days[$i]["wday"], 'readonly', 'true');

    $pto = new SimpleXMLElement('<field name="pto'.$days[$i]["wday"].'" hint="0.00" default="0.00" step="4" max="8" min="0" type="number" label="PTO " class="checkbox-visible inputbox80"/>');
    $this->form->setField($pto);

    $total_hrs = new SimpleXMLElement('<field name="total_hrs'.$days[$i]["wday"].'"  hint="0.00" min="0" default="0.00" type="number" label="Total Hours " class="inputbox80 total"/>');
    $this->form->setField($total_hrs);
    $this->form->setFieldAttribute('total_hrs'.$days[$i]["wday"], 'readonly', 'true');

    $this->form->bind($items);
    
?>

<tr class = "wday<?=$i?>">
    <td><?php echo $days[$i]['weekday']?></td>
    <td><?php echo $this->form->getInput('trans_date'.$days[$i]["wday"]);?><span class="date"></span></td> 
    <td><?php echo $this->form->getInput('holiday'.$days[$i]["wday"]);?></td>
    <td><?php echo $this->form->getInput('pto'.$days[$i]["wday"]);?></td>
    <td><?php echo $this->form->getInput('reg_hrs'.$days[$i]["wday"]);?></td>
    <td class="ot_hrs<?=$i?>"><?php echo $this->form->getInput('ot_hrs'.$days[$i]["wday"]);?></td>
    <td class="prem_hrs<?=$i?>"><?php echo $this->form->getInput('prem_hrs'.$days[$i]["wday"]);?></td>
    <td><?php echo $this->form->getInput('holdover_hrs'.$days[$i]["wday"]);?></td>
    <td><?php echo $this->form->getInput('travel_hrs' .$days[$i]["wday"]);?></td>
    <td class="travelOT_hrs<?=$i?>"><?php echo $this->form->getInput('travelOT_hrs' .$days[$i]["wday"]);?></td>
    <td><?php echo $this->form->getInput('total_hrs' .$days[$i]["wday"]);?></td>
</tr>                
<?php
    }
?>