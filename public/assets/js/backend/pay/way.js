define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'pay/way/index',
                    add_url: 'pay/way/add',
                    edit_url: 'pay/way/edit',
                    del_url: 'pay/way/del',
                    multi_url: 'pay/way/multi',
                    table: 'pay_way',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'sort',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        {
                            field: 'sort', operate:false, title: __('Sort'),width: 30, formatter: function (value, row, index) {
                                return '<input style="width:50px;height:60%;margin: 0 auto;" type="int" name="'+row.id+'" class="form-control" value="' + value + '">';
                            }
                        },
                        {field: 'title', title: __('Title')},
                        {field: 'status', title: __('Status'),searchList: {"0":__('关闭'),"1":__('开启')}, formatter: Controller.api.formatter.status},
                        {field: 'type', title: __('Type'),searchList: {"qqpay":__('QQ钱包'),"wxpay":__('微信'),"alipay":__('支付宝')}, formatter: Controller.api.formatter.type},
                        {field: 'max', title: __('Max'), operate:'BETWEEN'},
                        {field: 'min', title: __('Min'), operate:'BETWEEN'},
                        {field: 'config', title: __('Config'), operate:false,visible:Config.C},
                        {field: 'today_money', title: __('今日流水'), operate:false,visible:Config.M},
                        {field: 'today_count', title: __('今日订单'), operate:false,visible:Config.M},
                        {field: 'today_realmoney', title: __('扣除手续费'), operate:false,visible:Config.M},
                        {field: 'today_b', title: __('成功率'), operate:false,visible:Config.M},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                    ]
                ]
            });

            $(document).on("click", ".btn-sort", function () {
                var data = $('form').serialize();
                Fast.api.ajax({
                    url: "pay/way/sort",
                    data: data,
                }, function (data, ret) {
                    $('.btn-refresh').click();
                    return false;
                });
            });

            $(document).on("click", ".btn-singlesearch", function () {
                var options = table.bootstrapTable('getOptions');
                var type = $(this).data('type');
                options.pageNumber = 1;
                if (type == 'all') {
	                options.queryParams = function (params) {
	                    return {
	                        search: params.search,
	                        sort: params.sort,
	                        order: params.order,
	                        filter: JSON.stringify(),
	                        op: JSON.stringify(),
	                        offset: params.offset,
	                        limit: params.limit,
	                    };
	                };
                }else{
                	options.queryParams = function (params) {
	                    return {
	                        search: params.search,
	                        sort: params.sort,
	                        order: params.order,
	                        filter: JSON.stringify({'type':type}),
	                        op: JSON.stringify({'type':'='}),
	                        offset: params.offset,
	                        limit: params.limit,
	                    };
	                };
                }
                table.bootstrapTable('refresh', {});
                return false;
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
            	status: function (value, row, index) {
                    return '<a class="btn-change text-success" data-url="pay/way/status/status/'+(row.status == 0 ? 1 : 0)+'" data-id="' + row.id + '"><i class="fa ' + (row.status == '0' ? 'fa-toggle-off' : 'fa-toggle-on') + ' fa-2x"></i></a>';
                },
                type: function (value, row, index) {
                	return row.type_text; 
				},
				config: function (value, row, index) {
                	return row.config; 
				},
            },
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
                $(':radio').click(function(){
				    check();
				});
				var check = function () {
					var value = $("input[name='row[type]']:checked").val();
                    var type = $("input[name='row[config][type]']:checked").val();
				    var html = '';

				    var group = '<div class="form-group">';
				    var div = '</div>';
				    var label = '<label class="control-label col-xs-12 col-sm-2">';
				    var labeld = '</label>';
				    var col = '<div class="col-xs-12 col-sm-8">';
                    $(".wx_pem").hide();
                    if (type == 'auth') {
    				    if (value == 'qqpay') {
    				    	html+=group+label+'Mch_Id:'+labeld+col+'<input id="c-config-mch_id" data-rule="required" class="form-control" name="row[config][mch_id]" type="text" value="'+(Config.mch_id && Config.type == 'qqpay' ? Config.mch_id : '')+'">'+div+div;
    				    	html+=group+label+'Mch_Key:'+labeld+col+'<input id="c-config-mch_key" data-rule="required" class="form-control" name="row[config][mch_key]" type="text" value="'+(Config.mch_key && Config.type == 'qqpay' ? Config.mch_key : '')+'">'+div+div;
    				    }
    				    if (value == 'wxpay') {
    				    	html+=group+label+'H5:'+labeld+col+'<div class="radio"><label for="row[config][h5]-0"><input id="row[config][h5]-0" name="row[config][h5]" type="radio" value="0" '+(Config.h5 == '0' && Config.type == 'wxpay' ? 'checked="checked"' : 'checked="checked"')+' /> 关闭</label><label for="row[config][h5]-1"><input id="row[config][h5]-1" name="row[config][h5]" type="radio" value="1" '+(Config.h5 == '1' && Config.type == 'wxpay' ? 'checked="checked"' : '')+' /> 开启</label> '+div+div+div;
    				    	html+=group+label+'App_Id:'+labeld+col+'<input id="c-config-app_id" data-rule="required" class="form-control" name="row[config][app_id]" type="text" value="'+(Config.app_id && Config.type == 'wxpay' ? Config.app_id : '')+'">'+div+div;
    				    	html+=group+label+'Mch_Id:'+labeld+col+'<input id="c-config-mch_id" data-rule="required" class="form-control" name="row[config][mch_id]" type="text" value="'+(Config.mch_id && Config.type == 'wxpay' ? Config.mch_id : '')+'">'+div+div;
    				    	html+=group+label+'Mch_Key:'+labeld+col+'<input id="c-config-mch_key" data-rule="required" class="form-control" name="row[config][mch_key]" type="text" value="'+(Config.mch_key && Config.type == 'wxpay' ? Config.mch_key : '')+'">'+div+div;
    				    	html+=group+label+'App_Secret:'+labeld+col+'<input id="c-config-app_secret" data-rule="required" class="form-control" name="row[config][app_secret]" type="text" value="'+(Config.app_secret && Config.type == 'wxpay' ? Config.app_secret : '')+'">'+div+div;
    				        $(".wx_pem").show();
                        }
    				    if (value == 'alipay') {
    				    	html+=group+label+'ID:'+labeld+col+'<input id="c-config-id" data-rule="required" class="form-control" name="row[config][id]" type="text" value="'+(Config.id && Config.type == 'alipay' ? Config.id : '')+'">'+div+div;
    				    	html+=group+label+'Email:'+labeld+col+'<input id="c-config-email" data-rule="required" class="form-control" name="row[config][email]" type="text" value="'+(Config.email && Config.type == 'alipay' ? Config.email : '')+'">'+div+div;
    				    	html+=group+label+'Key:'+labeld+col+'<input id="c-config-key" data-rule="required" class="form-control" name="row[config][key]" type="text" value="'+(Config.key && Config.type == 'alipay' ? Config.key : '')+'">'+div+div;
    				    }
                    }else{
                        if (type == 'easy' || type == 'mayi' || type == 'hz' || type == 'yc' || type == 'qqdo' || type == 'xw' || type == 'adapay' || type == 'ppt') {
                            html+=group+label+'Url:'+labeld+col+'<input id="c-config-url" data-rule="required" class="form-control" name="row[config][url]" type="text" value="'+(Config.url ? Config.url : '')+'">'+div+div;
                            html+=group+label+'ID:'+labeld+col+'<input id="c-config-id" data-rule="required" class="form-control" name="row[config][id]" type="text" value="'+(Config.id ? Config.id : '')+'">'+div+div;
                            html+=group+label+'Key:'+labeld+col+'<input id="c-config-key" data-rule="required" class="form-control" name="row[config][key]" type="text" value="'+(Config.key ? Config.key : '')+'">'+div+div;
                            if (type == 'mayi') {
                                html+=group+label+'电脑通道编号:'+labeld+col+'<input id="c-config-number" data-rule="required" class="form-control" name="row[config][number]" type="text" value="'+(Config.number ? Config.number : '')+'">'+div+div;
                                html+=group+label+'手机通道编号:'+labeld+col+'<input id="c-config-wap_number" data-rule="required" class="form-control" name="row[config][wap_number]" type="text" value="'+(Config.wap_number ? Config.wap_number : '')+'">'+div+div;
                            }
                            if (type == 'yc' && value == 'wxpay') {
                                html+=group+label+'APPID:'+labeld+col+'<input id="c-config-appid" data-rule="" class="form-control" name="row[config][appid]" type="text" value="'+(Config.appid ? Config.appid : '')+'">微信公众号APPID  微信公众号支付时使用'+div+div;
                                html+=group+label+'APPSECRET:'+labeld+col+'<input id="c-config-appsecret" data-rule="" class="form-control" name="row[config][appsecret]" type="text" value="'+(Config.appsecret ? Config.appsecret : '')+'">微信公众号APPSECRET  仅JSAPI支付的时候需要配置'+div+div;
                            }
                            if (type == 'adapay') {
                                html+=group+label+'api_key_live:'+labeld+col+'<input id="c-config-api_key_live" data-rule="" class="form-control" name="row[config][api_key_live]" type="text" value="'+(Config.api_key_live ? Config.api_key_live : '')+'">'+div+div;
                                html+=group+label+'api_key_test:'+labeld+col+'<input id="c-config-api_key_test" data-rule="" class="form-control" name="row[config][api_key_test]" type="text" value="'+(Config.api_key_test ? Config.api_key_test : '')+'">'+div+div;
                                html+=group+label+'rsa_public_key:'+labeld+col+'<input id="c-config-rsa_public_key" data-rule="" class="form-control" name="row[config][rsa_public_key]" type="text" value="'+(Config.rsa_public_key ? Config.rsa_public_key : '')+'">'+div+div;
                                html+=group+label+'rsa_private_key:'+labeld+col+'<input id="c-config-rsa_private_key" data-rule="" class="form-control" name="row[config][rsa_private_key]" type="text" value="'+(Config.rsa_private_key ? Config.rsa_private_key : '')+'">'+div+div;
                                html+=group+label+'电脑版通道:'+labeld+col+'<input id="c-config-pc" data-rule="" class="form-control" name="row[config][pc]" type="text" value="'+(Config.pc ? Config.pc : '')+'">'+div+div;
                                html+=group+label+'手机版通道:'+labeld+col+'<input id="c-config-wap" data-rule="" class="form-control" name="row[config][wap]" type="text" value="'+(Config.wap ? Config.wap : '')+'">'+div+div;
                            }
                            
                            if (type == 'ppt') {
                                html+=group+label+'商户号:'+labeld+col+'<input id="c-config-mchid" data-rule="" class="form-control" name="row[config][mchid]" type="text" value="'+(Config.mchid ? Config.mchid : '')+'">'+div+div;
                                html+=group+label+'门店号:'+labeld+col+'<input id="c-config-mdh" data-rule="" class="form-control" name="row[config][mdh]" type="text" value="'+(Config.mdh ? Config.mdh : '')+'">'+div+div;
                               
                            }
                            if (type == 'xw') {
                                html+=group+label+'mchid:'+labeld+col+'<input id="c-config-mchid" data-rule="" class="form-control" name="row[config][mchid]" type="text" value="'+(Config.mchid ? Config.mchid : '')+'">'+div+div;
                               
                            }
                        }
                    }
				    $(".config").html(html);
				};
				check();
            }
        }
    };
    return Controller;
});