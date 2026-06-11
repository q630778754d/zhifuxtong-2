define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        nouser: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'user/user/nouser',
                    add_url: '',
                    edit_url: 'user/user/edit',
                    del_url: '',
                    multi_url: 'user/user/multi',
                    table: 'user',
                }
            });
            var table = $("#table");
            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pageSize: 999,
                pageList: ['All'],
                pk: 'id',
                sortName: 'user.id',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id'), sortable: true},
                        {field: 'username', title: __('Username'), operate: 'LIKE'},
                        {field: 'email', title: __('Email'), operate: 'LIKE'},
                        {field: 'mobile', title: __('Mobile'), operate: 'LIKE'},
                        {field: 'qq', title: __('QQ')},
                        {field: 'status', title: __('Status'),searchList: {"hidden":__('关闭'),"normal":__('开启')}, formatter: Controller.api.formatter.status},
                        {field: 'money', title: __('余额')},
                        {field: 'freeze_money', title: __('冻结余额')},
                        {field: 'qqpay_rate', title: __('费率'),operate:false,formatter: Controller.api.formatter.qq_rate},
                        {field: 'successions', title: __('Successions'), visible: false, operate: 'BETWEEN', sortable: true},
                        {field: 'maxsuccessions', title: __('Maxsuccessions'), visible: false, operate: 'BETWEEN', sortable: true},
                        {field: 'operate', title: __('Operate'),table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                    ]
                ],
                showToggle: false,
                showColumns: false,
                showExport: false,
            });

            // 为表格绑定事件
            Table.api.bindevent(table);

        },
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'user/user/index',
                    add_url: 'user/user/add',
                    edit_url: 'user/user/edit',
                    del_url: 'user/user/del',
                    multi_url: 'user/user/multi',
                    table: 'user',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'user.id',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id'), sortable: true},
                        {field: 'username', title: __('Username'), operate: 'LIKE'},
                        {field: 'email', title: __('Email'), operate: 'LIKE'},
                        {field: 'mobile', title: __('Mobile'), operate: 'LIKE'},
                        {field: 'qq', title: __('QQ')},
                        {field: 'status', title: __('Status'),searchList: {"hidden":__('关闭'),"normal":__('开启')}, formatter: Controller.api.formatter.status},
                        {field: 'cron_order', title: __('监控订单'),searchList: {"1":__('开启'),"0":__('关闭')}, visible:false},
                        {field: 'money', title: __('余额')},
                        {field: 'freeze_money', title: __('冻结余额')},
                        {field: 'charge', title: __('手续费模式'),searchList: {"1":__('订单加费'),"0":__('余额扣费')}, formatter: Controller.api.formatter.charge},
                        {field: 'agent', title: __('代理'),searchList: {"0":__('关闭'),"1":__('开启')}, formatter: Controller.api.formatter.agent},
                        {field: 'qqpay_rate', title: __('费率'),operate:false,formatter: Controller.api.formatter.qq_rate},
                        {field: 'api_id', title: __('Api_id'),formatter: Controller.api.formatter.api_id},
                        {field: 'api_key', title: __('Api_key'),formatter: Controller.api.formatter.api_key},
                      	{field: 'x', title: __('审核状态'),visible:false,searchList:{"0":"待审核","2":"审核失败","1":"审核成功"}},
                      	{field: 'more', title: __('其他'),formatter: Controller.api.formatter.more,operate:false},
                        {field: 'successions', title: __('Successions'), visible: false, operate: 'BETWEEN', sortable: true},
                        {field: 'maxsuccessions', title: __('Maxsuccessions'), visible: false, operate: 'BETWEEN', sortable: true},
                      	
                        {field: 'operate', title: __('Operate'),buttons: [
                            {
                                name: 'execute',
                                title: '模拟登陆',
                                text: '模拟登陆',
                                url: function(row){
                                    return '/index/user/_mndl?key='+row.md5+'&uid='+row.id;
                                },
                                icon: '',
                                classname: 'btn btn-primary btn-xs btn-dialog',
                                success: function (data) {
                                    return false;
                                }
                            }],table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                    ]
                ],
                showToggle: false,
                showColumns: false,
                showExport: false,
            });

            // 为表格绑定事件
            Table.api.bindevent(table);
          
          $(document).on("click", ".btn-lh", function () {
                var id = $(this).data('id');
                layer.prompt({
                    formType: 3,
                    title: '请输入原因',
                    skin: 'layui-layer-lan',
                }, function(value, index, elem){
                    Fast.api.ajax({
                        url: "user/user/danger",
                        data: {"ids":id,"cause":value},
                    }, function (data, res) {
                        layer.closeAll();
                    });
                });
                $('.layui-layer-input').attr('class','form-control');
                $('.layui-layer-content').attr('class','layui-layer-content panel-body');
                $('.layui-layer-btn0').attr('style','background:#18bc9c;color:white;border: 0px solid #dedede;');
            });

            $(document).on("click", ".btn-daili", function () {
                var options = table.bootstrapTable('getOptions');
                options.pageNumber = 1;
                options.queryParams = function (params) {
                    return {
                        search: params.search,
                        sort: params.sort,
                        order: params.order,
                        filter: JSON.stringify({'agent':'1'}),
                        op: JSON.stringify({'party':'='}),
                        offset: params.offset,
                        limit: params.limit,
                    };
                };
                table.bootstrapTable('refresh', {});
                return false;
            });
          
           $(document).on("click", ".btn-x", function () {
                var id = $(this).data('id');
                 Fast.api.ajax({
                   url: "user/user/x",
                   data: {"id":id},
                 }, function (data, res) {
                  $(".btn-refresh").click();
                 });
            });
          $(document).on("click", ".btn-c", function () {
                var id = $(this).data('id');
                 Fast.api.ajax({
                   url: "user/user/x2",
                   data: {"id":id},
                 }, function (data, res) {
                  $(".btn-refresh").click();
                 });
            });
           $(document).on("click", ".btn-xx", function () {
                var id = $(this).data('id');
                layer.prompt({
                    formType: 3,
                    title: '请输入原因',
                    skin: 'layui-layer-lan',
                }, function(value, index, elem){
                    Fast.api.ajax({
                        url: "user/user/xx",
                        data: {"id":id,"value":value},
                    }, function (data, res) {
                       $(".btn-refresh").click();
                        layer.closeAll();
                    });
                });
                $('.layui-layer-input').attr('class','form-control');
                $('.layui-layer-content').attr('class','layui-layer-content panel-body');
                $('.layui-layer-btn0').attr('style','background:#18bc9c;color:white;border: 0px solid #dedede;');
            });

            $(document).on("click", ".btn-no", function () {
                Fast.api.open('user/user/nouser', __('一小时内无订单用户查看'));
            });
        },
        add: function () {
            Controller.api.bindevent();
        },
        edit: function () {
            Controller.api.bindevent();
        },
        api: {
            formatter: {
                more: function (value, row, index) {
                  if(row.status !== 'hidden'){
                    var html = '';
                    if(row.x == 0){
                    	html+='<a data-id="'+row.id+'" class="btn btn-warning btn-xs btn-x"><i class=""></i> 点击通过审核</a>';
                      	html+='<a data-id="'+row.id+'" class="btn btn-warning btn-xs btn-xx"><i class=""></i> 点击拒绝审核</a>';
                    }
                    if(row.x == 2){
                    	html+='<a data-id="'+row.id+'" class="btn btn-warning btn-xs btn-c"><i class=""></i> 撤回审核失败</a>';
                    }
                    return '<a data-id="'+row.id+'" class="btn btn-warning btn-xs btn-c"><i class=""></i> 更改为未审核</a><a data-id="'+row.id+'" class="btn btn-info btn-xs btn-lh" title="一键拉黑"><i class=""></i> 一键拉黑</a>'+html;
                  }
                },
                api_id: function (value, row, index) {
                    return (!value ? '无' : value);
                },
                api_key: function (value, row, index) {
                    return (!value ? '无' : value);
                },
                qq_rate: function (value, row, index) {
                    if (!row.qqpay_rate && !row.wxpay_rate && !row.alipay_rate) {
                        return '默认';
                    }
                    return '自定义';
                },
                pid: function (value, row, index) {
                    return (!value ? '无' : '<a data-original-title="上级用户信息（可编辑）" class="btn-execute btn-dialog" href="user/user/edit?ids='+value+'">'+value+'</a>');
                },
                status: function (value, row, index) {
                    return '<a class="btn-change text-success" data-url="user/user/status?status=' + (row.status == 'hidden' ? 'normal' : 'hidden') + '" data-id="' + row.id + '"><i class="fa ' + (row.status == 'hidden' ? 'fa-toggle-off' : 'fa-toggle-on') + ' fa-2x"></i></a>';
                },
                charge: function (value, row, index) {
                    return (value == 0 ? '余额扣费' : '订单加费');
                },
                agent: function (value, row, index) {
                    return '<a class="btn-change text-success" data-url="user/user/field?field=agent&value=' + (row.agent+'' == '0' ? '1' : '0') + '" data-id="' + row.id + '"><i class="fa ' + (row.agent+'' == '0' ? 'fa-toggle-off' : 'fa-toggle-on') + ' fa-2x"></i></a>';
                },
            },
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
                $('#c-withdraw_type').change(function(){
                    check();
                });
                var check = function () {
                    var value = $("#c-withdraw_type option:selected").val();
                    if (value == '银行卡') {
                        $(".yh").show();
                    }else{
                        $(".yh").hide();
                    }
                };
                check();
            }
        }
    };
    return Controller;
});