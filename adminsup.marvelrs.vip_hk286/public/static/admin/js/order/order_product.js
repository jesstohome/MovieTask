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
        dongjie_url: 'order.order_product/dongjie',
        jiedong_url: 'order.order_product/jiedong',
        jiesuan_url: 'order.order_product/jiesuan',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: '订单ID', search: false},
                    {field: 'user.nickname', title: '会员用户'},
                    // {field: 'puser.nickname', title: '邀请人', hide: true},
                    //{field: 'order_sn', title: '订单号'},
                    {field: 'price', title: '订单金额', search: false},
                    {field: 'number', title: '订单数量', search: false},
                    {field: 'order_type', title: '订单类型', selectList: {0:'自动派单',1:'手动派单',2:'预派单'}},
                    {field: 'yongjin_rate', title: '佣金比例%', search: false},
                    {field: 'name', title: '商品名称'},
                    {field: 'image', title: '商品图片', templet: ea.table.image, search: false},
                    // {field: 'activity_id', title: '活动商品', templet: function (data) {
                    //     return data.activity_id ? '是' : '否';
                    // }, search: false, hide: true},
                    // {field: 'paytype', title: '支付方式', selectList: Config.paytypeList, hide: true},
                    // {field: 'trade_no', title: '第三方订单号', hide: true},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    {field: 'update_time', title: '更新时间'},
                    //{field: 'pay_time', title: '提交时间', search: 'range', templet: ea.table.date},
                    // {field: 'start_date', title: '开始日期', search: 'range', hide: true},
                    // {field: 'end_date', title: '结束日期', search: 'range', hide: true},
                    // {field: 'total_days', title: '总周期（天）', search: false, hide: true},
                    // {field: 'settle_type', title: '结算方式', selectList: Config.settleTypeList},
                    // {field: 'month_earn', title: '月分红', search: false, hide: true},
                    // {field: 'run_days', title: '已运行时间（天）', search: false, hide: true},
                    // {field: 'day_earn', title: '日收益', search: false, hide: true},
                    // {field: 'total_earn', title: '总收益', search: false, hide: true},
                    // {field: 'taked_earn', title: '已领取收益', search: false, hide: true},
                    //{field: 'status', title: '状态', selectList: Config.statusList},
                    {field: 'status', title: '状态', selectList: {1:'未付款',2:'已付款',3:'已冻结'}},
                    {field: 'liandan_status', title: '联单状态', selectList: {0:' ',1:'联单中',2:'联单完成'},search: false},
                    {field: 'liandan_id', title: '联单ID'},
                    
                    // {width: 80, title: '操作', templet: ea.table.tool, operat: [
                    //     [{
                    //         text: '详情',
                    //         url: init.detail_url,
                    //         method: 'open',
                    //         auth: 'detail',
                    //         class: 'layui-btn layui-btn-xs layui-btn-normal',
                    //     }]]}
                    {width: 150, title: '操作', templet: ea.table.tool, operat: [
                        [{
                            text: '冻结',
                            title: '您确定要冻结此订单吗？',
                            url: init.dongjie_url,
                            method: 'ajax',
                            auth: 'dongjie',
                            hidden: function (data) {
                                if (data.status == '1') {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-danger',
                        },{
                            text: '解冻',
                            title: '您确认要解冻此订单吗？',
                            url: init.jiedong_url,
                            method: 'ajax',
                            auth: 'jiedong',
                            hidden: function (data) {
                                if (data.status == '3') {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-success',
                        },{
                            text: '编辑',
                            url: init.edit_url,
                            method: 'open',
                            auth: 'edit',
                            hidden: function (data) {
                                if (data.status != '2') {
                                    return false;
                                }
                                return true;
                            },
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        },{
                            text: '完成',
                            title: '您确认要强制完成此订单吗？',
                            url: init.jiesuan_url,
                            method: 'ajax',
                            auth: 'jiesuan',
                            hidden: function (data) {
                                if (data.status == '1') {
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
        detail: function () {
            ea.listen();
        },
    };
    return Controller;
});