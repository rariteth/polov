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

        self::clearGlobals();

        self::setXml(<<<EOT
<?xml version="1.0" encoding="windows-1251"?>
<user guid="{$user['guid']}" name="{$user['name']}" password="{$user['password']}" partner_type="{$user['partner_type']}" notification="{$user['notification']}" position="{$user['position']}" email="{$user['email']}" phone="{$user['phone']}" manager="{$user['manager']}"/>
EOT
        );

        $this->forward('oboimaApi/userCreate');
    }

    public function actionUserUpdate()
    {
        self::clearGlobals();

        self::setXml(<<<EOT

EOT
    );

        $this->forward('oboimaApi/userUpdate');
    }

    public function actionToken()
    {
        self::clearGlobals();

        self::setXml(<<<EOT

EOT
        );

        $this->forward('oboimaApi/token');
    }

    public function actionMessageCreate()
    {
        $request = Yii::app()->request;

        $message = [
            'guid' => self::makePseudoGuid(\oboima\model\ChatMessage::class, 'guid', 'mes'),
            'date' => date('Y.m.d\TH:i'),
            'order_guid' => self::getRandOrderGuidOfUser($request->getParam('user_id', null)),
            'manager_guid' => self::getRandManagerGuid(),
            'customer_guid' => '',
            'detail' => 'Некое тестовое сообщение',
            'type' => 1,
            'status' => '',
        ];

        foreach ($message as $field => $value)
        {
            $value = $request->getParam($field, null);
            if (null !== $value)
                $message[$field] = $value;
        }

        self::clearGlobals();

        self::setXml(<<<EOT
<?xml version="1.0" encoding="windows-1251"?>
<message guid="{$message['guid']}" date="{$message['date']}" number="{$message['number']}" order_guid="{$message['order_guid']}" manager_guid="{$message['manager_guid']}" customer_guid="{$message['customer_guid']}" detail="{$message['detail']}" type="{$message['type']}" status="{$message['status']}"/>
EOT
        );

        $this->forward('oboimaApi/message');
    }

    public function actionInvoiceCreate()
    {
        $request = Yii::app()->request;

        $data = [
            'Guid' => self::makePseudoGuid(\oboima\model\OboimaInvoice::class, 'guid', 'inv'),
            'order_guid' => self::getRandOrderGuidOfUser($request->getParam('user_id', null)),
            'customer_guid' => '',
            'Номер' => '',
            'ДатаОплаты' => '',
            'Сумма' => '100',
            'Заблокирован' => 'Нет',
        ];

        foreach ($data as $field => $value)
        {
            $value = $request->getParam($field, null);
            if (null !== $value)
                $data[$field] = $value;
        }

        self::clearGlobals();

        $guid = $data['guid'] ?? $data['GUID'] ?? $data['Guid'];
        self::setXml(<<<EOT
<?xml version="1.0" encoding="windows-1251"?>
<invoice guid="{$guid}" Номер="{$data['Номер']}" ДатаОплаты="{$data['ДатаОплаты']}" Сумма="{$data['Сумма']}" Заблокирован="{$data['Заблокирован']}" order_guid="{$data['order_guid']}" customer_guid="{$data['customer_guid']}"/>
EOT
        );

        $this->forward('oboimaApi/invoice');
    }


    protected static function makePseudoGuid($modelClass, $attribute, $prefix = '')
    {
        $length = 32;
        $chars = array_merge(range(0,9), range('a','z'), range('A','Z'));
        do
        {
            $sketch = $prefix;
            for ($i = mb_strlen($sketch); $i <= $length; $i ++)
            {
                $sketch .= Arr::random($chars);
            }
        }
        while (!empty($modelClass) && !empty($attribute) && /** @var CActiveRecord $modelClass */ $modelClass::model()->findByAttributes([$attribute => $sketch]));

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
        $sql = "SELECT `external_id` FROM {{user}} WHERE `manager` = 1 AND `external_id` != '' AND `external_id` IS NOT NULL";
        $list = Yii::app()->db->createCommand($sql)->queryAll();
        $list = Arr::getColumn($list, 'external_id');

        if (empty($list))
            return self::makePseudoGuid(\User::class, 'external_id', 'usr');

        return Arr::random($list);
    }

    protected static function getRandOrderGuidOfUser($userId = null)
    {
        $rep = new \argilla\order\repository\OrderRepository();
        $orders = $rep->getOrdersOfUser($userId);

        if (!empty($orders))
        {
            $order = Arr::random($orders);
            return $order->getExternalId();
        }

        return self::makePseudoGuid(false, false, 'ord');
    }

    protected static function clearGlobals()
    {
        $_POST = [];
        $_GET = [];
        $_REQUEST = [];
    }

    protected static function setXml($xml, $encoding = 'Windows-1251')
    {
        $xml = trim($xml);
        /*
        if (!empty($encoding))
            $xml = mb_convert_encoding($xml, $encoding);
        */
        $_POST['xml'] = $xml;
    }
}