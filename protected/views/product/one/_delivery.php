<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $colors
 * @var array $companions
 */
?>

<div class="text-container small-text">
  <?php $deliveryText = !empty($model->section) && !empty($model->section->delivery) ? $model->section->delivery : $this->textTemplateRegister('card-delivery', '//default/product/card/delivery', [])?>
  <?php echo $deliveryText;?>
</div>

<script type="text/javascript">
  document.addEventListener('DOMContentLoaded', function () {
    
    var $cookieName = '__location_storage';
    var url = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/iplocate/address?ip=";
    var token = "7a045e78f92e65c78ebc4a829437505693e7407f";
    var query = "2.63.139.204";
    //var query = "<?php  echo Yii::app()->request->userHostAddress ?>";
    
    var sityView = function (sityName){
      var viewEl =  $('.dadata-city-name');
      viewEl.html('Ваш регион <span class="bb">'+sityName+'</span>');
    };
    
    if ($.cookie($cookieName) != null)
      sityView($.cookie($cookieName));
    else
    {
      var options = {
        method: "GET",
        mode: "cors",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
          "Authorization": "Token " + token
        }
      }

      fetch(url + query, options)
        .then(response => response.json())
        .then(function(result){
          if( result.location == undefined )
            return;

          $.cookie($cookieName, result.location.data.city, {path: '/'});
          sityView($.cookie($cookieName));
         }
        )
        .catch();
    }
  });
</script>