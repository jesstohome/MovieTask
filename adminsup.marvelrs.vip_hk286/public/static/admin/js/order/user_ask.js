define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'order.user_ask/index',
        add_url: 'order.user_ask/add',
        edit_url: 'order.user_ask/edit',
        delete_url: 'order.user_ask/delete',
        export_url: 'order.user_ask/export',
        modify_url: 'order.user_ask/modify',
        detail_url: 'order.user_ask/detail',
        auto_url: 'order.user_ask/autoorder',
        diy_url: 'order.user_ask/diyorder',
        yu_url: 'order.user_ask/yuorder',
        product_url: 'product.product/index',
        ask_quxiao:'order.user_ask/quxiao',
        autoconfirm:'order.user_ask/autoconfirm'
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'user.nickname', title: '会员用户'},
                    {field: 'cishu', title: '已派订单数', search: false},
                    // {field: 'activity_id', title: '活动商品', templet: function (data) {
                    //     return data.activity_id ? '是' : '否';
                    // }, search: false, hide: true},
                    // {field: 'paytype', title: '支付方式', selectList: Config.paytypeList, hide: true},
                    // {field: 'trade_no', title: '第三方订单号', hide: true},
                    
                    // {field: 'start_date', title: '开始日期', search: 'range', hide: true},
                    // {field: 'end_date', title: '结束日期', search: 'range', hide: true},
                    // {field: 'total_days', title: '总周期（天）', search: false, hide: true},
                    // {field: 'settle_type', title: '结算方式', selectList: Config.settleTypeList},
                    // {field: 'month_earn', title: '月分红', search: false, hide: true},
                    // {field: 'run_days', title: '已运行时间（天）', search: false, hide: true},
                    // {field: 'day_earn', title: '日收益', search: false, hide: true},
                    // {field: 'total_earn', title: '总收益', search: false, hide: true},
                    // {field: 'taked_earn', title: '已领取收益', search: false, hide: true},
                    //{field: 'status', title: '状态', selectList: Config.statusList},
                    {field: 'status', title: '状态', selectList: {0:'未派单',1:'已派单',2:'已取消'}},
                    {field: 'type', title: '类型', selectList: {1:'请求手动',2:'请求自动'}},
                    {field: 'create_time', title: '提交时间', search: 'range'},
                    //{field: 'update_time', title: '更新时间', search: 'range', templet: ea.table.date},
                    {width: 200, title: '操作', templet: ea.table.tool, operat: [
                        [
                        // {
                        //     text: '自动派单',
                        //     title: '您确定要自动派单吗？',
                        //     url: init.auto_url,
                        //     method: 'ajax',
                        //     auth: 'autoorder',
                        //     hidden: function (data) {
                        //         if (data.status == '0') {
                        //             return false;
                        //         }
                        //         return true;
                        //     },
                        //     class: 'layui-btn layui-btn-xs layui-btn-danger',
                        // },
                        {
                            text: '手动派单',
                            url: init.diy_url,
                            method: 'open',
                            auth: 'diyorder',
                            hidden: function (data) {
                                if (data.status == '0' && data.type == 1) {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        },{
                            text: '取消',
                            url: init.ask_quxiao,
                            method: 'ajax',
                            auth: 'quxiao',
                            hidden: function (data) {
                                if (data.status == '0') {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        },{
                            text: '确认自动派单',
                            url: init.autoconfirm,
                            method: 'ajax',
                            auth: 'autoconfirm',
                            hidden: function (data) {
                                if (data.status == '0' && data.type == 2) {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        }]]}
                ]],
            });

            ea.listen();
        },
        yuorder:function(){
            
            ea.listen();
            layui.use([ 'tableSelect'], function () {
                var form = layui.form,
                    $ = layui.$,
                    tableSelect = layui.tableSelect;

                var goodNums = $("#goodNums").val();
                var gindex = goodNums ? parseInt(goodNums) : 0;
                tableSelect.render({
                    elem: '#goods',//定义输入框input对象 必填
                    checkedKey: 'goods',//表格的唯一建值，非常重要，影响到选中状态 必填
                    searchKey: 'keyword',	//搜索输入框的name值 默认keyword
                    searchPlaceholder: '关键词/价格',//搜索输入框的提示文字 默认关键词搜索
                    table: {
                        url: ea.url(init.product_url),
                        cols: [[
                            {type: 'checkbox' },
                            {field: 'id', title: 'ID', width: 80},
                            {field: 'title', title: '商品名称', width: 260},
                            {field: 'image', title: '商品图片', templet: ea.table.image},
                            {field: 'price', title: '商品价格', width: 110},
                        ]]
                    },
                    done: function (elem, data) {
                        var html = '';
                        // console.dir(data)
                        $.each(data.data, function (index, item) {
                            // console.dir(item)
                            gindex += 1;
                            html += '<tr>\n' +
                                '    <td data-content="'+item.image+'">\n' +
                                '        <div class="layui-table-cell laytable-cell-2-0-3">\n' +
                                '            <img style="max-width: 200px; max-height: 40px;" src="'+item.image+'" data-image="">\n' +
                                '        </div>\n' +
                                '    </td>\n' +
                                '    <td>\n' +
                                '        <div class="layui-table-cell laytable-cell-2-0-4">'+item.price+'</div>\n' +
                                '        <input type="hidden" name="goods['+gindex+'][goods_id]" value="'+item.id+'">\n' +
                                '    </td>\n' +
                                '    <td>\n' +
                                '        <input type="number" name="goods['+gindex+'][number]" class="layui-input" placeholder="请输入数量" step="1" value="1">\n' +
                                '    </td>\n' +
                                '    <td>\n' +
                                '        <input type="number" name="goods['+gindex+'][sort]" class="layui-input" step="1" value="'+gindex+'">\n' +
                                '    </td>\n' +
                                '    <td>\n' +
                                '        <button type="button" class="layui-btn layui-btn-sm layui-btn-danger" onclick="$(this).parent().parent().remove()"><i class="layui-icon"></i></button>\n' +
                                '    </td>\n' +
                                '</tr>';
                        })
                        $("#goods-list").append(html);
                    }
                })
            })
        
        },
        diyorder:function(){
            
            ea.listen();
            layui.use([ 'tableSelect'], function () {
                var form = layui.form,
                    $ = layui.$,
                    tableSelect = layui.tableSelect;

                // var cindex = 0;
                // $(document).on('click', '#config-append', function () {
                //     cindex += 1;
                //     $("#config-list").append('<tr>\n' +
                //         '                       <td>\n' +
                //         '                           <input type="number" name="cparams['+cindex+'][]" class="layui-input" value="">\n' +
                //         '                       </td>\n' +
                //         '                       <td>\n' +
                //         '                           <input type="number" name="cparams['+cindex+'][]" class="layui-input" value="">\n' +
                //         '                       </td>\n' +
                //         '                       <td>\n' +
                //         '                           <input type="number" name="cparams['+cindex+'][]" class="layui-input" value="">\n' +
                //         '                       </td>\n' +
                //         '                       <td>\n' +
                //         '                           <input type="number" name="cparams['+cindex+'][]" class="layui-input" value="">\n' +
                //         '                       </td>\n' +
                //         '                       <td>\n' +
                //         '                           <button type="button" class="layui-btn layui-btn-sm layui-btn-danger" onclick="$(this).parent().parent().remove()"><i class="layui-icon"></i></button>\n' +
                //         '                       </td>\n' +
                //         '                 </tr>');
                // });

                var goodNums = $("#goodNums").val();
                var gindex = goodNums ? parseInt(goodNums) : 0;
                tableSelect.render({
                    elem: '#goods',//定义输入框input对象 必填
                    checkedKey: 'goods',//表格的唯一建值，非常重要，影响到选中状态 必填
                    searchKey: 'keyword',	//搜索输入框的name值 默认keyword
                    searchPlaceholder: '关键词/价格',//搜索输入框的提示文字 默认关键词搜索
                    table: {
                        url: ea.url(init.product_url),
                        cols: [[
                            {type: 'checkbox' },
                            {field: 'id', title: 'ID', width: 80},
                            {field: 'title', title: '商品名称', width: 260},
                            {field: 'image', title: '商品图片', templet: ea.table.image},
                            {field: 'price', title: '商品价格', width: 110},
                        ]]
                    },
                    done: function (elem, data) {
                        var html = '';
                        // console.dir(data)
                        $.each(data.data, function (index, item) {
                            // console.dir(item)
                            gindex += 1;
                            html += '<tr>\n' +
                                '    <td data-content="'+item.image+'">\n' +
                                '        <div class="layui-table-cell laytable-cell-2-0-3">\n' +
                                '            <img style="max-width: 200px; max-height: 40px;" src="'+item.image+'" data-image="">\n' +
                                '        </div>\n' +
                                '    </td>\n' +
                                '    <td>\n' +
                                '        <div class="layui-table-cell laytable-cell-2-0-4">'+item.price+'</div>\n' +
                                '        <input type="hidden" name="goods['+gindex+'][goods_id]" value="'+item.id+'">\n' +
                                '    </td>\n' +
                                '    <td>\n' +
                                '        <input type="number" name="goods['+gindex+'][number]" class="layui-input" placeholder="请输入数量" step="1" value="1">\n' +
                                '    </td>\n' +
                                '    <td>\n' +
                                '        <input type="number" name="goods['+gindex+'][sort]" class="layui-input" step="1" value="'+gindex+'">\n' +
                                '    </td>\n' +
                                '    <td>\n' +
                                '        <button type="button" class="layui-btn layui-btn-sm layui-btn-danger" onclick="$(this).parent().parent().remove()"><i class="layui-icon"></i></button>\n' +
                                '    </td>\n' +
                                '</tr>';
                        })
                        $("#goods-list").append(html);
                    }
                })
            })
        
        },
        add: function () {
            ea.listen();
        },
        edit: function () {
            ea.listen();
        },
        detail: function () {
            ea.listen();
        },
    };
    return Controller;
});