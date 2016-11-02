<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @property FController $owner
 */
class PurchaseOptions extends CWidget
{
  /** @var  Product | ProductOffer */
  public $model;

  public function run()
  {
    if( !$this->model->isAvailable() )
      return false;

    return $this->render('purchase/options', [
      'credit' => !$this->isCreditAvailable() ? null : [
        'price' => $this->getCreditPrice(),
        'class' => $this->getCreditWrapperClass(),
      ],
      'rent' => !$this->isRentAvailable() ? null : [
        'price' => $this->getRentPrice(),
        'class' => $this->getRentWrapperClass(),
      ],
    ]);
  }

  /**
   * Кредит доступен для товаров свыше 3000 тысяч рублей
   * @return bool
   */
  public function isCreditAvailable()
  {
    return $this->model->isCreditAvailable();
  }

  /**
   * @return string
   */
  public function getCreditPrice()
  {
    return $this->model->getCreditPrice();
  }

  /**
   * @return string
   */
  public function getCreditWrapperClass()
  {
    return $this->isRentAvailable() ? ' item l-main ' : ' item one-item ';
  }

  /**
   * @return string
   */
  public function getRentWrapperClass()
  {
    return $this->isCreditAvailable() ? ' item r-main ' : ' item one-item ';
  }

  /**
   * @return float
   */
  public function getRentPrice()
  {
    return $this->model->getRentPrice();
  }

  /**
   * Аренда доступна для товаров $product->rent === 1
   * @return bool
   */
  public function isRentAvailable()
  {
    return $this->model->isRentAvailable();
  }
}