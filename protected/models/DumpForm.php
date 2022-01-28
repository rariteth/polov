<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2020 Shogo
 * @license http://argilla.ru/LICENSE
 * @method static Question model(string $class = __CLASS__)
 * @property string $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $question
 * @property string $date
 * @property integer $viewed
 * @property string $url
 */
class DumpForm extends SActiveRecord
{
  public $categoryId;
  
  private $productInfo;
  
  public function tableName()
  {
    return 'dump_form';
  }
  
  public function rules()
  {
    return array(
      array('name, phone, product_id', 'required'),
      array('viewed, product_id, count', 'numerical', 'integerOnly' => true),
      array('name, phone, email, url', 'length', 'max' => 255),
      array('email', 'email'),
      array('question, category, product_id, count, delivery_date', 'safe'),
    );
  }
  
  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Имя',
      'phone' => 'Телефон',
      'email' => 'E-mail',
      'question' => 'Вопрос',
      'category' => 'Нужно',
      'count' => 'Необходимое количество',
      'delivery_date' => 'Срок поставки',
      'productInfo' => 'Товар',
    ));
  }
  
  public function getProductInfo($url = true)
  {
    $product = Product::model()->findByPk($this->product_id);
    
    return ($product && $url) ? '<a href="'.$product->getUrl(true).'">'.$product->getHeader().'</a>' : ($product && !$url ? $product->getHeader() : '-');
  }
  
  public function getBody1C()
  {
    $body = [];
    $body[] = 'Товар: '.$this->getProductInfo(false);
    $body[] = 'Необходимое количество: '.(!empty($this->count) ?  $this->count : 'не указано');
    $body[] = 'Срок поставки: '.(!empty($this->delivery_date) ?  date('d.m.Y', strtotime($this->delivery_date)) : 'не указано');
    
    return implode("\r\n", $body);
  }
  
}