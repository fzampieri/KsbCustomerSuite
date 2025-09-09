
<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 


<script type="text/javascript" src="https://unpkg.com/tabulator-tables@4.9.3/dist/js/tabulator.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.13.4/underscore-min.js" integrity="sha512-uLKRd6hCNYAENFn2h7w0p5hrUAz21bAu/85eqSqmQ1Y565lFInwRga9Lgk+QAAR9QvNfSlZjnEb+HHfzkAC/8Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<link rel="stylesheet" type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/3.5.0/css/bootstrap/tabulator_bootstrap.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js" integrity="sha512-L0Shl7nXXzIlBSUUPpxrokqq4ojqgZFQczTYlGjzONGTDAcLremjwaWv5A+EDLnxhQzY5xUZPWLOLqYRkY0Cbw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/helpers.min.js" integrity="sha512-JG3S/EICkp8Lx9YhtIpzAVJ55WGnxT3T6bfiXYbjPRUoN9yu+ZM+wVLDsI/L2BWRiKjw/67d+/APw/CDn+Lm0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js" integrity="sha512-CQBWl4fJHWbryGE+Pc7UAxWMUMNMWzWxF4SQo9CgkJIN1kx6djDQZjh3Y8SZ1d+6I+1zze6Z7kHXO7q3UyZAWw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<?php
    
    $homeHours = $this->homeHoursBreakdown;
    $totalHoursOffice = array_sum($homeHours[0]);
    $totalHoursPto = array_sum($homeHours[1]);
    $totalHoursHoliday = array_sum($homeHours[2]);

?>
<h1>Office Filtered</h1>

<p id="msgbox" style="color: darkred; margin: 25px;"></p>

<div class="full-table-container">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-7">
                <div style="margin-top: 20px; margin-bottom:10px">
                <button class="btn" id="export-btn" style="float:right">Export Results</button>
                </div>
                <div class="loader" style="margin:auto; margin-top:10px;" hidden></div>
                    <table id="officeTable" class="table-striped table-borderless"></table>     
            </div>   
            <div class="profit-table-container col-lg-5 justify-content-center" style="display:flex; flex-direction: column;">
                <h3 class="text-center"> Non Billable Hours Breakdown </h3>
                <table id="hoursTable" class="table-md table-bordered table-hover table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-center">Month</th>
                            <th class="text-center">Sum of OFFICE</th>
                            <th class="text-center">Sum of PTO</th>
                            <th class="text-center">Sum of HOLIDAY</th>
                        </tr>
                    </thead>
                    <tbody style="text-align:center;">
                    <tr>
                        <td class="text-right"><b>JAN</b></td>
                        <td><?php echo $homeHours[0]['Jan']; ?></td>
                        <td><?php echo $homeHours[1]['Jan'] ;?></td>
                        <td><?php echo $homeHours[2]['Jan'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>FEB</b></td>
                        <td><?php echo $homeHours[0]['Feb']; ?></td>
                        <td><?php echo $homeHours[1]['Feb'] ;?></td>
                        <td><?php echo $homeHours[2]['Feb'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>MAR</b></td>
                        <td><?php echo $homeHours[0]['Mar']; ?></td>
                        <td><?php echo $homeHours[1]['Mar'] ;?></td>
                        <td><?php echo $homeHours[2]['Mar'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>APR</b></td>
                        <td><?php echo $homeHours[0]['Apr']; ?></td>
                        <td><?php echo $homeHours[1]['Apr'] ;?></td>
                        <td><?php echo $homeHours[2]['Apr'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>MAY</b></td>
                        <td><?php echo $homeHours[0]['May']; ?></td>
                        <td><?php echo $homeHours[1]['May'] ;?></td>
                        <td><?php echo $homeHours[2]['May'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>JUN</b></td>
                        <td><?php echo $homeHours[0]['Jun']; ?></td>
                        <td><?php echo $homeHours[1]['Jun'] ;?></td>
                        <td><?php echo $homeHours[2]['Jun'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>JUL</b></td>
                        <td><?php echo $homeHours[0]['Jul']; ?></td>
                        <td><?php echo $homeHours[1]['Jul'] ;?></td>
                        <td><?php echo $homeHours[2]['Jul'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>AUG</b></td>
                        <td><?php echo $homeHours[0]['Aug']; ?></td>
                        <td><?php echo $homeHours[1]['Aug'] ;?></td>
                        <td><?php echo $homeHours[2]['Aug'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>SEP</b></td>
                        <td><?php echo $homeHours[0]['Sep']; ?></td>
                        <td><?php echo $homeHours[1]['Sep'] ;?></td>
                        <td><?php echo $homeHours[2]['Sep'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>OCT</b></td>
                        <td><?php echo $homeHours[0]['Oct']; ?></td>
                        <td><?php echo $homeHours[1]['Oct'] ;?></td>
                        <td><?php echo $homeHours[2]['Oct'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>NOV</b></td>
                        <td><?php echo $homeHours[0]['Nov']; ?></td>
                        <td><?php echo $homeHours[1]['Nov'] ;?></td>
                        <td><?php echo $homeHours[2]['Nov'] ;?></td>
                    </tr>
                    <tr>
                        <td class="text-right"><b>DEC</b></td>
                        <td><?php echo $homeHours[0]['Dec']; ?></td>
                        <td><?php echo $homeHours[1]['Dec'] ;?></td>
                        <td><?php echo $homeHours[2]['Dec'] ;?></td>
                    </tr>             
                    <tr>
                        <td class="text-right"><b>Grand Total</b></td>
                        <td><?php echo $totalHoursOffice; ?></td>
                        <td><?php echo $totalHoursPto; ?></td>
                        <td><?php echo $totalHoursHoliday;?></td>
                    </tr>
                    </tbody>
                </table>

            </div>
        </div>
            <div>
                <canvas id="chartData" width="300" height="350" ></canvas>
            </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>


<script>

function float_accessor(value,data,type,params,column)
{
    return Number(value);
}

var table;
jQuery(document).ready(function(){

    table = new Tabulator('#officeTable',{
        height: '85%',
        width: '93%',
        layout: "fitColumns",
        columnHeaderVertAlign: "bottom",
        placeholder: "No Data Available",
        columns:[
            {title: "Month", field:"month_name", headerFilter:true, headerSort:true, width:83},
            {title: "Week", field:"week", headerFilter:true, headerSort:true, width:95},
            {title: "FSE", field:"fse", headerFilter:true, headerSort:true, width:78},
            {title: "Office", field:"office", width:84},
            {title: "PTO", field:"pto", width:75},
            {title: "Holiday", field:"holiday", width:96},
            {title: "Job Order", field:"job_num", headerFilter:true, width:113},
            {title: "Cost Center", field:"cost_center", headerFilter:true, width:124}
        ],
        pagination:"local",
        paginationSize:7,
        dataTree: true,
        ajaxURL: "<?php echo (JRoute::_('index.php?option=com_ksbcomponent&task=Capacity.getOfficeDashboardFiltered&format=json')); ?>",
        ajaxResponse:function(url,params,response){
            return response.data
        },
        ajaxError:function(error){
            console.log(error);
            error.json().then(function(data){
                Joomla.renderMessages({error:[data.message]});
            });
        },
        tooltips: true,
    });

});

document.getElementById("export-btn").addEventListener("click", function(e){
    const d = new Date();
    const filename = `OfficeFiltered_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;
    table.download("xlsx",filename,{sheetName:"Office Filtered"});
});

var homeHours = <?php echo json_encode($homeHours);?>;

console.log(homeHours);

labelOne = homeHours[0]['hours_type']
labelTwo = homeHours[1]['hours_type']
labelThree = homeHours[2]['hours_type']

delete homeHours[0].hours_type;
delete homeHours[1].hours_type;
delete homeHours[2].hours_type;

chart = new Chart(document.getElementById("chartData"),{
    type: 'bar',
    data:{
        datasets:[
            {
                label: labelOne,
                data: homeHours[0],
                backgroundColor: [
                'rgb(54, 162, 235)'
                ]
            },            
            {
                label: labelTwo,
                data: homeHours[1],
                backgroundColor: [
                'rgb(255, 159, 64)'
                ]
            },
            {
                label: labelThree,
                data: homeHours[2],
                backgroundColor: [
                'rgb(255, 99, 132)'
                ]
            }
        ]
    },
    options:
    {
        responsive: true,
        maintainAspectRatio: false,
        plugins:{
            legend: {
                position: 'top',
            },
            title:{
                display: true,
                text: "OFFICE VS PTO VS HOLIDAY HOURS"
            }
        }   
    }
});

</script>