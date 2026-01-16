<?php
session_start();
require_once("../db/databaseConnection.php");
include("php_operation/sessioncheck.php");


 
?>
<!DOCTYPE html>
<html lang="en">
  
<?php include 'components/links_reports.php'; ?>


<body >
<div>
   <?php include 'components/navbar_payment.php'; ?> 
 
  <div class="content"> 
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Reports</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="reports.php">Reports</a></li> 
            </ol>
          </div> 
        </div> 
      </div> 
    </div>
     
      <div class="content">
        <div class="container-fluid">
        <?php include('components/cards.php');?>
          <div class="row">
              <div class="col-md-6">
                  <div class="card">
                      <div class="card-body">
                      <figure class="highcharts-figure">
                        <div id="barchart1"></div>
                      </figure>
                      </div>
                  </div>

              </div>
              <div class="col-md-6">
                  <div class="card">
                      <div class="card-body">
                      <figure class="highcharts-figure">
                        <div id="linechart1"></div>
                      </figure>

                      </div>
                  </div>
              </div>

          </div>
            
       
               <!-- row-->
          </div>
            <div class="row">
             
            <div class="col-md-6">
            <div class="card">
              <div class="card-body">
              <h5 id="customHeaderFont">Top Scholarship with No. of Applicants</h5>
                   <br> 
              <table class="table table-bordered table-hover table-sm"  > 
                    <thead>
                      <tr>
                        <th>Scholarship</th>
                        <th>Applied</th>
                        <th>Approved</th>
                      </tr>
                    </thead>
                    <tbody> 
                    <tr>
                        <td>Scholarship on Tertiary Education Program</td>
                        <td>1,450</th>
                        <td>923</td>
                    </tr>
                    <tr>
                        <td>Special Educational Assistance Program</td>
                        <td>2,521</th>
                        <td>450</td>
                    </tr>
                    <tr>
                        <td>Financial Assistance Program for Lumad</td>
                        <td>1,211</th>
                        <td>512</td>
                    </tr>
                    <tr>
                        <td>Medical Educational Assistance Program</td>
                        <td>231</th>
                        <td>105</td>
                    </tr>
                    <tr>
                        <td>Law Education Assistance Program</td>
                        <td>182</th>
                        <td>79</td>
                    </tr>
                    <tr>
                        <td>Technical and Vocational Skills Training Program</td>
                        <td>1,495</th>
                        <td>759</td>
                    </tr>
                    
                    <tr>
                        <td>Financial Assistance for Bombing Victims and Dependents</td>
                        <td>500</th>
                        <td>450</td>
                    </tr>
                    
                    <tr>
                        <td>Financial Assistance for PWD</td>
                        <td>3,009</th>
                        <td>1,280</td>
                    </tr>
                    <tr>
                        <td>Educational Assistance Program Assistance to Scholars of Foreign School</td>
                        <td>50</th>
                        <td>10</td>
                    </tr>
                    
                    </tbody>
                  </table>
           
              </div>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
        <div class="col-md-6">
                  <div class="card">
                      <div class="card-body">
                      <figure class="highcharts-figure">
                        <div id="piechart1"></div>
                      </figure>

                      </div>
                  </div>
              </div>
               <!-- row-->
            </div>

            <div class="row">
              <div class="col-md-8">
                  <div class="card">
                      <div class="card-body">
                      <div id="googleMap" style="width:100%;height:500px;"></div>
                   
                      </div>
                  </div>

              </div>
         
              <div class="col-md-4">
                  <div class="card">
                      <div class="card-body">
                        <h5 id="customHeaderFont">Top Barangays with No. of Applicants</h5>
                        <br>
                      <table class="table table-bordered table-hover"  > 
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Barangay</th>
                        <th>No. of Applicants</th>
                      </tr>
                    </thead>
                    <tbody> 
                    <tr>
                        <td>1</td>
                        <td>Buhangin Proper</th>
                        <td>9,000</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Agdao</th>
                        <td>7,500</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Lasang</th>
                        <td>3,200</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Tibungco</th>
                        <td>3,200</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Panacan</th>
                        <td>3,200</td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>Maa</th>
                        <td>1,300</td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td>Matina</th>
                        <td>1,000</td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td>Sasa</th>
                        <td>800</td>
                    </tr>
                   
                    
                    </tbody>
                  </table>
                  
                      </div>
                  </div>

              </div>
         

          </div>

            
            <!-- container-fluid--> 
            <?php include 'components/modal_news.php'; ?>
          </div>
           <!-- content-->
        </div>
      </div>
    </div>
  
  <?php include 'components/footer_payment.php'; ?>
  <?php include 'components/aside.php'; ?>

</div>
<!-- ./wrapper -->
<script src="dist/chart/highcharts.js"></script>
<script src="dist/chart/modules/data.js"></script>
<script src="dist/chart/modules/drilldown.js"></script>
<script src="dist/chart/modules/exporting.js"></script>
<script src="dist/chart/modules/export-data.js"></script>
<script src="dist/chart/modules/accessibility.js"></script>

<?php include 'components/scripts.php'; ?>

<script> 
showBarChart1();
showLineChart1();
showPieChart1();
function showBarChart1(){
  Highcharts.chart('barchart1', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Number of Applicants per Scholarship'
    },
    subtitle: {
        text:
            'Source: <a target="_blank" ' +
            'href="index.php">List of Applicants</a>',
    },
    xAxis: {
        categories: ['STEP', 'SEAP', 'FAPL', 'MEAP', 'LEAP', 'TVSTP', 'FABVP', 'FAP', 'EAPASFS'],
        crosshair: true,
        accessibility: {
            description: 'Scholarship'
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Number of Applicants'
        },
        
    },
    tooltip: {
        valueSuffix: ' applicants',
        crosshairs: true,
        shared: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [
        {
            name: 'Pending', 
            data: [406, 260, 1070, 683, 275, 145,1000,800,320]
        },
        {
            name: 'Approved',
            data: [260, 107, 406, 320, 80, 145,1000,800,270]
        },
        {
            name: 'Disapproved',
            color: 'red',
            data: [500, 100, 250, 10, 5, 1000,500,10,100]
        } 
    ]
});

}
 
function showLineChart1(){
  Highcharts.chart('linechart1', {
    chart: {
        type: 'spline'
    },
    title: {
        text: 'Applicants per Month as of 2024'
        
    },
    subtitle: {
        text: 'Source: ' +
            '<a href="index.php" ' +
            'target="_blank">List of Applicants</a>'
    },
    xAxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        accessibility: {
            description: 'Months of the year'
        }
    },
    yAxis: {
        title: {
            text: 'Number of Applicants'
        },
    },
    tooltip: {
        crosshairs: true,
        shared: true
    },
    plotOptions: {
        spline: {
            marker: {
                radius: 4,
                lineColor: '#666666',
                lineWidth: 1
            }
        }
    },
    series: [{
        name: 'Applied',
        marker: {
            symbol: 'circle'
        },
        data: [5.2, 5.7, 8.7, 13.9, 18.2, 21.4, 25.0, 22.8, 17.5, 12.1, 7.6,9.0]

    }, {
        name: 'Approved',
        marker: {
            symbol: 'diamond'
        },
        data: [1.5, 1.6, 3.3, 5.9, 10.5, 13.5, 14.5, 14.4, 11.5, 8.7, 4.7, 2.6]
    }]
});
  

}
 
function showPieChart1(){
  Highcharts.chart('piechart1', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Percentage of Applicants per District',
    },
    subtitle: {
        text: 'Source: <a href="index.php" target="_blank">List of Applicants</a>',
        align: 'left'
    },

    accessibility: {
        announceNewData: {
            enabled: true
        },
        point: {
            valueSuffix: '%'
        }
    },

    plotOptions: {
        series: {
            borderRadius: 5,
            dataLabels: [{
                enabled: true,
                distance: 15,
                format: '{point.name}'
            }, {
                enabled: true,
                distance: '-30%',
                filter: {
                    property: 'percentage',
                    operator: '>',
                    value: 5
                },
                format: '{point.y:.1f}%',
                style: {
                    fontSize: '0.9em',
                    textOutline: 'none'
                }
            }]
        }
    },

    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> of total<br/>'
    },

    series: [
        {
            name: 'District',
            colorByPoint: true,
            data: [
                {
                    name: 'District 1',
                    y: 30.5,
                    drilldown: 'District 1'
                },
                {
                    name: 'District 2',
                    y: 50.5,
                    drilldown: 'District 2'
                },
                {
                    name: 'District 3',
                    y: 19.0,
                    drilldown: 'District 3'
                }  
            ]
        }
    ],
    drilldown: {
        series: [
            {
                name: 'District 1',
                id: 'District 1',
                data: [
                    [
                        'Bago Aplaya',
                        20
                    ],
                    [
                        'Bago Gallera',
                        30
                    ],
                    [
                        'Baliok',
                        10
                    ],
                    [
                        'Barangay 1-A',
                        15
                    ],
                    [
                        'Barangay 10-A',
                        35
                    ]
                ]
            },
            {
                name: 'District 2',
                id: 'District 2',
                data: [
                    [
                        'Acacia',
                        20
                    ],
                    [
                        'Agdao Proper',
                        10
                    ],
                    [
                        'Lasang',
                        10
                    ],
                    [
                        'Buhangin Proper',
                        30
                    ],
                    [
                        'Bunawan Proper',
                        30
                    ]
                ]
            },
            {
                name: 'District 3',
                id: 'District 3',
                data: [
                    [
                        'Alambre',
                         30
                    ],
                    [
                        'Angalan',
                        50
                    ],
                    [
                        'Atan Awe',
                        20
                    ]
                ]
            },
            {
                name: 'Firefox',
                id: 'Firefox',
                data: [
                    [
                        'v96.0',
                        4.17
                    ],
                    [
                        'v95.0',
                        3.33
                    ],
                    [
                        'v94.0',
                        0.11
                    ],
                    [
                        'v91.0',
                        0.23
                    ],
                    [
                        'v78.0',
                        0.16
                    ],
                    [
                        'v52.0',
                        0.15
                    ]
                ]
            }
        ]
    }
});

}
getCardInfo();
function getCardInfo(){ 
var data = {'display': "card"};

$.ajax({
     type: "POST",
     url: "php_operation/cardcode.php",
     data: data,
     dataType: 'JSON',
     success:  function(response){
      var len = response.length;
      console.log(response);
      for(var i=0; i<len; i++){  
        var total_new = response[i].total_new;
        var tot_applicants = response[i].tot_applicants;
        var tot_scholars = response[i].tot_scholars;
        var tot_schools = response[i].tot_schools;
        var tot_alumni = response[i].tot_alumni;
        var total_archive = response[i].total_archive;
        $('#total_new').text(total_new);
        $('#tot_applicants').text(tot_applicants);
        $('#tot_scholars').text(tot_scholars);
        $('#tot_schools').text(tot_schools);    
        $('#tot_alumni').text(tot_alumni);
        $('#total_archive').text(total_archive);
      
         
      }      
  
      }

      });
    }
 
 
</script>
 </body>
</html>
