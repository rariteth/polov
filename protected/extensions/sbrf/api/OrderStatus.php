<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf\api;

class OrderStatus
{
  private static $statusValues = [
    0 => 'Заказ зарегистрирован, но не оплачен',
    1 => 'Предавторизованная сумма захолдирована (для двухстадийных платежей)',
    2 => 'Проведена полная авторизация суммы заказа',
    3 => 'Авторизация отменена',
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