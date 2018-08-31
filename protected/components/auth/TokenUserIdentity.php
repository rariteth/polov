<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 30.08.2018 11:01
 * @project oboima-gm
 */

class TokenUserIdentity extends CBaseUserIdentity
{
    public $token;

    protected $id;
    protected $username;

    const ERROR_EMPTY_TOKEN = 20;
    const ERROR_TOKEN_INVALID = 21;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function authenticate()
    {
        if (empty($this->token))
        {
            $this->errorCode = self::ERROR_EMPTY_TOKEN;
            return false;
        }

        $tokenModel = \oboima\model\OboimaToken::model()
            ->whereToken($this->token)
            ->whereIsActive()
            ->find();

        if (!$tokenModel)
        {
            $this->errorCode = self::ERROR_TOKEN_INVALID;
            return false;
        }

        $record = User::model()->findByAttributes(['external_id' => $tokenModel->customer_guid]);

        if ($record)
        {
            $this->id = $record->id;
            $this->username = $record->login;
            $this->errorCode = self::ERROR_NONE;
        }

        return !$this->errorCode;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->username;
    }

}