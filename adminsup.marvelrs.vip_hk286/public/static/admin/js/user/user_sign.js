define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.user_sign/index',
        add_url: 'user.user_sign/add',
        edit_url: 'user.user_sign/edit',
        delete_url: 'user.user_sign/delete',
        export_url: 'user.user_sign/export',
        modify_url: 'user.user_sign/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'user.nickname', title: '用户会员'},
                    {field: 'sign_date', title: '签到日期'},
                    {field: 'sign_money', title: '签到金额', search: false},
                    {field: 'max_sign_nums', title: '最大连续签到天数'},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    // {width: 250, title: '操作', templet: ea.table.tool},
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