<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 31.08.2018 13:59
 * @project oboima-gm
 */

class OboimaXmlTestController extends FController
{
    public function actionUserCreate()
    {
        $user = [
            'name' => 'Пупкина Василиса',
            'guid' => 'pup9c3f7-90e6-11df-8bfa-90e6ba9d21e5',
            'email' => 'vasilisa@oboi-ma.ru',
            'manager' => '1',

            'password' => '',
            'partner_type' => '',
            'notification' => '',
            'position' => 'Управляющий',
            'phone' => '',
        ];

        $request = Yii::app()->request;
        foreach ($user as $field => $value)
        {
            $value = $request->getParam($field, null);
            if (null !== $value)
                $user[$field] = $value;
        }

        $_POST = [];
        $_GET = [];
        $_REQUEST = [];

        $_POST['xml'] = trim(<<<EOT
<?xml version="1.0" encoding="windows-1251"?>
<user guid="{$user['guid']}" name="{$user['name']}" password="{$user['password']}" partner_type="{$user['partner_type']}" notification="{$user['notification']}" position="{$user['position']}" email="{$user['email']}" phone="{$user['phone']}" manager="{$user['manager']}"/>
EOT
        );

        $this->forward('oboimaApi/userCreate');
    }

    public function actionUserUpdate()
    {

        $_POST['xml'] = trim(<<<EOT

EOT
    );

        $this->forward('oboimaApi/userUpdate');
    }

    public function actionToken()
    {
        $_POST['xml'] = trim(<<<EOT

EOT
        );

        $this->forward('oboimaApi/token');
    }

    public function actionMessageCreate()
    {
        $message = [
            'guid' => self::makePseudoGuid('mes'),
            'date' => date('Y.m.d\TH:i'),
            'number' => '0033',
            'order_guid' => self::makePseudoGuid('ord'),
            'manager_guid' => self::getRandManagerGuid(),
            'customer_guid' => '',
            'detail' => 'привет',
            'type' => 1,
            'status' => '',
        ];

        $request = Yii::app()->request;
        foreach ($message as $field => $value)
        {
            $value = $request->getParam($field, null);
            if (null !== $value)
                $message[$field] = $value;
        }

        $_POST = [];
        $_GET = [];
        $_REQUEST = [];

        $_POST['xml'] = trim(<<<EOT
<?xml version="1.0" encoding="windows-1251"?>
<message guid="{$message['guid']}" date="{$message['date']}" number="{$message['number']}" order_guid="{$message['order_guid']}" manager_guid="{$message['manager_guid']}" customer_guid="{$message['customer_guid']}" detail="{$message['detail']}" type="{$message['type']}" status="{$message['status']}"/>
EOT
        );

        $this->forward('oboimaApi/message');
    }


    protected static function makePseudoGuid($prefix = '')
    {
        $length = 32;
        $chars = array_merge(range(0,9), range('a','z'), range('A','Z'));
        shuffle($chars);
        $sketch = implode(array_slice($chars, 0, $length));
        $sketch = $prefix . mb_substr($sketch, mb_strlen($prefix));

        // 8-4-4-4-12
        $parts = [
            mb_substr($sketch, 0, 8),
            mb_substr($sketch, 8, 4),
            mb_substr($sketch, 12, 4),
            mb_substr($sketch, 16, 4),
            mb_substr($sketch, 20, 12),
        ];
        return implode('-', $parts);
    }

    protected static function getRandManagerGuid()
    {
        $sql = "SELECT `external_id` FROM {{user}} WHERE `manager` = 1 AND `external_id` != '' AND `external_id` NOT IS NULL";
        $list = Yii::app()->db->createCommand($sql)->queryAll();

        if (empty($list))
            return self::makePseudoGuid('usr');

        shuffle($list);
        return reset($list);
    }
}