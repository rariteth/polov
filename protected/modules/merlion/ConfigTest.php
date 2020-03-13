<?php

namespace argilla\modules\merlion;

use argilla\modules\merlion\components\ConfigInterface;

class ConfigTest implements ConfigInterface
{
  private $clientCode = 'TC0019767';
  private $login = 'API';
  private $password = 'XPE33UcS67';
  private $wsdlUrl = 'https://apitest.merlion.com/dl/mlservice3?wsdl';

  public function getClientCode(): string
  {
    return $this->clientCode;
  }

  public function getWsdlUrl(): string
  {
    return $this->wsdlUrl;
  }

  public function getLogin(): string
  {
    return $this->login;
  }

  public function getPassword(): string
  {
    return $this->password;
  }
}