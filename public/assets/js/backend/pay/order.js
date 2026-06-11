define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'pay/order/index',
                    add_url: '',
                    edit_url: '',
                    del_url: 'pay/order/del',
                    multi_url: 'pay/order/multi',
                    table: 'pay_order',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'id',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        {field: 'uid', title: __('Uid'), formatter: Controller.api.formatter.uid},
                        {field: 'status', title: __('Status'),searchList: {"0":__('未支付'),"1":__('已支付'),"2":__('已退款')}, formatter: Controller.api.formatter.status},
                        {field: 'charge', title: __('模式'),searchList: {"1":__('订单加费'),"0":__('余额扣费')}, formatter: Controller.api.formatter.charge},
                        {field: 'type', title: __('Type'),searchList: {"qqpay":__('QQ钱包'),"wxpay":__('微信'),"alipay":__('支付宝'),"tenpay":__('财付通')}, formatter: Controller.api.formatter.type},
                        {field: 'type_b', title: __('Type_b'),searchList: Config.type_b, formatter: Controller.api.formatter.type_b},
                        {field: 'freeze', title: __('冻结状态'),searchList: {"1":__('冻结'),"0":__('未冻结')}, visible:false},
                        {field: 'money', title: __('Money'), operate:'BETWEEN'},
                        {field: 'realmoney', title: __('到账金额'), operate:'BETWEEN'},
                        {field: 'rate', title: __('费率'), operate:'BETWEEN'},
                        {field: 'trade_no', title: __('Trade_no')},
                        {field: 'out_trade_no', title: __('Out_trade_no')},
                        {field: 'title', title: __('Title'),operate: 'LIKE %...%'},
                        {field: 'domain', title: __('Domain')},
                        {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', formatter: Table.api.formatter.datetime},
                        {field: 'updatetime', title: __('Updatetime'), operate:'RANGE', addclass:'datetimerange', formatter: Table.api.formatter.datetime},
                        {field: 'bd', title: __('补单'),  formatter: Controller.api.formatter.bd},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                    ]
                ],
                showToggle: false,
                showColumns: false,
                showExport: false,
            });

            // 为表格绑定事件
            Table.api.bindevent(table);

            $(document).on("click", ".btn-trash", function () {
                Fast.api.open('pay/order/trash', __('订单清理'));
            });

            $(document).on("click", ".qzbd", function () {
                var id = $(this).data('id');
                Fast.api.ajax({
                    url: "pay/order/qzbd",
                    data: {"id":id},
                }, function (data, ret) {
                    $('.btn-refresh').click();
                    Fast.api.open(data.data, __('补单'));
                    return false;
                });
            });

            $(document).on("click", ".freeze", function () {
                var id = $(this).data('id');
                Fast.api.ajax({
                    url: "pay/order/freeze",
                    data: {"id":id},
                }, function (data, ret) {
                    $('.btn-refresh').click();
                    return false;
                });
            });

            $(document).on("click", ".refund", function () {
                var id = $(this).data('id');
                var m = $(this).data('money');
                layer.prompt({
                    formType: 3,
                    value: '全额退款',
                    title: '请输入退款原因-仅微信客户端可见',
                    skin: 'layui-layer-lan',
                }, function(value, index, elem){
                    layer.close(index);
                    var desc = value;
                    layer.prompt({
                        formType: 3,
                        title: '请输入退款金额-不能大于订单金额',
                        value: m,
                        skin: 'layui-layer-lan',
                    }, function(value, index, elem){
                        layer.close(index);
                        var money = value;
                        Fast.api.ajax({
                            url: "pay/order/refund",
                            data: {"ids":id,"desc":desc,"money":money},
                        }, function (data, ret) {
                            $('.btn-refresh').click();
                        });
                    });
                    $('.layui-layer-input').attr('class','form-control');
                    $('.layui-layer-content').attr('class','layui-layer-content panel-body');
                    $('.layui-layer-btn0').attr('style','background:#18bc9c;color:white;border: 0px solid #dedede;');
                });
                $('.layui-layer-input').attr('class','form-control');
                $('.layui-layer-content').attr('class','layui-layer-content panel-body');
                $('.layui-layer-btn0').attr('style','background:#18bc9c;color:white;border: 0px solid #dedede;');
            });

            $(document).on("click", ".btn-refund", function () {
                Fast.api.open('pay/order/refund_txt', __('只能上传微信商户平台投诉页面导出的TXT文本'));
            });

            $(document).on("click", ".refunds", function () {
                var ids = Table.api.selectedids(table);
                layer.prompt({
                    formType: 3,
                    title: '请输入退款原因-仅微信客户端可见',
                    skin: 'layui-layer-lan',
                }, function(value, index, elem){
                    layer.close(index);
                    Fast.api.ajax({
                        url: "pay/order/refund",
                        data: {"ids":ids,'desc':value},
                    }, function (data, ret) {
                        $('.btn-refresh').click();
                    });
                });
                $('.layui-layer-input').attr('class','form-control');
                $('.layui-layer-content').attr('class','layui-layer-content panel-body');
                $('.layui-layer-btn0').attr('style','background:#18bc9c;color:white;border: 0px solid #dedede;');
            });
          	$(document).on("click", ".urls", function () {
                var id = $(this).data('id');
              Fast.api.ajax({
                url: "pay/order/url",
                data: {"id":id},
              }, function (data, ret) {
                layer.alert(ret.msg);
                return false;
              });
            });
        },
        add: function () {
            Controller.api.bindevent();
        },
        trash: function () {
            Controller.api.bindevent();
        },
        refund_txt: function () {
            Form.api.bindevent($("form[role=form]"),function(ret,data){
                $("#alerts").show();
                $(".msg").html(data.msg);
                return false;
            });
        },
        edit: function () {
            Controller.api.bindevent();
        },
        api: {
            formatter: {
                type: function (value, row, index) {
                    return row.type_text;
                },
                type_b: function (value, row, index) {
                    if (value == 'easy') {
                        var t = '易支付';
                    }else if(value == 'auth'){
                        var t = '官方';
                    }else if(value == 'hz'){
                        var t = '互众支付';
                    }else if(value == 'mayi'){
                        var t = '讯飞支付';
                    }else if(value == 'yc'){
                        var t = '优畅支付';
                    }else{
                        var t = '未知';
                    }
                    return t;
                },
                status: function (value, row, index) {
                    var color = value == 0 ? 'red' : 'green';
                    var color = value == 2 ? '#0289ff' : color;
                    return '<font color="'+color+'">'+row.status_text+'</font>';
                },
                uid: function (value, row, index) {
                    return (!value ? '无' : '<a data-original-title="用户信息（可编辑）" class="btn-execute btn-dialog" href="user/user/edit?ids='+value+'">'+value+'</a>');
                },
                bd: function (value, row, index) {
                    if (row.status !== 2) {
                        var html = (!value ? '无' : '<a style="border-radius:0px;" data-id="'+row.id+'" class="btn btn-xs btn-primary '+(row.status == 1 ? '' : 'qzbd')+'" '+(row.status == 1 ? 'target="_blank"' : '')+' href="'+(row.status == 1 ? value : 'javascript:;')+'">'+(row.status == 1 ? '补单' : '强制补单')+'</a>');
                    }
                    if (row.status == 1) {
                        html+='<a style="border-radius:0px;" data-id="'+row.id+'" class="freeze btn btn-xs btn-'+(row.freeze == 1 ? 'default' : 'warning')+'" >'+(row.freeze == 1 ? '解冻' : '冻结')+'</a>';
                        if (row.status !== 2 && row.way.type == 'wxpay' && row.way.config.type == 'auth') {
                            html+='<a style="border-radius:0px;" data-id="'+row.id+'" data-money="'+row.money+'" class="refund btn btn-xs btn-danger" >退款</a>';
                        }
						html+='<a style="border-radius:0px;" data-id="'+row.id+'" class="urls btn btn-xs btn-info" >最终网址</a>';
                    }
                    if (!html) {
                        var html = '无';
                    }
                    return html;
                },
                charge: function (value, row, index) {
                    return (value == '1' ? '订单加费' : '余额扣费');
                },
            },
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };
    return Controller;
});