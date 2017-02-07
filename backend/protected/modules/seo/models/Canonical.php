<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class Canonical
 * @method static Canonical model(string $class = __CLASS__)
 * @method static Canonical visible()
 * @method static Canonical sort()
 *
 * @property integer $id
 * @property string $url_mask
 * @property integer $regular_expression
 * @property string $canonical
 * @property integer $visible
 */
class Canonical extends SActiveRecord
{
  public function tableName()
  {
    return '{{seo_canonical}}';
  }

  public function scopes()
  {
    return [
      'visible' => [
        'condition' => 'visible = 1'
      ],
      'sort' => [
        'order' => 'regular_expression ASC, url_mask DESC'
      ],
    ];
  }
}