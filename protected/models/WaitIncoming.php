<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static WaitIncoming model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $product_name
 * @property string $product_url
 * @property integer $product_id
 * @property integer $offer_id
 * @property string $result
 * @property string $date
 */
class WaitIncoming extends FActiveRecord
{
  public function tableName()
  {
    return '{{wait_incoming_form}}';
  }

  public function rules()
  {
    return array(
      array('email', 'required'),
      array('name, email', 'length', 'max' => 255),
      array('email', 'email'),
      array('result, date, offer_id, product_id', 'safe'),
    );
  }

  public function beforeSave()
  {
    if( empty($this->offer_id) && empty($this->product_id) )
      throw new RuntimeException('Ошибка. Не удалось определить продукт или торговое предложение!');

    if( !empty($this->product_id) && empty($this->offer_id) )
    {
      $product = Product::model()->findByPk($this->product_id);
      $this->product_name = $product->name;
      $this->product_url = $product->getUrl();
    }
    else if( !empty($this->offer_id) )
    {
      $offer = ProductOffer::model()->findByPk($this->offer_id);
      $this->product_name = $offer->name;
      $this->product_url = $offer->product->getUrl();
      $this->product_id = $offer->product->id;
    }

    return parent::beforeSave();
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), ['email' => 'E-mail']);
  }
}