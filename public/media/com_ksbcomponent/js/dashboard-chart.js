
var chart
jQuery(document).ready(function(){

    var filteredTotal = parseFloat(chartData["tot_prof_filtered"]);
    var chartTotal = parseFloat(chartData["tot_prof"]) - filteredTotal;

    var pieData = [filteredTotal, chartTotal];
        

     chart = new Chart(
        document.getElementById('chartData'),
        {
        type: 'pie',
        data:{
            labels:[filtered_label, 'Remaining Divisions Total'],
            datasets:[
                {
                    label: 'dataset 1',
                    data: pieData
                }
                ]
        },
        options:
        {
            responsive: false,
            maintainAspectRatio: false,
            plugins:{
                legend: {
                    position: 'top',
                },
                title:{
                    display: true,
                    text: chartTitle
                }
            }
        }
    });

});

function updateProfitTableValues(totalsData)
{
    var reg_hrs = totalsData['reg_hrs'];
    var ot_hrs = totalsData['ot_hrs'];
    var prem_hrs = totalsData['prem_hrs'];
    var reg_total = totalsData['reg_total'];
    var ot_total = totalsData['ot_total'];
    var prem_total = totalsData['prem_total'];
    var total = totalsData['filtered_total'];
      
    //set the values 
    $("#reg_hrs").text(reg_hrs.toFixed(2));
    $("#ot_hrs").text(ot_hrs.toFixed(2));
    $("#prem_hrs").text(prem_hrs.toFixed(2));

    $("#reg_prof").text('$' + reg_total.toLocaleString('USD'));
    $("#ot_prof").text('$' + ot_total.toLocaleString('USD'));
    $("#prem_prof").text('$' + prem_total.toLocaleString('USD'));

    $("#tot_prof").text('$' + total.toLocaleString('USD'));
}

function updateChartValues(totalsData)
{
    var newData = [totalsData['filtered_total'], totalsData['total']];
    chart.data.datasets[0].data = newData;
    chart.update();
}

function calculateFilteredTotals(tableData)
{
    var reg_hrs = 0;
    var ot_hrs = 0;
    var prem_hrs = 0;

    for(let row of tableData)
    {
        reg_hrs += parseFloat(row['reg_hrs']);
        ot_hrs += parseFloat(row['ot_hrs']);
        prem_hrs += parseFloat(row['prem_hrs']);        
    }

    var reg_total = reg_hrs * parseFloat(profitData["rate_reg"]);
    var ot_total = ot_hrs * parseFloat(profitData["rate_ot"]);
    var prem_total = prem_hrs * parseFloat(profitData["rate_prem"]);

    var total = reg_total + ot_total + prem_total;

    var totals = {
        "reg_hrs": reg_hrs,
        "ot_hrs": ot_hrs,
        "prem_hrs": prem_hrs,
        "reg_total": reg_total,
        "ot_total": ot_total,
        "prem_total": prem_total,
        "filtered_total": total,
        "total": parseFloat(chartData['tot_prof'])
    };

    return totals;

}