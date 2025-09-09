
<div id="item_<?=$i?>" class="visually-hidden item" name="item_<?=$rowObj->estimate_num?>">
<table style="width:100%;">
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('team_loc');?></td>
                <td style="width:35%"><?php echo $rowObj->team_loc;?></td>
                <td style="width:15%"><?php echo $this->form->getLabel('ksb_entity');?></td>
                <td style="width:35%"><?php echo $rowObj->ksb_entity;?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('estimate_num');?></td>
                <td style="width:35%"><?php echo $rowObj->estimate_num;?></td>
                <td style="width:15%"><?php echo $this->form->getLabel('ksb_id');?></td>
                <td style="width:35%"><?php echo $rowObj->ksb_id;?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('num_days_visiting');?></td>
                <td style="width:35%"><?php echo $rowObj->num_days_visiting;?></td>
                <td style="width:15%"><?php echo $this->form->getLabel('rate_type');?></td>
                <td style="width:35%"><?php echo $rowObj->rate_type;?></td>
            </tr>
        </table>
        <table style = "width:100%; margin-bottom: 0px;">
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('poc');?></td>
                <td style="width:85%"><?php echo $rowObj->poc;?></td>
            </tr>

            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('end_user');?></td>
                <td style="width:85%"><?php echo $rowObj->end_user;?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('service');?></td>
                <td style="width:85%"><?php echo $rowObj->service;?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('product');?></td>
                <td style="width:85%"><?php echo $rowObj->product;?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('market');?></td>
                <td style="width:85%"><?php echo $rowObj->market;?></td>
            </tr>
            <tr> 
                <td style="width:15%"><?php echo $this->form->getLabel('reason_for_visit');?></td>
                <td style="width:85%"><?php echo $rowObj->reason_for_visit;?></td>
        
        </table>
        <table style="width:100%;">
            <tr>
                <td style="width:15%; border-top:0px;"><?php echo $this->form->getLabel('plant');?></td>
                <td style="width:25%; border-top:0px;"><?php echo $rowObj->plant;?></td>
                <td style="width:15%; border-top:0px;"><?php echo $this->form->getLabel('location');?></td>
                <td style="width:25%; border-top:0px;"><?php echo $rowObj->location;?></td>
                <td style="width:20%; border:0px; !important"></td>
            </tr>
            <tr>
                <td style="width:15%; border-top:0px;"><?php echo $this->form->getLabel('state_province');?></td>
                <td style="width:25%; border-top:0px;"><?php echo $rowObj->state_province;?></td>
                <td style="width:15%; border-top:0px;"><?php echo $this->form->getLabel('country');?></td>
                <td style="width:25%; border-top:0px;"><?php echo $rowObj->country;?></td>
            </tr>
        </table>
        <table style="width:100%; margin-bottom:0px;">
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
            foreach($items[1][$i] as $key => $val)
            {
            ?>
            <tr id='day_data_<?php echo $i?>'>
                <td><?php echo $val['num_visits'];?></td>
                <td><?php echo $val['days'];?></td>
                <td><?php echo $val['hours'];?></td>
                <td><?php echo $val['concepts'];?></td>
                <td><?php echo $val['total_hrs'];?></td>
                <td><?php echo $val['rates'];?></td>
                <td><?php echo $val['totals'];?></td>
            </tr>
            <?php 
            }
            ?>
            
            <tr>
                <td><?php if(empty($rowObj->expenses_num_visits)) {echo "1";} else {echo($rowObj->expenses_num_visits);}?></td>
                <td></td>
                <td></td>
                <td><?php if(empty($rowObj->expenses_reason)) {echo "Add Expense Information if Available" ;}
                        else { echo($rowObj->expenses_reason);}?></td>
                <td></td>
                <td></td>
                <td><?php if(empty($rowObj->expenses)) {echo "0.00";} 
                            else { echo($rowObj->expenses);}?></td>
            </tr>
        </table>
        <table style="width:100%">
            <tr style="border-top: 0px;">
                <td style="width:68.4%"></td>
                <td >Grand Total</td>
                <td style="width:10.5%"><?php echo $rowObj->price;?></td>
            </tr>
        </table>
</div>
