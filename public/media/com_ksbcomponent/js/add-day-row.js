function addNewDay(dayCounter)
{
    var trow= $('<tr id="day_data_' +dayCounter + '" class="day_row">');

    //create the input fields for the next row
    var visit_input = $('<input>')
        .attr('type', 'number')
        .attr('label', 'Visit')
        .attr('name', 'jform[num_visits_' + dayCounter + ']')
        .attr('id', 'jform[num_visits_' + dayCounter + ']')
        .attr('class', 'inputbox80');
       

    var days_input = $('<input>')
    .attr('type', 'text')
    .attr('label', 'Days')
    .attr('name', 'jform[days_' + dayCounter + ']')
    .attr('id', 'jform[days_' + dayCounter + ']')
    .attr('class', 'inputbox80');;
    
    var hours_input = $('<input>')
        .attr('type', 'number')
        .attr('label', 'Hours')
        .attr('name', 'jform[hours_' + dayCounter + ']')
        .attr('id', 'jform[hours_' + dayCounter + ']')
        .attr('class', 'inputbox80');

    var rate_input = $('<input>')
    .attr('type', 'number')
    .attr('label', 'Rate')
    .attr('name', 'jform[rate_' + dayCounter + ']')
    .attr('id', 'jform_rate_' + dayCounter )
    .attr('readonly', 'true')
    .attr('class', 'inputbox80');  

    var concept_input = $('<select>')
    .attr('label', 'Concept')
    .attr('name', 'jform[concept_' + dayCounter + ']')
    .attr('id', 'jform_concept_' + dayCounter)
    .attr('class', 'inputbox chzn-container chzn-container-single chzn-container-single-nosearch')
    .attr('style', 'width:392px;');    

    var arr = [
        {val: 'travel_to_reg', text: 'Supervision Services @Regular Rate (Travel To)'},
        {val: 'travel_to_ot', text: 'Supervision Services @Overtime Rate (Travel To)'},
        {val: 'travel_to_prem', text: 'Supervision Services @Premium Rate (Travel To)'},
        {val: 'lbr_reg', text: 'Supervision Services @Regular Rate (Labor)'},
        {val: 'lbr_ot', text: 'Supervision Services @Overtime Rate (Labor)'},
        {val: 'lbr_prem', text: 'Supervision Services @Premium Rate (Labor)'},
        {val: 'travel_from_reg', text: 'Supervision Services @Regular Rate (Travel From)'},
        {val: 'travel_from_ot', text: 'Supervision Services @Overtime Rate (Travel From)'},
        {val: 'travel_from_prem', text: 'Supervision Services @Premium Rate (Travel From)'},
        {val: 'rate_vib_equip', text: 'Vibration Equipment Day One'},
        {val: 'rate_vib_equip_2', text: 'Vibration Equipment Additional Days'},
        {val: 'rate_las_equip', text:'Laser Alignment Equipment Day One'},
        {val: 'rate_las_equip_2', text:'Laser Alignment Equipment Additonal Days'}

    ]

    $(arr).each(function(){
        concept_input.append($("<option>").attr('value', this.val).text(this.text));
    });
    
    var concept_div = $('<div>')
    .attr('class', 'chzn-container chzn-container-single chzn-container-single-nosearch')
    .attr('id', 'jform[concept_chzn_' +dayCounter + ']')
    .attr('style', 'width:392px;');

    var concept_link = $('<a>')
    .attr('class', 'chzn-single')

    var concept_span = $('<span>')
    .text('Supervision Services @Regular Rate (Travel To)');

    var concept_div_caret = $('<div>')
    .append('<b></b>');

    var concept_drop_div = $('<div>')
    .attr('class', 'chzn-drop')
    
    var concept_drop_inner_div = $('<div>')
    .attr('class', 'chzn-search')

    var concept_input_2 = $('<input>')
    .attr('type', 'text')
    .attr('autocomplete', 'off')

    var total_hr_input = $('<input>')
    .attr('type', 'number')
    .attr('label', 'Total Hours')
    .attr('name', 'jform[total_hrs_' + dayCounter + ']')
    .attr('id', 'jform_total_hrs_' + dayCounter )
    .attr('readonly', 'true')
    .attr('class', 'inputbox80 total_hrs');   


    var total_input = $('<input>')
    .attr('type', 'number')
    .attr('label', 'Total')
    .attr('name', 'jform[total_' + dayCounter + ']')
    .attr('id', 'jform[total_' + dayCounter + ']')
    .attr('class', 'inputbox80 total'); 
        
trow.append($('<td>').append(visit_input));
trow.append($('<td>').append(days_input));
trow.append($('<td>').append(hours_input));
trow.append($('<td>').append(concept_input));
trow.append($('<td>').append(total_hr_input));
trow.append($('<td>').append(rate_input));
trow.append($('<td>').append(total_input));

trow.appendTo($('#days_Table > tbody ')).eq(dayCounter).after();

return true;      
}