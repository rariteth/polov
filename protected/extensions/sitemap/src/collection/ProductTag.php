<?php

namespace argilla\sitemap\collection;

class ProductTag extends AbstractCollection
{
  public function getItems()
  {
    $rows = \Yii::app()->db->createCommand("
      SELECT tag.url,
      (
        SELECT COUNT(*)
        FROM {{tag_item}} AS item
        LEFT JOIN {{product}} AS product ON product.id = item.item_id
        WHERE `group` = 'product' AND tag_id = tag.id AND product.visible = 1 AND product.dump = 1
      ) AS items
      FROM {{tag}} as tag
      WHERE tag.visible = 1
      HAVING items > 0;
    ")->queryAll();

    foreach($rows as $row)
      yield $this->getItem(['url' => $row['url']]);
  }
}