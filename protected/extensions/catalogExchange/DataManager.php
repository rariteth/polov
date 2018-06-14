<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange;

use argilla\ext\reader\Bundle;

class DataManager implements IDataManager
{
  private $counter = 0;

  private $validator;

  public function __construct()
  {
    $this->validator = new DataValidator();
  }

  public function prepareItems(Bundle $bundle)
  {
    $preparedBundle = new Bundle();

    foreach($bundle->getItems() as $item)
    {
      if($preparedItem = $this->prepareItem($item))
        $preparedBundle->addItem($preparedItem);

      $this->counter++;
    }

    return $preparedBundle;
  }

  private function prepareItem($item)
  {
    // пропускаем заголовок
    if( $this->counter == 0 )
      return null;

    $preparedItems = [
      'sync_id' => $this->validator->clear($item[7]),
      'name' => $this->validator->clear($item[3]),
      'price' => $this->validator->price($item[4]),
      'visible' => $this->validator->int($item[5])
    ];

    return ['product' => $preparedItems];
  }
}