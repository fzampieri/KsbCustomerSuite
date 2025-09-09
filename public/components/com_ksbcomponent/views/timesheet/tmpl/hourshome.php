<?php 

defined('_JEXEC') or die('Restricted access');

$days = $allDays[0];

$item = $this->homeTimesheet;

for($i = 0; $i < count($days); $i++)
{
    $date = new SimpleXMLElement('<field name="trans_date'.$days[$i]["wday"].'" type="hidden" label="Date " size="20" class="inputbox80"/>');
    $this->form->setField($date);
    $this->form->setFieldAttribute('trans_date'.$days[$i]["wday"], 'readonly', 'true');

    $holiday = new SimpleXMLElement('<field name="holiday'.$days[$i]["wday"].'" hint="0.00" min="0"  max="8" step="4" default="0.00" type="number" label="PTO "  class="inputbox80"/>');
    $this->form->setField($holiday);

    $fsr = new SimpleXMLElement('<field  name="fsr'.$days[$i]["wday"].'" hint="0.00" min="0" max="8.00" default="0.00" type="number" label="FSR " class="validate-numeric inputbox80"/>');
    $this->form->setField($fsr);

    $tsr_er = new SimpleXMLElement('<field name="tsr_er'.$days[$i]["wday"].'"  hint="0.00" min="0" max="8.00" default="0.00" type="number" label="TSR/ER "  class="inputbox80"/>');
    $this->form->setField($tsr_er);

    $cust_support = new SimpleXMLElement('<field name="cust_support'.$days[$i]["wday"].'" hint="0.00" min="0" max="8.00" default="0.00" type="number" label="Customer Support "  class="inputbox80"/>');
    $this->form->setField($cust_support);
   

    $job_prep = new SimpleXMLElement('<field name="job_prep'.$days[$i]["wday"].'"  hint="0.00" min="0" max="8.00" default="0.00" type="number" label="Job Prep " class="inputbox80"/>');
    $this->form->setField($job_prep);
 

    $training = new SimpleXMLElement('<field name="training'.$days[$i]["wday"].'" hint="0.00" min="0" default="0.00" type="number" label="Training "  class="inputbox80"/>');
    $this->form->setField($training);

    $pto = new SimpleXMLElement('<field name="pto'.$days[$i]["wday"].'" hint="0.00" min="0" max="8" step="4" default="0.00" type="number" label="PTO "  class="inputbox80"/>');
    $this->form->setField($pto);

    $other = new SimpleXMLElement('<field name="other'.$days[$i]["wday"].'" hint="0.00" min="0" default="0.00" type="number" label="Other "  class="inputbox80"/>');
    $this->form->setField($other);

    $total_hrs = new SimpleXMLElement('<field name="total_hrs'.$days[$i]["wday"].'"  hint="0.00" min="0" default="0.00" type="number" label="Total Hours " class="inputbox80 total"/>');
    $this->form->setField($total_hrs);
    $this->form->setFieldAttribute('total_hrs'.$days[$i]["wday"], 'readonly', 'true');
    

    $this->form->bind($item);
    ?>

    <tr class="wday<?=$i?>">
        <td><?php echo $days[$i]['weekday']?></td>
        <td><?php echo $this->form->getInput('trans_date'.$days[$i]["wday"]);?><span class="date"></span></td>
        <td><?php echo $this->form->getInput('holiday' .$days[$i]["wday"]);?></td>
        <td><?php echo $this->form->getInput('pto' .$days[$i]["wday"]);?></td>
        <td><?php echo $this->form->getInput('fsr'.$days[$i]["wday"]);?></td>
        <td><?php echo $this->form->getInput('tsr_er'.$days[$i]["wday"]);?></td>
        <td><?php echo $this->form->getInput('cust_support'.$days[$i]["wday"]);?></td>
        <td><?php echo $this->form->getInput('job_prep'.$days[$i]["wday"]);?></td>
        <td><?php echo $this->form->getInput('training'.$days[$i]["wday"]);?></td>
        <td><?php echo $this->form->getInput('other' .$days[$i]["wday"]);?></td>
        <td><?php echo $this->form->getInput('total_hrs' .$days[$i]["wday"]);?></td>
    </tr>

    <?php 

        }
    ?>