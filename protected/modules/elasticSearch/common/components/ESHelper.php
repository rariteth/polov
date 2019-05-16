<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common\components;
use Yii, Utils, Arr;
Yii::import('share.helpers.Utils');
Yii::import('share.helpers.Arr');

class ESHelper
{
  static public function getIndexPrefix()
  {
    return env('ES_INDEX_PREFIX', env('APP_ID', 'undefined')).'_';
  }

  static public function createUniqueIndex()
  {
    return self::getIndexPrefix().time();
  }

  static public function getProcessName(string $indexAlias)
  {
    return 'ESIndexer'.Utils::toCamelCase(self::getIndexPrefix().$indexAlias);
  }

  static public function evalExpression($expression, $variables = [])
  {
    $evalExpression = [];
    foreach($variables as $name => $value)
    {
      if( is_array($value) )
        $evalExpression[] = '$'.$name.'=json_decode(\''.json_encode($value).'\', true)';
      else
        $evalExpression[] = is_null($value) || $value == "null" ? '$'.$name.'=null' : '$'.$name.'='.strval($value);
    }

    $evalExpression[] = trim($expression, ';');

    $value = @eval(implode(';', $evalExpression).';');

    return $value;
  }

}