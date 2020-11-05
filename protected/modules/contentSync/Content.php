<?php

namespace argilla\modules\contentSync;

use Tree\Builder\NodeBuilder;
use Tree\Node\Node;

class Content
{
  protected $dbConnection;

  /** @var Node */
  protected $tree;

  public function __construct()
  {
    $dsn ='mysql:host='.env('DB_HOST', 'argilla').';dbname=polov_old';
    $this->dbConnection = new \CDbConnection($dsn, env('DB_USER', 'prog'), env('DB_PASS', '123'));
  }

  public function getSection()
  {
    $sql = 'SELECT c.categories_id as id, c.parent_id as parent, d.categories_name as name, d.categories_heading_title as header, d.categories_description as content FROM `categories` as c
        LEFT OUTER JOIN categories_description as d ON d.categories_id = c.categories_id
        WHERE 1 ORDER BY parent, id';

    $this->tree = new Node();

    $data = $this->dbConnection->commandBuilder->createSqlCommand($sql)->queryAll();



  }

  public function buildTree($data)
  {
    $this->tree = [];

    foreach($data as $index => $item);
    {
      $this->buildNodes($this->tree, );
    }
  }

  public function buildNodes($tree, $item, $list)
  {
    foreach($list as $index => $item);
    {
      $this->buildNodes($this->tree, );
    }

    $data = \Arr::cut($list, $index);
  }


  function form_tree($mess)
  {
    if (!is_array($mess)) {
      return false;
    }

    $tree = array();
    foreach ($mess as $value) {
      $tree[$value['parent']][] = $value;
    }

    return $tree;
  }

  //$parent_id - какой parentid считать корневым
  //по умолчанию 0 (корень)
  function build_tree($cats, $parent_id)
  {
    $tree = [];
    if (is_array($cats) && isset($cats[$parent_id])) {
      foreach ($cats[$parent_id] as $cat) {
        $tree = $this->build_tree($cats, $cat['id']);
      }
    } else {
      return false;
    }
    return $tree;
  }

  public function tree(&$item)
  {

    $node = new Node($item);
    if($item['parent'] == 0)
    {
      $this->tree->addChild($node);
      unset($item);
    }
    $e = 4;
  }

  public function treeEx(&$item)
  {
    $node = new Node($item);
    if( $findNode = $this->fineNodeByIndex($item['parent'], $this->tree) )
    {
      $findNode->addChild($node);
    }
    else
    {
      $e = 4;
    }
  }
  
  public function fineNodeByIndex($id, $tree)
  {
    /** @var Node $node */
    foreach($tree->getChildren() as $node)
    {
      $item = $node->getValue();

      if( $item['id'] == $id )
        return $item;
      else
      {
        $result = $this->fineNodeByIndex($id, $node->getChildren());
        if( $result )
          return $result;
      }
    }

    return null;
  }

}