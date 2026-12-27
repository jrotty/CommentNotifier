<?php

use Widget\Options;

class CommentNotifier_Action extends Typecho_Widget implements Widget_Interface_Do
{
    public function execute()
    {
    }

    public function action()
    {
        $plugin = Options::alloc()->plugin('CommentNotifier');

        if (!isset($_REQUEST['auth']) || $_REQUEST['auth'] != $plugin->auth) {
            echo '密钥不正确';
            return;
        }

        $param = [
            'to' => isset($_REQUEST['to']) ? $_REQUEST['to'] : $plugin->adminfrom,
            'fromName' => isset($_REQUEST['fromName']) ? $_REQUEST['fromName'] : $plugin->fromName,
            'subject' => isset($_REQUEST['subject']) ? $_REQUEST['subject'] : 'CommentNotifier 测试邮件',
            'html' => isset($_REQUEST['html']) ? $_REQUEST['html'] : '这是一封测试邮件，收到即表示发信正常。',
        ];

        // 与正式发信共用同一分派逻辑，自动适配 SMTP / 阿里云推送 / API 三种模式
        $result = \TypechoPlugin\CommentNotifier\Plugin::send($param);
        $modes = ['smtp' => 'SMTP', 'aliyun' => '阿里云推送', 'api' => 'API'];
        $mode = isset($modes[$plugin->tuisongtype]) ? $modes[$plugin->tuisongtype] : $plugin->tuisongtype;

        if ($result) {
            echo '[' . $mode . '] 测试邮件已提交发送成功，请查收！';
        } else {
            echo '[' . $mode . '] 测试邮件发送失败，请检查发信配置；开启“记录日志”后可查看 log.txt 中的详细错误。';
        }
    }
}
