<!--noindex-->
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
        $.post(changeRegionUrl, {'id' : id}, function(resp) {
          if( resp.status == 'OK' )
            location.reload();
        }, 'json');
      };

      $('a.city-item').on('click', function(e) {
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
        },
        open: function(event, ui) {
          $(this).autocomplete('widget').addClass('city-autocomplete');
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

        debugger;
        if( $(this).prop('disabled') || !$(this).data('id') )
          return;

        changeRegion($(this).data('id'));
      });

      $('.cities-list-full').perfectScrollbar();

      <?php /*
      $('.js-alphabet-filter .letter').click(function(e) {
        e.preventDefault();
        var $self = $(this),
          $letterGroup = $( $self.attr('href') );

        $('.cities-list-full .column, .cities-list-full .column > ul > li').hide();

        $self.addClass('active').siblings().removeClass('active');

        $letterGroup.add( $letterGroup.closest('.column') ).stop(true, true).fadeIn();

        if ( IS_MOBILE_WIDTH() ) {
          $('.region-choice-popup').scrollTo($('.cities-list-full'), 200);
        }
      });
      */ ?>

      $('.js-regions-list a').click(function(e) {
        var $this = $(this),
            region = $this.data('region'),
            $citiesList = $('.js-cities-list');

        $citiesList.find('li').stop(true, true).hide();
        $citiesList.find('li[data-region="' + region + '"]').fadeIn().parents('li').fadeIn();
        $this.closest('li').addClass('active').siblings().removeClass('active');
      });

      $('.cities-list .city').click(function(e) {
        e.preventDefault();

        $('.region-choice-form .inp').val( $(this).text() );
      });
    });
  });
  //]]>
</script>

<div class="popup region-choice-popup" id="region-choice-popup">
  <div class="wrapper">
    <span class="popup--close js-popup-close"></span>

    <div class="h1 half-m">Ваш город</div>

    <form class="region-choice-form" action="/" method="post">
      <input type="text" class="inp" name="city" />
      <input type="submit" class="btn change-region-button" value="Сохранить" />
    </form>

    <?php /*
    <div class="alphabet-filter js-alphabet-filter normal-m">
      <?php foreach(Yii::app()->location->getCitiesGroupedByLetter() as $group) {?>
        <a href="#letter-<?php echo $group['id'];?>" class="letter"><?php echo $group['letter'];?></a>
      <?php }?>
    </div>
    */ ?>

    <div class="cities-list-short">
      <ul class="cities-list">
        <?php foreach(Yii::app()->location->getDefaultCities() as $cities) {?>
          <li>
            <ul>
              <?php foreach($cities as $city) {?>
                <li><a href="#" class="city city-item <?php echo Yii::app()->location->id == $city->id ? ' active' : ''?>" data-id="<?php echo $city->id?>"><?php echo $city->name?></a></li>
              <?php }?>
            </ul>
          </li>
        <?php }?>
      </ul>
    </div>

    <?php $chunks = Arr::divide(Yii::app()->location->getCitiesGroupedByLetter(), 4);?>

    <div class="group">
      <?php /*
      <div class="cities-list-full regions-list js-regions-list">
        <ul class="cities-list">
          <li><a href="#" class="region-item" data-region="region-1">Московская область</a></li>
          <li><a href="#" class="region-item" data-region="region-2">Тульская область</a></li>
          <li><a href="#" class="region-item" data-region="region-3">Приморский край</a></li>
        </ul>
      </div>
      */ ?>

      <div class="cities-list-full js-cities-list">
        <ul class="cities-list">
          <?php foreach($chunks as $chunk) {?>
            <li class="column">
            <ul>
              <?php foreach($chunk as $list) {?>
                <li id="letter-<?php echo $list['id'];?>">
                  <span class="letter"><?php echo $list['letter'];?></span>
                  <ul>
                    <?php foreach($list['cities'] as $cityId => $city) {?>
                      <li class="city active" data-region="region-1"><a href="#" class="city-item" data-id="<?php echo $cityId?>"><?php echo $city;?></a></li>
                    <?php }?>
                  </ul>
                </li>
              <?php }?>
            </ul>
          </li>
          <?php }?>
        </ul>
      </div>
    </div>
  </div>
</div>
<!--/noindex-->