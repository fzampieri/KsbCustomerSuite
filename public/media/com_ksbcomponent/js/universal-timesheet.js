
//get global variables 

const holidayId = `#jform_holiday`;
const ptoId = `#jform_pto`;
const holdoverId = `#jform_holdover_hrs`;

//calculate day totals
const totalsPrefix = '#jform_total_hrs';
var total0 = getHoursValue(totalsPrefix + 0);
var total1 = getHoursValue(totalsPrefix + 1);
var total2 = getHoursValue(totalsPrefix + 2);
var total3 = getHoursValue(totalsPrefix + 3);
var total4 = getHoursValue(totalsPrefix + 4);
var total5 = getHoursValue(totalsPrefix + 5);
var total6 = getHoursValue(totalsPrefix + 6);


//functions

//getters and setters
function getHoursValue(fieldId)
{
    var value = (parseFloat($(fieldId).val()))!==null? parseFloat($(fieldId).val()):0.00;

    return value
} //eof

function setAllHoursToZero(id, fieldIds)
{
    for(let i=0; i<fieldIds.length; i++)
    {
        $(fieldIds[i] + id).val(0);
    }
} //eof

function setFieldActive(id, fieldIds)
{
    for(let i=0; i<fieldIds.length; i++)
    {
        $(fieldIds[i] + id).prop('readonly', false);
    }
} //eof

function setFieldToReadOnly(id, fieldIds)
{
    for(let i=0; i<fieldIds.length; i++)
    {
        $(fieldIds[i] + id).prop('readonly', true);
    }
} //eof

function setHoldoverHrsActive(dayId)
{
    if(dayId ==5 || dayId==6 || dayId==0)
    {
        setFieldActive(dayId, [holdoverId])
    }
} //eof

function setOverallHours(element)
{
    var overall_total = total0 + total1 + total2 + total3 + total4 + total5+ total6;
    if(overall_total >100)
    {
        $("#jform_overall_hrs").addClass("invalid");
        alert("100 is the Maximum Number of Hours that can be worked per week");
        $(element).val(0);
    }
    else
    {
        $("#jform_overall_hrs").removeClass("invalid");
        $("#jform_overall_hrs").val(overall_total);
    }

    return overall_total;
}

function calculateDayTotal(dayId, fieldIds)
{
    var total = 0; 

    for(let i = 0; i< fieldIds.length; i++)
    {
        total = total + getHoursValue(fieldIds[i]+dayId);
    }

    switch(dayId)
    {
        case 0:
            total0 = total;
            break;
        case 1:
            total1 = total;
            break;
        case 2: 
            total2 = total;
            break;
        case 3: 
            total3 = total;
            break;
        case 4: 
            total4 = total;
            break;
        case 5: 
            total5 = total;
            break;
        case 6: 
            total6 = total;
            break;
    }
    //set total field value 
    $( totalsPrefix + dayId ).val(total);
} //eof

function toggleReadonlyAllHours(dayId, openFieldId, zeroFields, readonlyFields, activeFields)
{
    //disable all boxes if open field hours are input
    var openFieldVal = getHoursValue(openFieldId + dayId);

    var holidayVal = getHoursValue(holidayId + dayId);
    var ptoVal = getHoursValue(ptoId + dayId);

    if(openFieldVal == 8)
    {
        //set all provided values to zero 
        setAllHoursToZero(dayId, zeroFields)

        //set all fields to readonly 
        setFieldToReadOnly(dayId, readonlyFields);
    }
    else if(holidayVal == 0 && ptoVal == 0)
    {
        //open all provided fields
        setFieldActive(dayId, activeFields);
        setHoldoverHrsActive(dayId);
    }
} //eof

jQuery(document).ready(function(){
updateCurrentDateDisplay();
updateButtonState();

$("#previousWeek").click(function(e){
    //check that current index isn't on last entry
    if(currentIndex < settings.length -1) 
    {
        //re-enable button
        //set the current index to one previous entry
        currentIndex++;
        //change the display to match the current index
        updateCurrentDateDisplay();
    }

    //update button state to disabled
   updateButtonState();
    
});

$("#nextWeek").click(function(e){
    //check that current index isn't beyond first entry
    if(currentIndex > 0)
    {
        currentIndex--;
        updateCurrentDateDisplay();
    }

    updateButtonState();
})

function updateCurrentDateDisplay()
{
    $(".wday0 .date").html(settings[currentIndex][0]["date"]); //sunday
    $(".wday1 .date").html(settings[currentIndex][1]["date"]); //monday
    $(".wday2 .date").html(settings[currentIndex][2]["date"]); //tuesday
    $(".wday3 .date").html(settings[currentIndex][3]["date"]); //wednesday
    $(".wday4 .date").html(settings[currentIndex][4]["date"]); //thursday
    $(".wday5 .date").html(settings[currentIndex][5]["date"]); //friday
    $(".wday6 .date").html(settings[currentIndex][6]["date"]); //saturday

    //update values for the form fields
    $("#jform_trans_date0").val(settings[currentIndex][0]["date"]); //sunday
    $("#jform_trans_date1").val(settings[currentIndex][1]["date"]); //monday
    $("#jform_trans_date2").val(settings[currentIndex][2]["date"]); //tuesday
    $("#jform_trans_date3").val(settings[currentIndex][3]["date"]); //wednesday
    $("#jform_trans_date4").val(settings[currentIndex][4]["date"]); //thursday
    $("#jform_trans_date5").val(settings[currentIndex][5]["date"]); //friday
    $("#jform_trans_date6").val(settings[currentIndex][6]["date"]); //saturday
}

function updateButtonState()
{
    $("#previousWeek").prop("disabled", currentIndex === settings.length-1);
    $("#nextWeek").prop("disabled", currentIndex === 0);
}

//calculate overall total
// $(".hours input").change(function()
// {
//     // var overall_total = total0 + total1 + total2 + total3 + total4 + total5+ total6;

//     // if(overall_total >100)
//     // {
//     //     $("#jform_overall_hrs").addClass("invalid");
//     //     alert("100 is the Maximum Number of Hours that can be worked per week");
//     //     $(this).val(0);
//     // }
//     // else
//     // {
//     //     $("#jform_overall_hrs").removeClass("invalid");
//     //     $("#jform_overall_hrs").val(overall_total);
//     // }
//    var overall_total =  setOverallHours(this);
//     console.log("universal timesheet: " + overall_total);
// });

});