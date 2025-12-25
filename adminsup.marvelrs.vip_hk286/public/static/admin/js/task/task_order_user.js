define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'task.task_order_user/index',
        add_url: 'task.task_order_user/add',
        edit_url: 'task.task_order_user/edit',
        delete_url: 'task.task_order_user/delete',
        export_url: 'task.task_order_user/export',
        modify_url: 'task.task_order_user/modify',
        taskorder_url: 'task.task_order/index',
        addorder_url: 'task.task_order_user/addorder',
        product_url: 'product.product/index',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'id'},
                    {field: 'sn', title: '订单号'},
                    {field: 'user.username', title: '用户名'},
                    {field: 'user.mobile', title: '手机号'},
                    {field: 'name', title: '任务名称'},
                    {field: 'proportion', title: '佣金比例（%）'},
                    {field: 'done_price', title: '已成交'},
                    {field: 'total_num', title: '进度', search:false,templet: function (data) {
                            return data.done_num + '-' + data.total_num;
                        }},
                    // {field: 'done_num', title: '已完成数量'},
                    {field: 'status', title: '状态', selectList: {1:'未开启',2:'进行中',3:'已完成',4:'冻结',5:'已取消'}},
                    // {field: 'create_time', title: '创建时间'},
                    {width: 250, title: '操作', templet: ea.table.tool, operat: [[
                        {
                            text: '里程碑',
                            url: function (data) {
                                return init.taskorder_url + '?user_id=' + data.user_id + '&u_task_id=' + data.id;
                            },
                            method: 'open',
                            auth: 'taskorder',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        },
                        {
                            text: '添加订单',
                            url: init.addorder_url,
                            method: 'open',
                            auth: 'addorder',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        }
                    ],
                        'edit','delete']},
                ]],
            });

            ea.listen();
        },
        add: function () {
            ea.listen();
        },
        edit: function () {
            ea.listen();
        },
        taskorder: function () {
            ea.listen();
        },
        addorder: function () {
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

                var gindex = 0;
                tableSelect.render({
                    elem: '#goods',//定义输入框input对象 必填
                    checkedKey: 'goods',//表格的唯一建值，非常重要，影响到选中状态 必填
                    searchKey: 'keyword',	//搜索输入框的name值 默认keyword
                    searchPlaceholder: '关键词搜索',//搜索输入框的提示文字 默认关键词搜索
                    table: {
                        url: ea.url(init.product_url),
                        cols: [[
                            {type: 'checkbox' },
                            {field: 'id', title: 'ID', width: 80},
                            {field: 'title', title: '商品名称', search: 'select', width: 260},
                            {field: 'image', title: '商品图片', templet: ea.table.image},
                            {field: 'price', title: '商品价格', search: 'select', width: 110},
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
            ea.listen();
        },
    };
    return Controller;
});