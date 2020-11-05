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
    return env('MERLION_CODE', $this->clientCode);
  }

  public function getWsdlUrl(): string
  {
    return env('MERLION_URL', $this->wsdlUrl);
  }

  public function getLogin(): string
  {
    return env('MERLION_LOGIN', $this->login);
  }

  public function getPassword(): string
  {
    return env('MERLION_PASSWORD', $this->password);
  }
}