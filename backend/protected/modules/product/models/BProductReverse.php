<?php
Yii::import('backend.modules.product.models.behaviors.*');
Yii::import('share.components.dao.DaoParameter');
Yii::import('backend.components.db.BActiveRecord');

class BProductReverse extends BProduct
{
  public function tableName()
  {
    return parent::tableName();
  }

  public function getFrontendModelName()
  {
    return 'ProductReverse';
  }
}
