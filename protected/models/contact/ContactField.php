<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.contact
 */
Yii::import('frontend.share.components.SActiveRecord');
/**
 * Class ContactField
 * @property integer $id
 * @property integer $contact_id
 * @property integer $group_id
 * @property string $value
 * @property string $description
 * @property integer $position
 * @property integer $visible
 * The followings are the available model relations:
 * @property Contact $contact
 * @property ContactGroup $group
 */
class ContactField extends SActiveRecord
{
  public function tableName()
  {
    return '{{contact_field}}';
  }

  public function relations()
  {
    return array(
      'group' => array(self::BELONGS_TO, 'ContactGroup', 'group_id'),
    );
  }

  public function getClearPhone()
  {
    return ViewHelper::getClearPhone($this->value.$this->description);
  }

  public function renderPhone($htmlOptions = [], $return = false)
  {
    $text = $this->value;
    if( !empty($this->description) )
      $text .= ' '.$this->description;

    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => 'phone-'.$this->id]);

    $phone = CHtml::link($text, 'tel:'.$this->getClearPhone(), $htmlOptions);

    if( $return )
      return $phone;

    echo $phone;
  }

  public function renderEmail($htmlOptions = [], $return = false, $template = '{email} {description}')
  {
    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => 'email-'.$this->id]);

    $email = ViewHelper::replace($template, [
      'email' => CHtml::link($this->value, 'mailto:'.$this->value, $htmlOptions),
      'description' => $this->description
    ]);

    if( $return )
      return $email;

    echo $email;
  }

  public function __toString()
  {
    return $this->value;
  }
}