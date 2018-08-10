<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use PHPUnit\Framework\TestCase;

class ResponseTest extends TestCase
{
  public function testCreateSuccessResponse()
  {
    $response = new \oboima\api\import\Response();
    $response->success('Успех');
    $response->addAttribute('newAttribute', 'test');
    $xml = $response->buildXML();

    $this->assertXmlStringEqualsXmlString($xml, "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<response status=\"success\" message=\"Успех\" newAttribute=\"test\"/>");
  }

  public function testErrorSuccessResponse()
  {
    $response = new \oboima\api\import\Response();
    $response->error('Ошибка!');
    $response->addAttribute('newAttribute', 'test');
    $response->addAttribute('newAttribute2', 'test2');

    $xml = $response->buildXML();

    $this->assertXmlStringEqualsXmlString($xml, "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<response status=\"error\" message=\"Ошибка!\" newAttribute=\"test\" newAttribute2=\"test2\"/>");
  }
}