<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class BFilterModel
 *
 * @property integer $id
 * @property string $description
 * @property string $source
 * @property string $source_id
 * @property string $destination
 * @property string $query
 * @property integer $exclude
 */
class BFilterModel extends BActiveRecord
{
  public function tableName()
  {
    return '{{filter}}';
  }

  public function rules()
  {
    return [
      ['description, source, destination', 'length', 'max' => 255],
      ['source_id, exclude', 'numerical'],
      ['query', 'safe']
    ];
  }

  /**
   * @return array
   */
  public function getFilterAttributes()
  {
    parse_str($this->query, $attributes);

    return Arr::get($attributes, $this->destination, []);
  }
}