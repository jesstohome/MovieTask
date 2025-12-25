define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'order.order_product/index',
        add_url: 'order.order_product/add',
        edit_url: 'order.order_product/edit',
        delete_url: 'order.order_product/delete',
        export_url: 'order.order_product/export',
        modify_url: 'order.order_product/modify',
        detail_url: 'order.order_product/detail',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'user.nickname', title: '会员用户'},
                    // {field: 'puser.nickname', title: '邀请人', hide: true},
                    {field: 'order_sn', title: '订单号'},
                    {field: 'order_price', title: '订单金额', search: false},
                    {field: 'pay_price', title: '支付金额', search: false},
                    {field: 'product_title', title: '商品名称'},
                    {field: 'product_image', title: '商品图片', templet: ea.table.image, search: false},
                    {field: 'activity_id', title: '活动商品', templet: function (data) {
                        return data.activity_id ? '是' : '否';
                    }, search: false, hide: true},
                    {field: 'paytype', title: '支付方式', selectList: Config.paytypeList, hide: true},
                    {field: 'trade_no', title: '第三方订单号', hide: true},
                    {field: 'pay_time', title: '支付时间', search: 'range'},
                    {field: 'start_date', title: '开始日期', search: 'range', hide: true},
                    {field: 'end_date', title: '结束日期', search: 'range', hide: true},
                    {field: 'total_days', title: '总周期（天）', search: false, hide: true},
                    {field: 'settle_type', title: '结算方式', selectList: Config.settleTypeList},
                    {field: 'month_earn', title: '月分红', search: false, hide: true},
                    {field: 'run_days', title: '已运行时间（天）', search: false, hide: true},
                    {field: 'day_earn', title: '日收益', search: false, hide: true},
                    {field: 'total_earn', title: '总收益', search: false, hide: true},
                    {field: 'taked_earn', title: '已领取收益', search: false, hide: true},
                    {field: 'status', title: '状态', selectList: Config.statusList},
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