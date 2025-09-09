<div id="sqe-container" class="container">
        <table style="width:50%; position:float-left;">
            <tr>
                <td style="width:20%"><?php echo $this->form->getLabel('won_status');?></td>
                <td style="width:30%"><?php echo $this->form->getInput('won_status');?></td>
                <td style="width:20%"><?php echo $this->form->getLabel('cust_po');?></td>
                <td style="width:30%"><?php echo $this->form->getInput('cust_po');?></td>
            </tr>
        </table>
        <table id="overview_data" style="width:100%;">
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('team_loc');?></td>
                <td style="width:35%"><?php echo $this->form->getInput('team_loc');?></td>
                <td style="width:15%"><?php echo $this->form->getLabel('ksb_entity');?></td>
                <td style="width:35%"><?php echo $this->form->getInput('ksb_entity');?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('estimate_num');?></td>
                <td style="width:35%"><?php echo $this->form->getInput('estimate_num');?></td>
                <td style="width:15%"><?php echo $this->form->getLabel('ksb_id');?></td>
                <td style="width:35%"><?php echo $this->form->getInput('ksb_id');?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('num_days_visiting');?></td>
                <td style="width:35%"><?php echo $this->form->getInput('num_days_visiting');?></td>
                <td style="width:15%"><?php echo $this->form->getLabel('rate_type');?></td>
                <td style="width:35%"><?php echo $this->form->getInput('rate_type');?></td>
            </tr>
        </table>
        <table style = "width:100%; margin-bottom: 0px;">
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('poc');?></td>
                <td style="width:85%"><?php echo $this->form->getInput('poc');?></td>
            </tr>

            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('end_user');?></td>
                <td style="width:85%"><?php echo $this->form->getInput('end_user');?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('service');?></td>
                <td style="width:85%"><?php echo $this->form->getInput('service');?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('product');?></td>
                <td style="width:85%"><?php echo $this->form->getInput('product');?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('market');?></td>
                <td style="width:85%"><?php echo $this->form->getInput('market');?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('reason_for_visit');?></td>
                <td style="width:85%"><?php echo $this->form->getInput('reason_for_visit');?></td>
            </tr>
        
        </table>
        <table style="width:100%;">
            <tr>
                <td style="width:15%; border-top:0px;"><?php echo $this->form->getLabel('plant');?></td>
                <td style="width:25%; border-top:0px;"><?php echo $this->form->getInput('plant');?></td>
                <td style="width:15%; border-top:0px;"><?php echo $this->form->getLabel('location');?></td>
                <td style="width:25%; border-top:0px;"><?php echo $this->form->getInput('location');?></td>
                <td style="width:20%; border:0px; !important"><button type="button" id="addDay" class="btn">Add Day </button></td>
            </tr>
            <tr>
                <td style="width:15%; border-top:0px;"><?php echo $this->form->getLabel('state_province');?></td>
                <td style="width:25%; border-top:0px;"><?php echo $this->form->getInput('state_province');?></td>
                <td style="width:15%; border-top:0px;"><?php echo $this->form->getLabel('country');?></td>
                <td style="width:25%; border-top:0px;"><?php echo $this->form->getInput('country');?></td>
                <td style="width:20%; border:0px; !important">
                    <button type="button" id="refreshButton" data-toggle="tooltip" class="btn" title="Use to refresh table after changing rate type">Refresh Table </button>
                </td>
            </tr>
        </table>
        <table id="days_Table" style="width:100%; margin-bottom:0px;">
            <tr>
                <th style="width:7.5%">Visit</th>
                <th style="width:7.5%">Days</th>
                <th style="width:10%">Hours</th>
                <th style="width:40%">Concept</th>
                <th style="width:10%">Total Hours</th>
                <th style="width:10%">Rate</th>
                <th style="width:10%">Total</th>
            </tr>
            <?php 
                if(empty($conceptData))
                {
            ?>
                    <tr id="day_data_1" class="day_row">
                        <td><?php echo($this->form->getInput('num_visits'));?></td>
                        <td><?php echo($this->form->getInput('days'));?></td>
                        <td><?php echo($this->form->getInput('hours'));?></td>
                        <td><?php echo($this->form->getInput('concept_1'));?></td>
                        <td><?php echo($this->form->getInput('total_hrs'));?></td>
                        <td><?php echo($this->form->getInput('rate_1'));?></td>
                        <td><?php echo($this->form->getInput('total'));?></td>
                    </tr>
            <?php        
                }
                else 
                {
                    for($i = 1; $i < count($conceptData) + 1; $i++)
                    {
                    ?>
                        <tr id="day_data_<?php echo $i ?>">
                            <td><?php echo($this->form->getInput('num_visits_'.$i));?></td>
                            <td><?php echo($this->form->getInput('days_'.$i));?></td>
                            <td><?php echo($this->form->getInput('hours_'.$i));?></td>
                            <td><?php echo $this->form->getInput('concept_'.$i);?></td>
                            <td><?php echo($this->form->getInput('total_hrs_'.$i));?></td>
                            <td><?php echo($this->form->getInput('rate_'.$i));?></td>
                            <td><?php echo($this->form->getInput('total_'.$i));?></td>
                        </tr>
                    <?php
                    }
                }
            ?>
 
        </table>
        <table style="width:100%; margin-bottom:0px; border-top: 0px !important">
             <tr>
                <td style="width:7.5%"><?php echo($this->form->getInput('expenses_num_visits'));?></td>
                <td style="width:7.5%"></td>
                <td style="width:10%"></td>
                <td style="width:40%"><?php echo($this->form->getInput('expenses_reason'));?></td>
                <td style="width:10%"></td>
                <td style="width:10%"></td>
                <td style="width:10%"><?php echo($this->form->getInput('expenses'));?></td>
            </tr>
        </table>    
        <table style="width:100%">
            <tr style="border-top: 0px;">
                <td style="width:68.4%"></td>
                <td >Grand Total</td>
                <td style="width:10.5%"><?php echo $this->form -> getInput('price');?></td>
            </tr>
        </table>
    </div>