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
            ['file, predef', 'safe'],
        ];
    }

    public function setAttribute($name,$value)
    {
        if(property_exists($this,$name))
            $this->$name=$value;

        return true;
    }
}