jQuery(document).ready(function(){

    //set global variable values 

    //get hour field ids 
    const fsrId = `#jform_fsr`;
    const tsrErId= `#jform_tsr_er`;
    const custSupportId = `#jform_cust_support`;
    const jobPrepId = `#jform_job_prep`;
    const trainingId = `#jform_training`;
    const otherId = `#jform_other`;

    fieldIdArray = [holidayId, fsrId, tsrErId, custSupportId, jobPrepId, trainingId, ptoId, otherId];

    function toggleSpecialHourInputs(dayId)
    {
        var baseFieldsIds = [fsrId, tsrErId, custSupportId, jobPrepId, trainingId, otherId];

        //field arrays
        holidayFields = [...baseFieldsIds, ptoId];
        ptoFields = [...baseFieldsIds, holidayId];

        toggleReadonlyAllHours(dayId, holidayId, holidayFields, holidayFields, holidayFields);
        toggleReadonlyAllHours(dayId, ptoId, ptoFields, ptoFields,ptoFields);
    }

    
    for(let i = 0; i<7; i++)
    {
        $(`.wday${i} input`).change(function(e){
            //get the total for the day and change it to the same value
            calculateDayTotal(i, fieldIdArray);
            toggleSpecialHourInputs(i);
        });
    }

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

}) //eojquery