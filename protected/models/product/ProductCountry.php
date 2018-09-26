<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product
 *
 * @method static ProductCountry model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property string  $name
 * @property string  $url
 * @property string  $img
 * @property string  $notice
 * @property integer $visible
 *
 * @property FActiveImage $image
 */
class ProductCountry extends FActiveRecord
{
  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'product'),
      'facetAliasBehavior' => ['class' => 'FacetAliasBehavior', 'variantAttribute' => 'id',]
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'condition' => $alias.'.visible=1',
      'order' => "IF($alias.position=0, 99999, $alias.position), $alias.name",
    );
  }

    /**
     * @param bool $absolute
     * @param int|ProductPartition $partitionId
     *
     * @return string
     */
    public function getUrl($absolute = false, $partitionId = 'auto')
    {
        $route = 'product/partition';

        if ($partitionId instanceof ProductPartition)
        {
            $actionParams = ['partition' => $partitionId->url];
        }
        else
        {
            if ('auto' === $partitionId)
                $partitionId = (int) StatisticService::getInstance()->getCategoryMainPartition($this->id);

            if ((int) $partitionId <= 0)
                $partitionId = ProductPartition::OBOI_ID;

            $actionParams = ['partition' => ProductPartition::findUrlById($partitionId)];
        }

        $url = $absolute ? Yii::app()->createAbsoluteUrl($route, $actionParams) : Yii::app()->createUrl($route, $actionParams);

        $filterParams = [
            $this->getParameter() => $this->getFacetAlias(),
        ];

        $request = Yii::app()->request;
        if ($request instanceof FilterHttpRequest)
        {
            /** @var FilterHttpRequest $request */
            $url = $request->getFilterUrl($filterParams, $url);
        }

        return $url;
    }
}