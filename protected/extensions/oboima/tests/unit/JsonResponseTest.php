<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use PHPUnit\Framework\TestCase;

class JsonResponseTest extends TestCase
{
  public function testBuildSuccessResponse()
  {
    $response = new \oboima\api\response\JsonResponse();
    $response->success('Успех');
    $response->addAttribute('newAttribute', 'test');

    $json = $response->build();
    $this->assertJsonStringEqualsJsonString($json, '{"status":"success","messages":"\u0423\u0441\u043f\u0435\u0445","newAttribute":"test"}');
  }

  public function testBuildErrorResponse()
  {
    $response = new \oboima\api\response\JsonResponse();
    $response->error('Ошибка!');
    $response->addAttribute('newAttribute', 'test');
    $response->addAttribute('newAttribute2', 'test2');

    $json = $response->build();
    $this->assertJsonStringEqualsJsonString($json, '{"status":"error","messages":"\u041e\u0448\u0438\u0431\u043a\u0430!","newAttribute":"test","newAttribute2":"test2"}');
  }

}