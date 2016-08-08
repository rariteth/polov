<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TimeHelper
{
  const SQL_FORMAT = 'Y-m-d H:i:s';

  const CONTAINS_BOTH_BORDER = 'both';

  const CONTAINS_LEFT_BORDER = 'left';

  const CONTAINS_RIGHT_BORDER = 'right';

  const NOT_CONTAINS_BORDER = 'notContains';

  /**
   * @return DateTime
   */
  public static function now()
  {
    return new DateTime();
  }

  /**
   * @param $string
   * @param string $format
   *
   * @return DateTime
   */
  public static function getByString($string, $format = self::SQL_FORMAT)
  {
    if( !($dateTime = DateTime::createFromFormat($format, $string)) )
    {
      throw new RuntimeException("Ошибка ".Arr::arrayToString(DateTime::getLastErrors()['errors']));
    }

    return $dateTime;
  }

  /**
   * @param DateTime $value1
   * @param DateTime $value2
   * @param $operation
   *
   * @return bool|null
   */
  public static function compare(DateTime $value1, DateTime $value2, $operation)
  {
    $result = null;

    switch($operation)
    {
      case '==':
        $result = $value1 == $value2;
        break;

      case '>=':
        $result = $value1 >= $value2;
        break;

      case '<=':
        $result = $value1 <= $value2;
        break;

      case '<':
        $result = $value1 < $value2;
        break;

      case '>':
        $result = $value1 > $value2;
        break;

      case '!=':
        $result = $value1 != $value2;
        break;

      default:
        throw new RuntimeException('Не верное значение $operation');
        break;
    }

    return $result;
  }

  public static function inInterval(DateTime $leftRange, DateTime $rightRange, DateTime $value, $containType)
  {
    switch($containType)
    {
      case self::CONTAINS_BOTH_BORDER:
        return self::compare($leftRange, $value, '<=') && self::compare($rightRange, $value, '>=');
        break;

      case self::CONTAINS_LEFT_BORDER:
        return self::compare($leftRange, $value, '<=') && self::compare($rightRange, $value, '<');
        break;

      case self::CONTAINS_RIGHT_BORDER:
        return self::compare($leftRange, $value, '<') && self::compare($rightRange, $value, '>=');
        break;

      case  self::NOT_CONTAINS_BORDER;
        return self::compare($leftRange, $value, '<') && self::compare($rightRange, $value, '>');
        break;

      default:
        throw new RuntimeException('Не верное значение $containType');
        break;
    }
  }
}