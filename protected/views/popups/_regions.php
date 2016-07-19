js
<script>
  //<![CDATA[
  document.addEventListener('DOMContentLoaded', function() {
    $(function(){
      $('.cities-list-full').show();
      $('#region-choice-popup').show().find('.scrollpane');//.jScrollPane({showArrows: true});
      $('#region-choice-popup, .cities-list-full').hide();

      $('body').on('click', '.region-choice-link', function(e){
        e.preventDefault();
        var target = $('#region-choice-popup');
        $.overlayLoader(true, target);
        setTimeout(function(){
          $('#region-popup input[type="text"]').focus();
        }, 300);
      })

      $('#region-choice-popup .show-all-link').click(function(e){
        e.preventDefault();
        $('.cities-list-full, .cities-list-short').toggle();
        $(this).find('span').toggle();
      })
    });
  });


  //]]>
</script>

<script>
  //<![CDATA[
  document.addEventListener('DOMContentLoaded', function() {
    $(function() {

      function autocompletePatch() {
        $.ui.autocomplete.prototype._renderItem = function (ul, item) {
          return $('<li>').append($('<a>').html(item.label)).appendTo(ul);
        };
      }

      var changeRegionUrl = '<?php echo $this->createUrl('region/index')?>';

      var changeRegion = function(id) {
        $.mouseLoader(true);
        $.post(changeRegionUrl, {'id' : id}, function(resp){
          if( resp.status == 'OK' )
            location.reload();
        }, 'json');
      };

      $('a.city-item').on('click', function(e){
        e.preventDefault();
        changeRegion($(this).data('id'));
      });

      autocompletePatch();

      var urlPredictiveSearch = '<?php echo $this->createUrl('region/search')?>';

      $("input[name=city]").autocomplete({
        minLength: 2,
        delay: 300,
        search: '',
        source: function(query, setData) {
          $('.change-region-button').prop('disabled', true);
          $('.change-region-button').data('id', null);

          var array = [];
          $.post(urlPredictiveSearch, {'query' : query.term}, function(resp) {
            for(i in resp.list)
              array.push({
                label : resp.list[i].label.replace(new RegExp("(" + query.term + ")", 'gi'), "<strong>$1</strong>"),
                value : resp.list[i].label,
                id : resp.list[i].id
              });
            setData(array);
            if( resp.id )
            {
              $('.change-region-button').data('id', resp.id);
              $('.change-region-button').prop('disabled', false);
            }
          }, 'json');
        },
        select: function( event, ui ) {
          changeRegion(ui.item.id);
        }
      });

      $("input[name=city]").on('keyup', function(e) {
        if( e.keyCode == 13 )
        {
          if( $('.change-region-button').prop('disabled') || !$('.change-region-button').data('id') )
            return;
          changeRegion($('.change-region-button').data('id'));
        }
      });

      $('body').on('click', '.change-region-button', function(e) {
        e.preventDefault();
        if( $(this).prop('disabled') || !$(this).data('id') )
          return;

        changeRegion($(this).data('id'));
      });
    });
  });
  //]]>
</script>

<div class="popup" id="region-choice-popup">
<a href="" class="close"></a>
<div class="s24 uppercase m50 jurabold popup-caption mobile-cancel-margins">Изменение региона</div>
<form class="region-choice-form m50 nofloat" action="/" method="post">
  <div class="input-wrapper">
    <input type="text" class="inp" name="city"/>
    <a href="" class="show-all-link"><span>Показать все</span><span>Скрыть все</span></a>
  </div>
  <input type="submit" class="btn red-btn wide-paddings-btn change-region-button" value="Сохранить" />
</form>

<!--noindex-->
<div class="cities-list-short">
  <ul class="cities-list">
    <?php foreach(Yii::app()->location->getDefaultCities() as $cities) {?>
      <li>
        <ul>
          <?php foreach($cities as $city) {?>
            <li><a href="" class="city-item <?php echo Yii::app()->location->id == $city->id ? ' active' : ''?>" data-id="<?php echo $city->id?>"><?php echo $city->name?></a></li>
          <?php }?>
        </ul>
      </li>
    <?php }?>
  </ul>
</div>

<div class="scrollpane cities-list-full" style="height: 532px">
  <ul class="cities-list">
    <?php $letter = null?>
    <?php foreach(Yii::app()->location->getDefaultCities() as $cities) {?>
      <li>
        <ul>
          <?php foreach($cities as $city) {?>
            <?php if( Yii::app()->location->id != $city->id && (is_null($letter) || $letter != mb_strtoupper(mb_substr($city->name, 0, 1))) ) {?>
              <?php $letter = mb_strtoupper(mb_substr($city->name, 0, 1));?>
              <li class="alphabet bb red"><?php echo $letter?></li>
            <?php }?>
            <li><a href="" class="city-item <?php echo Yii::app()->location->id == $city->id ? ' active' : ''?>" data-id="<?php echo $city->id?>"><?php echo $city->name?></a></li>
          <?php }?>
        </ul>
      </li>
    <?php }?>
  </ul>
</div>
<!--/noindex-->
</div>