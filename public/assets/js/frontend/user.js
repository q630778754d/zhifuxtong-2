define(['jquery', 'bootstrap', 'frontend', 'form', 'template'], function ($, undefined, Frontend, Form, Template) {
    var validatoroptions = {
        invalid: function (form, errors) {
            $.each(errors, function (i, j) {
                Layer.msg(j);
            });
        }
    };
    var Controller = {
        agent: function () {
            $(document).on("click", ".btn-adduser", function () {
                var id = "addusertpl";
                var content = Template(id, {});
                var area = [$(window).width() > 800 ? '800px' : '95%', $(window).height() > 600 ? '600px' : '95%'];
                Layer.open({
                    type: 1,
                    title: __('添加我的下级用户'),
                    area: area,
                    shade: 0,
                    content: content,
                    success: function (layero) {
                        Form.api.bindevent($("#adduser-form", layero), function (data) {
                            Layer.closeAll();
                            setTimeout(function(){
                                location.reload();
                            },800);
                        });
                    }
                });
            });
            $(document).on("click", ".btn-agent", function () {
                var type = $("#type option:selected").val();
                Fast.api.ajax({
                    url: "/index/user/agent",
                    data: {"type":type},
                }, function (data, res) {
                    $("body").html(res.data);
                });
            });
            $(document).on("click", ".btn-edit", function () {
                layer.open({
                    type: 1,
                    skin: 'layui-layer-molv layui-col-md12',
                    title: '费率修改',
                    content: '<div id="" class="layui-layer-content panel-body">QQ:<input type="text" id="qqpay" class="form-control" value="'+Config.qq+'" placeholder="输入QQ费率">微信:<input type="text" id="wxpay" class="form-control" value="'+Config.wx+'" placeholder="输入微信费率">支付宝:<input type="text" id="alipay" class="form-control" value="'+Config.ali+'" placeholder="输入支付宝费率"></div><div class="layui-layer-btn layui-layer-btn-" style="padding-top: 0px;"><a class="goedit" style="color:white" href="javascript:;">确定</a></div>'
                });
            });
            $(document).on("click", ".goedit", function () {
                var qqpay = $("#qqpay").val();
                var wxpay = $("#wxpay").val();
                var alipay = $("#alipay").val();
                Fast.api.ajax({
                    url: "/index/user/agentrate",
                    data: {"qqpay":qqpay,"wxpay":wxpay,"alipay":alipay},
                }, function (data, res) {
                    setTimeout(function(){
                        location.reload();
                    },1000);
                });
            });
        },
        charge: function () {
            $("#footer").hide();
            Form.api.bindevent($("form"));
        },
        index: function () {
            $(document).on("click", ".btn-qq", function () {
                location.href = "/index/index/qqlogin";
            });
            $(document).on("click", ".btn-fqq", function () {
                layer.confirm('确定要解绑QQ吗?', {icon: 3, title:'提示'}, function(index){
                    layer.close(index);
                    Fast.api.ajax({
                        url: "/index/user/fqq",
                    }, function (data, ret) {
                        location.href = ret.url ? ret.url : "/index/user/index";
                    });
                });
            });
        },
        login: function () {
          	if(Config.login_alert){
            	layer.alert(Config.login_alert);
            }
            //本地验证未通过时提示
            $("#login-form").data("validator-options", validatoroptions);

            $(document).on("change", "input[name=type]", function () {
                var type = $(this).val();
                $("div.form-group[data-type]").addClass("hide");
                $("div.form-group[data-type='" + type + "']").removeClass("hide");
                $('#resetpwd-form').validator("setField", {
                    captcha: "required;length(4);integer[+];remote(" + $(this).data("check-url") + ", event=resetpwd, " + type + ":#" + type + ")",
                });
                $(".btn-captcha").data("url", $(this).data("send-url")).data("type", type);
            });

            //为表单绑定事件
            Form.api.bindevent($("#login-form"), function (data, ret) {
                setTimeout(function () {
                    location.href = ret.url ? ret.url : "/";
                }, 1000);
            });

            Form.api.bindevent($("#resetpwd-form"), function (data) {
                Layer.closeAll();
            });

            $(document).on("click", ".btn-forgot", function () {
                var id = "resetpwdtpl";
                var content = Template(id, {});
                var area = [$(window).width() > 450 ? '450px' : '95%', $(window).height() > 355 ? '355px' : '95%'];
                Layer.open({
                    type: 1,
                    title: __('Reset password'),
                    area: area,
                    content: content,
                    success: function (layero) {
                        Form.api.bindevent($("#resetpwd-form", layero), function (data) {
                            Layer.closeAll();
                        });
                    }
                });
            });
        },
        register: function () {
          	if(Config.login_alert){
            	layer.alert(Config.login_alert);
            }
            //本地验证未通过时提示
            $("#register-form").data("validator-options", validatoroptions);
            //为表单绑定事件
            Form.api.bindevent($("#register-form"), function (data, ret) {
                if (!ret.data) {
                    setTimeout(function () {
                        location.href = ret.url ? ret.url : "/";
                    }, 1000);
                }else{
                    $('body').html(ret.data);
                }
            }, function (data, ret) {
                $('img[onclick]').click();
                $('input[name="captcha"]').val('');
                $('input[name="captcha"]').focus();
            });
        },
        withdraw: function () {
            //为表单绑定事件
            Form.api.bindevent($("#withdraw-form"), function (data, ret) {
                setTimeout(function () {
                    location.href = ret.url ? ret.url : "/";
                }, 1000);
            });
            $(document).on("click", ".label-faild", function () {
                var id = $(this).data('id');
                Fast.api.ajax({
                    url: "/index/user/withdraw",
                    type: "post",
                    data: {'id':id},
                }, function (data, ret) {
                    layer.alert(ret.data);
                    return false;
                });
            });
        },
        order: function () {
            $(document).on("click", ".back", function () {
                var id = $(this).data('id');
                var m = $(this).data('money');
                layer.confirm('确定要退款给用户吗?也会扣除您的余额', {icon: 3, title:'提示'}, function(indexdsds){
                    layer.close(indexdsds);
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
                        }, function(value, indexd, elem){
                            layer.close(indexd);
                            var money = value;
                            Fast.api.ajax({
                                url: "/api/user/back",
                                data: {'id':id,'desc':desc,'money':money},
                            }, function (data, ret) {
                                layer.alert(ret.msg,function(index) {
                                    location.reload();
                                });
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
            });
        },
        profile: function () {
           $(document).on("click", ".btn-qq", function () {
                location.href = "/index/index/qqlogin";
            });
            $(document).on("click", ".btn-fqq", function () {
                layer.confirm('确定要解绑QQ吗?', {icon: 3, title:'提示'}, function(index){
                    layer.close(index);
                    Fast.api.ajax({
                        url: "/index/user/fqq",
                    }, function (data, ret) {
                        location.href = ret.url ? ret.url : "/index/user/index";
                    });
                });
            });
            $("form").data("validator-options", validatoroptions);
            Form.api.bindevent($("form"));
            $(document).on("click", ".btn-api", function () {
                layer.confirm('确定要更换吗?', {icon: 3, title:'提示'}, function(index){
                    layer.close(index);
                    Fast.api.ajax({
                        url: "/api/user/replaceapi",
                    }, function (data, ret) {
                        location.href = ret.url ? ret.url : "/index/user/profile";
                    });
                });
            });
            //为表单绑定事件
            Form.api.bindevent($("#changepwd-form"), function (data, ret) {
                setTimeout(function () {
                    location.href = ret.url ? ret.url : "/";
                }, 1000);
            });
            //本地验证未通过时提示
            $("#changemobile-form").data("validator-options", validatoroptions);

            //为表单绑定事件
            Form.api.bindevent($("#changemobile-form"), function (data, ret) {
                layer.alert('修改成功',function(){
                    location.href = ret.url ? ret.url : "/index/user/index";
                });
            });

            var sendurl = Config.withdraw.sendurl;
            var validateurl = Config.withdraw.validateurl;
            window.setInterval(function(){
                var name = $('input[name="withdraw_name"]').val();
                var account = $('input[name="withdraw_account"]').val();
                var type = $('input[name="withdraw_type"]').val();
                if (name != Config.withdraw.name || account != Config.withdraw.account) {
                    var html = '<div class="row" id="mobile_validate"><div class="form-group"><label class="control-label">手机验证</label><div class="row"><div class="col-sm-8"><input type="text" name="captcha" id="mobile-captcha" class="form-control" data-rule="required;length(4);integer[+];remote('+validateurl+', event=withdraw, mobile:#mobile)"></div> <div class="col-sm-4"><a href="javascript:;" class="btn btn-info btn-captcha" data-url="'+sendurl+'" data-type="mobile" data-event="withdraw">获取验证码</a></div></div></div>';
                    if (!$('.mobile_validate').html()) {
                        $('.mobile_validate').html(html);
                    }
                }else{
                    $('#mobile_validate').remove();
                }
            },100);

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
    };
    return Controller;
});