define(['jquery', 'bootstrap', 'backend', 'addtabs', 'table', 'echarts', 'echarts-theme', 'template', 'form'], function ($, undefined, Backend, Datatable, Table, Echarts, undefined, Template, Form) {

    var Controller = {
        index: function () {
            // 基于准备好的dom，初始化echarts实例
            var myChart = Echarts.init(document.getElementById('echart'), 'walden');

            // 指定图表的配置项和数据
            var option = {
                title: {
                    text: '',
                    subtext: ''
                },
                tooltip: {
                    trigger: 'axis'
                },
                legend: {
                    data: [__('金额'), __('订单数')]
                },
                toolbox: {
                    show: false,
                    feature: {
                        magicType: {show: true, type: ['stack', 'tiled']},
                        saveAsImage: {show: true}
                    }
                },
                xAxis: {
                    type: 'category',
                    boundaryGap: false,
                    data: Orderdata.column
                },
                yAxis: {},
                grid: [{
                    left: 'left',
                    top: 'top',
                    right: '10',
                    bottom: 30
                }],
                series: [{
                    name: __('Sales'),
                    type: 'line',
                    smooth: true,
                    areaStyle: {
                        normal: {}
                    },
                    lineStyle: {
                        normal: {
                            width: 1.5
                        }
                    },
                    data: Orderdata.paydata
                },
                    {
                        name: __('Orders'),
                        type: 'line',
                        smooth: true,
                        areaStyle: {
                            normal: {}
                        },
                        lineStyle: {
                            normal: {
                                width: 1.5
                            }
                        },
                        data: Orderdata.createdata
                    }]
            };

            // 使用刚指定的配置项和数据显示图表。
            myChart.setOption(option);

            
            $(window).resize(function () {
                myChart.resize();
            });

            $(document).on("click", ".btn-checkversion", function () {
                top.window.$("[data-toggle=checkupdate]").trigger("click");
            });
        },
        transfer: function (){
            Form.api.bindevent($("form[role=form]"), function (data, ret) {
                $("#content_tip").parent().css('display','block');
                $("#content_tip").html("<font color='green'>"+ret.msg+"</font>");
                return false;
            }, function (data, ret) {
                $("#content_tip").parent().css('display','block');
                $("#content_tip").html("<font color='red'>"+ret.msg+"</font>");
                return false;
            });

            $("input[name='row[type]']").each(function(){
                $(this).click(function(){
                    var value = $(this).val();
                    if (value == 'ali') {
                        $("#account").text('对方账号:');
                    }else if (value == 'wx') {
                        $("#account").text('OpenID:');
                    }else{
                        $("#account").text('QQ号:');
                    }
                    if (value == 'qq') {
                        $("#realname").text('备注信息:');
                    }else{
                        $("#realname").text('真实姓名:');
                    }
                });
            });
        },
        api: {
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };

    return Controller;
});