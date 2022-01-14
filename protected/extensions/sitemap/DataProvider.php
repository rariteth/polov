<?php
/**
 * Created by PhpStorm.
 * User: ostashev
 * Date: 26.07.18
 * Time: 17:04
 */

namespace argilla\sitemap;

use argilla\modules\project\components\ProjectService;
use argilla\modules\project\models\Project;
use CDataProviderIterator;
use CSqlDataProvider;
use CUrlManager;
use DateTime;

class DataProvider
{
  private $urlManager;
  
  private $dataExclusion;
  
  /**
   * UrlDataProvider constructor.
   *
   * @param $urlManager
   */
  public function __construct(CUrlManager $urlManager)
  {
    $this->urlManager = $urlManager;
  }
  
  /**
   * @return iterable
   * @throws \CException
   */
  public function getData(): iterable
  {
    yield $this->url(['index/index'], null, Url::WEEKLY, 1.0);
    yield $this->url(['contact/index']);
    yield $this->url(['review/index']);
    
    foreach($this->fetchInfo() as $url)
      yield $url;
    
    foreach($this->fetchNews() as $url)
      yield $url;
    
    foreach($this->fetchProject() as $url)
      yield $url;
    
    foreach($this->fetchCatalog() as $url)
      yield $url;
  
    foreach($this->fetchDopSEO() as $url)
      yield $url;
  }
  
  /**
   * @return iterable
   * @throws \CException
   */
  private function fetchInfo(): iterable
  {
    $find = \Yii::app()->db->createCommand()
      ->select('url')
      ->from('{{info}}')
      ->where('visible = 1')
      ->where('sitemap = 1')
      ->queryColumn();
    
    foreach($find as $url)
      yield $this->url(['info/index', 'url' => $url]);
  }
  
  /**
   * @return iterable
   * @throws \CException
   */
  private function fetchNews(): iterable
  {
    $find = \Yii::app()->db->createCommand()
      ->select('s.url')
      ->from('{{news_section}} as s')
      ->join('{{news}} as n', '(n.section_id = s.id)')
      ->where('s.visible = 1')
      ->where('n.visible = 1')
      ->group('s.id')
      ->queryColumn();
    
    foreach($find as $url)
      yield $this->url(['news/section', 'section' => $url]);
    
    $find = \Yii::app()->db->createCommand()
      ->select('s.url as s_url, n.url as n_url')
      ->from('{{news}} as n')
      ->join('{{news_section}} as s', '(n.section_id = s.id)')
      ->where('s.visible = 1')
      ->where('n.visible = 1')
      ->queryAll();
    
    foreach($find as $urls)
      yield $this->url(['news/one', 'section' => $urls['s_url'], 'url' => $urls['n_url']]);
  }
  
  /**
   * @return iterable
   * @throws \CException
   */
  private function fetchProject(): iterable
  {
    yield $this->url(['project/index']);
    
    // $projectService = new ProjectService();
    
    $find = \Yii::app()->db->createCommand()
      ->select('s.url as s_url')
      ->from('{{project}} as pr')
      ->join('{{association}} as a', "(pr.id = a.src_id)")
      ->join('{{product_section}} as s', "(s.id = a.dst_id)")
      ->where("a.src_frontend = '".Project::class."'")
      ->where("a.dst_frontend = '".\ProductSection::class."'")
      ->where('pr.visible = 1')
      ->where('s.visible = 1')
      ->group('a.dst_id')
      ->queryAll();
    
    foreach($find as $urls)
      yield $this->url(['project/section', 'sectionUrl' => $urls['s_url']]);
    
    $find = \Yii::app()->db->createCommand()
      ->select('n.url as n_url')
      ->from('{{project}} as n')
      ->where('n.visible = 1')
      ->queryAll();
    
    foreach($find as $urls)
      yield $this->url(['project/one', 'url' => $urls['n_url']]);
  }
  
  /**
   * @return iterable|Url[]
   * @throws \CException
   */
  private function fetchCatalog(): iterable
  {
    yield $this->url(['product/categories'], null, Url::WEEKLY, 0.8);
    
    $icons = ['discounts'];
    
    foreach($icons as $icon)
    {
      $route = [
        'product/icon',
        'icon' => $icon
      ];
      yield $this->url($route, null, Url::WEEKLY, 0.8);
    }
    
    $paramsIds = [88, 65, 82, 90, 123, 64, 66, 85, 91];
    $dataParametr = $this->getDataParametr($paramsIds);
    
    $assignmentsIterator = $this->getAssignmentsIterator($paramsIds);
    $partitions = $sections = $categories = $collections = $products = $paramsFilter = [];
    
    foreach($assignmentsIterator as $row)
    {
      if( !empty($row['partition_url']) &&  !in_array($row['partition_url'], $partitions, true) )
      {
        $partitions[] = $row['partition_url'];
        $route = [
          'product/partition',
          'partition' => $row['partition_url'],
        ];
        yield $this->url($route, null, Url::WEEKLY, 0.8);
      }
      
      if( !empty($row['section_url']) &&  !in_array($row['section_url'], $sections, true) )
      {
        $sections[] = $row['section_url'];
        $route = [
          'product/section',
          'section' => $row['section_url'],
        ];
        yield $this->url($route, null, Url::WEEKLY, 0.8);
      }
      
      if( !empty($row['category_url']) )
      {
        $key = $row['category_url'];
        if( !in_array($key, $categories, true) )
        {
          $categories[] = $key;
          $route = [
            'product/category',
            'category' => $row['category_url'],
          ];
          yield $this->url($route, null, Url::WEEKLY, 0.8);
        }
        
/*        $key = $row['section_url'].'_'.$row['category_url'];
        if( !in_array($key, $categories, true) )
        {
          $categories[] = $key;
          $route = [
            'product/section',
            'section' => $row['section_url'],
          ];
          yield $this->url($route, null, Url::WEEKLY, 0.8, "f/category_id-{$row['category_url']}/");
        }*/
      }
      
/*      if( !empty($row['collection_url']) )
      {
        $key = $row['section_url'].'_'.$row['category_url'].'_'.$row['collection_url'];
        if( !in_array($key, $collections, true) )
        {
          $collections[] = $key;
          $route = [
            'product/section',
            'section' => $row['section_url'],
          ];
          yield $this->url($route, null, Url::WEEKLY, 0.8, "f/category_id-{$row['category_url']}/collection_id-{$row['collection_url']}/");
        }
      }*/
/*
      foreach($paramsIds as $paramsId)
      {
        if( !empty($row['variant_id']) )
        {
          $key = $row['section_url'].'_'.$row['variant_id'];
          
          if( !isset($paramsFilter[$row['param_id']][$key]) )
          {
            $paramsFilter[$row['param_id']][$key] = $key;
            $route = [
              'product/section',
              'section' => $row['section_url'],
            ];
            
            $paramAlias = !empty($dataParametr[$row['variant_id']]) && !empty($dataParametr[$row['variant_id']]['param_alias']) ? $dataParametr[$row['variant_id']]['param_alias'] : $row['param_id'];
            $variantAlias = !empty($dataParametr[$row['variant_id']]) && !empty($dataParametr[$row['variant_id']]['variant_alias']) ? $dataParametr[$row['variant_id']]['variant_alias'] : $row['variant_id'];
            
            yield $this->url($route, null, Url::WEEKLY, 0.8, "f/{$paramAlias}-{$variantAlias}/");
          }
        }
      }*/
      
/*      foreach($paramsIds as $paramsId)
      {
        if( !empty($row['variant_id']) )
        {
          $key = $row['section_url'].'_'.$row['category_url'].'_'.$row['variant_id'];
          
          if( !isset($paramsFilter[$row['param_id']][$key]) )
          {
            $paramsFilter[$row['param_id']][$key] = $key;
            $route = [
              'product/section',
              'section' => $row['section_url'],
            ];
            
            $paramAlias = !empty($dataParametr[$row['variant_id']]) && !empty($dataParametr[$row['variant_id']]['param_alias']) ? $dataParametr[$row['variant_id']]['param_alias'] : $row['param_id'];
            $variantAlias = !empty($dataParametr[$row['variant_id']]) && !empty($dataParametr[$row['variant_id']]['variant_alias']) ? $dataParametr[$row['variant_id']]['variant_alias'] : $row['variant_id'];
            
            yield $this->url($route, null, Url::WEEKLY, 0.8, "f/category_id-{$row['category_url']}/{$paramAlias}-{$variantAlias}/");
          }
        }
      }*/
      
      if( !empty($row['product_url']) &&  !in_array($row['product_url'], $products, true) )
      {
        $products[] = $row['product_url'];
        $route = [
          'product/one',
          'url' => $row['product_url'],
        ];
        yield $this->url($route, null, Url::WEEKLY, 0.8);
      }
    }
  }
  
  /**
   * @return iterable
   * @throws \CException
   */
  private function fetchDopSEO(): iterable
  {
    $metaMask = \Yii::app()->db->createCommand()
      ->select('mask.url_mask')
      ->from('{{seo_meta_mask}} as mask')
      ->where('mask.visible = 1 AND (mask.noindex = 0 || mask.always_index = 1) AND mask.url_mask NOT like \'#%#\' AND mask.url_mask like \'%/f/%\' ')
      ->order('mask.priority DESC, mask.url_mask DESC')
      ->queryColumn();
    
    foreach($metaMask as $url)
      yield $this->url([$url]);
  }
  
  
  /**
   * @return iterable
   * @throws \CException
   */
  private function getAssignmentsIterator($paramsIds): iterable
  {
    static $iterator;
    
    if( $iterator === null )
    {
      $conditions = 'product.visible = 1';
      $conditions = 'assignment.visible = 1';
      $params = [];
      
      $find = \Yii::app()->db->createCommand()
        ->from('{{product}} as product')
        ->join('{{product_assignment}} as assignment', '(product.id = assignment.product_id)')
        ->leftJoin('{{product_partition}} as partition', '(assignment.partition_id = partition.id)')
        ->leftJoin('{{product_section}} as section', '(assignment.section_id = section.id)')
        ->leftJoin('{{product_category}} as category', '(assignment.category_id = category.id)')
        ->leftJoin('{{product_collection}} as collection', '(assignment.collection_id = collection.id)')
        ->leftJoin('{{product_param}} as param', '(param.product_id = assignment.product_id AND param.param_id in('.implode(',', $paramsIds).'))')
        ->where($conditions, $params);
      
      $count = clone $find;
      
      $find->selectDistinct('
        product.id as product_id,
        product.url as product_url,
        partition.id as partition_id,
        partition.url as partition_url,
        section.id as section_id,
        section.url as section_url,
        category.id as category_id,
        category.url as category_url,
        collection.id as collection_id,
        collection.url as collection_url,
        param.param_id as param_id,
        param.variant_id as variant_id
      ');
      
      $dataProvider = new CSqlDataProvider($find, [
        'totalItemCount' => $count->select('COUNT(*)')->queryScalar(),
        'pagination' => [
          'pageSize' => 500,
        ],
      ]);
      
      $iterator = new CDataProviderIterator($dataProvider, 500);
    }
    
    return $iterator;
  }
  
  private function getDataParametr($paramsIds): array
  {
    $conditions = 'param.id in ('.implode(',', $paramsIds).')';
    $params = [];
    
    $find = \Yii::app()->db->createCommand()
      ->from('{{product_param_name}} as param')
      ->leftJoin('{{product_param_variant}} as param_variant', 'param_variant.param_id = param.id')
      ->leftJoin('{{faceted_parameter}} as faceted_param', 'faceted_param.parameter = param.id AND faceted_param.field_type = \'parameter\'')
      ->leftJoin('{{faceted_variant}} as faceted_variant', 'faceted_variant.variant = param_variant.id')
      ->where($conditions, $params);
    
    $find->selectDistinct('
        param.id as param_id,
        param.name as param_name,
        faceted_param.alias as param_alias,
        param_variant.id as variant_id,
        param_variant.name as variant_name,
        faceted_variant.alias as variant_alias
      ');
    
    $rows = $find->queryAll();
    
    $data = [];
    foreach($rows as $row)
      $data[$row['variant_id']] = $row;
    
    return $data;
  }
  
  
  private function url(
    array $route,
    ?DateTime $lastModified = null,
    $changeFrequency = Url::WEEKLY,
    $priority = 0.8,
    $filterStr = null
  )
  {
    $location = $this->urlManager->createUrl(array_shift($route), $route);
    
    if( $filterStr )
      $location .= $filterStr;
    
    if( ($location = $this->filterExclusion($location)) )
    {
      $location = rtrim($location, '/') . '/';
      return new Url(
        $location,
        $lastModified ? $lastModified->format('U') : $this->getDefaultLastModified()->format('U'),
        $changeFrequency,
        $priority
      );
    }
    else
      return null;
  }
  
  private function filterExclusion($url)
  {
    //пока не   фильтруем #69036#note-27
    return $url;
    
    if( !$this->dataMetaMask )
    {
      $this->dataMetaMask['alwaysIndex'] = \Yii::app()->db->createCommand()
        ->select('mask.url_mask, mask.noindex')
        ->from('{{seo_meta_mask}} as mask')
        ->where('mask.visible = 1 AND  mask.always_index = 1')
        ->order('mask.priority DESC, mask.url_mask DESC')
        ->queryAll();
      
      $this->dataMetaMask['other'] = \Yii::app()->db->createCommand()
        ->select('mask.url_mask, mask.noindex')
        ->from('{{seo_meta_mask}} as mask')
        ->where('mask.visible = 1 AND mask.always_index = 0')
        ->order('mask.priority DESC, mask.url_mask DESC')
        ->queryAll();
    }
    
    $urlCheck = str_replace($this->urlManager->getBaseUrl(), '', $url);
    
    //порядок именно такой
    //всегда индексируем
    foreach($this->dataMetaMask['alwaysIndex'] as $maskEl)
      if( $urlCheck == $maskEl['url_mask'] || ( strpos($maskEl['url_mask'], '#') !== false && @preg_match($maskEl['url_mask'], $urlCheck)) )
        return $url;
    
    //остальные проверки
    foreach($this->dataMetaMask['other'] as $maskEl)
    {
      if( $urlCheck == $maskEl['url_mask'] || ( strpos($maskEl['url_mask'], '#') !== false && @preg_match($maskEl['url_mask'], $urlCheck)) )
      {
        if( !empty($maskEl['noindex']) )
          return null;
        else
          return $url;
      }
    }
    
    return $url;
  }
  
  private function getDefaultLastModified(): DateTime
  {
    $date = (new DateTime())->setTime(12, 0, 0);
    //if ($date > new DateTime()) {
    $date->modify('-1 day');
    
    //}
    return $date;
  }
}