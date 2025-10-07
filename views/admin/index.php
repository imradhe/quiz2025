<?php
locked(['user','coordinator','moderator','admin']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
if(App::getUser()['status'] == 'pending'){
  require('views/admin/users/pending.php');
  exit;
}
?>

<!--Main Start-->
<style>
    .apexcharts-toolbar{
        display:none !important;
    }
</style>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h1 class="text-center mt-5"> <i class="bi bi-clock"></i> <span id="time"></span>
                <script>
                    function showTime(){
            var date = new Date()
            var h = date.getHours() 
            var m = date.getMinutes() 
            var s = date.getSeconds() 
            var session = "AM"
            
            if(h == 0){
                h = 12
            }
            
            if(h > 12){
                h = h - 12
                session = "PM"
            }
            
            h = (h < 10) ? "0" + h : h
            m = (m < 10) ? "0" + m : m
            s = (s < 10) ? "0" + s : s
            
            var time = h + ":" + m + " " + session
            document.querySelector("#time").innerText = time
            
            setTimeout(showTime, 1000)
            
        }

        showTime()
            </script>
    </h1>
    <?php 
        if(App::getUser()['role'] == 'admin' || App::getUser()['role'] == 'moderator'){
        ?>
    <div class="row justify-content-center mt-3 mx-0 px-0">
        <div id="chart2" class="col-md-6 col-lg-4 d-none d-md-block"></div>
        <div id="chart3" class="col-md-8 col-lg-4 d-none d-md-block"></div>
        <div id="chart1" class="col-md-6 col-lg-4 d-none d-md-block"></div>
    </div>
    <?php } ?>
    <div class="row m-5 justify-content-center">
    
    <?php 
        if(App::getUser()['role'] == 'admin'){
        ?>

                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card home-card border-dark shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="fs-small fw-bold text-dark text-uppercase mb-4">
                                                    All Users      
                                            </div>
                                            
                                        </div>
                                            <div class="col-auto">
                                                <i class="bi bi-people  fs-3 text-dark fw-lighter" style="color:#383838 !important;"></i>
                                            </div>
                                        </div>
                                        <a href="<?php echo route('admin/users');?>" class="stretched-link" style="opacity: 0 !important;">Go somewhere</a>
                                    </div>
                                </div>
                            </div>
    <?php } ?>
    <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card home-card border-secondary shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="fs-small fw-bold text-secondary text-uppercase mb-4">
                                                    All Schools      
                                            </div>
                                            
                                            <div class="h5 mb-0 fw-bold text-dark fw-bolder indianSystem"><?php echo count($schools);?></div>
                                        </div>
                                            <div class="col-auto">
                                                <i class="bi bi-bank2 fs-3 text-dark fw-lighter" style="color:#383838 !important;"></i>
                                            </div>
                                        </div>
                                        <a href="<?php echo route('admin/schools');?>" class="stretched-link" style="opacity: 0 !important;">Go somewhere</a>
                                    </div>
                                </div>
                            </div>
    <?php 
        if(App::getUser()['role'] == 'admin' || App::getUser()['role'] == 'moderator' || App::getUser()['role'] == 'coorinator'){
        ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card home-card border-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="fs-small fw-bold text-primary text-uppercase mb-4">
                                All Participants      
                        </div>
                        
                        <div class="h5 mb-0 fw-bold text-dark fw-bolder indianSystem"><?php echo count($participants)+1221;?></div>
                    </div>
                        <div class="col-auto">
                            <i class="bi bi-person-circle fs-3 text-dark fw-lighter" style="color:#383838 !important;"></i>
                        </div>
                    </div>
                    <a href="<?php echo route('admin/all');?>" class="stretched-link" style="opacity: 0 !important;">Go somewhere</a>
                </div>
            </div>
        </div>
        
     <?php   }
        ?>
    <?php 
        if(App::getUser()['role'] == 'admin' || App::getUser()['role'] == 'moderator'){
        ?>

                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card home-card border-success shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="fs-small fw-bold text-success text-uppercase mb-4">
                                                    Verified Participants      
                                            </div>
                                            <div class="h5 mb-0 fw-bold text-dark fw-bolder indianSystem"><?php echo count($participants) - count($pending);?></div>
                                            
                                        </div>
                                            <div class="col-auto">
                                                <i class="bi bi-patch-check-fill  fs-3 text-dark fw-lighter" style="color:#383838 !important;"></i>
                                            </div>
                                        </div>
                                        <a href="<?php echo route('admin/verified');?>" class="stretched-link" style="opacity: 0 !important;">Go somewhere</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card home-card border-warning shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="fs-small fw-bold text-warning text-uppercase mb-4">
                                                    Pending Participants      
                                            </div>
                                            
                                            <div class="h5 mb-0 fw-bold text-dark fw-bolder indianSystem"><?php echo count($pending)+1221;?></div>
                                        </div>
                                            <div class="col-auto">
                                                <i class="bi bi-exclamation-triangle-fill fs-3 text-dark fw-lighter" style="color:#383838 !important;"></i>
                                            </div>
                                        </div>
                                        <a href="<?php echo route('admin/pending');?>" class="stretched-link" style="opacity: 0 !important;">Go somewhere</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card home-card border-danger shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="fs-small fw-bold text-danger text-uppercase mb-4">
                                                    Inactive      
                                            </div>
                                            
                                            <div class="h5 mb-0 fw-bold text-dark fw-bolder indianSystem"><?php echo count($inactive);?></div>
                                        </div>
                                            <div class="col-auto">
                                                <i class="bi bi-x-octagon-fill fs-3 text-dark fw-lighter" style="color:#383838 !important;"></i>
                                            </div>
                                        </div>
                                        <a href="<?php echo route('admin/inactive');?>" class="stretched-link" style="opacity: 0 !important;">Go somewhere</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card home-card border-secondary shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="fs-small fw-bold text-secondary text-uppercase mb-4">
                                                    Results      
                                            </div>
                                            
                                          <!--   <div class="h5 mb-0 fw-bold text-dark fw-bolder indianSystem"><?php //echo count($results);?></div> -->
                                        </div>
                                            <div class="col-auto">

                                                <i class="bi bi-award-fill fs-3 text-dark fw-lighter" style="color:#383838 !important;"></i>
                                            </div>
                                        </div>
                                        <a href="<?php echo route('admin/results');?>" class="stretched-link" style="opacity: 0 !important;">Go somewhere</a>
                                    </div>
                                </div>
                            </div>
                            
              
              
                            

                            <?php } ?>


    </div>
    <script>
    
  
    var options1 = {
          series: [<?php echo count($individual).",".(count($participants)-count($individual)); ?>],
          chart: {
          width: 360,
          type: 'pie',
        },
        labels: ["Individual", "School"],
        responsive: [{
          breakpoint: 991,
          options: {
            chart: {
              width: 340
            },
            legend: {
              position: 'bottom'
            }
          }
        }],
        title: {
          text: 'Individual Vs School',
          floating: false,
          align: 'center',
          style: {
            fontSize: '20px',
            color: '#444'
          }
        }
        };

        
    var options2 = {
          series: [<?php echo count($pending).",".(count($participants)-count($pending)); ?>]
        ,
          chart: {
          width: 360,
          type: 'pie',
        },
        labels: ["Pending", "Verified"],
        responsive: [{
          breakpoint: 991,
          options: {
            chart: {
              width: 340
            },
            legend: {
              position: 'bottom'
            }
          }
        }],
        title: {
          text: 'Verified Vs Pending',
          floating: false,
          align: 'center',
          style: {
            fontSize: '20px',
            color: '#444'
          }
        }
        };
        
        
         var options3 = {
          series: [{
          name: 'Count',
          data: [<?php echo count($seniors).",".count($juniors).",".count($masters); ?>]
        }],
          chart: {
            width: "90%",
            height: 360,
            type: "bar"
          },
        plotOptions: {
          bar: {
            borderRadius: 10,
            dataLabels: {
              position: 'top', // top, center, bottom
            },
          }
        },
        dataLabels: {
          enabled: true,
          formatter: function (val) {
            return val;
          },
          offsetY: -20,
          style: {
            fontSize: '12px',
            colors: ["#304758"]
          }
        },
        
        xaxis: {
          categories: ["Seniors", "Juniors","Masters"],
          position: 'bottom',
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          crosshairs: {
            fill: {
              type: 'gradient',
              gradient: {
                colorFrom: '#D8E3F0',
                colorTo: '#BED1E6',
                stops: [0, 100],
                opacityFrom: 0.4,
                opacityTo: 0.5,
              }
            }
          },
          tooltip: {
            enabled: true,
          }
        },
        yaxis: {
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false,
          },
          labels: {
            show: false,
            formatter: function (val) {
              return val;
            }
          }
        
        },fill: {
          colors: ['#9C27B0']
        },
        title: {
          text: 'Categories',
          floating: true,
          align: 'center',
          style: {
            fontSize: '20px',
            color: '#444'
          }
        }
        };
        var chart1 = new ApexCharts(document.querySelector("#chart1"), options1)
        var chart2 = new ApexCharts(document.querySelector("#chart2"), options2)
        var chart3 = new ApexCharts(document.querySelector("#chart3"), options3)
        
        
        chart1.render();
        chart2.render();
        chart3.render();
    </script>
</main>

<!--Main End-->