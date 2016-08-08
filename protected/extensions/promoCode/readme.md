Подключаем виджет
 $this->widget('frontend.extensions.promoCode.PromoCodeWidget');

Реристрация котролера в frontend.php
  'controllerMap' => array(
    'promoCode' => 'frontend.extensions.promoCode.PromoCodeController'
  ),

в components

  'promo' => array(
    'class' => 'frontend.extensions.promoCode.PromoManager'
  ),