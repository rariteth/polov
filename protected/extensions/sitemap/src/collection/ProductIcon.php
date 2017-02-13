<?php
namespace argilla\sitemap\collection;



class ProductIcon extends AbstractCollection
{
  private $icons = [
    'novelty' => 'novinka',
    'action' => 'akciya',
    'hit' => 'hit-prodazh',
    'sale' => 'rasprodazha',
    'special_price' => 'specialnaya-tsena',
    'gift' => 'podarok'
  ];

  public function getItems()
  {
    $assignments = $this->getQuery()->queryAll();
    $tree = array_reduce($assignments, function($tree, $item) {
      $partition = $item['partition_url'];

      if(!isset($tree[$partition]))
        $tree[$partition] = [];

      foreach($this->icons as $icon => $value)
        if((int)$item[$icon] === 1 && !isset($tree[$partition][$icon]))
          $tree[$partition][$icon] = $value;

      return $tree;

    }, []);

    foreach($tree as $partition => $icons)
    {
      foreach( $icons as $icon )
      {
        yield $this->getItem(['partition' => $partition, 'icon' => $icon]);
      }
    }
  }

  private function getQuery()
  {
    return \Yii::app()->db->createCommand()
      ->select('
        assignment.partition_id, partition.url as partition_url, partition.visible as partition_visible,
        product.id as product_id, product.dump as product_dump, product.visible as product_visible,
        product.novelty, product.action, product.hit, product.sale, product.special_price, product.gift
      ')
      ->from('{{product_assignment}} as assignment')
      ->leftJoin('{{product}} as product', 'product.id = assignment.product_id')
      ->leftJoin('{{product_partition}} as partition', 'partition.id = assignment.partition_id')
      ->where("assignment.visible = 1 AND product.visible = 1 AND product.dump = 1")
      ->andWhere("product.novelty = 1 OR product.action = 1 OR product.hit = 1 OR product.sale = 1 OR product.special_price = 1 OR product.gift = 1");
  }
}