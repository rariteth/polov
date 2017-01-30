<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\order\domains\Order;

class BuyOnCreditSystem implements CreditSystemInterface
{
  /**
   * @var BuyOnCreditConfig
   */
  protected $config;

  /**
   * @var Order
   */
  protected $order;

  public function getName()
  {
    return $this->config->getName();
  }

  public function setConfig(AbstractCreditSystemConfig $config)
  {
    $this->config = $config;
  }

  public function setOrder(Order $order)
  {
    $this->order = $order;
  }

  public function render()
  {
    $preparedData = $this->prepareOrderData();
    $jsonData = json_encode($preparedData);
    $encodedData = base64_encode($jsonData);

    $sign = $this->signMessage($encodedData, $this->config->getSecret());
    $this->renderWidget($encodedData, $sign);

    return '';
  }

  protected function prepareOrderData()
  {
    $orderData = [];
    $orderData['partnerId'] = $this->config->getShopId();

    $orderPrefix = $this->config->isDebug() ? 'test_order_' : 'order_';
    $orderData['partnerOrderId'] = $orderPrefix.$this->order->getId();

    if( $firstName = $this->order->getBuyer()->getName() )
      $orderData['details']['firstName'] = $firstName;

    $orderData['details']['email'] = $this->order->getBuyer()->getEmail();
    $orderData['details']['cellphone'] = $this->order->getBuyer()->getPhone();

    foreach($this->order->getProducts() as $product)
    {
      $productData = [
        'title' => $product->getName(),
        'qty' => $product->getCount(),
        'price' => round($product->getPrice())
      ];

      if( $item = $product->items()->getItemByName('sectionName') )
        $productData['category'] = $item->getValue();

      $orderData['items'][] = $productData;
    }

    return $orderData;
  }

  private function signMessage($message, $secretPhrase)
  {
    $message = $message.$secretPhrase;
    $result = md5($message).sha1($message);
    for($i = 0; $i < 1102; $i++)
    {
      $result = md5($result);
    }

    return $result;
  }

  public function renderWidget($data, $sign)
  {
    Yii::app()->getClientScript()->registerScriptFile($this->config->getUrl());

    $scriptOpen = '
      $("body").append(\'<div id="credit-popup" class="popup credit-popup"><a class="close" href=""></a><div class="h2">Заявка на кредит</div><div class="credit-content"></div></div>\');

      $("#credit-popup .close").click(function(e) {
       e.preventDefault();
       $.overlayLoader(false, "credit-popup");
      });

       //отображаем результат
       function setText(decision)
       {
          var result = "";

          switch(decision) {
            case "agr":
              result = "Для дальнейших действий про кредиту</br>наш менеджер свяжется с Вами в ближайшее время.";
            break;

            case "ver":
              result = "Для дальнейших действий про кредиту</br>наш менеджер свяжется с Вами в ближайшее время.";
            break;

            case "rej":
              result = "К сожалению кредит не подтвержден,</br>наш менеджер свяжется с Вами в ближайшее время для подбора других способов оплаты.";
            break;

            case "escape":
              result = "Вы не закончили оформление. С Вами свяжется менеджер для выбора другого метода оплаты!";
            break;

            case "deny":
              result = "Вы отказывается от условий по кредиту. С Вами свяжется менеджер для выбора другого метода оплаты!";
            break;

            default:
              result = null;
            break;
          }

          if(result)
          {
            $("#credit-popup .credit-content").html(result);
            $.overlayLoader(true, "credit-popup");
          }
        };

        //оформление кредита
        var formCredit = KVK.ui("form", {
          order:"'.$data.'",
          sign: "'.$sign.'",
          type: "full"
        });

        //открываем форму
        formCredit.open().then(function() {      
          if( $("#credit-redirect-popup").length > 0 )
            $.overlayLoader(false, $("#credit-redirect-popup"));
        });

        //получаем результат
        formCredit.on("decision", function(form, decision) {
          setText(decision);
        });

        //выход из заполнения формы
        formCredit.on("escape", function(form, action) {
          if(action == 1)
            setText("escape");
        });

        //выход из заполнения формы
        formCredit.on("deny", function(form) {
          setText("deny");
        });
    ';

    Yii::app()->getClientScript()->registerScript(__CLASS__.'#Script', $scriptOpen, CClientScript::POS_LOAD);
  }
}