define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'order.order_earn/index',
        add_url: 'order.order_earn/add',
        edit_url: 'order.order_earn/edit',
        delete_url: 'order.order_earn/delete',
        export_url: 'order.order_earn/export',
        modify_url: 'order.order_earn/modify',
        detail_url: 'order.order_earn/detail',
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
                    {field: 'order_sn', title: '订单号'},
                    {field: 'level', title: '会员等级', hide: true, selectList: {1: 'LV1', 2: 'LV2', 3: 'LV3', 4: 'LV4', 5: 'LV5', 6: 'LV6'}},
                    {field: 'order_price', title: '订单金额', search: false},
                    {field: 'earn_rate', title: '佣金比例', search: false, hide: true},
                    {field: 'order_earn', title: '订单佣金收益', search: false},
                    {field: 'puser.nickname', title: '用户上级', hide: true},
                    {field: 'earn_rate1', title: '上级佣金比例', search: false, hide: true},
                    {field: 'order_earn1', title: '上级佣金收益', search: false},
                    {field: 'ppuser.nickname', title: '用户上上级', hide: true},
                    {field: 'earn_rate2', title: '上上级佣金比例', search: false, hide: true},
                    {field: 'order_earn2', title: '上上级佣金收益', search: false},
                    {field: 'pppuser.nickname', title: '用户上上上级', hide: true},
                    {field: 'earn_rate3', title: '上上上级佣金比例', search: false, hide: true},
                    {field: 'order_earn3', title: '上上上级佣金收益', search: false},
                    {field: 'status', title: '状态', selectList: {0:'未结算',2:'已结算'}},
                    {field: 'memo', title: '备注信息', hide: true},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    {width: 80, title: '操作', templet: ea.table.tool, operat: [
                        [{
                            text: '详情',
                            url: init.detail_url,
                            method: 'open',
                            auth: 'detail',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        }]]}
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
        detail: function () {
            ea.listen();
        },
    };
    return Controller;
});