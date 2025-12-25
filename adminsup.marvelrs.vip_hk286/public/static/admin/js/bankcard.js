define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'bankcard/index',
        add_url: 'bankcard/add',
        edit_url: 'bankcard/edit',
        delete_url: 'bankcard/delete',
        export_url: 'bankcard/export',
        modify_url: 'bankcard/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID'},
                    {field: 'name', title: '名称'},
                    {field: 'logo', title: '图标', templet: ea.table.image},
                    {field: 'image', title: '背景图', templet: ea.table.image},
                    {field: 'bankcode', title: '银行编码'},
                    {field: 'color', title: '背景颜色'},
                    {field: 'single_amount', title: '单笔支付限额'},
                    {field: 'day_amount', title: '每日支付限额'},
                    {field: 'sort', title: '排序', edit: 'text'},
                    {width: 120, title: '操作', templet: ea.table.tool},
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
    };
    return Controller;
});