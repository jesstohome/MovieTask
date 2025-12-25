define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.user_recom_log/index',
        add_url: 'user.user_recom_log/add',
        edit_url: 'user.user_recom_log/edit',
        delete_url: 'user.user_recom_log/delete',
        export_url: 'user.user_recom_log/export',
        modify_url: 'user.user_recom_log/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'agent.name', title: '代理'},
                    {field: 'user.nickname', title: '会员用户'},
                    {field: 'puser.nickname', title: '邀请人'},
                    {field: 'award_money', title: '奖励金额', search: false},
                    {field: 'status', title: '状态', selectList: {0:'无效',1:'有效'}},
                    {field: 'valid_time', title: '成为有效时间', search: 'range', templet: ea.table.date},
                    {field: 'award_status', title: '领取奖励', selectList: {0:'未领取', 1:'已领取'}},
                    {field: 'take_time', title: '领取时间', search: 'range', templet: ea.table.date},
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