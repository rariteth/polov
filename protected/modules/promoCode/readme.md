Создаем таблицы
 bin/yiic migrate up  --migrationPath=frontend.modules.promoCode.migrations

Подключаем виджет
$this->widget(argilla\modules\promoCode\components\widget\PromoCodeWidget::class, [])

Реристрация модуля в share.php
    'promoCode' => [
      'class' => \argilla\modules\promoCode\PromoCodeModule::class,
    ],
