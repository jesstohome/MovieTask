<?php
namespace app\common\model;

class Bankcard extends TimeModel
{
    protected $name = "bankcard";

    protected $deleteTime = false;

    public function getLogoAttr($value, $data)
    {
        return deal_images($value);
    }

    public function getImageAttr($value, $data)
    {
        return deal_images($value);
    }

    public static function list_data()
    {
        return self::order('sort desc, id asc')->select();
    }

    public static function getBankcard($bankcode, $params=[])
    {
        $card = self::getByBankcode($bankcode);
        if (!$card) {
            $card = self::create([
                'name' => $params['bank'],
                'bankcode' => $params['bankcode'],
                'sort' => 99,
            ]);
        }
        return $card;
    }
}