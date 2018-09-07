<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 07.09.2018 11:31
 * @project oboima-gm
 */

class PayOnlineForm extends CFormModel
{
    public $order_number;
    public $amount;
    public $client_name;
    public $client_phone;
    public $client_email;

    public function rules()
    {
        return [
            [['order_number', 'amount', 'client_name', 'client_phone', 'client_email'], 'required'],
        ];
    }

    public function setAttribute($name,$value)
    {
        if(property_exists($this,$name))
            $this->$name=$value;

        return true;
    }
}