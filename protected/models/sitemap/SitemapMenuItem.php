<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class SitemapMenuItem
 * @property integer $id
 * @property integer $parent
 * @property string $name
 * @property string $url
 * @property integer $visible
 */
class SitemapMenuItem extends SActiveRecord
{
  public function defaultScope()
  {
    return [
      'order' => 'IF(position=0, 1, 0), position ASC'
    ];
  }
}