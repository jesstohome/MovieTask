define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'order.order_cash/index',
        add_url: 'order.order_cash/add',
        edit_url: 'order.order_cash/edit',
        delete_url: 'order.order_cash/delete',
        export_url: 'order.order_cash/export',
        modify_url: 'order.order_cash/modify',
        detail_url: 'order.order_cash/detail',
        query_url: 'order.order_cash/query',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'puser.nickname', title: '上级用户'},
                    {field: 'user.nickname', title: '用户'},
                    {field: 'order_sn', title: '订单号'},
                    {field: 'cash_price', title: '提现价格', search: false},
                    {field: 'get_price', title: '到账金额', search: false},
                    {field: 'cash_fee', title: '提现手续费', search: false},
                    {field: 'paytype', title: '支付方式', search: 'select', selectList: Config.paytypeList},
                    {field: 'trade_no', title: '第三方订单号', hide: true},
                    {field: 'bank', title: '开户行', hide: true},
                    {field: 'status', title: '状态', search: 'select', selectList: Config.statusList},
                    {field: 'trans_status', title: '状态', search: 'select', selectList: {'ing':'转账中', 'success':'转账成功', 'fail':'转账失败'}},
                    {field: 'audit_time', title: '支付时间', search: 'range', templet: ea.table.date},
                    {field: 'admin_name', title: '审核人员'},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    {width: 150, title: '操作', templet: ea.table.tool, operat: [
                        [{
                            text: '详情',
                            url: init.detail_url,
                            method: 'open',
                            auth: 'detail',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        },
                            // {
                            //     text: '转账查询',
                            //     url: init.query_url,
                            //     method: 'ajax',
                            //     auth: 'query',
                            //     hidden: function (data) {
                            //         if (data.status == 'traning') {
                            //             return false;
                            //         }
                            //         return true;
                            //     },
                            //     class: 'layui-btn layui-btn-xs layui-btn-normal',
                            // }
                        ]]}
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