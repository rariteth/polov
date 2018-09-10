<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */

use \oboima\model\ChatMessage;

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

    public function actionHistoryOne($id)
    {
        $order = $this->findOrderForExchange1c($id);
        $invoice = $this->findInvoiceForOrder($order, true);

        $form = $this->getChatMessageForm($order);
        $form->ajaxValidation();

        if ($form->submitted())
        {
            if ($form->process())
            {
                /** @var ChatMessageForm $model */
                $model = $form->model;;
                if ($message = $model->createMessage())
                {
                    // TODO: здесь нужно прокинуть в 1с или сразу отправить в крон, чтобы прокинуло в 1с
                    // html/components/com_ishop/views/profile/view.ajax.php:114

                    if (!$message->save())
                        $model->addErrors($message->getErrors());
                }
            }
        }

        $orderNumber = $order->number ?? $order->getId();

        $this->breadcrumbs = array(
            'Личный кабинет',
            'История заказов' => ['userProfile/historyOrders'],
            'Заказ №' . ($orderNumber),
        );

        $chatMessages = [];
        $guid = $order->getExternalId();
        if (!empty($guid))
        {
            $chatMessages = ChatMessage::modelReadOnly()
                ->findAllByAttributes(['order_guid' => $guid]);
        }

        $rep = new \argilla\order\repository\OrderRepository();
        $count = $rep->getOrdersCountOfUser();

        $data = array(
            'order' => $order,
            'orderNumber' => $orderNumber,
            'invoice' => ($invoice instanceof \Exception ? null : $invoice),
            'count' => $count,
            'chatMessages' => $chatMessages,
            'chatMessagesForm' => $form,
            'predefinedMessagesList' => ChatMessage::getPredefinedMessagesList(),
            'receiversList' => ChatMessage::getReceiversList(),
            'mainManager' => $order->manager,
            'secondManager' => $order->secondManager,
        );

        $this->render('history_one', $data);
    }

    /**
     * @param \argilla\order\domains\Order $order
     * @return FForm
     */
    protected function getChatMessageForm($order)
    {
        $model = new ChatMessageForm();
        $model->order = $order;

        $form = new FForm('ChatMessageForm', $model);
        $form->ajaxSubmit = false;
        $form->validateOnChange = true;
        $form->validateOnSubmit = true;
        $form->autocomplete = false;
        $form->action = $this->createUrl('userProfile/historyOne', ['id' => $order->id]);
        $form->activeForm['htmlOptions']['enctype'] = 'multipart/form-data';// Потому что файл

        $form['predef']->items = ChatMessage::getPredefinedMessagesList();

        return $form;
    }

    public function actionHistoryPayOnline($id)
    {
        $order = $this->findOrderForExchange1c($id);
        $invoice = $this->findInvoiceForOrder($order);
        $user = Yii::app()->user;

        $model = new PayOnlineForm();
        $model->order_number = $invoice->order_number . ' от ' . $invoice->date;// Всегда

        $form = new FForm('PayOnlineForm', $model);
        $form->ajaxValidation();

        if ($form->submitted())
        {
            // Форма пришла, нужно сохранить некоторые модели, отправить заказ в банк и туда же отправить юзера
            if ($form->validate())
            {
                // Обновляем данные юзера в записи о счёте, вдруг поменял
                $invoice->client_email = $model->client_email;
                $invoice->client_phone = $model->client_phone;
                $invoice->client_name = $model->client_name;
                $invoice->save();
            }
        }
        else
        {
            // Первый запуск
            $model->amount = $invoice->amount;
            $model->client_email = $invoice->client_email;
            $model->client_name = $invoice->client_name;
            $model->client_phone = $invoice->client_phone;
        }

        $data = [
            'order' => $order,
            'invoice' => $invoice,
        ];

        $this->render('history_payonline', $data);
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


    public function actionHistoryInvoicePdf($id)
    {
        $order = $this->findOrderForExchange1c($id);

        if ($order->getStatus()
                ->getId() != \OrderStatus::STATUS_WAIT_PAYMENT)
            //throw new CHttpException(404, 'Страница не найдена');
        {
            throw new CHttpException(404, 'Заказ ID = ' . $id . ' не находится в статусе "Ожидает оплаты"');
        }

        $api = \oboima\api\OboimaApi::getInstance();
        $filecontent = $api->getInvoicePrintForm($order->getExternalId(), false);

        if (!empty($filecontent))
        {
            $filename = "invoice_for_order_" . $order->getId() . '.pdf';
            header('Content-Type:application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            die($filecontent);
        }

        //throw new CHttpException(404, 'Страница не найдена');
        throw new CHttpException(404, 'Неизвестная ошибка');
    }

    public function actionHistoryMoreMessages($id)
    {
        $order = $this->findOrderForExchange1c($id);
        $responce = new \oboima\api\response\JsonResponse();

        $messages = ChatMessage::model()
            ->whereOrderId($order->id)
            ->whereUnread()
            ->orderBy('date', 'ASC')
            ->findAll()
            ;

        $messages = array_map(function(ChatMessage $message)
        {
            return [
                'guid' => $message->guid,
                'order_guid' => $message->order_guid,
                'date' => date('Y-m-d', strtotime($message->date)),
                'time' => date('H:i', strtotime($message->date)),
                'manager_guid' => $message->manager_guid,
                'is_manager_message' => (int) $message->isManagerMessage(),
                'manager_photo' => (string) Arr::getValue($message, ['manager', 'profile', 'image'], $message->manager_photo),
                'manager_position' => (string) Arr::getValue($message, ['manager', 'profile', 'position'], $message->manager_position),
                'manager_phone' => (string) Arr::getValue($message, ['manager', 'profile', 'phone'], $message->manager_phone),
                'manager_name' => (string) Arr::getValue($message, ['manager', 'profile', 'name'], $message->manager_name),
                'detail' => $message->detail,
            ];
        }, $messages);

        $responce->success();
        $responce->addAttribute('messages', $messages);
        $responce->render();
    }

    public function actionHistoryReadMessage($id)
    {
        $order = $this->findOrderForExchange1c($id);

        $guid = trim(Yii::app()->request->getParam('guid', ''));// идентификатор сообщения
        if (empty($guid))
            throw new CHttpException(404, (true !== YII_DEBUG ? 'Страница не найдена' : 'Не указан GUID сообщения'));


        $message = ChatMessage::model()
            ->whereOrderId($order->id)
            ->whereGuid($guid)
            ->whereUnread()
            ->find();
        if (!$message)
            throw new CHttpException(404, (true !== YII_DEBUG ? 'Страница не найдена' : "Сообщение не найдено по GUID='{$guid}'"));

        $responce = new \oboima\api\response\JsonResponse();

        $message->userread = 1;
        if ($message->save())
        {
            $responce->success('Сообщение обновлено');

            $api = \oboima\api\OboimaApi::getInstance();
            $ret = $api->markMessageToCustomerAsReaded($message->guid, true);

            if ($api->hasErrors())
                $responce->error($api->getErrors());
            elseif (!$ret)
                $responce->error('Неизвестная ошибка');
        }
        else
        {
            $errors = $message->getErrors();
            $responce->error($errors);
        }

        $responce->render();

        //throw new CHttpException(404, (true !== YII_DEBUG ? 'Страница не найдена' : implode(', ', $message->getErrors())));
    }

    /**
     * @param $id - идентификатор заказа на сайте
     * @return \argilla\order\domains\Order|\Exception
     * @throws CHttpException
     */
    protected static $orderRepository;
    protected function findOrderForExchange1c($id, $silent = false)
    {
        if (null == self::$orderRepository)
            self::$orderRepository = new \argilla\order\repository\OrderRepository();

        try
        {
            $rep = self::$orderRepository;

            $criteria = new CDbCriteria();
            $criteria->compare('user_id', Yii::app()->user->id);
            $criteria->compare('id', $id);
            $order = $rep->getOrder($criteria);

            if (!$order)
            {
                throw new CHttpException(404, (true !== YII_DEBUG ? 'Страница не найдена' : 'Заказ ' . get_class($rep) . ' не найден в БД сайта по ID = ' . $id));
            }

            $guid = $order->getExternalId();
            if (empty($guid))
            {
                throw new CHttpException(404, (true !== YII_DEBUG ? 'Страница не найдена' : 'У заказа ID = ' . $order->getId() . ' пустой GUID'));
            }

            return $order;
        }
        catch (\Exception $e)
        {
            if ($silent)
                return $e;

            throw $e;
        }
    }

    /**
     * @param \argilla\order\domains\Order $order
     * @return \oboima\model\OboimaInvoice|\Exception
     */
    protected function findInvoiceForOrder($order, $silent = false)
    {
        try
        {
            $invoice = \oboima\model\OboimaInvoice::model()
                ->whereGuid($order->externalId)
                ->orderByDate('DESC')
                ->find();

            if (!$invoice)
                throw new CHttpException(404, (true !== YII_DEBUG ? 'Страница не найдена' : 'У заказа [' . $order->id . '] нет счетов на оплату'));

            return $invoice;
        }
        catch (\Exception $e)
        {
            if ($silent)
                return $e;

            throw $e;
        }
    }
}