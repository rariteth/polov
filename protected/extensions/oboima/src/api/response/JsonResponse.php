<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\response;

class JsonResponse extends AbstractResponse implements IResponse
{
  public function build()
  {
    $response = [
      'status' => $this->status,
      'messages' => $this->message
    ];

    foreach($this->attributes as $attribute => $value)
    {
      $response[$attribute] = $value;
    }

    return json_encode($response);
  }

  public function render()
  {
    $json = $this->build();

    header('Content-Type:application/javascript; charset=utf-8');

    echo $json;
  }

}