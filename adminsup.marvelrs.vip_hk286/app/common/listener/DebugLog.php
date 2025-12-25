<?php 
namespace app\common\listener;

/**
 * 报错日志记录
 */
class DebugLog
{
    public function handle($log=null)
    {
        $log = $log->log ?? [];
        if ($log) {
            $errors = [];
            if (isset($log['error'])) {
                $errors = is_array($log['error']) ? $log['error'] : explode(',', $log['error']);
            } else {
                $errors = is_array($log) ? $log : explode(',', $log);
            }
            if ($errors) {
                foreach ($errors as $error) {
//                    $this->sendMsg1(is_array($error) ? json_encode($error) : $error, 'text');
                }
            }
        }

//        $this->sendMsg2('您有新的订单需要处理
//         >订单编号:<font color="comment">2021555555555</font>
//         >下单用户:<font color="comment">王某某(132***5565)</font>
//         >下单时间:<font color="comment">2021-11-11 11:11:11</font>
//         >服务地址:<font color="comment">华山龙城小区11号楼1单元1111</font>', 'markdown');
    }

    private function sendMsg1($content=null, $msgtype='text', $user_list=[])
    {
        $url = 'https://qyapi.weixin.qq.com/cgi-bin/webhook/send?key=';
        return $this->requestPost($url, json_encode(['msgtype'=>$msgtype, 'text'=>['content'=>'【'.sysconfig('site','logo_title').'】'.$content, 'mentioned_list'=>$user_list]], JSON_UNESCAPED_UNICODE));
    }

    public function sendMsg2($content=null, $msgtype='markdown')
    {
        $url = 'https://qyapi.weixin.qq.com/cgi-bin/webhook/send?key=';
        return $this->requestPost($url, json_encode(['msgtype'=>$msgtype, 'markdown'=>['content'=>'【'.sysconfig('site','logo_title').'】'.$content]], JSON_UNESCAPED_UNICODE));
    }

    private function requestPost($url, $param=[], $method = "POST")
    {
        if (empty($url)) return;

        if (!empty($param) and is_array($param)) {
            $param = urldecode(json_encode($param));
        } else {
            $param = strval($param);
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);     //  不进行ssl 认证
        if (strcmp($method, "POST") == 0) {  // POST 操作
            curl_setopt($ch, CURLOPT_POST, true);
        } else if (strcmp($method, "DELETE") == 0) { // DELETE操作
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        }
        curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-type: Application/json'));
        $result = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if (empty($result)) {
            return false;
        }
        return $result;
    }
}

//  以下是 BUG信息
//think\event\LogWrite Object (
//    [channel] => file
//    [log] => Array
//    (
//        [error] => Array
//        (
//            [0] => [0]方法不存在:app\api\controller\Test->ajlfjldajfd()
//        )
//    )
//)