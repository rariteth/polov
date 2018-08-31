<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 31.08.2018 10:11
 * @project oboima-gm
 */

class TokenRestore extends CFormModel
{
    public $email;

    public function rules()
    {
        return [
            ['email', 'required'],
            ['email', 'email'],
        ];
    }

    public function setAttribute($name,$value)
    {
        if(property_exists($this,$name))
            $this->$name=$value;

        return true;
    }
}