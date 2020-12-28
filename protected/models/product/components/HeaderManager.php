<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\core\template\TemplateFunctionManagerFactory;

Yii::import('frontend.share.components.dao.DaoSeo');
Yii::import('frontend.share.components.dao.DaoParameter');

class HeaderManager
{
  /**
   * @var \argilla\filter\components\Filter
   */
  protected $filter;

  protected $header = [];

  protected $mainModel;

  protected $models = [];

  protected $template;

  /**
   * @var DaoSeo
   */
  private $daoSeo;

  /**
   * @var DaoParameter
   */
  private $daoParameter;

  /**
   * @var DaoFacet
   */
  private $daoFacet;

  private $conformityTable;

  private $templateManager;

  public function __construct()
  {
    $this->daoSeo = new DaoSeo();
    $this->daoParameter = new DaoParameter();
    $this->daoFacet = new DaoFacet();
    $this->templateManager = TemplateFunctionManagerFactory::factory();
  }

  public function setModels($models)
  {
    $this->header = [];

    foreach(array_reverse($models) as $key => $model)
    {
      //$this->header[] = $key == 0 ? $model->name : mb_strtolower($model->name);
      $this->header[] = $model->name;
    }

    Yii::app()->meta->addModels($models);

    $this->mainModel = Arr::get($models, 0);
    $this->models = $models;
  }

  public function setFilter($filter)
  {
    $this->filter = $filter;
  }

  public function setTemplate($template)
  {
    $this->template = $template;
  }

  public function createHeader()
  {
    if( $template = $this->getTemplate() )
    {
      return $this->formatHeader($this->createHeaderByTemplate($template));
    }

    return $this->formatHeader($this->createSimpleHeader());
  }

  private function createHeaderByTemplate($template)
  {
    $this->templateManager->extract($template);
    $replaceData = $this->getReplaceDataByKeyList($this->createKeyList());
    $this->templateManager->apply($template, $replaceData);
    $this->excludeTwines($template, $replaceData);
    $this->fillLocation($replaceData);

    return ViewHelper::replace($template, $replaceData, true);
  }

  /**
   * Особое правило для района
   * @param $replaceData
   */
  private function fillLocation(&$replaceData)
  {
    $location = Arr::get($replaceData, 'country');
    $location = Arr::get($replaceData, 'region', $location);
    $location = Arr::get($replaceData, 'district', $location);

    // Подставляем только когда выбран город в фильтре
    if( $this->filter )
    {
      if( Arr::reset(Arr::get($this->filter->getState()->toArray(), 'dump_city', [])) > 1 )
        $replaceData['city'] = Yii::app()->location->getCurrentLocation()->getCity();
    }

    if( !empty($location) )
      $replaceData['location'] = $location;
  }

  private function formatHeader($header)
  {
    $header = preg_replace('/\s\s+/', ' ', $header);
    $header = trim($header);

    $splitHeader = explode(' ', $header);
    foreach($splitHeader as $key => $value)
    {
      //$splitHeader[$key] = mb_strtolower($value);
      if( $key === 0 )
        $splitHeader[$key] = Utils::ucfirst($splitHeader[$key]);
    }

    return implode(' ', $splitHeader);
  }

  private function createKeyList()
  {
    $keys = [];
    foreach($this->models as $model)
    {
      $keys[] = [
        'parameter' => AssignmentHelper::modelToType(get_class($model)),
        'value' => $model->id
      ];
    }

    if( $this->filter instanceof \argilla\filter\components\Filter )
    {
      foreach($this->filter->getSelectedItems() as $item)
      {
        if( $item instanceof \argilla\filter\components\elements\items\FilterElementItemSelected )
          continue;

        $keys[] = [
          'parameter' => AssignmentHelper::fieldToType($item->getParent()->id),
          'value' => $item->id
        ];
      }
    }

    return $keys;
  }

  private function getReplaceDataByKeyList($keyList)
  {
    if( empty($keyList) )
      return [];

    $criteria = new CDbCriteria();

    foreach($keyList as $key)
      $criteria->addColumnCondition($key, 'AND', 'OR');

    $preparedData = [];
    foreach($this->daoSeo->getHeadersByCriteria($criteria) as $item)
    {
      $index = Arr::get($this->getConformityTable(), $item['parameter'], $item['parameter']);
      $preparedData[$index][] = $item['header'];
    }

    $replaceData = [];
    foreach($preparedData as  $index => $datum)
    {
      $replaceData[$index] = implode(', ', $datum);
    }

    return $replaceData;
  }

  private function createSimpleHeader()
  {
    $header = $this->header;

    if( $this->filter instanceof \argilla\Filter\components\Filter )
    {
      foreach($this->filter->getSelectedItems() as $item)
      {
        if( $item instanceof \argilla\filter\components\elements\items\FilterElementItemSelected )
          continue;

        $header[$item->getParent()->label] = mb_strtolower($item->getLabel());
        Yii::app()->meta->registerVar($item->getParent()->label, mb_strtolower($item->getLabel()));
      }
    }

    return implode(' ', $header);
  }

  private function getTemplate()
  {
    $template = null;

    if( $model = Arr::findClass($this->models, 'ProductCollection') )
    {
      $template = $this->getTemplateByModel($model);
    }

    if( $model = Arr::findClass($this->models, 'ProductType') )
    {
      $template = $this->getTemplateByModel($model);
    }

    if( empty($template) )
    {
      if( $model = Arr::findClass($this->models, 'ProductSection') )
      {
        $template = $this->getTemplateByModel($model);
      }
    }

    if( empty($template) )
    {
      if( $model = Arr::findClass($this->models, 'ProductPartition') )
      {
        $template = $this->getTemplateByModel($model);
      }
    }

    return empty($template) ? $this->template : $template;
  }

  private function getTemplateByModel($model)
  {
    $data = $this->daoSeo->getHeaderByAttributes([
      'parameter' => AssignmentHelper::modelToType(get_class($model)),
      'value' => $model->id
    ]);

    return Arr::get($data, 'template');
  }

  private function getConformityTable()
  {
    if( is_null($this->conformityTable) )
    {
      $this->conformityTable = [];

      $parameterNameIdList = array_keys($this->daoFacet->getParametersByAttributes(['field_type' => 'parameter'], false, 'parameter'));
      $parameterList = $this->daoParameter->getParametersNameByAttributes(['id' => $parameterNameIdList]);
      $groupIdList = array_keys(Arr::indexBy($parameterList, 'parent'));
      $groupList = $this->daoParameter->getParameterGroupsByAttributes(['id' => $groupIdList], false, 'id');

      foreach($parameterList as $parameter)
      {
        $this->conformityTable[$parameter['id']] = Arr::get($groupList[$parameter['parent']], 'name').':'.$parameter['name'];
      }
    }

    return $this->conformityTable;
  }

  private function excludeTwines($template, &$replaceData)
  {
    if( !preg_match_all('/{([^{}]*)}/', $template, $matches) )
      return;

    $indexList = $matches[1];

    uksort($replaceData, function ($a, $b) use ($indexList) {
      $indexA = array_search($a, $indexList);
      $indexB = array_search($b, $indexList);

      if( $indexA > $indexB )
        return 1;
      else if( $indexA < $indexB )
        return -1;

      // $indexA == $indexB
      return 0;
    });

    $replaceData = array_unique($replaceData);
  }
}