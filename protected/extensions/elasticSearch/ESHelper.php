<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch;

class ESHelper
{
  static public function getIndexPrefix()
  {
    return env('ES_INDEX_PREFIX', env('APP_ID', 'undefined')).'_';
  }
}