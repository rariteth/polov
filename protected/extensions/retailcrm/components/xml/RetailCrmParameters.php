<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components\xml;

use Utils;

class RetailCrmParameters
{
  public function setArticul(array &$parameters, $value)
  {
    $this->setParameter($parameters, $value, 'Ариткул', 'article');
  }

  public function setSize(array &$parameters, $value)
  {
    $this->setParameter($parameters, $value, 'Размер', 'size');
  }

  public function setColor(array &$parameters, $value)
  {
    $this->setParameter($parameters, $value, 'Цвет', 'color');
  }

  public function setAvailableForOrder(array &$parameters, $value)
  {
    $parameters['available_for_code'] = [
      'code' => 'available_for_code',
      'name' => 'Доступно для заказа',
      'value' => (int)$value ? 'Да' : 'Нет',
    ];
    return $parameters;
  }

  public function setAvailable(array &$parameters, $value)
  {
    $parameters['available'] = [
      'code' => 'available',
      'name' => 'В наличии',
      'value' => (int)$value ? 'Да' : 'Нет',
    ];

    return $parameters;
  }

  public function setProviderInfo(array &$parameters, $value)
  {
    $shortText = Utils::stripText($value, 250);

    $parameters['provider_info'] = [
      'code' => 'provider_info',
      'name' => 'Поставщики',
      'value' => $shortText,
    ];

    return $parameters;
  }

  public function setParameter(array &$parameters, $value, $name, $code = null)
  {
    if( empty($value) )
      return;

    $data = [
      'name' => $name,
      'value' => $value
    ];

    if( !empty($code) )
    {
      $parameters[$code] = array_merge(['code' => $code], $data);
    }
    else
    {
      $parameters[$code] = $data;
    }
  }
}