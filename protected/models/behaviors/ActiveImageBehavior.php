<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.behaviors
 */

/**
 * Behavior realised methods for get/set/cache FActiveImage objects of SActiveRecord model
 * Example:
 * <pre>
 * public function behaviors()
 * {
 *   return array(
 *     'imagesBehavior' => array('class' => 'ActiveImageBehavior', 'imageClass' => 'ProductImage'),
 *   );
 * }
 * </pre>
 * Class ActiveImageBehavior
 * @property SActiveRecord $owner
 * @property FActiveImage image;
 * @property FActiveImage images;
 */
class ActiveImageBehavior extends SBehavior
{
  public $imageClass;
  
  private $images;
  
  private $allImages;
  
  private $filter = [];
  
  /**
   * @throws CException
   */
  public function init()
  {
    if( !isset($this->imageClass) )
    {
      throw new CException('Can not attach ActiveImageBehavior without imageClass property');
    }
  }
  
  /**
   * @param string $type
   *
   * @return FActiveImage
   * @throws CException
   */
  public function getImage($type = 'main')
  {
    if( $image = Arr::reset($this->getImages($type)) )
      return $image;
    
    // изображения по умолчанию
    return Yii::createComponent(['class' => $this->imageClass]);
  }
  
  /**
   * @param string $type
   *
   * @return FActiveImage[]
   */
  public function getImages($type = 'main')
  {
    if( !isset($this->images) )
      $this->setImages($this->findImages());
    
    if( empty($this->images[$type]) )
      return [];
    
    if( empty($this->filter) )
      return $this->images[$type];
    
    $filtered = array_filter($this->allImages, function (FActiveImage $image) {
      $filter = !empty($image->filter) ? json_decode($image->filter, true) : null;
      if( !$filter )
        return false;
      
      if( empty($filter['parameter']) )
        return false;
      
      //пока делаем фильтрацию только по одному параметру
      $paramNameId = key($filter['parameter']);
      $variantId = $filter['parameter'][$paramNameId];
      
      return count($this->filter[$paramNameId]) == 1 && isset($this->filter[$paramNameId][$variantId]);
    });
    
    return empty($filtered) ? $this->images[$type] : $filtered;
  }
  
  /**
   * @param array $images
   *
   * @return void
   */
  public function setImages($images)
  {
    if( !isset($this->images) )
      $this->images = [];
    
    foreach($images as $image)
      $this->images[$image['type']][$image['name']] = $image;
    
    $this->allImages = $images;
  }
  
  public function setImageForDataProvider(BaseList $list)
  {
    try
    {
      $list->attachEventHandler('onAfterFetchData', function () use ($list) {
        $criteria = new CDbCriteria();
        $criteria->order = 'IF(position = 0, 1, 0), IF(position = "", 1, 0), position';
        
        $modelImages = $list->getDataProvider()->findRecords('parent', $this->imageClass, null, $criteria);
        
        $images = array();
        foreach($modelImages as $image)
          $images[$image['parent']][] = $image;
        
        if( !empty($list->filters) )
        {
          /** @var \argilla\filter\components\Filter $filter */
          $filter = Arr::reset($list->filters);
          foreach($filter->getSelectedItems(false) as $item)
          {
            try
            {
              $dataImageFilter[$item->getParent()->id][$item->id] = $item->id;
            }
            catch(\Throwable $exception)
            {
            
            }
          }
        }
        
        /**
         * @var $model ActiveImageBehavior
         */
        foreach($list->getDataProvider()->getData() as $model)
        {
          if( isset($images[$model->id]) )
          {
            $model->setImages($images[$model->id]);
          }
          else
          {
            $model->setImages([]);
          }
  
          $model->setImageFilter($dataImageFilter);
        }
      });
    }
    catch(CException $e)
    {
    }
  }
  
  public function setImageFilter($dataImageFilter)
  {
    $this->filter = $dataImageFilter;
  }
  
  private function findImages()
  {
    $criteria = new CDbCriteria();
    $criteria->order = 'IF(position = 0, 1, 0), position';
    $criteria->compare('parent', $this->owner->getPrimaryKey());
    /**
     * @var SActiveRecord $model
     */
    $model = new $this->imageClass;
    
    return $model->findAll($criteria);
  }
  
  public function getImagesList($absolute = false, $type = 'main')
  {
    $data = [];
    foreach($this->getImages($type) as $image)
      $data[] = ($absolute ? \Yii::app()->request->getHostInfo() : '').$image->__toString();
    
    return $data;
  }
  
}