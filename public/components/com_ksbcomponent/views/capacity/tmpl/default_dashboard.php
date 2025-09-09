<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js" integrity="sha512-L0Shl7nXXzIlBSUUPpxrokqq4ojqgZFQczTYlGjzONGTDAcLremjwaWv5A+EDLnxhQzY5xUZPWLOLqYRkY0Cbw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/helpers.min.js" integrity="sha512-JG3S/EICkp8Lx9YhtIpzAVJ55WGnxT3T6bfiXYbjPRUoN9yu+ZM+wVLDsI/L2BWRiKjw/67d+/APw/CDn+Lm0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js" integrity="sha512-CQBWl4fJHWbryGE+Pc7UAxWMUMNMWzWxF4SQo9CgkJIN1kx6djDQZjh3Y8SZ1d+6I+1zze6Z7kHXO7q3UyZAWw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<?php 
$profitsByRate = $this->profitsByRate[0];
$profitsByCode = $this->profitsByCode[0];
$billableHomeHours = $this->billableHomeHours[0];
$yearsComparison = $this->yearsComparison;
$billableBreakdown = $this->billableBreakdown[0];

?>
<div class="row">
    <div class=" col-lg-6 chart-container">
        <canvas id="profitsByRate" width="300" height="350" ></canvas>
    </div>

    <div class="col-lg-6 chart-container">
        <canvas id="profitsByCode" width="300" height="350"></canvas>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 chart-container"> 
        <canvas id="billableHomeHours" width="300" height="350"></canvas>
    </div>

    <div class="col-lg-6 chart-container"> 
        <canvas id="billableBreakdown" width="300" height="350"></canvas>
    </div>
</div>
<div>
    <canvas id="yearsComparison" width="300" height="350"></canvas>
</div>

<script>
var profitsByRate = <?php echo json_encode($profitsByRate);?>;
var profitsByCode = <?php echo json_encode($profitsByCode);?>;
var billableHomeHours = <?php echo json_encode($billableHomeHours);?>;
var yearsComparison = <?php echo json_encode($yearsComparison);?>;
var billableBreakdown = <?php echo json_encode($billableBreakdown);?>;


const dataProfitsByRate = {
  datasets: [{
    data: profitsByRate,
    backgroundColor: [
      'rgba(255, 99, 132, 0.2)',
      'rgba(255, 159, 64, 0.2)',
      'rgba(255, 205, 86, 0.2)'
    ],
    borderColor: [
      'rgb(255, 99, 132)',
      'rgb(255, 159, 64)',
      'rgb(255, 205, 86)'
    ],
    borderWidth: 1
  }]
};
chartProfitsByRate = new Chart(document.getElementById('profitsByRate'),
{
        type: 'bar',
        data: dataProfitsByRate,
        options: {
            scales: {
            y: {
                beginAtZero: true
            }
            },
            responsive: true,
            maintainAspectRatio:false,
            plugins:{
                legend:{
                    display: false,
                    positions: 'bottom',
                },
                title:{
                    display:true,
                    text: "Profits By Rates"
                }
            }

        },
});

const dataProfitsByCode = {
  datasets: [{
    data: profitsByCode,
    backgroundColor: [
      'rgba(75, 192, 192, 0.2)',
      'rgba(54, 162, 235, 0.2)',
      'rgba(153, 102, 255, 0.2)'
    ],
    borderColor: [
      'rgb(75, 192, 192)',
      'rgb(54, 162, 235)',
      'rgb(153, 102, 255)'
    ],
    borderWidth: 1
  }]
};
chartProfitsByRate = new Chart(document.getElementById('profitsByCode'),
{
        type: 'bar',
        data: dataProfitsByCode,
        options: {
            scales: {
            y: {
                beginAtZero: true
            }
            },
            responsive: true,
            maintainAspectRatio:false,
            plugins:{
                legend:{
                    display: false,
                    positions: 'bottom',
                },
                title:{
                    display:true,
                    text: "Profits By Code"
                }
            }

        },
});



var billableData = [billableHomeHours['job_hrs'], billableHomeHours['home_hrs']]

const dataBillableHomeHours = {
  labels: ['Billable Hours','Home Hours'],
  datasets: [{
    label: 'Hours',
    data: billableData,
    backgroundColor: [
      'rgb(255, 99, 132, 0.2)',
      'rgb(54, 162, 235, 0.2)'
    ],
    borderColor:[
        'rgb(255, 99, 132)',
        'rgb(54,162,235)'
    ],
    hoverOffset: 4
  }]
};

chartBillableHours = new Chart(document.getElementById('billableHomeHours'),
{
    type: 'pie',
    data: dataBillableHomeHours,
    options: {
        responsive: true,
        maintainAspectRatio:false,
        plugins:{
            legend:{
                positions: 'bottom',
            },
            title:{
                display:true,
                text: "Billable Vs Home Hours"
            }
        }
    }
});

var billableDataBreakdown = [billableBreakdown['reg_hrs'], billableBreakdown['ot_hrs'], billableBreakdown['prem_hrs']]

const dataBillableBreakdown = {
  labels: ['Regular Hours','Overtime Hours', 'Premium Hours'],
  datasets: [{
    label: 'Hours',
    data: billableDataBreakdown,
    backgroundColor: [
      'rgba(255, 99, 132, 0.2)',
      'rgba(54, 162, 235, 0.2)',
      'rgba(153, 102, 255, 0.2)'
    ],
    borderColor:[
        'rgb(255, 99, 132)',
        'rgb(54,162,235)',
        'rgb(153,102,255)'
    ],
    hoverOffset: 4
  }]
};

chartBillableHours = new Chart(document.getElementById('billableBreakdown'),
{
    type: 'pie',
    data: dataBillableBreakdown,
    options: {
        responsive: true,
        maintainAspectRatio:false,
        plugins:{
            legend:{
                positions: 'bottom',
            },
            title:{
                display:true,
                text: "Billable Hours Breakdown"
            }
        }
    }
});

const yearsComparisonOne = yearsComparison[0];
const yearsComparisonTwo = yearsComparison[1];
const yearOne = yearsComparison[0]['year']
const yearTwo = yearsComparison[1]['year']

delete yearsComparisonOne.year
delete yearsComparisonTwo.year

const dataYearsComparison = {
  datasets: [
    {
    label: yearOne,
    data: yearsComparisonOne,
    fill: false,
    borderColor: 'rgb(75, 192, 192)',
    tension: 0.1
   },
   {
    label: yearTwo,
    data: yearsComparisonTwo,
    fill: false,
    borderColor: 'rgb(255, 159, 64)',
    tension: 0.1
   }
 ]
};

chartYearsComparison = new Chart(document.getElementById('yearsComparison'),
{
    type: 'line',
    data: dataYearsComparison,
    options: {
        responsive: true,
        maintainAspectRatio:false,
        plugins:{
            legend:{
                positions: 'bottom',
            },
            title:{
                display:true,
                text: "Years Comparison Total Profits Per Month"
            }
        }
    }
    
});

</script>