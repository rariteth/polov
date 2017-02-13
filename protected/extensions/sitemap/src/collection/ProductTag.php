<?php

namespace argilla\sitemap\collection;

class ProductTag extends AbstractCollection
{
  public function getItems()
  {
    $query = \Yii::app()->db->createCommand()
      ->select('url')
      ->from('{{tag}}')
      ->where('visible = 1');
    foreach($query->queryColumn() as $url)
      yield $this->getItem(['url' => $url]);
  }
}