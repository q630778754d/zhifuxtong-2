/*$(function(){
    $.pjax.defaults.timeout = 5000;
    $.pjax.defaults.maxCacheLength = 0;
    $.pjax.defaults.dataType = null;
    $(document).pjax('a:not(a[target="_blank"])', {container:'#pjax-container', fragment:'#pjax-container'});
    $(document).on('pjax:complete', function() {
        layer.closeAll();
    })
    $(document).on('pjax:clicked', function() {
        layer.load();
    })
    $(document).on("click", ".sidebar-menu li", function () {
        $(".sidebar-menu li").each(function(){
            if($(this).attr('class') == 'active') $(this).attr('class','');
        });
        $(this).attr('class','active');
    });
})*/