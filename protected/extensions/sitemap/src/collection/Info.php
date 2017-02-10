<?php
namespace argilla\sitemap\collection;

class Info extends AbstractCollection
{
  public function getItems()
  {
    $query = \Yii::app()->db->createCommand()
      ->select('url')
      ->from('{{info}}')
      ->where('visible = 1');

    foreach($query->queryColumn() as $url)
      yield $this->getItem(['url' => $url]);
  }
}