<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 30.08.2018 15:48
 * @project oboima-gm
 */

namespace oboima\api\import;

use oboima\api\response\XmlResponse;
use oboima\model\OboimaUser;

/*
<?xml version="1.0" encoding="windows-1251" ?>
<user
    guid="4d39c3f7-90e6-11df-8bfa-90e6ba9d21e5"
    name="Майорова Ирина"
    password=""
    partner_type=""
    notification=""
    position="Менеджер"
    email="im@oboi-ma.ru"
    phone=""
    manager="1"
/>
*/
class ImportUser extends AbstractImportXml
{
    public function run()
    {
        $response = new XmlResponse();
        $message = '';

        try
        {
            $reader = $this->createXmlReader();

            $reader->setFilters([
                new \XmlFilter('user', function (\XMLReader $reader) use ($message)
                {
                    $guid = $reader->getAttribute('customer_guid');
                    if (empty($guid))
                        throw new \Exception('GUID не указан');

                    $userOld = OboimaUser::model()->whereGuid($guid)->find();
                    $message = 'Пользователь обновлен';
                    $scenario = 'update';

                    if (!$userOld)
                    {
                        $email = $reader->getAttribute('email');
                        $userOld = OboimaUser::model()->whereEmail($email)->find();
                        if (!$userOld->in1c)
                        {
                            // Пользователь прошел регистрацию на сайте, и теперь надо связать его с 1С посредством
                            // установки нужного GUID
                            $message = 'Зарегистрированный ранее пользователь обновлен';
                            $scenario = 'confirm';
                        }
                    }

                    if (!$userOld)
                    {
                        $userOld = new OboimaUser(); // При попытке сохранить новую запись будет ошибка
                        $message = 'Пользователь добавлен';
                        $scenario = 'create';
                    }

                    // Игнорировать эти поля, если пришло пустое значение
                    $exceptEmpty = ['password'];

                    foreach ($userOld->attributeNames() as $attributeName)
                    {
                        $value = $reader->getAttribute($attributeName);

                        $condA = $value !== null;
                        $condB = !(empty($value) && in_array($attributeName, $exceptEmpty));

                        if ($condA && $condB)
                            $userOld->$attributeName = $value;
                    }

                    // Жосткий алгоритм со старого сайта
                    $notification = $reader->getAttribute('notification');
                    $userOld->confirm_sms = (in_array($notification, [2,4]));
                    $userOld->confirm_email = (in_array($notification, [1,4]));

                    if ('confirm' === $scenario)
                    {
                        $userOld->username = $guid;
                        $userOld->in1c = true;
                    }

                    if (!$userOld->save())
                        throw new \Exception(implode(', ', $userOld->getErrors()));
                }),
            ]);

            $response->success($message);
        }
        catch (\Exception $e)
        {
            $response->error($e->getMessage());
        }

        return $response;
    }
}

