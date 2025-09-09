<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.3.3/chart.min.js" integrity="sha512-fMPPLjF/Xr7Ga0679WgtqoSyfUoQgdt8IIxJymStR5zV3Fyb6B3u/8DcaZ6R6sXexk5Z64bCgo2TYyn760EdcQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js" integrity="sha512-SIMGYRUjwY8+gKg7nn9EItdD8LCADSDfJNutF9TPrvEo86sQmFMh6MyralfIyhADlajSxqc7G0gs7+MwWF/ogQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/helpers.min.js" integrity="sha512-JG3S/EICkp8Lx9YhtIpzAVJ55WGnxT3T6bfiXYbjPRUoN9yu+ZM+wVLDsI/L2BWRiKjw/67d+/APw/CDn+Lm0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<style>

    
/* The side navigation menu */
.full-chart-container {
  width: auto;
  position: fixed;
  min-height: 500px;
  overflow: auto;
  display:flex;
 

}

/* Sidebar links */
.full-chart-container a {
  display: block;
  color: black;
  padding: 16px;
  text-decoration: none;
  transition: all 0.3s ease;
}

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
        width:90%;
        margin:auto;
        height: auto;
        border:solid 1px black;
        margin-bottom:10px;

    }

</style>

<div class="sidebar">

    <div class="chart-container">
        <canvas id="utilizationChart"></canvas>
    </div>
    <div class="chart-container">
        <canvas id="pieChart"></canvas>
    </div>
    <div class="chart-container">
        <canvas id="hoursChart"></canvas>
    </div>
</div>
    
<script>
    
    (async function()
        {
            const data = [
                {emp:"AALE", pto:10, holiday:30},
                {emp:"ITOR", pto:20, holiday:5},
               
            ];
    
            new Chart(
                document.getElementById('hoursChart'),
                {
       
    
    
    
                    type: 'bar',
                    data: {
                            labels: data.map(row=>row.emp),
                            datasets: [
                                {
                                    label: 'PTO Hours',
                                    data: data.map(row => row.pto)
                                },
                                {
                                    label: 'Holiday Hours',
                                    data: data.map(row=> row.holiday)
                                }
                                ,
                                {
                                    label: 'Office Hours',
                                    data: data.map(row=> row.holiday)
                                }
                                ,
                                {
                                    label: 'Billable Hours',
                                    data: data.map(row=> row.holiday)
                                }
                
                            ]
                         },
                         options: 
                         {
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'PTO, HOLIDAY, OFFICE, BILLABLE HOURS (INSERT CURENT MONTH YEAR)'
                                },
                                legend: {
                                    display: true,
                                    position:'bottom'
                                }
                             }
                         }
                    }
            );
    
    
            
            const utilizationData = [
                {emp:"AALE", pto:10, holiday:30},
                {emp:"ITOR", pto:20, holiday:5},
               
            ];
    
    
            new Chart(
                document.getElementById('utilizationChart'),
                {
    
    
                    type: 'bar',
                    data: {
                            labels: utilizationData.map(row=>row.emp),
                            datasets: [
                                {
                                    label: 'Bill UT Target',
                                    data: utilizationData.map(row => row.pto)
                                },
                                {
                                    label: 'Billable UT',
                                    data: utilizationData.map(row=> row.holiday)
                                }
                                
                
                            ]
                         },
                         options: 
                         {
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'BILLABLE UT TARGET VS BILLABLE UT REAL (INSERT CURENT MONTH YEAR)'
                                },
                                    position:'bottom'
                                }
                             }
                            }
                
            );
    
            new Chart(
                document.getElementById('pieChart'),
                {
    
                    type: 'pie',
                    data:{
                        labels: [
                            'ITOR',
                            'AALE',
                            'DGEE'
                        ],
                        datasets: [{
                            label: 'PTO Hours',
                            data: [300, 50, 100],
                            backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                            'rgb(255, 205, 86)'
                            ],
                            hoverOffset: 4
                        },
                        {
    
                    
                            label: 'Holiday Hours',
                            data:[10, 50, 320],
                            backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                            'rgb(255, 205, 86)'
                            ],
                            hoverOffset: 4
                    },
                    {
    
                                            
                            label: 'Office Hours',
                            data:[1, 50, 30],
                            backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                            'rgb(255, 205, 86)'
                            ],
                            hoverOffset: 4
                            },
    
                            {
    
                    
                        label: 'Billable Hours',
                        data:[100, 0, 30],
                        backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)'
                        ],
                        hoverOffset: 4
                        },
                
                ]
                     
                        
                    }
    
                }
                );
    
        
    
    
        
    
        })(); //eof
    
    </script>
    