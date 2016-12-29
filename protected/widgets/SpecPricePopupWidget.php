<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var FController $owner
 */
class SpecPricePopupWidget extends CWidget
{
  /** @var  Product $model */
  public $model;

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
    $enabled = $this->isEnableByTime() && $this->isPropertyActive() && $this->isEnableBySetting();
    if( $enabled )
      $this->render('specprice', ['model' => $this->model]);
  }

  /**
   * @return bool Товар со специальной ценой ?
   */
  private function isPropertyActive()
  {
    return $this->model->special_price ? : false;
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
    return $this->currentAt > $this->openedAt && $this->currentAt < $this->closedAt;
  }
}