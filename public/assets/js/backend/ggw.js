define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'ggw/index',
                    add_url: 'ggw/add',
                    edit_url: 'ggw/edit',
                    del_url: 'ggw/del',
                    multi_url: 'ggw/multi',
                    table: 'ggw',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'weigh',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        {field: 'value', title: __('内容'), formatter: Controller.api.formatter.value},
                        {field: 'status', title: __('状态'), searchList: {"1":__('Yes'),"0":__('No')}, formatter: Table.api.formatter.normal},
                        {field: 'createtime', title: __('发布时间'), operate:'RANGE', addclass:'datetimerange', formatter: Table.api.formatter.datetime},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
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
          	formatter:{
            	value:function(value){
                	return value.substring(0, 20);
                },
            	
            },
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };
    return Controller;
});