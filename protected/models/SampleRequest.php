<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2020 Shogo
 * @license http://argilla.ru/LICENSE
 * @method static SampleRequest model(string $class = __CLASS__)
 * @property string $id
 * @property string $name
 * @property string $phone_telegram
 * @property string $phone_whatsapp
 * @property string $email
 * @property string $date
 * @property integer $viewed
 * @property string $url
 */
class SampleRequest extends SActiveRecord
{
  public $categoryId;
  
  public $phone;
  
  public function tableName()
  {
    return 'sample_request_form';
  }
  
  public function rules()
  {
    return array(
      array('phone_telegram, phone_whatsapp, email', 'orOneRequired'),
      array('name, phone_whatsapp, phone_telegram, email, url', 'length', 'max' => 255),
      array('email', 'email'),
      array('name', 'required'),
      array('product_id', 'safe'),
    );
  }
  
  public function orOneRequired($attribute, $params)
  {
    if( empty($this->email) && empty($this->phone_whatsapp) && empty($this->phone_telegram) )
    {
      $this->addError($attribute, 'Заполните одно из полей.');
      
      return false;
    }
    
    return true;
  }
  
  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Имя',
      'phone_whatsapp' => 'WhatsApp',
      'phone_telegram' => 'Telegram',
      'email' => 'E-mail',
      'productInfo' => 'Товар',
    ));
  }
  
  /**
   * метод для подготовки данных для отправки в 1С
   */
  protected function afterSave()
  {
    $this->phone = !empty($this->phone_whatsapp) ? $this->phone_whatsapp : $this->phone_telegram;
    
    parent::afterSave();
  }
  
  public function getProductInfo($url = true)
  {
    $product = Product::model()->findByPk($this->product_id);
    
    return ($product && $url) ? '<a href="'.$product->getUrl(true).'">'.$product->getHeader().'</a>' : ($product && !$url ? $product->getHeader() : '-');
  }
  
  public function getBody1C()
  {
    $contacts = [
      (!empty($this->phone_whatsapp) ? "WHATSAPP - {$this->phone_whatsapp}" : null),
      (!empty($this->phone_telegram) ? "TELEGRAM - {$this->phone_telegram}" : null),
    ];
    
    $body = [];
    $body[] = 'Товар: '.$this->getProductInfo(false);
    $body[] = 'Связь по : '.implode(', ', array_filter($contacts));
    
    return implode("\r\n", $body);
  }
  
}