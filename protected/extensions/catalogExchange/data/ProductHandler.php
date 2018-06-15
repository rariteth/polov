<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data;

use argilla\ext\reader\Bundle;

class ProductHandler implements IHandler
{
  private $validator;

  public function __construct()
  {
    $this->validator = new DataValidator();
  }

  public function handle($item)
  {
    $preparedItems = [
      'sync_id' => $this->validator->clear($item[7]),
      'name' => $this->validator->clear($item[3]),
      'price' => $this->validator->price($item[4]),
      'visible' => $this->validator->int($item[5])
    ];

    $bundle = new Bundle();
    $bundle->setProperty('product');
    $bundle->setPropertyValue('pk', 'sync_id');
    $bundle->addItem($preparedItems);

    return $bundle;
  }
}