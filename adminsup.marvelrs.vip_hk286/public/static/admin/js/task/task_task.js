define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'task.task_task/index',
        add_url: 'task.task_task/add',
        edit_url: 'task.task_task/edit',
        delete_url: 'task.task_task/delete',
        export_url: 'task.task_task/export',
        modify_url: 'task.task_task/modify',
        product_url: 'product.product/index',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh',
                    [{
                        text: '添加',
                        url: init.add_url,
                        method: 'open',
                        auth: 'add',
                        class: 'layui-btn layui-btn-normal layui-btn-sm',
                        icon: 'fa fa-plus ',
                        // extend: 'data-full="true"',
                    }], 'delete'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID'},
                    {field: 'name', title: '任务名称'},
                    {field: 'proportion', title: '佣金比例'},
                    {field: 'mode', search: 'select', selectList: {"1":"即时模式","2":"预制模式","3":"固定模式"}, title: '订单模式'},
                    {field: 'status', search: 'select', selectList: {0:"禁用",1:"启用"}, title: '状态', templet: ea.table.switch},
                    {field: 'remark', title: '备注说明', templet: ea.table.text},
                    {field: 'create_time', title: '创建时间'},
                    {width: 150, title: '操作', templet: ea.table.tool},
                ]],
            });

            ea.listen();
        },
        add: function () {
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
        edit: function () {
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
                    searchPlaceholder: '关键词搜索',//搜索输入框的提示文字 默认关键词搜索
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
    };
    return Controller;
});