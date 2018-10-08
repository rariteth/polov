<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\avangard\api;

/**
 * Class Statuses
 * @package argilla\ext\avangard\api
 */
class Statuses
{
  /** @var int Заказ не найден */
  const ORDER_NOT_FOUND = 0;

  /** @var int Обрабатывается */
  const PROCESSING = 1;

  /** @var int Отбракован */
  const FAILURE = 2;

  /** @var int  Исполнен*/
  const SUCCESS = 3;

  /** @var int  Частичный возврат*/
  const PART_RETURNED = 5;

  /** @var int Возврат */
  const RETURNED = 6;
}