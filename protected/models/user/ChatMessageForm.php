<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 06.09.2018 12:03
 * @project oboima-gm
 */

class ChatMessageForm extends CFormModel
{
    public $text;
    public $file;
    public $predef;

    public function rules()
    {
        return [
            ['text', 'required'],
            ['text', 'length', 'min' => 3],
            ['file, predef', 'safe'],
        ];
    }

    public function setAttribute($name,$value)
    {
        if(property_exists($this,$name))
            $this->$name=$value;

        return true;
    }

    public function setAttributes($values, $safeOnly = true)
    {
        parent::setAttributes($values, $safeOnly);

        if (!empty($_FILES))
        {
            if (!($this->file instanceof CUploadedFile))
                $this->file = CUploadedFile::getInstance($this, 'file');
        }
    }
}