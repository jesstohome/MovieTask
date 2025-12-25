define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'order.user_yuorder/index',
        add_url: 'order.user_yuorder/add',
        edit_url: 'order.user_yuorder/edit',
        delete_url: 'order.user_yuorder/delete',
        liandan_url:'order.user_yuorder/liandan',
        product_url: 'product.product/index',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'goods_id', title: '商品ID'},
                    {field: 'user.nickname', title: '会员用户'},
                    {field: 'counts', title: '剩余单数'},
                    {field: 'status', title: '状态', selectList: {0:'未派单',1:'已派单'}},
                    {field: 'liandan_status', title: '联单状态', selectList: {0:' ',1:'已联单'},search: false},
                    {field: 'liandan_id', title: '联单ID'},
                    {field: 'create_time', title: '提交时间', search: 'range'},
                    //{field: 'update_time', title: '更新时间', search: 'range', templet: ea.table.date},
                    {width: 260, title: '操作', templet: ea.table.tool, operat: [
                        'delete',
                        [{
                            text: '联单',
                            url: init.liandan_url,
                            method: 'open',
                            auth: 'diyorder',
                            hidden: function (data) {
                                if (data.status == '0' && data.liandan_id == null) {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        }]
                        ]}
                ]],
            });

            ea.listen();
        },
        liandan:function(){
            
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