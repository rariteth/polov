<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common\components;
use Yii, Utils;
Yii::import('share.helpers.Utils');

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
}