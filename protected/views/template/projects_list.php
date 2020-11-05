<div class="projects-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="projects-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Реализованные проекты: фото клиентов')?>
    </h1>
  </div>

  <div class="wrapper">

    <div class="projects-page__tags tags-list">
      <a class="item item--active" href="">SPC покрытие (6)</a>
      <a class="item" href="">Винил (12)</a>
      <a class="item" href="">Паркет (9)</a>
      <a class="item" href="">Ламинат (9)</a>
    </div>

    <div class="projects-list">

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-1.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-2.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-3.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-4.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-5.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-6.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-7.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-8.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-1.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-2.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-3.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-4.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-5.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-6.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-7.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

      <a class="item" href="">
        <div class="item__image">
          <img src="/f/project-8.jpg" alt="">
        </div>
        <div class="item__caption">
          Укладка кварц виниловой плитки Alpine Floor Easy Line в квартире
        </div>
      </a>

    </div>

    <a class="projects-list-more" href="">Показать ещё 100</a>

    <div class="pager pager--bottom">
      <ul>
        <li class="previous"><a href=""></a></li>
        <li class="page"><a href="">1</a></li>
        <li class="page active"><a href="">2</a></li>
        <li class="page not-small-mobile"><a href="">3</a></li>
        <li class="page not-small-mobile"><a href="">4</a></li>
        <li class="page not-small-mobile"><a href="">5</a></li>
        <li class="page page--separator">...</li>
        <li class="page"><a href="">12</a></li>
        <li class="next"><a href=""></a></li>
      </ul>
    </div>

  </div>

</div>

<section class="subscribe-section">
  <div class="wrapper">
    <div class="subscribe-section__caption hero-caption">Будь первым</div>
    <div class="subscribe-section__text">
      <p>
        Подпишись и&nbsp;получай важную информацию о&nbsp;новинках, скидках, акциях первым! Никакого спама, обещаем.
      </p>
    </div>
    <form class="subscribe-form" action="/" method="post">
      <input class="inp" type="email" placeholder="E-mail">
      <button class="btn" type="submit"><i class="icon"></i></button>
    </form>
  </div>
</section>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('projects-critical.css')?>
