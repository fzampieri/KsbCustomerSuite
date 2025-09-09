jQuery(document).ready(function(){

    var activeFlag = true;
    if(activeFlag)
    {
        $('#item_0').removeClass("visually-hidden");
        $('#item_0').addClass("active");
  
        activeFlag = false;
    }
 
    $("input[type=checkbox]").addClass("option");

    $('.option').click(function(){
        
        $('.option').not(this).prop('checked', false);
  
    //when the option is checked the timesheet with the selected value so be toggled to have visually-hidden removed 
    //and all other timesheets so have visually-hidden added
        var value = $(this).val().split("|")[0];
        const timesheet = $( '[name="item_' +value + '"]');

        $('div.item').addClass("visually-hidden");

        timesheet.removeClass("visually-hidden");
    }); 

  });