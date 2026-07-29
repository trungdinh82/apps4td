<style>
    input {
        width: 170px;
    }

    .class_all {
        display: none;
    }

    #filter {
        width: 250px;
    }

    #popup_range_date_of_month{
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.4);
        z-index: 9999;
    }

    .popup_range_box{
        width: 650px;
        background: #fff;
        margin: 60px auto;
        border-radius: 6px;
        overflow: hidden;
    }

    .popup_range_header{
        padding: 12px 15px;
        background: #f5f5f5;
        border-bottom: 1px solid #ddd;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .popup_range_header button{
        border: none;
        background: transparent;
        font-size: 24px;
        cursor: pointer;
    }

    .popup_range_body{
        padding: 15px;
    }

    #popup_range_result{
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.4);
        z-index: 10000;
    }

    .popup_range_result_box{
        width: 420px;
        background: #fff;
        margin: 120px auto;
        border-radius: 6px;
        overflow: hidden;
    }

</style>

<script src="{assets}js/angular.min.js"></script>

<script>

    $(function () {
        $.ajax({
            type: "POST",
            url: '{site_url}/chart/showhand',
            data: { 'name': 'compare_year' },
            success: function (html_data) {
                $("#whole_page").append(html_data);
            },
            error: function (err) {
                // alert(4)
            }
        });
    });

    // $number = Math.floor((Math.random() * 10000) + 10001);

    // var $answer = prompt("Please input RIGHT KEY ("+ $number+")");
    // $.post( '{site_url}manager/password', { 'answer': $answer, 'number' : $number},function(data){
    // 		if( data != 'correct') location.reload();	
    // 		else $('#whole_page').show();
    // });


    window.onload = function () {
        $("#whole_page").show()
        var chart;

        var startDay = 0;
        var endDay = 0;
        var special_value = 0;

        var buttonName = '';
        var mix = false;

        labelList = [];
        dataList = [];

        var myChart;

        window.cleanData = function () {

            if (mix) {
                for (i = 0; i < 3; i++) {
                    labelList.push(' ');
                    dataList.push(' ');
                }
            } else {
                //reset
                labelList = [];
                dataList = [];
            }


        }

        window.getDate = function (className) {
            startDay = $('.' + className + ' input:eq(0)').val();
            endDay = $('.' + className + ' input:eq(1)').val();
            cleanData();
        }

        $('#compare_day').click(function () {
            buttonName = 'compare_day';
            $('.class_all').hide();
            $('.compare_day').show(500);
        });

        $('#compare_month').click(function () {
            buttonName = 'compare_month';
            $('.class_all').hide();
            $('.compare_month').show(500);
        });

        $('#compare_oneDay').click(function () {
            buttonName = 'compare_oneDay';
            $('.class_all').hide();
            $('.compare_oneDay').show(500);
        });

        $('#compare_year').click(function () {
            buttonName = 'compare_year';
            $('.class_all').hide();
            $('.compare_year').show(500);
        });

        $('#mix').click(function () {
            var mixValue = $(this).text();
            mix = !mix;
            if (mixValue == 'Mix') {
                $(this).removeClass('btn-danger').addClass('btn-success').text('UnMix');
            } else {
                $(this).removeClass('btn-warning').addClass('btn-success').text('Mix');
            }
        });

        $('#filter').click(function () {
            $("#spinner").show()

            switch (buttonName) {
                case 'compare_day':
                    compare_day();
                    break;

                case 'compare_month':
                    compare_month();
                    break;

                case 'compare_oneDay':
                    compare_oneDay();
                    break;
                case 'compare_year':
                    compare_year();
                    break;
            }

        });

        window.build_pie_chart = function (title, legendData, seriesData, selected) {

            option = {
                title: {
                    text: title,
                    subtext: '',//'Sub title',
                    x: 'center'
                },
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} of {b} : ${c} ({d}%)"
                },
                legend: {
                    type: 'scroll',
                    orient: 'vertical',
                    right: 10,
                    top: 20,
                    bottom: 20,
                    data: legendData,

                    selected: selected
                },
                series: [
                    {
                        name: 'Revenue',
                        type: 'pie',
                        radius: '55%',
                        center: ['40%', '50%'],
                        data: seriesData,
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)'
                            }
                        }
                    }
                ]
            };
            drawChart(option);
        }

        window.build_bar_Chart = function (title, labelList, dataList) {
            // specify chart configuration item and data
            option = {
                title: {
                    text: title,
                    subtext: ''//'Sub title'
                },
                tooltip: {
                    trigger: 'axis',
                    formatter: "{a} of {b}: ${c}" //<br/>
                },
                legend: {
                    data: ['legend 1', 'legend 1']
                },
                toolbox: {
                    show: true,
                    feature: {
                        dataView: { show: true, readOnly: false },
                        magicType: { show: true, type: ['line', 'bar'] },
                        restore: { show: true },
                        saveAsImage: { show: true }
                    }
                },
                calculable: true,
                xAxis: [
                    {
                        type: 'category',
                        data: labelList
                    }
                ],
                yAxis: [
                    {
                        type: 'value'
                    }
                ],
                series: [
                    {
                        name: 'Revenue',
                        type: 'bar',
                        data: dataList,
                        markPoint: {
                            data: [
                                { type: 'max', name: 'Max Revenue' },
                                { type: 'min', name: 'Min Revenue' }
                            ]
                        },
                        markLine: {
                            data: [
                                { type: 'average', name: 'Average' }
                            ]
                        }
                    }
                ]
            };


            // use configuration item and data specified to show chart
            drawChart(option);
        }

        window.drawChart = function (option) {
            // based on prepared DOM, initialize echarts instance
            var myChart = echarts.init(document.getElementById('main'));
            myChart.setOption(option);
        }

        window.compare_year = function () {

            special_value = $('.compare_year select:eq(0)').val();

            title = "Revenue of year " + special_value;

            cleanData();

            $.ajax({
                type: "POST",
                url: '{site_url}/chart/build_in',
                data: { 'name': 'compare_year', 'year': special_value },
                success: function (html_data) {
                    $("#spinner").hide()
                    if (html_data.length > 0) {
                        console.log(html_data)

                        datas = JSON.parse(html_data);
                        length = datas.length;
                        var selected = [];

                        for (i = 0; i < length; i++) {
                            name = datas[i]['DATE_TYPE'];

                            labelList.push(name);
                            dataList.push({
                                name: name,
                                value: (parseFloat(datas[i]['TOTAL'])).toFixed(2)
                            });
                            selected[name] = i < 3;
                        }
                        //alert(dataList)
                        build_pie_chart(title, labelList, dataList, selected);
                    } else {
                        alert("Data is empty")
                    }
                },
                error: function (err) {
                    // alert(err)
                    // alert(4)
                    $("#spinner").hide()
                }
            });

        }

        window.compare_oneDay = function () {
            getDate('compare_oneDay');
            special_value = $('.compare_oneDay select:eq(0)').val();

            weekdayList = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

            title = "Revenue of every " + weekdayList[special_value] + " (from " + startDay + " to " + endDay + ")";

            $.ajax({
                type: "POST",
                url: '{site_url}/chart/build_in',
                data: { 'name': 'compare_oneDay', 'startDay': startDay, 'endDate': endDay, 'weekday': special_value },
                success: function (html_data) {
                    $("#spinner").hide()
                    if (html_data.length > 0) {
                        //alert(html_data)

                        datas = JSON.parse(html_data);
                        length = datas.length;

                        for (i = 0; i < length; i++) {
                            labelList.push(datas[i]['DATE_TYPE2']);
                            dataList.push((parseFloat(datas[i]['TOTAL'])).toFixed(2));
                        }
                        build_bar_Chart(title, labelList, dataList);
                    } else {
                        alert("Data is empty")
                    }
                },
                error: function (err) {
                    // alert(err)
                    $("#spinner").hide()
                }
            });

        }

        window.compare_day = function () {
            getDate('compare_day');

            title = "Detail Revenue of Days (from " + startDay + " to " + endDay + ")";

            $.ajax({
                type: "POST",
                url: '{site_url}/chart/build_in',
                data: { 'name': 'compare_day', 'startDay': startDay, 'endDate': endDay },
                success: function (html_data) {
                    $("#spinner").hide()
                    if (html_data.length > 0) {
                        //alert(html_data)
                        datas = JSON.parse(html_data);
                        length = datas.length;

                        for (i = 0; i < length; i++) {
                            labelList.push(datas[i]['DATE_TYPE2']);
                            dataList.push((parseFloat(datas[i]['TOTAL'])).toFixed(2));
                        }
                        build_bar_Chart(title, labelList, dataList);
                    } else {
                        alert("Data is empty")
                    }
                },
                error: function (err) {
                    // alert(err)
                    $("#spinner").hide()
                }
            });
        };


        window.compare_month = function () {

            getDate('compare_month');

            title = "Detail Revenue of Months from " + startDay + " to " + endDay;

            $.ajax({
                type: "POST",
                url: '{site_url}/chart/build_in',
                data: { 'name': 'compare_month', 'startDay': startDay, 'endDate': endDay },
                success: function (html_data) {
                    $("#spinner").hide()
                    console.log(html_data)
                    if (html_data.length > 0) {

                        datas = JSON.parse(html_data);
                        length = datas.length;
                        for (i = 0; i < length; i++) {
                            labelList.push(datas[i]['DATE_TYPE']);
                            dataList.push((parseFloat(datas[i]['TOTAL'])).toFixed(2));
                        }
                        build_bar_Chart(title, labelList, dataList);
                    } else {
                        alert("Data is empty")
                    }
                },
                error: function (err) {
                    // alert(err)
                    $("#spinner").hide()
                }
            });
        };

        var rangedayofmonth = $("#rangedayofmonth");

        rangedayofmonth.click(function () {
            $("#popup_range_date_of_month").fadeIn(200);
            //alert(4)
        });

        $("#close_popup_range_date_of_month").click(function () {
            $("#popup_range_date_of_month").fadeOut(200);
        });

        function normalizeRangeTime(value, defaultValue) {
            value = $.trim(value);

            if (value == "") {
                return defaultValue;
            }

            if (/^\d{1,2}$/.test(value)) {
                var h = parseInt(value, 10);
                if (h >= 0 && h <= 23) {
                    return (h < 10 ? "0" + h : h) + ":00";
                }
                return "";
            }

            if (/^\d{1,2}:\d{1,2}$/.test(value)) {
                var parts = value.split(":");
                var hour = parseInt(parts[0], 10);
                var minute = parseInt(parts[1], 10);

                if (hour >= 0 && hour <= 23 && minute >= 0 && minute <= 59) {
                    return (hour < 10 ? "0" + hour : hour) + ":" + (minute < 10 ? "0" + minute : minute);
                }
            }

            return "";
        }

        $("#popup_range_close").click(function () {
            $("#popup_range_result").fadeOut(200);
            $("#popup_range_date_of_month").fadeOut(200);
        });

        $("#popup_range_redo").click(function () {
            $("#popup_range_result").fadeOut(200);
        });

        $("#search_range_date_of_month").click(function () {
            var startMonth = $.trim($("#range_start_month").val());
            var endMonth = $.trim($("#range_end_month").val());
            var startTime = normalizeRangeTime($("#range_start_time").val(), "08:00");
            var endTime = normalizeRangeTime($("#range_end_time").val(), "23:59");
            var list_weekday = [];

            $(".range_weekday:checked").each(function () {
                list_weekday.push($(this).val());
            });

            if (startMonth == "") {
                alert("Please select range_start_month");
                $("#range_start_month").focus();
                return false;
            }

            if (endMonth == "") {
                alert("Please select range_end_month");
                $("#range_end_month").focus();
                return false;
            }

            if (list_weekday.length == 0) {
                alert("Please select range_weekday");
                return false;
            }

            if (startTime == "") {
                alert("range_start_time invalid");
                $("#range_start_time").focus();
                return false;
            }

            if (endTime == "") {
                alert("range_end_time invalid");
                $("#range_end_time").focus();
                return false;
            }

            $("#range_start_time").val(startTime);
            $("#range_end_time").val(endTime);

            $("#spinner").show();

            $.ajax({
                type: "POST",
                url: "<?php echo site_url() ?>/chart/build_in",
                data: {
                    name: "range_date_of_month",
                    startMonth: startMonth,
                    endMonth: endMonth,
                    'list_weekday[]': list_weekday,
                    startTime: startTime,
                    endTime: endTime
                },
                traditional: true,
                success: function (htmldata) {
                    $("#spinner").hide();

                    if (htmldata.length > 0) {
                        var rs = JSON.parse(htmldata);

                        if (rs.status == "success") {
                            $("#popup_range_result_text").html("<h4>Total: <b>$" + rs.total + "</b></h4>");
                            $("#popup_range_result").fadeIn(200);
                        } else {
                            alert(rs.message);
                        }
                    } else {
                        alert("Data is empty");
                    }
                },
                error: function (err) {
                    $("#spinner").hide();
                    alert("Ajax error");
                }
            });
        });

    } 
    
</script>



<div id="whole_page" style="display:none">

    <div class="row" style="margin-top:10px;" ng-app="myApp" ng-controller="myCtrl">
        <div class="col-md-3">
            <h2>Chart Report</h2>
            <a href="javascript:void(0)" class="btn btn-warning" id="compare_day">Days</a>
            &nbsp;
            <a href="javascript:void(0)" class="btn btn-warning" id="compare_month">Month</a>
            &nbsp;
            <a href="javascript:void(0)" class="btn btn-warning" id="compare_oneDay">Weekday</a>
            &nbsp;<br>
            <a href="javascript:void(0)" style="margin-top:3px" class="btn btn-warning" id="compare_year">Year</a>
            &nbsp;
            <a href="javascript:void(0)" style="margin-top:3px" class="btn btn-warning" id="rangedayofmonth">Range Day of Month</a>
            <br>

            <a href="javascript:void(0)" class="btn btn-danger" id="mix" style="margin-top:10px;">Mix</a>

            <hr>
            <div class="compare_day class_all">
                <input type="date" id="startDate" value="">
                &nbsp;
                <input type="date" id="endDate" value="">
            </div>
            <div class="compare_month class_all">
                <input type="month" value="">
                &nbsp;
                <input type="month" value="">
            </div>
            <div class="compare_oneDay class_all">

                <input type="date">
                &nbsp;
                <input type="date">
                <br>
                <select>
                    <option ng-repeat="day in weekDays" value="{{ day.values }}" ng-selected="2021">{{ day.name }}
                    </option>
                </select>
            </div>

            <div class="compare_year class_all">
                <select>
                    <option ng-repeat="year in year_list" value="{{ year }}">{{year}}</option>
                </select>
            </div>


            <hr>
            <button class="btn btn-primary" id="filter">Search</button>
        </div>
        <!--div class="col-md-9" id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div!-->
        <div class="col-md-9" id="main" style="height:600px;"></div>
    </div>
</div>

<div id="spinner" style="display:none;">
    <img src="{assets}images/spinner.gif" style="position: absolute;top:10em;left:50em;" />
</div>

<div id="popup_range_date_of_month" style="display:none;">
    <div class="popup_range_box">
        <div class="popup_range_header">
            <span>Range Day of Month</span>
            <button type="button" id="close_popup_range_date_of_month">&times;</button>
        </div>
        <div class="popup_range_body">
            <div style="margin-bottom:15px;">
                <label>Month of Year:</label><br>
                <input type="month" id="range_start_month">
                <span style="padding:0 10px;">to</span>
                <input type="month" id="range_end_month">
            </div>

            <div style="margin-bottom:15px;">
                <label>Day of Week:</label><br>
                <label><input type="checkbox" class="range_weekday" value="2"> Monday</label><br>
                <label><input type="checkbox" class="range_weekday" value="3"> Tuesday</label><br>
                <label><input type="checkbox" class="range_weekday" value="4"> Wednesday</label><br>
                <label><input type="checkbox" class="range_weekday" value="5"> Thursday</label><br>
                <label><input type="checkbox" class="range_weekday" value="6"> Friday</label><br>
                <label><input type="checkbox" class="range_weekday" value="7"> Saturday</label><br>
                <label><input type="checkbox" class="range_weekday" value="1"> Sunday</label>
            </div>

            <div style="margin-bottom:15px;">
                <label>Time to search:</label><br>
                <input type="text" id="range_start_time" placeholder="08:00">
                <span style="padding:0 10px;">to</span>
                <input type="text" id="range_end_time" placeholder="23:59">
            </div>

            <div style="text-align:right;">
                <button type="button" class="btn btn-primary" id="search_range_date_of_month">Search</button>
            </div>
        </div>
    </div>
</div>

<div id="popup_range_result" style="display:none;">
    <div class="popup_range_result_box">
        <div class="popup_range_header">
            <span>Search Result</span>
        </div>
        <div class="popup_range_body">
            <div id="popup_range_result_text" style="margin-bottom:15px;"></div>
            <div style="text-align:right;">
                <button type="button" class="btn btn-primary" id="popup_range_close">Close</button>
                <button type="button" class="btn btn-default" id="popup_range_redo">Redo</button>
                
            </div>
        </div>
    </div>
</div>

<script>

    // for angular

    var app = angular.module("myApp", []);

    app.controller("myCtrl", function ($scope) {
        var year_list = [];

        var future_year = 2031;
        for (i = 2017; i < future_year; i++) {
            year_list.push(i);
        }

        var weekDays =
            [{ values: 0, name: 'Monday' },
            { values: 1, name: 'Tueday' },
            { values: 2, name: 'Wednesday' },
            { values: 3, name: 'Thursday' },
            { values: 4, name: 'Friday' },
            { values: 5, name: 'Saturday' },
            { values: 6, name: 'Sunday' }];

        $scope.year_list = year_list;
        $scope.weekDays = weekDays;
    });

</script>