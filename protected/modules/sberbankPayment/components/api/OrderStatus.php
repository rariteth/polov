<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\sberbankPayment\components\api;

class OrderStatus
{
  const NO_PAID = 0;

  const HOLD = 1;

  const PAID = 2;

  const FAILED = 3;

  private static $statusValues = [
    self::NO_PAID => 'Заказ зарегистрирован, но не оплачен',
    self::HOLD => 'Предавторизованная сумма захолдирована (для двухстадийных платежей)',
    self::PAID => 'Проведена полная авторизация суммы заказа',
    self::FAILED => 'Авторизация отменена',
    4 => 'По транзакции была проведена операция возврата',
    5 => 'Инициирована авторизация через ACS банка-эмитента',
    6 => 'Авторизация отклонена',
  ];

  private $status;

  public function __construct(int $status)
  {
    $this->status = $status;
  }

  /**
   * @return int
   */
  public function getStatus(): int
  {
    return $this->status;
  }

  /**
   * @return string
   */
  public function getStatusName(): string
  {
    return isset(self::$statusValues[$this->status]) ? self::$statusValues[$this->status] : 'Ошибка. Статус оплаты не определен';
  }
}