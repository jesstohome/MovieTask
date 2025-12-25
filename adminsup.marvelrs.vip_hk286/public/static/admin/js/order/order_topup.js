define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'order.order_topup/index',
        add_url: 'order.order_topup/add',
        edit_url: 'order.order_topup/edit',
        delete_url: 'order.order_topup/delete',
        export_url: 'order.order_topup/export',
        modify_url: 'order.order_topup/modify',
        payed_url: 'order.order_topup/payed',
        cancel_url: 'order.order_topup/cancel',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'puser.username', title: '上级用户'},
                    {field: 'user.username', title: '用户名'},
                    {field: 'user.mobile', title: '手机号'},
                    {field: 'order_sn', title: '订单号'},
                    {field: 'order_price', title: '订单价格', search: false},
                    {field: 'pay_price', title: '支付金额', search: false},
                    {field: 'paytype', title: '支付方式', search: 'select', selectList: Config.paytypeList},
                    {field: 'image', title: '支付凭证', search: false, templet: ea.table.image},
                    {field: 'trade_no', title: '第三方订单号'},
                    {field: 'status', title: '状态', search: 'select', selectList: {"nopay":"未支付","payed":"已支付","cancel":"已取消"}},
                    {field: 'pay_time', title: '支付时间', search: 'range', templet: ea.table.date},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    {width: 150, title: '操作', templet: ea.table.tool, operat: [
                        [{
                            text: '取消',
                            title: '您确定要取消此订单吗？',
                            url: init.cancel_url,
                            method: 'ajax',
                            auth: 'cancel',
                            hidden: function (data) {
                                if (data.status == 'nopay') {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-danger',
                        },{
                            text: '成功',
                            title: '您确认此订单支付成功了吗？',
                            url: init.payed_url,
                            method: 'ajax',
                            auth: 'payed',
                            hidden: function (data) {
                                if (data.status == 'nopay') {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-success',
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
    };
    return Controller;
});