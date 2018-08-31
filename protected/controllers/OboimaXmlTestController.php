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
            'guid' => '4d39c3f7-90e6-11df-8bfa-90e6ba9d21e5',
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
}