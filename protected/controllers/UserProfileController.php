<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */

class UserProfileController extends FController
{
    public $pageSize = 10;

    public function filters()
    {
        return ['accessControl'];
    }

    public function accessRules()
    {
        return [
            ['allow', 'actions' => ['unsubscribe'], 'users' => ['*']],
            ['deny', 'users' => ['?']]
        ];
    }

    public function actionProfile()
    {
        $this->breadcrumbs = array(
            'Личный кабинет',
            'Мой профиль',
        );

        $model = User::model()
            ->findByPk(Yii::app()->user->getId());

        $this->render('profile', array(
            'model' => $model,
        ));
    }

    public function actionData()
    {
        if (!Yii::app()->request->isAjaxRequest)
        {
            throw new Http404Exception();
        }

        $this->breadcrumbs = array(
            'Личный кабинет',
            'Личные данные',
        );

        if (empty(Yii::app()->user->data->login))
        {
            Yii::app()->user->data->scenario = User::SCENARIO_REGISTRATION;
            if (!empty(Yii::app()->user->data->socials))
            {
                if (empty(Yii::app()->user->data->email))
                {
                    Yii::app()->user->data->email = Yii::app()->user->getEmail();
                }

                if (empty(Yii::app()->user->profile->name))
                {
                    Yii::app()->user->profile->name = Yii::app()->user->getName();
                }
            }
        }
        else
        {
            Yii::app()->user->data->scenario = User::SCENARIO_CHANGE_EMAIL;
        }

        $userForm = new FForm('UserData', Yii::app()->user->data);
        $userForm['profile']->model = Yii::app()->user->profile;
        // $userForm['profile']->elements['birthday']->form = $userForm['profile'];
        $userForm->ajaxValidation();

        if ( /*Yii::app()->request->isAjaxRequest &&*/
        $userForm->save())
        {
            $responseData = new ResponseData();
            $responseData->setFormMessage(Yii::app()->controller->textBlockRegister(
                'Успешное изменение пользовательских данных',
                'Изменения сохранены'
            ));
            //$responseData->

            $userForm->responseSuccess($responseData);
        }
        else
        {
            $userForm->responseErrors();
        }

        //$this->render('data', array('form' => $userForm));
    }

    public function actionChangePassword()
    {
        $this->breadcrumbs = array(
            'Личный кабинет',
            'Сменить пароль',
        );
        $model = User::model()
            ->findByPk(Yii::app()->user->getId());
        $model->scenario = User::SCENARIO_CHANGE_PASSWORD;

        $form = new FForm('UserChangePassword', $model);
        $form->ajaxValidation();

        if (Yii::app()->request->isAjaxRequest && $form->save())
        {
            Yii::app()->notification->send('UserChangePassword', array('model' => $form->model), $form->model->email);
            $form->responseSuccess(Yii::app()->controller->textBlockRegister(
                'Успешное изменение пароля',
                'Изменения сохранены'
            ));
        }

        $this->render('change_password', array('form' => $form));
    }

    public function actionHistoryOrders()
    {
        $this->breadcrumbs = array(
            'Личный кабинет',
            'История заказов',
        );

        $rep = new \argilla\order\repository\OrderRepository();
        $criteria = new CDbCriteria();
        $criteria->compare('user_id', Yii::app()->user->id);
        $criteria->compare('external_id', '>0');
        $criteria->order = 'date_create DESC';

        $list = $rep->getOrderList($criteria);
        if (count($list) == 1)
        {
            foreach ($list as $item)
            {
                $this->redirect(['userProfile/historyOne', 'id' => $item->id]);
            }
        }

        $orderDataProvider = new FArrayDataProvider($list);

        if (empty(Yii::app()->user->data->login))
        {
            Yii::app()->user->data->scenario = User::SCENARIO_REGISTRATION;
            if (!empty(Yii::app()->user->data->socials))
            {
                if (empty(Yii::app()->user->data->email))
                {
                    Yii::app()->user->data->email = Yii::app()->user->getEmail();
                }

                if (empty(Yii::app()->user->profile->name))
                {
                    Yii::app()->user->profile->name = Yii::app()->user->getName();
                }
            }
        }
        else
        {
            Yii::app()->user->data->scenario = User::SCENARIO_CHANGE_EMAIL;
        }

        $userForm = new FForm('UserData', Yii::app()->user->data);
        $userForm['profile']->model = Yii::app()->user->profile;
        $userForm->action = ['userProfile/data'];

        $data = array(
            'orderDataProvider' => $orderDataProvider,
            'userForm' => $userForm,
        );

        $this->render('history_orders', $data);
    }

    public function actionSocial()
    {
        $this->breadcrumbs = array(
            'Мой профиль',
            'Мои социальные сети',
        );

        $socialManager = new SocialManager();

        $this->render('social', array('socials' => $socialManager->getSocialList()));
    }

    public function actionBindSocial($service)
    {
        if (isset($service))
        {
            /**
             * @var $eauth EAuthServiceBase
             */
            $eauth = Yii::app()->eauth->getIdentity($service);
            $eauth->redirectUrl = $this->createAbsoluteUrl('userProfile/social');
            $eauth->cancelUrl = $this->createAbsoluteUrl('userProfile/social');

            try
            {
                if ($eauth->authenticate())
                {
                    if ($eauth->isAuthenticated)
                    {
                        $socialManager = new SocialManager();

                        if ($socialManager->isAllowedUnbind() && $socialManager->isBinded($eauth))
                        {
                            $socialManager->unbindSocial($eauth);
                        }
                        else
                        {
                            $socialManager->bingSocial($eauth);
                        }
                    }
                    else
                    {
                        $eauth->cancel();
                    }
                }

                $this->redirect($this->createAbsoluteUrl('userProfile/social'));
            }
            catch (EAuthException $e)
            {
                Yii::app()->user->setFlash('error', 'EAuthException: ' . $e->getMessage());

                $eauth->redirect($eauth->getCancelUrl());
            }
        }
    }

    public function getMenu()
    {
        $menu = array(
            array(
                'label' => 'Мои заказы',
                'url' => array('userProfile/historyOrders'),
                'itemOptions' => array('class' => 'profile-history-icon')
            ),
            /*array(
              'label' => 'Просмотренные товары',
              'url' => '',
              'itemOptions' => array('class' => 'profile-seen-icon')
            ),*/
            /*array(
              'label' => 'Избранное',
              'url' => '',
              'itemOptions' => array('class' => 'profile-fav-icon')
            ),*/
            array(
                'label' => 'Мои бонусы',
                'url' => array('score/score/index'),
                'itemOptions' => array('class' => 'profile-data-icon')
            ),
            array(
                'label' => 'Личные данные',
                'url' => array('userProfile/data'),
                'itemOptions' => array('class' => 'profile-data-icon')
            ),
            array(
                'label' => 'Смена пароля',
                'url' => array('userProfile/changePassword'),
                'itemOptions' => array('class' => 'profile-data-icon')
            ),
            /*array(
              'label' => 'Документы и счета',
              'url' => '',
              'itemOptions' => array('class' => 'profile-documents-icon')
            ),*/
            array(
                'label' => 'Выход',
                'url' => array('user/logout'),
                'itemOptions' => array('class' => 'profile-data-icon')
            ),
        );

        return $menu;
    }

    public function actionUnsubscribe($hash)
    {
        if (!($userProfile = UserProfile::model()
            ->findByAttributes(['unsubscribe_notification_hash' => $hash])))
        {
            throw new Http404Exception();
        }

        $userProfile->not_send_notification = 1;
        $userProfile->save();

        $this->render('unsubscribe', ['message' => 'Вы успешно отписались от рассылки уведомлений']);
    }
}