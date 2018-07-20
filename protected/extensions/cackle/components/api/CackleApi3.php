<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CackleApi3
{
  protected $exportReviewsUrl = 'http://cackle.me/api/3.0/review/post.json';

  protected $exportCommentsUrl = 'http://cackle.me/api/3.0/comment/post.json';

  protected $siteId;

  protected $accountApiKey;

  protected $siteApiKey;

  public function __construct()
  {
    $this->siteId = env('CACKLE_SITE_ID');
    $this->accountApiKey = env('CACKLE_SITE_API_KEY');
    $this->siteApiKey = env('CACKLE_SITE_API_KEY');

    $configPath = Yii::getPathOfAlias('frontend.config.cackle').'.php';
    if( file_exists($configPath) )
    {
      $config = require($configPath);
      $this->siteId = $config['siteId'];
      $this->accountApiKey = $config['accountApiKey'];
      $this->siteApiKey = $config['siteApiKey'];
    }
    else
    {
      throw new CHttpException('500', 'Не найден кофигурационный файл cackle.php в папке config');
    }
  }

  public function exportReviews($reviews)
  {
    $this->exportData($this->exportReviewsUrl, ['reviews' => $reviews]);
  }

  public function exportComments($comments)
  {
    $this->exportData($this->exportCommentsUrl, ['comments' => $comments]);
  }

  private function exportData($url, $data)
  {
    $params = array(
      'id' => $this->siteId,
      'siteApiKey' => $this->siteApiKey,
      'accountApiKey' => $this->accountApiKey,
    );

    $params = CMap::mergeArray($params, $data);
    $json = $this->sendPostData($url, $params);
    $response = CJSON::decode($json);

    if( isset($response['responseApi']['status']) && $response['responseApi']['status'] != 'ok' )
    {
      throw new RuntimeException($json);
    }
  }

  private function sendPostData($url, $data, $header = ["Content-type" => "multipart/form-data; charset='utf-8'"])
  {
    if( !extension_loaded('curl') )
      throw new Exception('Curl module are not installed!');

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data, '', '&'));

    $result = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if( $error )
      throw new RuntimeException(500, $error);

    return $result;
  }
}