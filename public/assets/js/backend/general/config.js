define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'general/config/index',
                    add_url: 'general/config/add',
                    edit_url: 'general/config/edit',
                    del_url: 'general/config/del',
                    multi_url: 'general/config/multi',
                    table: 'config',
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
                        {field: 'state', checkbox: true},
                        {field: 'id', title: __('Id')},
                        {field: 'name', title: __('Name')},
                        {field: 'intro', title: __('Intro')},
                        {field: 'group', title: __('Group')},
                        {field: 'type', title: __('Type')},
                        {
                            field: 'operate',
                            title: __('Operate'),
                            table: table,
                            events: Table.api.events.operate,
                            formatter: Table.api.formatter.operate
                        }
                    ]
                ]
            });

            // 为表格绑定事件
            Table.api.bindevent(table);

            $(document).on("click", ".pay-append", function (e) {
                var name = $(this).parent().parent().data('name');
                var num = parseInt(Math.random()*(99999-10+1)+10,10);
                var more = '';
                var h5 ='';
                if (name == 'row[wxpay_config]') var h5 = '<select name="'+name+'['+num+'][h5]" class="form-control"> <option value="1">H5开启</option> <option value="0">H5关闭</option> </select>';
                if (name == 'row[wxpay_config]') var more = '<input type="text" name="'+name+'['+num+'][appsecret]" class="form-control" value="" size="20"  placeholder="易支付不填/微信AppSecret">';
                if (name == 'row[wxpay_config]') {
                    var placeholder1 = ' placeholder="易支付网址/微信APPID"';
                    var placeholder2 = ' placeholder="易支付ID/微信MCHID"';
                    var placeholder3 = ' placeholder="易支付Key/微信KEY"';
                }
                if (name == 'row[qqpay_config]') {
                    var placeholder1 = ' placeholder="易支付网址/QQ ID"';
                    var placeholder2 = ' placeholder="易支付ID/QQ随便填"';
                    var placeholder3 = ' placeholder="易支付key/QQ key"';
                }
                if (name == 'row[alipay_config]') {
                    var placeholder1 = ' placeholder="易支付网址/支付宝ID"';
                    var placeholder2 = ' placeholder="易支付ID/支付宝邮箱"';
                    var placeholder3 = ' placeholder="易支付Key/支付宝Key"';
                }
                var html = '<dd class="form-inline"> <select name="'+name+'['+num+'][type]" class="form-control"> <option value="auth">官方</option> <option value="easy">易支付</option> </select> '+h5+' <input type="text" name="'+name+'['+num+'][url_id]" class="form-control" value="" size="20"'+placeholder1+'> <input type="text" name="'+name+'['+num+'][id_email]" class="form-control" value="" size="20"'+placeholder2+'> <input type="text" name="'+name+'['+num+'][key]" class="form-control" value="" size="20"'+placeholder3+'> '+more+'<span class="btn btn-sm btn-danger btn-remove"><i class="fa fa-times"></i></span> </dd>';
                
                $(this).parent().parent().find('dd[class="form-inline"]:last').after(html);
            });

            $("form.edit-form").data("validator-options", {
                display: function (elem) {
                    return $(elem).closest('tr').find("td:first").text();
                }
            });
            Form.api.bindevent($("form.edit-form"));

            //不可见的元素不验证
            $("form#add-form").data("validator-options", {ignore: ':hidden'});
            Form.api.bindevent($("form#add-form"), null, function (ret) {
                location.reload();
            });

            //切换显示隐藏变量字典列表
            $(document).on("change", "form#add-form select[name='row[type]']", function (e) {
                $("#add-content-container").toggleClass("hide", ['select', 'selects', 'checkbox', 'radio'].indexOf($(this).val()) > -1 ? false : true);
            });

            //添加向发件人发送测试邮件按钮和方法
            $('input[name="row[mail_from]"]').parent().next().append('<a class="btn btn-info testmail">' + __('Send a test message') + '</a>');
            $(document).on("click", ".testmail", function () {
                var that = this;
                Layer.prompt({title: __('Please input your email'), formType: 0}, function (value, index) {
                    Backend.api.ajax({
                        url: "general/config/emailtest?receiver=" + value,
                        data: $(that).closest("form").serialize()
                    });
                });

            });
        },
        add: function () {
            Controller.api.bindevent();
        },
        edit: function () {
            Controller.api.bindevent();
        },
        api: {
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };
    return Controller;
});