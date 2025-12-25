<?php

namespace app\common\model;

use app\api\model\UserLevel;

/**
 * 会员模型.
 */
class User extends TimeModel
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = 'updatetime';
    protected $deleteTime = false;
    // 追加属性
    protected $append = [

    ];

    /**
     * 获取会员的组别.
     */
    public function getGroupAttr($value, $data)
    {
        return UserGroup::find($data['group_id']);
    }

    public function getAvatarAttr($value)
    {
        return $value ?: request()->domain().'/upload/20220418/ae6c88330f04eca765d404138e0b2e2f.png';
    }

    /**
     * 获取验证字段数组值
     *
     * @param string $value
     * @param array  $data
     *
     * @return object
     */
    public function getVerificationAttr($value, $data)
    {
        $value = array_filter((array) json_decode($value, true));
        $value = array_merge(['email' => 0, 'mobile' => 0], $value);

        return (object) $value;
    }

    /**
     * 设置验证字段.
     *
     * @param mixed $value
     *
     * @return string
     */
    public function setVerificationAttr($value)
    {
        $value = is_object($value) || is_array($value) ? json_encode($value) : $value;

        return $value;
    }

    public static function getQrcode($user_id)
    {
        if ($user_id) {
            $qrcode = set_qrcode($user_id);
            if ($qrcode === false) {
                $Wechat = new \fast\Wechat(config('api.wechat.appid'), config('api.wechat.app_secret'));

                $qrcode = $Wechat->MiniQrCodeCreate(['page'=>'pages/index2/index2', 'scene'=>'p=index&u='.$user_id]);
                $qrcode = set_qrcode($user_id, $qrcode);
            }
        }
        if ($qrcode === false){
            return request()->domain().'/upload/20210724/3ce49f3f651866f681436e9bc4ec9904.png';
        }
        return $qrcode;
    }

    /**
     * 变更会员余额.
     *
     * @param int    $money   余额
     * @param int    $user_id 会员ID
     * @param string $memo    备注
     * @param string $kind    类型: topup=充值,register=注册彩金,recom=推广收入,consume=消费(抢单),amountback=返还本金,order_earn=订单收益,
     *                              commission1=一级佣金,commission2=二级佣金,commission3=三级佣金,valid=可提现,cash=提现,
     *                              cashback=提现返还 ,sign=签到,wk=挖矿收入,game=游戏收入,money=余额,recom_topup=邀请会员首充奖励
     */
    public static function money($money, $user_id, $memo, $kind, $extend=[])
    {
        $user = self::find($user_id);
        if ($user && $money != 0) {
            $before = $user->money;
            if (!in_array($kind, ['valid'])) {
                $after = function_exists('bcadd') ? bcadd($user->money, $money, 2) : $user->money + $money;
            } else {
                $after = $user->money;
            }
//            //更新会员信息
//            $user->money = $after;
            $newUser = self::where('id', $user->id);
            if (!in_array($kind, ['valid'])) {
                $newUser = $newUser->inc('money', $money);
            }
            $update = [];
            switch ($kind) {
                case 'topup': // 余额充值
                    $extend['before_topup_money'] = $user->topup_money;
                    $newUser = $newUser->inc('topup_money', $money);
                    $extend['after_topup_money'] = bcadd($user->topup_money, $money, 2);
                    break;
                case 'sign': // 签到收益
                    $extend['before_sign_money'] = $user->sign_money;
                    $newUser = $newUser->inc('sign_money', $money);
                    $extend['after_sign_money'] = bcadd($user->sign_money, $money, 2);
                    break;
                case 'wk': // 挖矿收益
                    $extend['before_wk_money'] = $user->wk_money;
                    $newUser = $newUser->inc('wk_money', $money);
                    $extend['after_wk_money'] = bcadd($user->wk_money, $money, 2);
                    break;
                case 'recom': // 邀请佣金
                    $extend['before_recom_money'] = $user->recom_money;
                    $newUser = $newUser->inc('recom_money', $money);
                    $extend['after_recom_money'] = bcadd($user->recom_money, $money, 2);

                    $extend['before_valid_money'] = $user->valid_money;
                    $newUser = $newUser->inc('valid_money', $money);
                    $extend['after_valid_money'] = bcadd($user->valid_money, $money, 2);
                    break;
                case 'recom_topup': // 邀请会员 首充奖励
                    $extend['before_recom_money'] = $user->recom_money;
                    $newUser = $newUser->inc('recom_money', $money);
                    $extend['after_recom_money'] = bcadd($user->recom_money, $money, 2);
                    break;
                case 'game': // 游戏收益
                    $extend['before_game_money'] = $user->game_money;
                    $newUser = $newUser->inc('game_money', $money);
                    $extend['after_game_money'] = bcadd($user->game_money, $money, 2);
                    break;
//                case 'register': // 注册彩金
                case 'valid': // 提现余额(此处无效)
                case 'cash': // 提现金额
                case 'cashback': // 提现失败，资金返还
                    $extend['before_valid_money'] = $user->valid_money;
                    $valid_money = bcadd($user->valid_money, $money, 2);
                    $user_valid_money = $valid_money > $after ? $after : $valid_money;
                    $newUser = $newUser->inc('valid_money', bcsub($user_valid_money, $user->valid_money, 2));
                    $extend['after_valid_money'] = $user_valid_money;
                    break;
                case 'consume':
                    // 余额消费，如果剩余余额大于可提现余额，则：可提现余额=余额
                    if ($after < $user->valid_money) {
                        $extend['before_valid_money'] = $user->valid_money;
                        $newUser = $newUser->dec('valid_money', bcsub($user->valid_money, $after, 2));
                        $extend['after_valid_money'] = $after;
                    }
                    break;
                case 'amountback':
                    // 余额消费，如果剩余余额大于可提现余额，则：可提现余额=余额
                    $extend['before_order_money'] = $user->order_money;
                    $newUser = $newUser->inc('order_money', $money);
                    $extend['after_order_money'] = bcadd($user->order_money, $money, 2);
                    break;
                case 'order_earn':
                    // 余额消费，如果剩余余额大于可提现余额，则：可提现余额=余额
                    $extend['before_order_earn'] = $user->order_earn;
                    $newUser = $newUser->inc('order_earn', $money);
                    $extend['after_order_earn'] = bcadd($user->order_earn, $money, 2);
                    break;
                case 'commission1':
                    // 一级佣金收益
                    $extend['before_commission1'] = $user->commission1;
                    $newUser = $newUser->inc('commission1', $money);
                    $extend['after_commission1'] = bcadd($user->commission1, $money, 2);
                    break;
                case 'commission2':
                    // 二级佣金收益
                    $extend['before_commission2'] = $user->commission2;
                    $newUser = $newUser->inc('commission2', $money);
                    $extend['after_commission2'] = bcadd($user->commission2, $money, 2);
                    break;
                case 'commission3':
                    // 三级佣金收益
                    $extend['before_commission3'] = $user->commission3;
                    $newUser = $newUser->inc('commission3', $money);
                    $extend['after_commission3'] = bcadd($user->commission3, $money, 2);
                    break;
            }

            $newUser->update($update);
            //写入日志
            UserMoneyLog::create([
                'user_id' => $user_id,
                'agent_id' => $user->agent_id,
                'kind'    => $kind,
                'before_money'  => $before,
                'money'   => $money,
                'after_money'   => $after,
                'memo'    => $memo,
                'order_id' => $extend['order_id'] ?? 0,
                'extend'    => json_encode($extend),
                'is_system' => $extend['is_system'] ?? 0,
                'admin_name' => $extend['admin_name'] ?? null,
            ]);
        }
    }

    /**
     * 变更会员积分.
     *
     * @param int    $score   积分
     * @param int    $user_id 会员ID
     * @param string $memo    备注
     */
    public static function score($score, $user_id, $memo)
    {
//        $user = self::find($user_id);
//        if ($user && $score != 0) {
//            $before = $user->score;
//            $after = $user->score + $score;
//            $level = self::nextlevel($after);
//            //更新会员信息
//            $user->save(['score' => $after, 'level' => $level]);
//            //写入日志
//            ScoreLog::create([
//                'user_id' => $user_id,
//                'score'   => $score,
//                'before'  => $before,
//                'after'   => $after,
//                'memo'    => $memo,
//            ]);
//        }
    }

    /**
     *
     * @return int
     */
    public static function updateLevel($user_id, $checkOrderPrice=1)
    {
        if ($checkOrderPrice) {
            // 检查是否有进行中的订单  有则不升级
            $count = OrderProduct::where('user_id', $user_id)->where('status', 'in', [0, 1])->order('id desc')->count();
            if ($count) return ;
        }
        $user = self::find($user_id);
        // 检查是否达到升级标准
        $nextLevel = self::nextLevel($user->level, $user->money);
        if ($nextLevel && $nextLevel > $user->level) {
            $user->level = $nextLevel;
            $user->save();
        }
    }

    public static function nextLevel($level, $money)
    {
        $levelList = UserLevel::where('level', '>', $level)->order('level desc')->select();
        $newLevel = $level;
        foreach ($levelList as $item) {
            if ($money >= $item->upgrade_money) {
                $newLevel = $item->level;
                break;
            }
        }
        return $newLevel;
    }
}
