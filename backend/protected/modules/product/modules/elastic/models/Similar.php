<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SActiveRecord');
Yii::import('backend.modules.product.modules.elastic.models.SimilarItem');
/**
 * Class Similar
 * @property integer $id
 * @property string $name
 */
class Similar extends SActiveRecord
{
  public function getItems()
  {
    return SimilarItem::model()->findAllByAttributes(['parent' => $this->id]);
  }
}