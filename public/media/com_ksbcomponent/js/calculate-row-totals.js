
function refreshTable(){
    //get current rate_type
    var rate_type = $('#jform_rate_type').val();
    //iterate through every row in the table 
    $("#days_Table").find('tr').each((index, tr) => {
        
        if(index > 0 )
        {
            trObject = $(tr);
            //getPayRate
            var pay_rate = getPayRate(trObject, index);
            //getRate
            var rate = getRate(pay_rate, rate_type);
            //setRate
            setRate(trObject, index, rate);
            //CalculateRowTotal 
            calculateRowTotal(trObject,rate, pay_rate);
        }
    });         
    calculateGrandTotal();
};

function calculateRowTotal(tr, rate, concept){

    var days = 0;
    var hours = 0;
    var total_hrs = 0;
    //get the days and hours for the changing row
    tr.find('input').each((index, input) => {
        if (index === 1) {
            days = parseFloat($(input).val());
        }
        if(index === 2) {
            hours = parseFloat($(input).val());
        }                
    });

    //determine the total_hrs and total value for the changing row
    if(concept.includes('equip'))
    {
        total_hrs = null;
        total = rate;
    }
    else 
    {
        total_hrs = days * hours;
        total = total_hrs * rate;
    }
    
    //set row totals
    tr.find('.total_hrs').val(total_hrs);
    tr.find('.total').val(total);
};

function calculateGrandTotal(){
    var totals = 0;
    var expenses = 0;
    //get the total from each row and add value for grand total
    $('.total').each((index,total) =>{                
        totals = totals + parseFloat($(total).val());
    });
   
    //get the current expenses value
    expenses = parseFloat($('#jform_expenses').val())
    //set grand_total value 
    $(`#jform_price`).val(totals + expenses);
};

function getRate(concept, rate_type){
    switch (concept) {
        case "travel_to_reg":
        case "lbr_reg":
        case "travel_from_reg":
            pay_rate = 'rate_reg';
            break;
        case "travel_to_ot":
        case "lbr_ot":
        case "travel_from_ot":
            pay_rate = 'rate_ot'; 
            break;
        case "travel_to_prem":
        case "lbr_prem":
        case "travel_from_prem":
            pay_rate = 'rate_prem';    
            break;
        case "rate_vib_equip":
        case "rate_vib_equip_2":
        case "rate_las_equip":
        case "rate_las_equip_2":
            pay_rate = concept;
            break;
        default:
            pay_rate = 'rate_reg';
        }

    var rate = parseFloat(allRates[rate_type][pay_rate]);
    return rate;

};

function setRate(tr, tableRowIndex, rate){    
        tr.find('#jform_rate_' + tableRowIndex).val(rate);
    
};

function getPayRate(tr, tableRowIndex){
    var concept = null 
        concept = tr.find('#jform_concept_' + tableRowIndex);
    return concept.val();
};