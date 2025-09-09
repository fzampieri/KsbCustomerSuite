<script type="text/javascript" src="https://oss.sheetjs.com/sheetjs/xlsx.full.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.3.3/chart.min.js" integrity="sha512-fMPPLjF/Xr7Ga0679WgtqoSyfUoQgdt8IIxJymStR5zV3Fyb6B3u/8DcaZ6R6sXexk5Z64bCgo2TYyn760EdcQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js" integrity="sha512-SIMGYRUjwY8+gKg7nn9EItdD8LCADSDfJNutF9TPrvEo86sQmFMh6MyralfIyhADlajSxqc7G0gs7+MwWF/ogQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/helpers.min.js" integrity="sha512-JG3S/EICkp8Lx9YhtIpzAVJ55WGnxT3T6bfiXYbjPRUoN9yu+ZM+wVLDsI/L2BWRiKjw/67d+/APw/CDn+Lm0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<style>

    


/* Active/current link */
.full-chart-container a.active {
  background-color: #04AA6D;
  color: white;
}

/* Links on mouse-over */
.full-chart-container a:hover:not(.active) {
  background-color: #555;
  color: white;
}

/* Page content. The value of the margin-left property should match the value of the sidebar's width property */

/* On screens that are less than 700px wide, make the sidebar into a topbar */
@media screen and (max-width: 700px) {
  .full-chart-container {
    width: 25%;
    height: 90%;
    position: relative;
  }
  .full-chart-container a {float: left;}
  div.content {margin-left: 0;}
}

/* On screens that are less than 400px, display the bar vertically, instead of horizontally */
@media screen and (max-width: 400px) {
  .full-chart-container a {
    text-align: center;
    float: none;
  }
}

    .chart-container{
        /* width:90%; */
        margin:auto;
        height: auto;
        border:solid 1px black;
        margin-bottom:10px;

    }

</style>


<?php 

    if(empty($officeutdata))
    {
        $officeutdata = [
                 ["fse" => "AALE", "pto" => "0", "holiday" => "0", "office_hrs" =>"0", "billable_hrs"=>"0", "total_hrs" => "0"]
                ,["fse" => "ACOV", "pto" => "0", "holiday" => "0", "office_hrs" =>"0", "billable_hrs"=>"0", "total_hrs" => "0"]
                ,["fse" => "DGEE", "pto" => "0", "holiday" => "0", "office_hrs" =>"0", "billable_hrs"=>"0", "total_hrs" => "0"]
                ,["fse" => "DHAD", "pto" => "0", "holiday" => "0", "office_hrs" =>"0", "billable_hrs"=>"0", "total_hrs" => "0"]
                ,["fse" => "ITOR", "pto" => "0", "holiday" => "0", "office_hrs" =>"0", "billable_hrs"=>"0", "total_hrs" => "0"]
                ,["fse" => "TOTALS", "pto" => "0", "holiday" => "0", "office_hrs" =>"0", "billable_hrs"=>"0", "total_hrs" => "0"]

        ];
    }

    if(empty($utdata))
    {
        $utdata = [
             ["fse" => "AALE", "billable_utilization" => "0", "bill_ut_target" => "0"]
            ,["fse" => "ACOV", "billable_utilization" => "0", "bill_ut_target" => "0"]
            ,["fse" => "DGEE", "billable_utilization" => "0", "bill_ut_target" => "0"]
            ,["fse" => "DHAD", "billable_utilization" => "0", "bill_ut_target" => "0"]
            ,["fse" => "ITOR", "billable_utilization" => "0", "bill_ut_target" => "0"]
        ];
    }

    if($isKpi)
    {
        $kpi_status = 'active';
        $ut_status = 'visually-hidden';
    }
    else
    {
        $kpi_status = 'visually-hidden';
        $ut_status = 'active';
    }

    
?>
<!-- <div style="margin-top: 20px; margin-bottom:10px;">
    <button class="btn" id="export-chart-btn" style="float:right; width:auto;">Export Results</button> 
</div> -->
<div class="row <?php echo $ut_status?>">
    <div class="chart-container col-sm-4" >
        <canvas id="utilizationChart" style="min-height:100% important!"></canvas>
    </div>
    <div class="chart-container col-sm-4">
        <canvas id="officeUtChart"></canvas>
    </div>
    
</div>
<div class="row <?php echo $kpi_status ?>">

    <div class="chart-container col-lg-8" >
        <canvas id="totalsKpiChart" style="min-height:100% important!"></canvas>
    </div>
    <div class="chart-container col-lg-8">
        <canvas id="targetsKpiChart"></canvas>
    </div>
    
</div>
    
<script>
    
    (async function()
        {
            var utData = <?php echo json_encode($utdata);?>;

            var officeUtData = <?php echo json_encode($officeutdata);?>

            var kpiData = <?php echo json_encode($kpidata);?>
    
            if(utData &&utData.length)
            {
                new Chart(
                    document.getElementById('utilizationChart'),
                    {
        
        
                        type: 'bar',
                        data: {
                                labels: utData.map(row=> row.legend_label),
                                datasets: [
                                    {
                                        label: 'Billable UT',
                                        data: utData.map(row=> row.billable_utilization)
                                    },
                                    {
                                        label: 'Bill UT Target',
                                        data: utData.map(row => row.bill_ut_target)
                                    }
                                
                                    
                    
                                ]
                            },
                            options: 
                            {
                                plugins: {
                                    title: {
                                        display: true,
                                        text: 'BILLABLE UT TARGET VS BILLABLE UT REAL <?php echo $range .' '. $year ?>'
                                    },
                                    legend:{
                                        position:'bottom'
                                    }
                                        
                                    }
                                }
                                }
                    
                );
            }

            if(officeUtData && officeUtData.length)
            {
                new Chart
                (
                    document.getElementById('officeUtChart'),
                    {
                        type: 'bar',
                        data: {
                                labels: officeUtData.map(row=> row.fse),
                                datasets: [
                                    {
                                        label: 'PTO HRS',
                                        data: officeUtData.map(row=> row.pto)
                                    },
                                    {
                                        label: 'HOLIDAY HRS',
                                        data: officeUtData.map(row => row.holiday)
                                    },
                                    {
                                        label: 'OFFICE HRS',
                                        data: officeUtData.map(row => row.office_hrs)
                                    },
                                    {
                                        label: 'BILLABLE HRS',
                                        data: officeUtData.map(row => row.billable_hrs)
                                    }

                                ]
                        },
                        options: 
                        {
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'PTO, HOLIDAY, OFFICE & BILLABLE HRS <?php echo $range .' '. $year ?>'
                                },
                                legend:{
                                    display:true,
                                    position:'bottom'
                                }
                                    
                            }
                        }
                    }
                    
                );
            }

            if(kpiData && kpiData.length)
            {
                new Chart
                (
                    document.getElementById('totalsKpiChart'),
                    {
                        type: 'line',
                        data: {
                                labels: ['JAN','FEB','MAR','APR','MAY','JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
                                datasets: [
                                    {
                                        label: 'TOTAL GROUP HOURS',
                                        data: kpiData[0]
                                    },
                                    {
                                        label: 'TOTAL TARGET HOURS (80%)',
                                        data: kpiData[1]
                                    }


                                ]
                        },
                        options: 
                        {
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'TOTAL GROUP HOURS VS TOTAL TARGET HOURS @ 80%'
                                },
                                legend:{
                                    display:true,
                                    position:'bottom'
                                }
                                    
                            }
                        }
                    }
                    
                );

                new Chart
                (
                    document.getElementById('targetsKpiChart'),
                    {
                        type: 'line',
                        data: {
                                labels: ['JAN','FEB','MAR','APR','MAY','JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
                                datasets: [
                                    {
                                        label: '% UTILIZATION (REAL)',
                                        data: kpiData[2]
                                    },
                                    {
                                        label: 'KPI TARGET (80%)',
                                        data: kpiData[3]
                                    },
                                    {
                                        label: '% ACCUMULATION',
                                        data: kpiData[4]
                                    },
                                    {
                                        label: '% PER MONTH',
                                        data: kpiData[5]
                                    },



                                ]
                        },
                        options: 
                        {
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'KPI TARGETS @ 80% VS UTILIZATION (REAL PER MONTH)'
                                },
                                legend:{
                                    display:true,
                                    position:'bottom'
                                }
                                    
                            }
                        }
                    }
                    
                );

            }

        
            // new Chart(
            //     document.getElementById('pieChart'),
            //     {
    
            //         type: 'pie',
            //         data:{
            //             labels: [
            //                 'ITOR',
            //                 'AALE',
            //                 'DGEE'
            //             ],
            //             datasets: [{
            //                 label: 'PTO Hours',
            //                 data: [300, 50, 100],
            //                 backgroundColor: [
            //                 'rgb(255, 99, 132)',
            //                 'rgb(54, 162, 235)',
            //                 'rgb(255, 205, 86)'
            //                 ],
            //                 hoverOffset: 4
            //             },
            //             {
    
                    
            //                 label: 'Holiday Hours',
            //                 data:[10, 50, 320],
            //                 backgroundColor: [
            //                 'rgb(255, 99, 132)',
            //                 'rgb(54, 162, 235)',
            //                 'rgb(255, 205, 86)'
            //                 ],
            //                 hoverOffset: 4
            //         },
            //         {
    
                                            
            //                 label: 'Office Hours',
            //                 data:[1, 50, 30],
            //                 backgroundColor: [
            //                 'rgb(255, 99, 132)',
            //                 'rgb(54, 162, 235)',
            //                 'rgb(255, 205, 86)'
            //                 ],
            //                 hoverOffset: 4
            //                 },
    
            //                 {
    
                    
            //             label: 'Billable Hours',
            //             data:[100, 0, 30],
            //             backgroundColor: [
            //             'rgb(255, 99, 132)',
            //             'rgb(54, 162, 235)',
            //             'rgb(255, 205, 86)'
            //             ],
            //             hoverOffset: 4
            //             },
                
            //     ]
                     
                        
            //         }
    
            //     }
            //     );
    
        
    
    
        
    
        })(); //eof

        // document.getElementById("export-chart-btn").addEventListener("click",function(e){
        //         const d = new Date();
            
        //         const isKPI = <?php json_encode($isKpi); ?>
                
            
        //         var filename;

        //         var workbook = XLSX.utils.book_new();
        //         if(isKPI)
        //         {
        //             var data = <?php json_encode($kpidata);?>
        //             var tabname = 'Chart Data'
        //             filename = `KPI_Chart_Utilization_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;
        //             worksheet = XLSX.utils.json_to_sheet(data);
        //             XLSX.utils.book_append_sheet(workbook,worksheet, tabname);
        //         }
        //         else
        //         {
        //             var utData = <?php echo json_encode($utdata);?>;
        //             var officeUtData = <?php echo json_encode($officeutdata);?>
        //             filename = `Utilization_Charts_${d.getFullYear()}-${d.getMonth()}-${d.getDate()}--${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;
        //             officeWorksheet = XLSX.utils.json_to_sheet(officeUtData);
        //             worksheet = XLSX.utils.json_to_sheet(utData);
        //             XLSX.utils.book_append_sheet(workbook, worksheet, 'Utilization_chart_data');
        //             XLSX.utils.book_append_sheet(workbook, officeWorksheet, 'Office_utilization_chart_data');
        //         }

        //         XLSX.writeFile(workbook, filename)
       
        
       
        //  });
    
    </script>
    