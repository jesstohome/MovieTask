define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'agent.agent_stat/index',
        add_url: 'agent.agent_stat/add',
        edit_url: 'agent.agent_stat/edit',
        delete_url: 'agent.agent_stat/delete',
        export_url: 'agent.agent_stat/export',
        modify_url: 'agent.agent_stat/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                totalRow: true,
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false, totalRowText: '合计行'},
                    {field: 'adddate', title: '日期'},
                    {field: 'agent.name', title: '代理'},
                    {field: 'user_nums', title: '会员数量', search: false},
                    {field: 'new_user_nums', title: '新增会员', search: false, totalRow: true},
                    {field: 'active_user_nums', title: '活跃用户', search: false, totalRow: true},
                    {field: 'first_topup_nums', title: '首冲会员', search: false, totalRow: true},
                    {field: 'topup_nums', title: '充值人数', search: false, totalRow: true},
                    {field: 'topup_money', title: '充值金额', search: false, totalRow: true},
                    {field: 'cash_nums', title: '提现人数', search: false, totalRow: true},
                    {field: 'cash_money', title: '提现金额', search: false, totalRow: true},
                    {field: 'topup_cash', title: '充值差额', search: false, totalRow: true},
                    {field: 'inc_money', title: '上分', search: false, totalRow: true},
                    {field: 'dec_money', title: '下分', search: false, totalRow: true},
                    {field: 'register_money', title: '注册礼金', search: false, totalRow: true},
                    // {field: 'gift_money', title: '赠送礼金'},
                    {field: 'update_time', title: '统计时间', search: 'range'},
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