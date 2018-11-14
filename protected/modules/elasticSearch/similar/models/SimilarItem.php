<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar\models;
use Yii, SActiveRecord;

Yii::import('frontend.share.components.SActiveRecord');

/**
 * Class SimilarItem
 */
class SimilarItem extends SActiveRecord
{
  public static $FIELD_TYPES = ['product' => 'Поле продукта', 'assignment' => 'Раздел', 'parameter' => 'Параметр'];

  public static $DATA_TYPES = ['string' => 'Строка', 'integer' => 'Целое число', 'float' => 'Float'];

  public static $CONDITION_TYPES = ['must' => 'Обязательное', 'should' => 'Может быть'];
}