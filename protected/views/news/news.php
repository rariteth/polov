<?php
/**
 * @var $this NewsController
 * @var $model News
 */
?>

<?php
/**
 * @var FController $this
 * @var News $model
 * @var array $_data_
 */
?>
<section id="main">
  <div class="wrapper wide not-mobile">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="blog--header" style="background-image: url('/i/blog/post-1/main.jpg')">
    <div class="wrapper">
      <div class="blog-header--category"></div>
      <div class="blog-header--caption">
        <?php echo Yii::app()->meta->setHeader($model->name)?>
      </div>
      <div class="blog-header--subcaption">
        <?php echo $model->subcaption?>
      </div>
      <div class="blog-header--date">
        Опубликовано <time datetime="<?php echo $model->getFormatDate('Y-m-d')?>"><?php echo $model->getFormatDate()?></time>
      </div>
      <div class="blog-header--stats"></div>
      <div class="blog-header--share">
        <script src="//yastatic.net/es5-shims/0.0.2/es5-shims.min.js"></script>
        <script src="//yastatic.net/share2/share.js"></script>
        <div class="ya-share2" data-services="facebook,vkontakte" data-counter data-bare></div>
      </div>
    </div>
  </div>

  <div class="blog--content">
    <div class="text-wrapper">
      <div class="blog--author">
        <div class="blog-author--pic"><img src="/i/blog/post-1/author.jpg" alt="" /></div>
        <div class="blog-author--name">Алексей Шабельский</div>
        <div class="blog-author--description">независимый эксперт</div>
      </div>
      <div class="text-container">
        <?php echo $model->content?>
      </div>
    </div>
  </div>

  <?php /*?>
  <div class="blog--sharing">
    <div class="text-wrapper">
      <div class="blog-sharing--caption">Поделиться статьей</div>
      <div class="blog-sharing--body">
        <div class="ya-share2" data-services="facebook,vkontakte,odnoklassniki,twitter,gplus" data-counter data-bare></div>
      </div>
    </div>
  </div>
 <?php */?>

  <?php /*?>
  <div class="blog--comments">
    <div class="text-wrapper">
      <div class="blog-comments--caption">Комментировать статью</div>

      %виджет комментариев%
    </div>
  </div>

  <div class="blog blog--other">
    <div class="blog-wrapper">
      <div class="blog-other--caption">Другие статьи</div>

      <div class="blog--list">
        <article class="item">
          <a href="" class="item--image" style="background-image: url(/i/blog/post-1/pre.jpg)"></a>
          <div class="item--body">
            <div class="group">
              <div class="item--top">
                <div class="item--section"></div>
                <time datetime="2017-05-21" class="item--date">21.05.2017</time>
              </div>
              <div class="item--caption">
                <a href="">Зачем разбираться в сортах винограда</a>
              </div>
              <div class="item--subcaption">
                И как они влияют на вкус вина
              </div>
              <div class="item--text">
                <p>
                  Вы стоите у винной полки в супермаркете и читаете мелкие буквы на этикетках бутылок. Шираз, Темпранильно и Рислинг. Вы понимаете, что это сорта, но названия ничего вам не говорят и как выбрать вино непонятно. Давайте разбираться. Мы отобрали сорта, которые чаще всего попадутся в этикетках и составили шпаргалку. В нее включили 11 международных сортов винограда: 7 красных и 3 белых. Международными их называют, потому что они известны и популярны по всему миру.
                </p>
              </div>
            </div>
            <div class="item--bottom">
              <a href="" class="item--link">Читать статью</a>
            </div>
          </div>
        </article>
      </div>
    </div>
  </div>
  <?php */?>

</section>