<script>
  //<![CDATA[
  document.addEventListener('DOMContentLoaded', function() {
    $(function(){
      $('body').on('click', '.js-region-choice-link', function(e) {
        e.preventDefault();

        var $target = $('#region-choice-popup');
        $.overlayLoader(true, $target);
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

      $('.cities-list-full').perfectScrollbar();

      $('.js-alphabet-filter .letter').click(function(e) {
        e.preventDefault();
        var $self = $(this),
            $letterGroup = $( $self.attr('href') );

        $('.cities-list-full .column, .cities-list-full .column > ul > li').hide();

        $self.addClass('active').siblings().removeClass('active');

        $letterGroup.add( $letterGroup.closest('.column') ).stop(true, true).fadeIn();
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

    <!--noindex-->
    <div class="alphabet-filter js-alphabet-filter normal-m">
      <a href="#letter-1" class="letter">А</a>
      <a href="#letter-2" class="letter">Б</a>
      <a href="#letter-3" class="letter">В</a>
      <a href="#letter-4" class="letter">Г</a>
      <a href="#letter-5" class="letter">Д</a>
      <a href="#letter-6" class="letter">Е</a>
      <a href="#letter-7" class="letter">Ё</a>
      <a href="#letter-8" class="letter">Ж</a>
      <a href="#letter-9" class="letter">З</a>
      <a href="#letter-10" class="letter">И</a>
      <a href="#letter-11" class="letter">Й</a>
      <a href="#letter-12" class="letter">К</a>
      <a href="#letter-13" class="letter">Л</a>
      <a href="#letter-14" class="letter">М</a>
      <a href="#letter-1" class="letter">Н</a>
      <a href="#letter-2" class="letter">О</a>
      <a href="#letter-3" class="letter">П</a>
      <a href="#letter-4" class="letter">Р</a>
      <a href="#letter-5" class="letter">С</a>
      <a href="#letter-6" class="letter">Т</a>
      <a href="#letter-7" class="letter">У</a>
      <a href="#letter-8" class="letter">Ф</a>
      <a href="#letter-9" class="letter">Х</a>
      <a href="#letter-10" class="letter">Ц</a>
      <a href="#letter-11" class="letter">Ч</a>
      <a href="#letter-12" class="letter">Ш</a>
      <a href="#letter-13" class="letter">Щ</a>
      <a href="#letter-14" class="letter">Ъ</a>
      <a href="#letter-2" class="letter">Ы</a>
      <a href="#letter-3" class="letter">Ь</a>
      <a href="#letter-4" class="letter">Э</a>
      <a href="#letter-5" class="letter">Ю</a>
      <a href="#letter-6" class="letter">Я</a>
    </div>

    <div class="cities-list-short">
      <ul class="cities-list">
        <?php foreach(Yii::app()->location->getDefaultCities() as $cities) {?>
          <li>
            <ul>
              <?php foreach($cities as $city) {?>
                <li><a href="#" class="city <?php echo Yii::app()->location->id == $city->id ? ' active' : ''?>" data-id="<?php echo $city->id?>"><?php echo $city->name?></a></li>
              <?php }?>
            </ul>
          </li>
        <?php }?>
      </ul>
    </div>

    <div class="cities-list-full">
      <?php /*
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
      */ ?>

      <ul class="cities-list">
        <li class="column">
          <ul>
            <li id="letter-1">
              <span class="letter">А</span>
              <ul>
                <li class="city"><a href="#">Абакан</a></li>
                <li class="city"><a href="#">Алексин</a></li>
                <li class="city"><a href="#">Алтайский край</a></li>
                <li class="city"><a href="#">Амурская область</a></li>
                <li class="city"><a href="#">Анадырь</a></li>
                <li class="city"><a href="#">Архангельск</a></li>
                <li class="city"><a href="#">Архангельская область</a></li>
                <li class="city"><a href="#">Астраханская область</a></li>
                <li class="city"><a href="#">Астрахань</a></li>
              </ul>
            </li>
            <li id="letter-2">
              <span class="letter">Б</span>
              <ul>
                <li class="city"><a href="#">Балаково</a></li>
                <li class="city"><a href="#">Балашиха</a></li>
                <li class="city"><a href="#">Балашиха (22 микрорайон)</a></li>
                <li class="city"><a href="#">Балашов</a></li>
                <li class="city"><a href="#">Барнаул</a></li>
                <li class="city"><a href="#">Батайск</a></li>
                <li class="city"><a href="#">Белгород</a></li>
                <li class="city"><a href="#">Белгородская область</a></li>
                <li class="city"><a href="#">Биробиджан</a></li>
                <li class="city"><a href="#">Благовещенск</a></li>
                <li class="city"><a href="#">Брянская область</a></li>
              </ul>
            </li>
            <li id="letter-3">
              <span class="letter">В</span>
              <ul>
                <li class="city"><a href="#">Великий Новгород</a></li>
                <li class="city"><a href="#">Верхнее Дуброво</a></li>
                <li class="city"><a href="#">Верхнетемерницкий</a></li>
                <li class="city"><a href="#">Верхняя Пышма</a></li>
                <li class="city"><a href="#">Видяево</a></li>
                <li class="city"><a href="#">Владикавказ</a></li>
                <li class="city"><a href="#">Владимир</a></li>
                <li class="city"><a href="#">Владимирская область</a></li>
                <li class="city"><a href="#">Волгоград</a></li>
                <li class="city"><a href="#">Волгоградская область</a></li>
                <li class="city"><a href="#">Волгореченск</a></li>
                <li class="city"><a href="#">Волжский</a></li>
                <li class="city"><a href="#">Вологда</a></li>
                <li class="city"><a href="#">Вологодская область</a></li>
                <li class="city"><a href="#">Воронеж</a></li>
                <li class="city"><a href="#">Воронежская область</a></li>
                <li class="city"><a href="#">Воскресенск</a></li>
                <li class="city"><a href="#">Всеволожск</a></li>
              </ul>
            </li>
          </ul>
        </li>

        <li class="column">
          <ul>
            <li id="letter-4">
              <span class="letter">Ж</span>
              <ul>
                <li class="city"><a href="#">Железноводск</a></li>
                <li class="city"><a href="#">Железнодорожный</a></li>
                <li class="city"><a href="#">Жигулевск</a></li>
              </ul>
            </li>
            <li id="letter-5">
              <span class="letter">З</span>
              <ul>
                <li class="city"><a href="#">Забайкальский край</a></li>
                <li class="city"><a href="#">Заречье</a></li>
                <li class="city"><a href="#">Зеленоград</a></li>
                <li class="city"><a href="#">Зеленодольск</a></li>
              </ul>
            </li>
            <li id="letter-6">
              <span class="letter">И</span>
              <ul>
                <li class="city"><a href="#">Иваново</a></li>
                <li class="city"><a href="#">Ивановская область</a></li>
                <li class="city"><a href="#">Ивантеевка</a></li>
                <li class="city"><a href="#">Ижевск</a></li>
                <li class="city"><a href="#">Иркутск</a></li>
                <li class="city"><a href="#">Иркутская область</a></li>
              </ul>
            </li>
            <li id="letter-7">
              <span class="letter">Й</span>
              <ul>
                <li class="city"><a href="#">Йошкар-Ола</a></li>
              </ul>
            </li>
            <li id="letter-8">
              <span class="letter">К</span>
              <ul>
                <li class="city"><a href="#">Кабардино-Балкарская Республика</a></li>
                <li class="city"><a href="#">Калининград</a></li>
                <li class="city"><a href="#">Калининградская область</a></li>
                <li class="city"><a href="#">Калуга</a></li>
                <li class="city"><a href="#">Калужская область</a></li>
                <li class="city"><a href="#">Камчатский Карй</a></li>
                <li class="city"><a href="#">Караево</a></li>
                <li class="city"><a href="#">Карачаево-Черкесская Республика</a></li>
                <li class="city"><a href="#">Кашира</a></li>
                <li class="city"><a href="#">Кемерово</a></li>
                <li class="city"><a href="#">Кабардино-Балкарская Республика</a></li>
                <li class="city"><a href="#">Калининград</a></li>
                <li class="city"><a href="#">Калининградская область</a></li>
                <li class="city"><a href="#">Калуга</a></li>
                <li class="city"><a href="#">Калужская область</a></li>
                <li class="city"><a href="#">Камчатский Карй</a></li>
                <li class="city"><a href="#">Караево</a></li>
                <li class="city"><a href="#">Карачаево-Черкесская Республика</a></li>
                <li class="city"><a href="#">Кашира</a></li>
                <li class="city"><a href="#">Кемерово</a></li>
                <li class="city"><a href="#">Кабардино-Балкарская Республика</a></li>
                <li class="city"><a href="#">Калининград</a></li>
                <li class="city"><a href="#">Калининградская область</a></li>
                <li class="city"><a href="#">Калуга</a></li>
                <li class="city"><a href="#">Калужская область</a></li>
                <li class="city"><a href="#">Камчатский Карй</a></li>
                <li class="city"><a href="#">Караево</a></li>
                <li class="city"><a href="#">Карачаево-Черкесская Республика</a></li>
                <li class="city"><a href="#">Кашира</a></li>
                <li class="city"><a href="#">Кемерово</a></li>
              </ul>
            </li>
          </ul>
        </li>

        <li class="column">
          <ul>
            <li id="letter-9">
              <span class="letter">Л</span>
              <ul>
                <li class="city"><a href="#">Абакан</a></li>
                <li class="city"><a href="#">Алексин</a></li>
                <li class="city"><a href="#">Алтайский край</a></li>
                <li class="city"><a href="#">Амурская область</a></li>
                <li class="city"><a href="#">Анадырь</a></li>
                <li class="city"><a href="#">Архангельск</a></li>
                <li class="city"><a href="#">Архангельская область</a></li>
                <li class="city"><a href="#">Астраханская область</a></li>
                <li class="city"><a href="#">Астрахань</a></li>
              </ul>
            </li>
            <li id="letter-10">
              <span class="letter">М</span>
              <ul>
                <li class="city"><a href="#">Балаково</a></li>
                <li class="city"><a href="#">Балашиха</a></li>
                <li class="city"><a href="#">Балашиха (22 микрорайон)</a></li>
                <li class="city"><a href="#">Балашов</a></li>
                <li class="city"><a href="#">Барнаул</a></li>
                <li class="city"><a href="#">Батайск</a></li>
                <li class="city"><a href="#">Белгород</a></li>
                <li class="city"><a href="#">Белгородская область</a></li>
                <li class="city"><a href="#">Биробиджан</a></li>
                <li class="city"><a href="#">Благовещенск</a></li>
                <li class="city"><a href="#">Брянская область</a></li>
              </ul>
            </li>
            <li id="letter-11">
              <span class="letter">Н</span>
              <ul>
                <li class="city"><a href="#">Великий Новгород</a></li>
                <li class="city"><a href="#">Верхнее Дуброво</a></li>
                <li class="city"><a href="#">Верхнетемерницкий</a></li>
                <li class="city"><a href="#">Верхняя Пышма</a></li>
                <li class="city"><a href="#">Видяево</a></li>
                <li class="city"><a href="#">Владикавказ</a></li>
                <li class="city"><a href="#">Владимир</a></li>
                <li class="city"><a href="#">Владимирская область</a></li>
                <li class="city"><a href="#">Волгоград</a></li>
                <li class="city"><a href="#">Волгоградская область</a></li>
                <li class="city"><a href="#">Волгореченск</a></li>
                <li class="city"><a href="#">Волжский</a></li>
                <li class="city"><a href="#">Вологда</a></li>
                <li class="city"><a href="#">Вологодская область</a></li>
                <li class="city"><a href="#">Воронеж</a></li>
                <li class="city"><a href="#">Воронежская область</a></li>
                <li class="city"><a href="#">Воскресенск</a></li>
                <li class="city"><a href="#">Всеволожск</a></li>
              </ul>
            </li>
          </ul>
        </li>

        <li class="column">
          <ul>
            <li id="letter-12">
              <span class="letter">О</span>
              <ul>
                <li class="city"><a href="#">Абакан</a></li>
                <li class="city"><a href="#">Алексин</a></li>
                <li class="city"><a href="#">Алтайский край</a></li>
                <li class="city"><a href="#">Амурская область</a></li>
                <li class="city"><a href="#">Анадырь</a></li>
                <li class="city"><a href="#">Архангельск</a></li>
                <li class="city"><a href="#">Архангельская область</a></li>
                <li class="city"><a href="#">Астраханская область</a></li>
                <li class="city"><a href="#">Астрахань</a></li>
              </ul>
            </li>
            <li id="letter-13">
              <span class="letter">П</span>
              <ul>
                <li class="city"><a href="#">Балаково</a></li>
                <li class="city"><a href="#">Балашиха</a></li>
                <li class="city"><a href="#">Балашиха (22 микрорайон)</a></li>
                <li class="city"><a href="#">Балашов</a></li>
                <li class="city"><a href="#">Барнаул</a></li>
                <li class="city"><a href="#">Батайск</a></li>
                <li class="city"><a href="#">Белгород</a></li>
                <li class="city"><a href="#">Белгородская область</a></li>
                <li class="city"><a href="#">Биробиджан</a></li>
                <li class="city"><a href="#">Благовещенск</a></li>
                <li class="city"><a href="#">Брянская область</a></li>
              </ul>
            </li>
            <li id="letter-14">
              <span class="letter">Р</span>
              <ul>
                <li class="city"><a href="#">Великий Новгород</a></li>
                <li class="city"><a href="#">Верхнее Дуброво</a></li>
                <li class="city"><a href="#">Верхнетемерницкий</a></li>
                <li class="city"><a href="#">Верхняя Пышма</a></li>
                <li class="city"><a href="#">Видяево</a></li>
                <li class="city"><a href="#">Владикавказ</a></li>
                <li class="city"><a href="#">Владимир</a></li>
                <li class="city"><a href="#">Владимирская область</a></li>
                <li class="city"><a href="#">Волгоград</a></li>
                <li class="city"><a href="#">Волгоградская область</a></li>
                <li class="city"><a href="#">Волгореченск</a></li>
                <li class="city"><a href="#">Волжский</a></li>
                <li class="city"><a href="#">Вологда</a></li>
                <li class="city"><a href="#">Вологодская область</a></li>
                <li class="city"><a href="#">Воронеж</a></li>
                <li class="city"><a href="#">Воронежская область</a></li>
                <li class="city"><a href="#">Воскресенск</a></li>
                <li class="city"><a href="#">Всеволожск</a></li>
              </ul>
            </li>
          </ul>
        </li>
      </ul>
    </div>
    <!--/noindex-->
  </div>
</div>