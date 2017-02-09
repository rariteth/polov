<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class XmlCriteriaManager
{
  protected $excludedByStructure;

  /**
   * @return CDbCriteria
   */
  public function getProductCriteriaWithoutSale()
  {
    return $this->excludeByProduct();
  }

  /**
   * @return CDbCriteria
   */
  public function getCategoryCriteriaWithoutSale()
  {
    $categoryCriteria = new CDbCriteria();
    $categoryCriteria->addNotInCondition('a.product_id', $this->getExcludedIdListByStructure());

    return $categoryCriteria;
  }

  protected function getExcludedIdListByStructure()
  {
    if( is_null($this->excludedByStructure) )
    {
      //Исключаем услуги, аренду, уценку
      $excluded = Yii::app()->db->createCommand()
        ->select('t.id')
        ->from('{{product}} as t')
        ->leftJoin('{{product_assignment}} as a', 'a.product_id = t.id')
        ->where('a.section_id IN(11, 23) OR a.type_id IN(18, 85, 167)')
        ->orWhere('a.partition_id = 4 AND a.type_id NOT IN(80, 81, 82, 83, 99)')
        ->orWhere('t.articul like \'%-DC%\'')
        ->orWhere('t.name LIKE \'%уцен%\'')
        ->queryColumn();

      $this->excludedByStructure = $excluded;
    }

    return $this->excludedByStructure;
  }

  protected function excludeByProduct()
  {
    $offerCriteria = new CDbCriteria(['condition' => 't.visible = 1 AND t.price > 0 AND t.dump = 1 AND t.status_call = 0']);
    $offerCriteria->addNotInCondition('t.id', $this->getExcludedIdListByStructure());
    //Эти товары не лежат в уценке но имеют в названии "уценка"
    $offerCriteria->addNotInCondition('t.id', [237222, 237225, 237226, 237227, 243830, 244115, 244215, 244216, 249188, 254181]);

    return $offerCriteria;
  }
}