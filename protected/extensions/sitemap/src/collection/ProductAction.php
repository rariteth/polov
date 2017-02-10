<?php
namespace argilla\sitemap\collection;

class ProductAction extends AbstractCollection
{
  public function getItems()
  {
    foreach($this->getQuery()->queryAll() as $action)
      yield $this->getItem(['partition' => $action['partition_url'], 'action' => $action['action_url']]);

  }

  /**
   * @return \CDbCommand
   */
  private function getQuery()
  {
    return \Yii::app()->db->createCommand()
      ->select('partition.url as partition_url, action.url as action_url')
      ->from('{{action}} as action')
      ->leftJoin('{{product_partition}} as partition', 'partition.id = action.partition_id')
      ->leftJoin('{{action_period}} as period', 'period.action_id = action.id')
      ->where('action.visible = 1 AND NOW() > period.date_from AND NOW() < period.date_to');
  }
}