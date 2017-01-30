<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var ProductController $owner
 */
class SpecPricePopupWidget extends CWidget
{
  /** @var  array Параметры экшены */
  public $params;

  /**
   * @var int выводим попап в среду в 14:30
   */
  public $openedAt = 31430;

  /**
   * @var int убираем попап в пятницу в 15:20
   */
  public $closedAt = 51520;

  /**
   * @var int текущее время
   */
  private $currentAt;

  public function init()
  {
    $this->currentAt = (int) (new DateTime())->format('wHs');
  }

  public function run()
  {
    $enabled = $this->isEnableByTime() && $this->isSpecialPrice() && $this->isEnableBySetting();
    if( $enabled )
      $this->render('specprice', ['form' => $this->getForm()]);
  }

  /**
   * @return bool Товар со специальной ценой ?
   */
  private function isSpecialPrice()
  {
    $enabled = isset($this->params['icon']) && $this->params['icon'] == 'specialnaya-tsena';
    return $enabled;
  }

  /**
   * @return bool Активна ли настройка
   */
  private function isEnableBySetting()
  {
    $model = Settings::model()->findByAttributes(['param' => 'SpecPricePopup', 'value' => 'Y']);
    return $model ? : false;
  }

  /**
   * @return bool Активация по времени
   */
  private function isEnableByTime()
  {
    $enabled = $this->currentAt > $this->openedAt && $this->currentAt < $this->closedAt;
    return $enabled;
  }

  private function getForm()
  {
    $partition = isset($this->params['partition']) ? $this->params['partition'] : '';
    $config = [
      'class' => 'cheaper-form',
      'elements' => [
        'phone' => [
          'type' => 'tel',
          'label' => 'Телефон',
        ],
        'content' => [
          'type' => 'hidden',
          'value' => 'Поп-апа со страницы специальная цена ' . $partition,
        ],
      ],

      'buttons' => [
        'submit' => [
          'type'  => 'submit',
          'class' => 'btn blue-btn h33btn',
          'value' => 'Жду звонка'
        ],
      ],
    ];
    $form = new FForm($config, new Callback());
    $form->action = $this->owner->createUrl('callback/index');

    return $form;
  }
}