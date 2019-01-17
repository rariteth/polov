<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.Utils');

/**
 * Class SActiveRecord
 */
class SActiveRecord extends CActiveRecord
{
  /**
   * @return string model table name
   */
  public static function table()
  {
    return static::model()->tableName();
  }

  /**
   * @return string
   */
  public function tableName()
  {
    return '{{'.Utils::toSnakeCase(Utils::getBaseName(get_class($this))).'}}';
  }

  /**
   * @param string $className
   *
   * @return FActiveRecord|BActiveRecord|CActiveRecord
   */
  public static function model($className = __CLASS__)
  {
    return parent::model(get_called_class());
  }

  /**
   * Получение CHtml::listData по стандартным ключам $key => $value
   *
   * @param string $key
   * @param string|callable $value
   * @param CDbCriteria $criteria
   *
   * @return array
   */
  public static function listData($key = 'id', $value = 'name', CDbCriteria $criteria = null)
  {
    if( is_null($criteria) )
      $criteria = new CDbCriteria();
    /**
     * @var CActiveRecord
     */
    $model = static::model();

    if( empty($criteria->order) && Arr::get($model->tableSchema->columns, 'name') )
      $criteria->order = $model->getTableAlias(false, false).'.name';

    $data = array();
    foreach($model->cache(900, Utils::getDependency())->findAll($criteria) as $entry)
    {
      $data[$entry->{$key}] = is_callable($value) ? $value($entry) : $entry->{$value};
    }

    return $data;
  }

  public function attributeLabels()
  {
    return [
      'id' => '#',
      'section_id' => 'Раздел',
      'category_id' => 'Производитель',
      'type_id' => 'Тип',
      'collection_id' => 'Коллекция',
      'country_id' => 'Страна',
      'year_id' => 'Год',
      'position' => 'Позиция',
      'url' => 'Url',
      'reference' => 'Ссылка',
      'date' => 'Дата',
      'notice' => 'Анонс',
      'name' => 'Заголовок',
      'articul' => 'Артикул',
      'content' => 'Полный текст',
      'img' => 'Изображение',
      'upload' => 'Изображения',
      'template' => 'Шаблон',
      'visible' => 'Вид',
      'main' => 'На главной',
      'novelty' => 'Новинка',
      'discount' => 'Скидка',
      'delivery' => 'Доставка',
      'dump' => 'Наличие',
      'siblings' => 'Соседи',
      'children' => 'Потомки',
      'menu' => 'В меню',
      'sitemap' => 'На карту сайта',
      'tag' => 'Теги',
      'price' => 'Цена',
      'price_old' => 'Старая цена',
      'key' => 'Ключ',
      'location' => 'Расположение',
      'group' => 'Группа',
      'date_from' => 'Дата с...',
      'date_to' => 'по ...',
      'comment' => 'Комментарий',
      'sum' => 'Сумма',
      'email' => 'E-mail',
      'phone' => 'Телефон',
      'address' => 'Адрес',
      'date_create' => 'Дата создания',
      'status' => 'Статус',
      'subject' => 'Тема',
      'message' => 'Сообщение',
      'password' => 'Пароль',
      'type' => 'Тип',
      'sysname' => 'Системное имя',
      'model' => 'Модель',
      'attribute' => 'Атрибут',
      'last_modified' => 'Изменео'
    ];
  }
}