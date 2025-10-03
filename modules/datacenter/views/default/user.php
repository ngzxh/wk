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
                <h4 class="card-title mb-4">本月用户登录/注册</h4>
                <div id="current_month" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">上月用户登录/注册</h4>
                <div id="last_month" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>
</div>
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">当日用户登录/注册</h4>

                <div id="day_user_data" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">当月上传/下载</h4>

                <div id="up_and_down" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>
</div>
<!-- end row -->

<div class="row">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">当月访问</h4>

                <div id="visit_data" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>
    <div class="col-xl-3">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">用户来源</h4>

                <div id="request_data" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!--end card-->
    </div>
</div>

<script src="<?php echo $assetsUrl;?>/libs/apexcharts/apexcharts.min.js"></script>
<script>
var currentMonth = '<?php echo $currentMonth;?>';
var month_days_lables = [];
var month_days_loginnum = [];
var month_days_registernum = [];
<?php if(is_array($currentMonthUserData))foreach($currentMonthUserData as $unitDayData){?>
month_days_lables[month_days_lables.length] = '<?php echo get_date(str_to_time($unitDayData['date']),'d');?>';
month_days_loginnum[month_days_loginnum.length] = '<?php echo $unitDayData['loginnum'];?>';
month_days_registernum[month_days_registernum.length] = '<?php echo $unitDayData['registernum'];?>';
<?php }?>
var options = {
        chart: {
            height: 380,
            type: "line",
            zoom: {
                enabled: !1
            },
            toolbar: {
                show: !1
            }
        },
        colors: ["#556ee6", "#34c38f"],
        dataLabels: {
            enabled: !1
        },
        stroke: {
            width: [3, 3],
            curve: "straight"
        },
        series: [{
            name: "登录",
            data: month_days_loginnum
        },
        {
            name: "注册",
            data: month_days_registernum
        }],
        title: {
            text: "登录注册按日统计",
            align: "left",
            style: {
                fontWeight: "500"
            }
        },
        tooltip: {
            x: {
                formatter: function(e) {
                    return currentMonth+'-'+e;
                }
            }
        },
        grid: {
            row: {
                colors: ["transparent", "transparent"],
                opacity: .2
            },
            borderColor: "#f1f1f1"
        },
        markers: {
            style: "inverted",
            size: 4
        },
        xaxis: {
            categories: month_days_lables,
            title: {
                text: ""
            }
        },

        legend: {
            position: "top",
            horizontalAlign: "right",
            floating: !0,
            offsetY: -25,
            offsetX: -5
        },
        responsive: [{
            breakpoint: 600,
            options: {
                chart: {
                    toolbar: {
                        show: !1
                    }
                },
                legend: {
                    show: !1
                }
            }
        }]
    },
    chart = new ApexCharts(document.querySelector("#current_month"), options);
    chart.render();

    var lastMonth = '<?php echo $lastMonth;?>';
    var lastmonth_days_lables = [];
    var lastmonth_days_loginnum = [];
    var lastmonth_days_registernum = [];
    <?php if(is_array($lastMonthUserData))foreach($lastMonthUserData as $unitDayData){?>
    lastmonth_days_lables[lastmonth_days_lables.length] = '<?php echo get_date(str_to_time($unitDayData['date']),'d');?>';
    lastmonth_days_loginnum[lastmonth_days_loginnum.length] = '<?php echo $unitDayData['loginnum'];?>';
    lastmonth_days_registernum[lastmonth_days_registernum.length] = '<?php echo $unitDayData['registernum'];?>';
    <?php }?>
    options = {
        chart: {
            height: 380,
            type: "line",
            zoom: {
                enabled: !1
            },
            toolbar: {
                show: !1
            }
        },
        colors: ["#556ee6", "#f46a6a"],
        dataLabels: {
            enabled: !1
        },
        stroke: {
            width: [3, 4],
            curve: "straight",
            dashArray: [0, 8]
        },
        series: [
            {
            name: "登录",
            data: lastmonth_days_loginnum
            },
            {
                name: "注册",
                data: lastmonth_days_registernum
            }
        ],
        title: {
            text: "登录注册按日统计",
            align: "left",
            style: {
                fontWeight: "500"
            }
        },
        tooltip: {
            x: {
                formatter: function(e) {
                    return lastMonth+'-'+e;
                }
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
        grid: {
            borderColor: "#f1f1f1"
        }
    }; (chart = new ApexCharts(document.querySelector("#last_month"), options)).render();
    var hour_lables = [];
    var hour_loginnum = [];
    var hour_registernum = [];
    <?php if(is_array($hourUserData))foreach($hourUserData as $unitDayData){?>
    hour_lables[hour_lables.length] = '<?php echo $unitDayData['label'];?>';
    hour_loginnum[hour_loginnum.length] = '<?php echo $unitDayData['loginnum'];?>';
    hour_registernum[hour_registernum.length] = '<?php echo $unitDayData['registernum'];?>';
    <?php }?>
    options = {
        chart: {
            height: 350,
            type: "area",
            toolbar: {
                show: !1
            }
        },
        dataLabels: {
            enabled: !1
        },
        stroke: {
            curve: "smooth",
            width: 3
        },
        series: [
            {
                name: "登录",
                data: hour_loginnum
            },
            {
                name: "注册",
                data: hour_registernum
            }],
        title: {
            text: "登录注册按时统计",
            align: "left",
            style: {
                fontWeight: "500"
            }
        },
        colors: ["#556ee6", "#34c38f"],
        xaxis: {
            categories: hour_lables
        },
        grid: {
            borderColor: "#f1f1f1"
        },
        tooltip: {
            x: {
                formatter: function(e) {
                    return (e-1)+':00 -'+(e-1)+':59';
                }
            }
        }
    }; (chart = new ApexCharts(document.querySelector("#day_user_data"), options)).render();
    //当月上传下载
    var month_days_lables = [];
    var month_days_uploadnum = [];
    var month_days_downnum = [];
    <?php if(is_array($updownData))foreach($updownData as $unitDayData){?>
    month_days_lables[month_days_lables.length] = '<?php echo get_date(str_to_time($unitDayData['date']),'d');?>';
    month_days_uploadnum[month_days_uploadnum.length] = '<?php echo $unitDayData['uploadNum'];?>';
    month_days_downnum[month_days_downnum.length] = '<?php echo $unitDayData['downNum'];?>';
    <?php }?>
    options = {
        chart: {
            height: 350,
            type: "bar",
            stacked: !0,
            toolbar: {
                show: !1
            },
            zoom: {
                enabled: !0
            }
        },
        plotOptions: {
            bar: {
                horizontal: !1,
                columnWidth: "35%",
                endingShape: "rounded"
            }
        },
        dataLabels: {
            enabled: !1
        },
        series: [{
            name: "上传",
            data: month_days_uploadnum
        }, {
            name: "下载",
            data: month_days_downnum
        }],
        xaxis: {
            categories: month_days_lables
        },
        tooltip: {
            x: {
                formatter: function(e) {
                    return currentMonth+'-'+e;
                }
            }
        },
        title: {
            text: "上传下载按日统计",
            align: "left",
            style: {
                fontWeight: "500"
            }
        },
        colors: ["#556ee6", "#f1b44c"],
        legend: {
            position: "bottom"
        },
        fill: {
            opacity: 1
        }
    };(chart = new ApexCharts(document.querySelector("#up_and_down"), options)).render();
    //当月上传下载
    var month_days_lables = [];
    var month_days_pv = [];
    var month_days_uv = [];
    <?php if(is_array($visitData))foreach($visitData as $unitDayData){?>
    month_days_lables[month_days_lables.length] = '<?php echo get_date(str_to_time($unitDayData['date']),'d');?>';
    month_days_pv[month_days_pv.length] = '<?php echo $unitDayData['pv'];?>';
    month_days_uv[month_days_uv.length] = '<?php echo $unitDayData['uv'];?>';
    <?php }?>
    //访问量统计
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
                horizontal: !1,
                columnWidth: "45%",
                endingShape: "rounded"
            }
        },
        dataLabels: {
            enabled: !1
        },
        stroke: {
            show: !0,
            width: 2,
            colors: ["transparent"]
        },
        series: [
            {
                name: "PV",
                data: month_days_pv
            },
            {
                name: "UV",
                data: month_days_uv
            }
        ],
        colors: ["#556ee6", "#f46a6a"],
        xaxis: {
            categories:month_days_lables
        },

        grid: {
            borderColor: "#f1f1f1"
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            x: {
                formatter: function(e) {
                    return currentMonth+'-'+e;
                }
            }
        }
    }; (chart = new ApexCharts(document.querySelector("#visit_data"), options)).render();

    //用户来源统计

    var total = 0;
    var raidar_lables = [];
    var raidar_data = [];
    <?php if(is_array($requestfromData))foreach($requestfromData as $unitData){?>
    raidar_lables[raidar_lables.length] = '<?php echo $unitData['label'];?>';
    raidar_data[raidar_data.length] = parseInt(<?php echo $unitData['count'];?>);
    <?php }?>
    options = {
        chart: {
            height: 370,
            type: "pie"
        },
        series: raidar_data,
        labels: raidar_lables,
        colors: ["#34c38f", "#556ee6", "#f46a6a", "#50a5f1", "#f1b44c"],
        legend: {
            show: !0,
            position: "bottom",
            horizontalAlign: "center",
            verticalAlign: "middle",
            floating: !1,
            fontSize: "14px",
            offsetX: 0
        },
        responsive: [{
            breakpoint: 600,
            options: {
                chart: {
                    height: 240
                },
                legend: {
                    show: !1
                }
            }
        }]
    }; (chart = new ApexCharts(document.querySelector("#request_data"), options)).render();


</script>