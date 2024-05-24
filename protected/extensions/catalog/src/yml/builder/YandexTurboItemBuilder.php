<?php


namespace argilla\catalog\yml\builder;

use argilla\catalog\yml\models\YmlOffer;
use CUrlManager;
use XMLWriter;

class YandexTurboItemBuilder extends YmlOfferBuilder
{
  public function writeOffer(YmlOffer $item)
  {
    $this->xml->startElement('item');
    $this->xml->writeAttribute('turbo', 'true');

    $template = '
    <header>
      <h1>{title}</h1>
      {menu}
    </header>
    <div data-block="slider" data-view="landscape">
      {pictures}              
    </div>
    <button
      formaction="{url}"
      data-background-color="#f2874b"
      data-color="#ffffff"
      data-turbo="false"
      data-primary="true"
    >
      Купить сейчас
    </button>
    <div class="priceBlock_label">Ваша цена:</div>
    <div class="priceBlock">{price} ₽/м<sup>2</sup></div>
    <div data-block="accordion">
    	<div data-block="item" data-title="Описание">
        <p>{description}</p>
      </div> 
      <div data-block="item" data-title="Характеристики">
        <ul class="list">
          {labels}
        </ul>
      </div>
    </div> 
    <button
      formaction="{url}"
      data-background-color="#f2874b"
      data-color="#ffffff"
      data-turbo="false"
      data-primary="true"
    >
      Купить сейчас
    </button>
    ';

    $templateForItem = str_replace(
			[
				'{title}',
				'{url}',
				'{menu}',
        '{phone}',
				'{description}',
				'{pictures}',
				'{price}',
        '{labels}'
			],
			[
				$item->name,
				$item->url,
        $this->genMenu($item->menu),
        '',
				$item->description,
				$this->genImages(array_merge([$item->picture], $item->additionalImageLink)),
				number_format($item->price, 0, ',', ' '),
        $this->genLabels($item->getParameters())
			],
			$template);
    $this
      ->write('pubDate', date(DATE_RFC822, strtotime($item->modifyDate)))
      ->write('title', $item->name)
      // ->write('picture', $item->picture)
      ->write('link', $item->url)
      ->writeCData('turbo:content', $templateForItem);
      // ->writeAdditionalImags($item->additionalImageLink);
    
    $this->xml->endElement();
  }
  
  
  // protected function writeAdditionalImags($images)
  // {
  //   foreach($images as $image)
  //     $this->write('picture', $image);
    
  //   return $this;
  // }

  protected function writeCData($element, $content)
  {
    if( $content !==null )
    {
      $this->xml->startElement($element);
      $this->xml->writeCData($content);
      $this->xml->endElement();
    }
    
    return $this;
  }

  protected function genMenu($menus) 
  {
    $data = '<menu>
    ';
    foreach($menus as $menu) 
      $data .= 
      '<a href="'. $this->urlManager->baseUrl .'/'. $menu["url"] .'">' . $menu["name"] . '</a>
      ';

    $data .= '</menu>';

     return $data;
  }

  protected function genImages($images) 
  {
    $data = '';
    foreach($images as $image) 
      $data .= 
      '<figure>
        <img src="'.$image.'"/>
      </figure>';
     return $data;
  }

  protected function genLabels($labels) {
    $content = '';
  
    foreach($labels as $name => $values) {
      $content.= '<li>
      <span class="context">'.$name.'</span>
      <div>'.implode(', ', $values).'</div>
      </li>';
    }
    
    return  $content;
  }
}