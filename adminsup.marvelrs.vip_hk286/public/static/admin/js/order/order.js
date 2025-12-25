define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'order.order/index',
        add_url: 'order.order/add',
        edit_url: 'order.order/edit',
        delete_url: 'order.order/delete',
        export_url: 'order.order/export',
        modify_url: 'order.order/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'user.username', title: '用户名'},
                    {field: 'user.mobile', title: '手机号'},
                    {field: 'order_sn', title: '订单号'},
                    {field: 'pay_order_sn', title: '支付订单号'},
                    {field: 'total_price', title: '总价格', search: false},
                    {field: 'pay_price', title: '支付金额', search: false},
                    {field: 'paytype', title: '支付方式', search: 'select', selectList: Config.paytypeList},
                    // {field: 'platform', title: '支付平台', search: false, hide: true},
                    {field: 'trade_no', title: '第三方订单号', hide: true},
                    {field: 'pay_time', title: '支付时间', search: 'range', templet: ea.table.date},
                    {field: 'status', title: '状态', search: 'select', selectList: Config.statusList},
                    {field: 'create_time', title: '添加时间', search: 'range'}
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