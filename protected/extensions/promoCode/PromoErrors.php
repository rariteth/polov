<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PromoErrors
{
  public $wrongCodeMessage = 'ПРОМОКОД НЕ ВЕРНЫЙ';

  public $emptyCodeMessage = 'ПРОМОКОД НЕ УКАЗАН';

  public $timeEndMessage = 'ПРОМОКОД БОЛЬШЕ НЕ ДЕЙСТВУЕТ';

  public $disabledCodeMessage = 'ПРОМОКОД БОЛЬШЕ НЕ ДЕЙСТВУЕТ';

  public $usedMessage = 'ПРОМОКОД УЖЕ БЫЛ ИСПОЛЬЗОВАН';

  const ERROR_WRONG_CODE = 'wrongCode';

  const ERROR_EMPTY_CODE = 'emptyCode';

  const ERROR_END_TIME = 'endTime';

  const ERROR_DISABLED_CODE = 'disabledCode';

  const ERROR_USED = 'used';

  public function getErrorList()
  {
    return array(
      self::ERROR_WRONG_CODE => $this->wrongCodeMessage,
      self::ERROR_EMPTY_CODE => $this->emptyCodeMessage,
      self::ERROR_END_TIME => $this->timeEndMessage,
      self::ERROR_DISABLED_CODE => $this->disabledCodeMessage,
      self::ERROR_USED => $this->usedMessage,
    );
  }
}