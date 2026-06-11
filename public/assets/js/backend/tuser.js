define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'tuser/index',
                    add_url: '',
                    edit_url: '',
                    del_url: '',
                    multi_url: '',
                    table: 'tuser',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id'), sortable: true},
                        {field: 'status', title: __('Status'),searchList: {"hidden":__('关闭'),"normal":__('开启')}, formatter: Controller.api.formatter.status},
                      	{field: 'qq', title: __('QQ')},
                      	{field: 'mobile', title: __('手机')},
                      	{field: 'email', title: __('邮箱')},
                        {field: 'withdraw', title: __('提现'),searchList: {"0":__('关闭'),"1":__('开启')}, formatter: Controller.api.formatter.withdraw},
                        {field: 'money', title: __('余额'), operate: false},
                        {field: 'api_id', title: __('Api_id'),formatter: Controller.api.formatter.api_id},
                    ]
                ]
            });

            // 为表格绑定事件
            Table.api.bindevent(table);

        },
        add: function () {
            Controller.api.bindevent();
        },
        edit: function () {
            Controller.api.bindevent();
        },
        api: {
            formatter: {
                api_id: function (value, row, index) {
                    return (!value ? '无' : value);
                },
                status: function (value, row, index) {
                    return '<a class="btn-change text-success" data-url="tuser/status?status=' + (row.status == 'hidden' ? 'normal' : 'hidden') + '" data-id="' + row.id + '"><i class="fa ' + (row.status == 'hidden' ? 'fa-toggle-off' : 'fa-toggle-on') + ' fa-2x"></i></a>';
                },
                withdraw: function (value, row, index) {
                    return '<a class="btn-change text-success" data-url="tuser/withdraw?withdraw=' + (row.withdraw == '0' ? '1' : '0') + '" data-id="' + row.id + '"><i class="fa ' + (row.withdraw == '0' ? 'fa-toggle-off' : 'fa-toggle-on') + ' fa-2x"></i></a>';
                },
            },
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };
    return Controller;
});