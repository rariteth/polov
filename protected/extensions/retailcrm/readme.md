Как подключать.

1) Скопировать protected/extensions/retailcrm/retail_crm.php.sample в protected/config/ retail_crm.php и настроить.

2) Добавить в frontend.php:

  'controllerMap' => array(
    'retailCrm' => 'ext.retailcrm.controllers.RetailCrmController'
  ),

3) Добавить в routes.php:
   // retailCrm
   'retailCrm' => array('retailCrm/icml', 'pattern' => 'retail_crm', 'urlSuffix' => '.icml'),

4) Выполнить миграцию:
    protected/yiic migrate up --migrationPath=frontend.extensions.retailcrm.migrations

5) Дописать в backend/protected/modules/order/views/order/_form.php и в backend/protected/modules/form/views/callback/_form.php код отображения ссылок на retailCrm:
    <?php if( !empty($model->retail_crm_url) ) echo $form->contentRow($model, 'retail_crm_url', CHtml::link($model->retail_crm_url, $model->retail_crm_url, array('target' => '_blank'))); ?>

6) Пример создания события после рендеринга на которое необходимо наведщиватся
     Yii::app()->attachEventHandler('onEndRequest', function(CEvent $event) use($callbackModel)  {
       Yii::app()->eventManager->trigger(EventManager::CALLBACK_AFTER_RENDER, $callbackModel);
     });

7) Навешиваем оброботчик в events.php

  EventManager::CALLBACK_AFTER_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmCallbackEventHandler
  ],

  EventManager::FAST_ORDER_AFTER_RENDER => [
    new argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler
  ],

  и т. д.
  .....

8) Регистрируем консольную команду в protected/config/console.php

    Добавляем путь к коммаде в $config['commandMap']

    $config['commandMap'] = array(
      ....

      'reatalcrm' => ['class' => 'frontend.extensions.retailcrm.commands.RetailCrmCommand'],

      ....
    );

    команда обновления icml файла:
    protected/yiic reatalcrm refreshIcml