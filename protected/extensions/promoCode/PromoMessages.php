<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PromoMessages
{
  public $wrongCodeMessage = 'Промокод не найден';

  public $emptyCodeMessage = 'Промокод не указан';

  public $timeEndMessage = 'Истек срок действия промокода';

  public $disabledCodeMessage = 'Промокод устарел';

  public $usedMessage = 'Промокод уже был использован';

  public $notHasPromoProducts = 'В корзине нет товаров к которым может быть применен промо код.';

  public $success = 'Промокод успешно применен';

  const ERROR_WRONG_CODE = 'wrongCode';

  const ERROR_EMPTY_CODE = 'emptyCode';

  const ERROR_END_TIME = 'endTime';

  const ERROR_DISABLED_CODE = 'disabledCode';

  const ERROR_USED = 'used';

  const ERROR_BASKET_NOT_HAS_PROMO_PRODUCTS = 'notHasPromoProducts';

  const SUCCESS = 'success';

  public function getMessageList()
  {
    return array(
      self::ERROR_WRONG_CODE => $this->wrongCodeMessage,
      self::ERROR_EMPTY_CODE => $this->emptyCodeMessage,
      self::ERROR_END_TIME => $this->timeEndMessage,
      self::ERROR_DISABLED_CODE => $this->disabledCodeMessage,
      self::ERROR_USED => $this->usedMessage,
      self::SUCCESS => $this->success,
      self::ERROR_BASKET_NOT_HAS_PROMO_PRODUCTS => $this->notHasPromoProducts,
    );
  }
}