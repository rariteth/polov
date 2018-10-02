<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 30.08.2018 15:48
 * @project oboima-gm
 */

namespace oboima\api\import;

use Yii;
use oboima\api\response\XmlResponse;
use oboima\model\OboimaUser;

Yii::import('backend.components.*');
Yii::import('backend.components.db.*');
Yii::import('backend.components.interfaces.*');
Yii::import('backend.modules.user.components.*');
Yii::import('backend.modules.user.models.*');
Yii::import('backend.models.behaviors.*');
Yii::import('ext.upload.components.UploadBehavior');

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

        try
        {
            $reader = $this->createXmlReader();

            $reader->setFilters([
                new \XmlFilter('user', function (\XMLReader $reader) use ($response)
                {
                    $guid = $reader->getAttribute('customer_guid');

                    if (empty($guid))
                        $guid = $reader->getAttribute('guid');

                    if (empty($guid))
                        throw new \Exception('GUID не указан');

                    $userOld = OboimaUser::model()->whereGuid($guid)->find();
                    $result = 'Пользователь обновлен';
                    $scenario = 'update';

                    if (!$userOld)
                    {
                        $email = $reader->getAttribute('email');
                        $userOld = OboimaUser::model()->whereEmail($email)->find();
                        if ($userOld && !$userOld->in1c)
                        {
                            // Пользователь прошел регистрацию на сайте, и теперь надо связать его с 1С посредством
                            // установки нужного GUID
                            $result = 'Зарегистрированный ранее пользователь обновлен';
                            $scenario = 'confirm';
                        }
                    }

                    if (!$userOld)
                    {
                        $userOld = new OboimaUser(); // При попытке сохранить новую запись будет ошибка
                        $result = 'Пользователь добавлен';
                        $scenario = 'create';
                    }

                    // Игнорировать эти поля, если пришло пустое значение
                    $exceptEmpty = ['password'];

                    $attributeNames = $userOld->attributeNames();
                    foreach ($attributeNames as $attributeName)
                    {
                        $value = $reader->getAttribute($attributeName);

                        $condA = $value !== null;
                        $condB = !(empty($value) && in_array($attributeName, $exceptEmpty));

                        if ($condA && $condB)
                            $userOld->$attributeName = $value;
                    }

                    // Жосткий алгоритм со старого сайта
                    if ($notification = $reader->getAttribute('notification'))
                    {
                        $userOld->confirm_sms = (in_array($notification, [2,4]));
                        $userOld->confirm_email = (in_array($notification, [1,4]));
                    }

                    if ('confirm' === $scenario)
                    {
                        $userOld->username = $guid;
                        $userOld->in1c = true;
                    }

                    if (!$userOld->save())
                        throw new \Exception(implode(', ', $userOld->getErrors()));

                    $user = \BFrontendUser::model()->findByAttributes(['external_id' => $userOld->guid])
                        ?? \BFrontendUser::model()->findByAttributes(['email' => $userOld->email])
                        ?? new \BFrontendUser();
                    $profile = \Arr::getValue($user, 'profile', null) ?? new \BUserProfile();

                    $user->manager = (int) $userOld->manager;
                    $user->visible = (int) !$userOld->block;
                    $user->login = $userOld->guid;
                    $user->password = $userOld->password;
                    $user->confirmPassword = $userOld->password;
                    $user->external_id = $userOld->guid;
                    $user->email = $userOld->email;

                    if ($user->save())
                    {
                        $result .= ', пользователь сайта сохранён';

                        $profile->user_id = $user->id;
                        //list($profile->last_name, $profile->name) = explode(' ', $userOld->name);
                        $profile->name = $userOld->nameClean;
                        $profile->last_name = '';
                        $profile->address = $userOld->city;
                        $profile->phone = $userOld->phone;

                        if ($profile->save())
                            $result .= ', профиль сохранён';
                        else
                            $result .= ', не получилось сохранить профиль:' . implode(', ', $profile->getErrors());
                    }
                    else
                    {
                        $result .= ', не получилось сохранить пользователя сайта: ' . implode(', ', $user->getErrors());
                    }

                    $response->success($result);
                }),
            ]);
        }
        catch (\Exception $e)
        {
            $response->error($e->getMessage());
        }

        return $response;
    }
}

