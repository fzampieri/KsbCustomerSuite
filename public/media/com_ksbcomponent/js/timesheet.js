
jQuery(document).ready(function(){

    //set global variable values 

    //get hour field ids
    // const holidayId = `#jform_holiday`;
    const otId = `#jform_ot_hrs`;
    const regId = `#jform_reg_hrs`;
    const premId = `#jform_prem_hrs`;
    // const holdoverId = `#jform_holdover_hrs`;
    const travelId = `#jform_travel_hrs`;
    const travelOtId = `#jform_travelOT_hrs`;
    // const ptoId = `#jform_pto`;

    //variable to track if a row has premium hours during a holiday 
    let premHolidayHrs = false;
    let travelHolidayHrs = false;

    //add ids to array 
    const fieldIDArray = [ holidayId, otId, regId, premId, holdoverId, travelId, travelOtId, ptoId];

    // //calculate day totals
    // const totalsPrefix = '#jform_total_hrs';
    // var total0 = getHoursValue(totalsPrefix + 0);
    // var total1 = getHoursValue(totalsPrefix + 1);
    // var total2 = getHoursValue(totalsPrefix + 2);
    // var total3 = getHoursValue(totalsPrefix + 3);
    // var total4 = getHoursValue(totalsPrefix + 4);
    // var total5 = getHoursValue(totalsPrefix + 5);
    // var total6 = getHoursValue(totalsPrefix + 6);

    
    // //functions

    // function calculateDayTotal(dayId, fieldIds)
    // {
    //     var total = 0; 

    //     for(let i = 0; i< fieldIds.length; i++)
    //     {
    //         total = total + getHoursValue(fieldIds[i]+dayId);
    //     }

    //     switch(dayId)
    //     {
    //         case 0:
    //             total0 = total;
    //             break;
    //         case 1:
    //             total1 = total;
    //             break;
    //         case 2: 
    //             total2 = total;
    //             break;
    //         case 3: 
    //             total3 = total;
    //             break;
    //         case 4: 
    //             total4 = total;
    //             break;
    //         case 5: 
    //             total5 = total;
    //             break;
    //         case 6: 
    //             total6 = total;
    //             break;
    //     }
    //     //set total field value 
    //     $( totalsPrefix + dayId ).val(total);
    // } //eof


    // //getters and setters
    // function getHoursValue(fieldId)
    // {
    //     var value = (parseFloat($(fieldId).val()))!==null? parseFloat($(fieldId).val()):0.00;

    //     return value
    // } //eof


    function getPremiumCheckboxDisplay()
    {
        //return false if premium hours worked or travel hours worked 
        //else return true

        if(premHolidayHrs || travelHolidayHrs)
        {
            return false;
        }
        else 
        {
            return true;
        }

    } //eof

    // function setAllHoursToZero(id, fieldIds)
    // {
    //     for(let i=0; i<fieldIds.length; i++)
    //     {
    //         $(fieldIds[i] + id).val(0);
    //     }
    // } //eof

    // function setFieldActive(id, fieldIds)
    // {
    //     for(let i=0; i<fieldIds.length; i++)
    //     {
    //         $(fieldIds[i] + id).prop('readonly', false);
    //     }
    // } //eof

    // function setFieldToReadOnly(id, fieldIds)
    // {
    //     for(let i=0; i<fieldIds.length; i++)
    //     {
    //         $(fieldIds[i] + id).prop('readonly', true);
    //     }
    // } //eof

    // function setHoldoverHrsActive(dayId)
    // {
    //     if(dayId ==5 || dayId==6 || dayId==0)
    //     {
    //         setFieldActive(dayId, [holdoverId])
    //     }
    // } //eof

    function setMaximumValue(fieldIds, value)
    {
        for(let i = 0; i<fieldIds.length; i++)
        {
            for(let j = 0; j<7; j++)
            {
                $(fieldIds[i] + j).prop('max', value);
            }
        }
    } //eof

    function setWorkedOnHoliday(value)
    {
        premHolidayHrs = value;
    } //eof

    function setTraveledOnHoliday(value)
    {
        travelHolidayHrs = value;
    }  

    //     var holidayVal = getHoursValue(holidayId + dayId);
    //     var ptoVal = getHoursValue(ptoId + dayId);

    //     if(openFieldVal > 0)
    //     {
    //         //set all provided values to zero 
    //         setAllHoursToZero(dayId, zeroFields)

    //         //set all fields to readonly 
    //         setFieldToReadOnly(dayId, readonlyFields);
    //     }
    //     else if(holidayVal == 0 && ptoVal == 0)
    //     {
    //         //open all provided fields
    //         setFieldActive(dayId, activeFields);
    //         setHoldoverHrsActive(dayId);
    //     }

    //     if(togglePremiumCheckboxes)
    //     {
    //         //switch premium fields to checkbox 
    //         if(openFieldVal == 8)  
    //         {
    //             //create html for premium checkboxes 
    //             var premCheckbox = createPremiumCheckbox(dayId, 'Prem');
    //             var travelPremCheckbox = createPremiumCheckbox(dayId, 'TravelPrem');

    //             //display premium checkboxes 
    //             displayPremiumCheckbox(premId + dayId, premCheckbox, 'prem_hrs' + dayId);
    //             displayPremiumCheckbox(travelOtId + dayId, travelPremCheckbox, 'travelOT_hrs' + dayId);
    //         }
    //         else
    //         {
    //             //display number field and hide checkboxes 
    //             hidePremiumCheckbox(premId + dayId, 'Prem', dayId);
    //             hidePremiumCheckbox(travelOtId + dayId, 'TravelPrem', dayId);
    //         }
    //     }
    // }

    //job site specific functions
    
    function createPremiumCheckbox(id, name)
    {
        var checkbox = $('<input>')
        .attr('type', 'checkbox')
        .attr('label', 'Has ' + name)
        .attr('class', 'checkbox-visible checkbox-premhrs')
        .attr('name', 'jform[has' + name + '_' + id + ']')
        .attr('id', 'jform_has' + name + id)

        return checkbox;
    } //eof

    function deletePremiumCheckbox(id, name)
    {
        $('#jform_has' + name + id).remove();
    }

    function displayPremiumCheckbox(id, checkbox, className)
    {
        $(id).hide();
        $(checkbox).appendTo('td.' + className);
    } //eof

    function hidePremiumCheckbox(id, checkboxName, checkboxId)
    {
        $(id).show();
        $('#jform_has' +checkboxName + checkboxId).hide();
    } //eof

    function openPremiumFieldsOnConfirmation(i)
    {
        //set tracker variable 
        setWorkedOnHoliday(true);
        setTraveledOnHoliday(true);
        //display number field
        hidePremiumCheckbox(premId + i, 'Prem', i);
        hidePremiumCheckbox(travelOtId + i, 'TravelPrem', i);
        //activate field
        setFieldActive(i,[premId, travelOtId]);

    }

    function sendConfirmation(element, dayId)
    {
        let confirmation = confirm("Please Verify that you worked during the holiday");

        if(!confirmation){
            element.checked = false;
        }
        else
        {
            openPremiumFieldsOnConfirmation(dayId);
        }
    }

    function toggle975DropDown()
    {
        if($('#jform_is975job').is(':checked'))
        {
            //change the label
            $('#jform_975_job_num-lbl').show();
            $('#jform_job_num-lbl').hide();
            //change the input
            $('#jform_975_job_num_chzn').show();
            $('#jform_job_num').hide();
        
        }
        else
        {
            //change the label 
            $('#jform_975_job_num-lbl').hide();
            $('#jform_job_num-lbl').show();
            //change the input
            $('#jform_975_job_num_chzn').hide();
            $('#jform_job_num').show();
        }
        
    } //eof

    function toggleHourInputs(id)
    {
        //get field values 
        var regHrsVal = getHoursValue(regId + id);
        var otHrsVal = getHoursValue(otId + id);
        var holdoverHrsVal = getHoursValue(holdoverId + id);
        var travelHrsVal = getHoursValue(travelId + id);

        toggleOvertimeHours(id, regHrsVal, holdoverHrsVal, travelHrsVal);
        togglePremiumHours(id, otHrsVal);
        toggleTravelOTHours(id, travelHrsVal);

    } //eof

    function togglePremiumCheckboxes(openFieldVal, dayId)
    {
        //switch premium fields to checkbox 
        if(openFieldVal == 8)  
        {
            //create html for premium checkboxes 
            var premCheckbox = createPremiumCheckbox(dayId, 'Prem');
            var travelPremCheckbox = createPremiumCheckbox(dayId, 'TravelPrem');

            //display premium checkboxes 
            displayPremiumCheckbox(premId + dayId, premCheckbox, 'prem_hrs' + dayId);
            displayPremiumCheckbox(travelOtId + dayId, travelPremCheckbox, 'travelOT_hrs' + dayId);
        }
        else
        {
            //display number field and hide checkboxes 
            hidePremiumCheckbox(premId + dayId, 'Prem', dayId);
            hidePremiumCheckbox(travelOtId + dayId, 'TravelPrem', dayId);
        }
    }

    function toggleSpecialHourInputs(dayId)
    {
        var baseFieldsId = [];
        // [regId, otId, premId, holdoverId, travelId, travelOtId];
        
        //check if prem/travel hours already have values 
        var premVal = getHoursValue(premId +dayId);
        var travelOtVal = getHoursValue(travelOtId + dayId);


        if(premVal >0 || travelOtVal > 0) 
        {
            baseFieldsIds = [regId, otId, holdoverId, travelId]
            setWorkedOnHoliday(true);
            setTraveledOnHoliday(true);
            
        }
        else 
        {
            setWorkedOnHoliday(false);
            setTraveledOnHoliday(false);
            baseFieldsIds = [regId, otId, premId, holdoverId, travelId, travelOtId];
        }


        //field arrays
        holidayZeroFields = [...baseFieldsId, ptoId];
        ptoZeroFields = [...baseFieldsId, holidayId];

        holidayActiveFields = [ptoId, regId, travelId];
        ptoActiveFields = [holidayId, regId, travelId];

        //toggle hour input boxes
        toggleReadonlyAllHours(dayId, holidayId, holidayZeroFields, holidayZeroFields, holidayActiveFields)
        toggleReadonlyAllHours(dayId, ptoId, ptoZeroFields, ptoZeroFields, ptoActiveFields);

        if(getPremiumCheckboxDisplay(dayId))
        {
            togglePremiumCheckboxes(getHoursValue(holidayId +dayId), dayId); //how are travel hours included in this
        }
    }

    function toggleOvertimeHours(id, reg_hrs, holdover_hrs, travel_hrs)
    {
        //enable ot hours if combined travel, holdover & reg_hrs = 8
        
        if(reg_hrs + holdover_hrs + travel_hrs == 8)
        {
            setFieldActive(id, [otId]);

            //set the max value for the form field to the current values 
            // $(holidayId + id).prop('max', holiday);
            $(regId + id).prop('max', reg_hrs);
            $(holdoverId +id).prop('max', holdover_hrs);
            $(travelId + id).prop('max',travel_hrs);
        }
        else
        {
            //if not enough reg_hrs set the ot back to 0
            $(otId + id).val(0);
            setFieldToReadOnly(id, [otId]);
            //set max value back to 8 
            $(regId + id).prop('max', 8);
            $(holdoverId + id).prop('max', 8)
            $(travelId + id).prop('max', 8)
        }
    } //eof

    function togglePremiumHours(id, ot_hrs)
    {
        //enable premium hours if ot hours are maxed out
        //if ot hours + reg_hrs = 12 then enable premium hours or if ot_hrs = 4 

        if(ot_hrs == 4 || premHolidayHrs == 1)
        {
            setFieldActive(id, [premId]);
        }
        else
        {
            //if not enough ot_hrs set the prem back to 0
            $(premId + id).val(0);
            setFieldToReadOnly(id, [premId]);
        }
    
    } //eof

    function toggleTravelOTHours(id, travel_hrs)
    {
        if(travel_hrs == 8 || travelHolidayHrs == 1) 
        {
            setFieldActive(id, [travelOtId])
            $(travelId + id).prop('max', travel_hrs);
        }
        else 
        {
            //if not enough travel_hrs set the travel back to 0
            $(travelOtId + id).val(0);
            setFieldToReadOnly(id, [travelOtId]);
        }
    } //eof


    //calls to functions 

    //set the maximum value for all relevant fields 
    let fields = [holidayId, ptoId, regId, holdoverId, travelId];
    setMaximumValue(fields,8);

    //open any overtime fields that already meet below criteria 
    //close any fields with holiday/pto hours
    for (let i = 0; i< 7; i++)
    {
        toggleSpecialHourInputs(i);
        toggleHourInputs(i);
        
    }  

    //toggle dropdown display on load
    toggle975DropDown();

    //toggle dropdown display on button press
    $('#jform_is975job').on('change', function(){toggle975DropDown()});

    //disable holdover hours during the week 
    for(let i = 1; i < 5; i++)
    {
        $(`#jform_holdover_hrs${i}`).prop('readonly', true);
    }

    //add additional pumps on button press
    var pumpCounter=2;
    $("#addPump").click(function(event){
       
        event.preventDefault();       
        
        //add pump type 
        var trow = $("<tr>");

        //create the label for the first column
        var pump_type_label = $('<label>')
                      .text("KSB Type: ")
                      .attr("for", "pump_type_" + pumpCounter);
    
        //create the input field for the second column 
        var pump_type_input = $('<input>')
                      .attr('type', 'text')
                      .attr('label', 'KSB Type')
                      .attr('name', 'jform[pump_type_' + pumpCounter + ']')
                      .attr('id', 'jform[pump_type_' + pumpCounter + ']');
                      
        var serial_num_label = $('<label>')
                      .text("Serial No: ")
                      .attr("for", "serial_num_" +pumpCounter);
        
        var serial_num_input = $('<input>')
                      .attr('type', 'text')
                      .attr('label', 'Serial No: ')
                      .attr('name', 'jform[serial_num_' +pumpCounter + ']')
                      .attr('id', 'jform[serial_num_' +pumpCounter+']');

        trow.append($('<td>').append(pump_type_label));
        trow.append($('<td>').append(pump_type_input));
        trow.append($('<td>').append(serial_num_label));
        trow.append($('<td>').append(serial_num_input));

        trow.appendTo($('#pump_table'));
                      
        pumpCounter++;
        return true;

     
    });



    for(let i = 0; i<7; i++)
    {
        $(`.wday${i} input`).change(function(e){
            //always calculate the total
            calculateDayTotal(i, fieldIDArray);
            
            var inputId = $(this).attr('id');
            

            //toggleSpecialHourInputs when holiday and pto are changing
            if(inputId === ptoId.substring(1) + i || inputId === holidayId.substring(1) + i)
            {
                //check if holiday hours are zero 
                if(getHoursValue(holidayId + i) == 0 )
                {
                    //set worked hours back to false for the row
                    setWorkedOnHoliday(false);
                    setTraveledOnHoliday(false);
                    //delete the existing checkbox as a new one will be made 
                    deletePremiumCheckbox(i, 'Prem');
                    deletePremiumCheckbox(i, 'TravelPrem');
                }

                toggleSpecialHourInputs(i);

                //check if premium checkbox is pressed 
                $(`#jform_hasPrem${i}`).change(function(e){
                    if(this.checked){
                        sendConfirmation(this, i);
                    }
                    
                })

                $(`#jform_hasTravelPrem${i}`).change(function(e)
                {
                    if(this.checked)
                    {
                        sendConfirmation(this, i);
                    }
                })
            }
            else 
            {
                //toggleHourInputs when holiday and pto are not changing and are zero valued
                if(getHoursValue(ptoId + i) == 0 && getHoursValue(holidayId + i) == 0)
                {
                    setWorkedOnHoliday(i, false);
                    toggleHourInputs(i);
                }
                
            }
        })
    }

    //calculate overall total
    $(".hours input").change(function()
    {
        var overall_total = total0 + total1 + total2 + total3 + total4 + total5+ total6;

        if(overall_total >100)
        {
            $("#jform_overall_hrs").addClass("invalid");
            alert("100 is the Maximum Number of Hours that can be worked per week");
            $(this).val(0);
        }
        else
        {
            $("#jform_overall_hrs").removeClass("invalid");
            $("#jform_overall_hrs").val(overall_total);
        }
        // setOverallHours(this);
    });


});

async function OnSign() {
//SigPlus1.TabletState = 1; //Turns tablet on

    var canvasObj = document.getElementById('cnv');
    canvasObj.getContext('2d').clearRect(0,0,canvasObj.width, canvasObj.height);
    imgWidth = canvasObj.width;
    imgHeight = canvasObj.height;

    let sign = Topaz.SignatureCaptureWindow.Sign;

    await sign.StartSign(false,1,0,"");

    var ctx = document.getElementById('cnv').getContext('2d');
        if(await sign.IsSigned())
        {
            let imgData = await sign.GetSignatureImage();
            var img = new Image();
            img.onload = function()
            {
                ctx.drawImage(img,0,0,imgWidth,imgHeight);
            }
            img.src = "data:image/png;base64," + imgData;

            //set the value of hidden input field to imgData 

            sigField = document.getElementById('jform[signature]');
            sigField.value = imgData;
            
        }
}