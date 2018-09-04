<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 30.08.2018 9:56
 * @project oboima-gm
 */

Yii::import('backend.components.*');
Yii::import('backend.components.db.*');
Yii::import('backend.components.interfaces.*');
Yii::import('backend.modules.user.components.*');
Yii::import('backend.modules.user.models.*');
Yii::import('backend.models.behaviors.*');
Yii::import('frontend.share.behaviors.*');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.formatters.*');
Yii::import('frontend.share.validators.*');
Yii::import('frontend.extensions.upload.components.*');
Yii::import('frontend.share.validators.*');

Yii::import('frontend.commands.components.*');
Yii::import('frontend.extensions.oboima.src.model.*');

class OboimaUserCommand extends LoggingCommand
{
    public function actionIndex()
    {
        echo $this->getHelp();
    }

    public function actionClearManagers()
    {
        /** @var BFrontendUser[] $users */
        $users = $users = BFrontendUser::model()->findAllByAttributes(['manager' => 1]);

        echo 'Найдено ', (string) count($users), ' менеджеров', PHP_EOL;

        foreach ($users as $user)
        {
            echo "[{$user->id}, {$user->external_id}] '{$user->email}' ";
            $profile = $user->profile;
            if ($profile)
            {
                echo "'{$profile->name} {$profile->last_name}' ";

                if ($profile->delete())
                    echo '- профиль удалён ';
                else
                {
                    echo '- профиль не получилось удалить', PHP_EOL;
                    continue;
                }
            }

            if ($user->delete())
                echo '- юзер удалён';
            else
                echo ' - юзера не получилось удалить';

            echo PHP_EOL;
        }
    }

    public function actionPullManagers()
    {
        $oldManagers = \oboima\model\OboimaUser::model()
            ->whereIsManager()
            ->whereIsNotBlock()
            ->findAll()
        ;

        echo 'Найдено ', (string) count($oldManagers), ' старых менеджеров', PHP_EOL;

        foreach ($oldManagers as $oldManager)
        {
            echo "[{$oldManager->id}, {$oldManager->guid}] '{$oldManager->email}' '{$oldManager->name}' ";

            $criteria = new CDbCriteria();
            $criteria->compare('login', $oldManager->username);
            $criteria->compare('email', $oldManager->email);
            $criteria->compare('manager', 1);

            $user = BFrontendUser::model()->find($criteria) ?? new BFrontendUser();
            $profile = $user->profile ?? new BUserProfile();

            $user->manager = 1;
            $user->visible = 1;
            $user->login = $oldManager->username;
            $user->external_id = $oldManager->guid;
            $user->email = $oldManager->email;

            if ($user->save())
            {
                echo "- юзер сохранён [{$user->id}] ";

                $profile->user_id = $user->id;
                //list($profile->last_name, $profile->name) = explode(' ', $oldManager->name);
                $profile->name = $oldManager->nameClean;
                $profile->last_name = '';
                $profile->address = $oldManager->city;
                $profile->phone = $oldManager->phone;

                if ($profile->save())
                    echo "- профиль сохранён '{$profile->name}'";
                else
                    echo "- профиль не получилось сохранить";
            }
            else
            {
                echo "- юзера не получилось сохранить", PHP_EOL;
                continue;
            }

            echo PHP_EOL;
        }
    }

    public function actionGetManagerTokens()
    {
        $criteria = new CDbCriteria();
        $criteria->compare('manager', 1);
        $criteria->index = 'id';

        $users = BFrontendUser::model()->findAll($criteria);
        $guids = Arr::map($users, 'id', 'external_id');
        $guids = array_filter($guids);

        /** @var \oboima\model\OboimaToken[] $tokens */
        $tokens = \oboima\model\OboimaToken::model()
            ->whereCustomer($guids)
            ->indexByCustomerGuid()
            ->findAll();

        $links = array_flip($guids);

        foreach ($tokens as $token)
        {
            $userId = $links[$token->customer_guid];
            /** @var BFrontendUser $user */
            $user = $users[$userId];
            echo "[{$user->id} {$user->external_id}] '{$user->email}' {$user->profile->name} {$user->profile->last_name} token = '{$token->guid}' http://oboima-gm.dev2.shogo.ru/profile/{$token->guid}", PHP_EOL;
        }
    }
}