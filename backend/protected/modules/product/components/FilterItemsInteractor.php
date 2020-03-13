<?php
class FilterItemsInteractor
{
  /** @var BFacetParameter */
  private $filterElement;

  /** @var DaoCommon */
  private $dao;

  public function __construct()
  {
    $this->dao = new DaoCommon('{{faceted_variant}}');
  }

  public function run(int $id, $postData)
  {
    $this->filterElement = BFacetParameter::model()->findByPk($id);

    if( !empty($postData) )
      $this->saveFilterItems($postData, $this->filterElement->parameter);
  }

  public function get()
  {
    return [
      'model' => $this->filterElement
    ];
  }

  public function delete(string $combinedId)
  {
    [$parameter, $variant] = explode('-', $combinedId);

    $this->dao->delete([
      'parameter' => $parameter,
      'variant' => $variant
    ]);
  }

  private function saveFilterItems(array $items, $parameter)
  {
    $newItems = [];
    $updateItems = [];

    foreach($items as $key => $item)
    {
      $item['parameter'] = $parameter;
      if( preg_match('/^new(\d+)/', $key, $matches) )
        $newItems[] = $item;
      else
        $updateItems[$item['variant']] = $item;
    }

    try
    {
      $this->createNewItems($newItems);
      $this->updateItems($updateItems);
    }
    catch(Exception $exception)
    {
      throw new RuntimeException('Возникла ошибка при попытке записать данные. Для просмотра подробностей смотрите <a href="/backend/logViewer/logView?index=1">лог backend</a>');
    }

    $this->filterElement->refresh();
  }

  private function createNewItems($newItems)
  {
    foreach($newItems as $item)
    {

      if( empty($item['alias']) )
        continue;
      $itemModel = new BFacetVariant();
      $itemModel->setAttributes($item, false);
      $itemModel->save(false);
    }
  }

  private function updateItems($updateItems)
  {
    foreach($this->filterElement->items as $item)
    {
      if( !($attributes = Arr::get($updateItems, $item->variant)) )
        continue;

      //Update из ActiveRecord не работает из-за составного pk
      $this->dao->update([
        'parameter' => $item['parameter'],
        'variant' => $item['variant'],
      ], $attributes);
    }
  }
}