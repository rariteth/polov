<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data;

use argilla\ext\reader\Bundle;

class StructureHandler implements IHandler
{
  private $validator;

  public function __construct()
  {
    $this->validator = new DataValidator();
  }

  public function handle($item)
  {
    return $this->createAssignmentBundle($item);
  }

  public function handleBundle(Bundle $bundle)
  {
    return [];
  }

  private function createAssignmentBundle($item)
  {
    list($country, $brand, $collection) = $this->validator->sliceValues($item[0], '/');

    $assignments = [];

    if( $country )
      $assignments['country_id'] = $country;

    if( $brand )
      $assignments['category_id'] = $brand;

    if( $collection )
      $assignments['collection_id'] = $collection;

    //$assignment = new \CsvAssignmentAggregate();

    $bundle = new Bundle();
    $bundle->setProperty('assignment');
    $bundle->setPropertyValue('pk', 'sync_id');
    $bundle->addItem($assignments);

    return $bundle;
  }
}