<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\tagmanager;

class GoogleTagManager extends \CApplicationComponent
{
  protected $dataLayer = [];

  protected $uid = 'GTM-5V62CFZ';
  //protected $uid = 'GTM-54WGKZ';

  /**
   *
   * Добавляет данные в dataLayer. Поддерживаются вложенные данные через '.'
   * $dataLayer->set('offer.id', 13) == {offer: {id: 13}}
   *
   * @param array|string $key
   * @param mixed $value
   */
  public function set($key, $value = null)
  {
    if (is_array($key)) {
      foreach ($key as $innerKey => $innerValue) {
        $this->arraySet($this->dataLayer, $innerKey, $innerValue);
      }
      return;
    }
    $this->arraySet($this->dataLayer, $key, $value);
  }

  /**
   * Очистить данные
   */
  public function clear()
  {
    $this->dataLayer = [];
  }

  /**
   * Возвращает данные в виде массива
   * @return array
   */
  public function toArray()
  {
    return $this->dataLayer;
  }

  /**
   * Возвращает данные в json формате
   * @return string
   */
  public function toJson()
  {
    return json_encode($this->dataLayer);
  }

  /**
   * @see https://github.com/rappasoft/laravel-helpers/blob/master/src/helpers.php#L389
   *
   * @param $array
   * @param $key
   * @param $value
   *
   * @return mixed
   */
  public function arraySet(&$array, $key, $value)
  {
    if( is_null($key) )
      return $array = $value;
    $keys = explode('.', $key);
    while( count($keys) > 1 )
    {
      $key = array_shift($keys);
      // If the key doesn't exist at this depth, we will just create an empty array
      // to hold the next value, allowing us to create the arrays to hold final
      // values at the correct depth. Then we'll keep digging into the array.
      if( !isset($array[$key]) || !is_array($array[$key]) )
        $array[$key] = array();

      $array =& $array[$key];
    }
    $array[array_shift($keys)] = $value;
    return $array;
  }

  public function getHeadCode()
  {
    $html = '<!-- Google Tag Manager -->';
    $html .= '<script type="text/javascript">';
    $html .= 'var dataLayer = ['.$this->toJson().'];';
    $html .= '</script>';
    $html .= "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','".$this->uid."');</script>";
    $html .= '<!-- End Google Tag Manager -->';

    return $html;
  }

  public function getBodyCode()
  {
    $html = '<!-- Google Tag Manager (noscript) -->';
    $html .= '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id='.$this->uid.'" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
    $html .= '<!-- End Google Tag Manager (noscript) -->';

    return $html;
  }
}