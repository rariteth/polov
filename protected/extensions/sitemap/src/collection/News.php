<?php
namespace argilla\sitemap\collection;

class News extends AbstractCollection
{

  public function getItems()
  {
    $tree = $this->getQuery()->queryAll();
    $tree = \Arr::index($tree, 'news_url', ['partition_url', 'section_url']);
    foreach($tree as $partition => $sections)
    {
      yield $this->getItem(['partition' => $partition], 'news/partition');
      foreach($sections as $section => $news)
      {
        yield $this->getItem(['partition' => $partition, 'section' => $section], 'news/section');
        foreach($news as $url => $_)
        {
          yield $this->getItem(['partition' => $partition, 'section' => $section, 'url' => $url], 'news/one');
        }
      }
    }
  }

  public function getQuery()
  {
    $query = \Yii::app()->db->createCommand()
      ->select("news.url AS news_url, partition.url AS partition_url, section.url AS section_url ")
      ->from('{{news}} AS news')
      ->leftJoin('{{product_partition}} AS partition', 'partition.id = news.partition_id')
      ->leftJoin('{{product_section}} AS section', 'section.id = news.section_id')
      ->where("news.visible = 1 AND partition.visible = 1 AND section.visible = 1");
    return $query;
  }
}