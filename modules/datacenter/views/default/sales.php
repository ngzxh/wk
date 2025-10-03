<?php
use app\assets\CoreAsset;
use app\assets\PluginsAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">本月销售额</h4>
                <div id="current_month" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">上月销售额</h4>
                <div id="last_month" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>
</div>
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">当月销售汇总</h4>

                <div id="month_pie" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">上月销售汇总</h4>

                <div id="premonth_pie" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>
</div>
<!-- end row -->

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">年度销售统计</h4>
                <div id="year_sales" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">年度销售汇总</h4>

                <div id="year_pie" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>
</div>

<script src="<?php echo $assetsUrl;?>/libs/apexcharts/apexcharts.min.js"></script>
<script>
var currentMonth = '<?php echo $currentMonth;?>';
var month_days_lables = [];
var month_days_sales = [];
<?php if(is_array($monthSales))foreach($monthSales as $unitDayData){?>
month_days_lables[month_days_lables.length] = '<?php echo get_date(str_to_time($unitDayData['date']),'d');?>';
month_days_sales[month_days_sales.length] = '<?php echo $unitDayData['sales'];?>';
<?php }?>
var options = {
        chart: {
            height: 370,
            type: "line",
            zoom: {
                enabled: !1
            },
            toolbar: {
                show: !1
            }
        },
        colors: ["#556ee6"],
        dataLabels: {
            enabled: !1
        },
        stroke: {
            width: [3],
            curve: "smooth",
            dashArray: [0]
        },
        series: [
            {
                name: "销售额",
                data: month_days_sales
            }
        ],
        title: {
            text: "单日销售统计",
            align: "left",
            style: {
                fontWeight: "500"
            }
        },
        markers: {
            size: 0,
            hover: {
                sizeOffset: 6
            }
        },
        xaxis: {
            categories: month_days_lables
        },
        tooltip: {
            y: [
                {
                    title: {
                        formatter: function(e) {
                            return e + " (元)"
                        }
                    }
                }
            ],
            x: {
                formatter: function(e) {
                    return currentMonth+'-'+e;
                }
            }
        },
        grid: {
            borderColor: "#f1f1f1"
        }
    },
    chart = new ApexCharts(document.querySelector("#current_month"), options);
    chart.render();
//上月销售数据
var lastMonth = '<?php echo $lastMonth;?>';
var lastmonth_days_lables = [];
var lastmonth_days_sales = [];
<?php if(is_array($lastMonthSales))foreach($lastMonthSales as $unitDayData){?>
lastmonth_days_lables[lastmonth_days_lables.length] = '<?php echo get_date(str_to_time($unitDayData['date']),'d');?>';
lastmonth_days_sales[lastmonth_days_sales.length] = '<?php echo $unitDayData['sales'];?>';
<?php }?>
 options = {
        chart: {
            height: 370,
            type: "line",
            zoom: {
                enabled: !1
            },
            toolbar: {
                show: !1
            }
        },
        colors: ["#556ee6"],
        dataLabels: {
            enabled: !1
        },
        stroke: {
            width: [3],
            curve: "smooth",
            dashArray: [0]
        },
        series: [
            {
                name: "销售额",
                data: lastmonth_days_sales
            }
        ],
        title: {
            text: "单日销售统计",
            align: "left",
            style: {
                fontWeight: "500"
            }
        },
        markers: {
            size: 0,
            hover: {
                sizeOffset: 6
            }
        },
        xaxis: {
            categories: lastmonth_days_lables
        },
        tooltip: {
            y: [
                {
                    title: {
                        formatter: function(e) {
                            return e + " (元)"
                        }
                    }
                }
            ],
            x: {
                formatter: function(e) {
                    return lastMonth+'-'+e;
                }
            }
        },
        grid: {
            borderColor: "#f1f1f1"
        }
    };
    (chart = new ApexCharts(document.querySelector("#last_month"), options)).render();
    //当月销售饼图
    var salespie = [<?php echo $monthPie[0];?>,<?php echo $monthPie[1];?>,<?php echo $monthPie[2];?>,<?php echo $monthPie[3];?>];
    var salespie_lables = ['购买VIP','<?php echo Yii::$app->params['coin']['coin_name'];?>充值','购买文档','VIP兑换券'];
    options = {
        series: salespie,
        chart: {
            type: "donut",
            height: 300
        },
        labels: salespie_lables,
        colors: ["#f46a6a", "#556ee6", "#34c38f", "#f1b44c"],
        legend: {
            show: 1
        },
        plotOptions: {
            pie: {
                donut: {
                    size: "70%"
                }
            }
        }
    };
    (chart = new ApexCharts(document.querySelector("#month_pie"), options)).render();
    //上月销售饼图
    var salespie = [<?php echo $premonthPie[0];?>,<?php echo $premonthPie[1];?>,<?php echo $premonthPie[2];?>,<?php echo $premonthPie[3];?>];
    options = {
        series: salespie,
        chart: {
            type: "donut",
            height: 300
        },
        labels: salespie_lables,
        colors: ["#f46a6a", "#556ee6", "#34c38f", "#f1b44c"],
        legend: {
            show: 1
        },
        plotOptions: {
            pie: {
                donut: {
                    size: "70%"
                }
            }
        }
    };
    (chart = new ApexCharts(document.querySelector("#premonth_pie"), options)).render();
    //上月销售数据
    var month_labels = [];
    var month_sales = [];
    <?php if(is_array($yearSales))foreach($yearSales as $unitData){?>
    month_labels[month_labels.length] = '<?php echo $unitData['month'];?>';
    month_sales[month_sales.length] = '<?php echo $unitData['sales'];?>';
    <?php }?>
    options = {
        chart: {
            height: 350,
            type: "bar",
            toolbar: {
                show: !1
            }
        },
        plotOptions: {
            bar: {
                horizontal: !0
            }
        },
        dataLabels: {
            enabled: !1
        },
        series: [{
            name: "销售额(元)",
            data: month_sales

        }],
        colors: ["#34c38f"],
        grid: {
            borderColor: "#f1f1f1"
        },
        xaxis: {
            categories: month_labels
        }
    }; (chart = new ApexCharts(document.querySelector("#year_sales"), options)).render();

    //当年销售饼图
    var salespie = [<?php echo $yearPie[0];?>,<?php echo $yearPie[1];?>,<?php echo $yearPie[2];?>,<?php echo $yearPie[3];?>];
    var salespie_lables = ['购买VIP','<?php echo Yii::$app->params['coin']['coin_name'];?>充值','购买文档','VIP兑换券'];
    options = {
        series: salespie,
        chart: {
            type: "pie",
            height: 350
        },
        labels: salespie_lables,
        colors: ["#f46a6a", "#556ee6", "#34c38f", "#f1b44c"],
        legend: {
            show: 1
        },
        plotOptions: {
            pie: {
                donut: {
                    size: "70%"
                }
            }
        }
    };
    (chart = new ApexCharts(document.querySelector("#year_pie"), options)).render();
</script>