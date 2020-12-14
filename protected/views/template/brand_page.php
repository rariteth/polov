<div class="brands-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="brands-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Бренд: Tarkett')?>
    </h1>
  </div>

  <div class="wrapper">

    <div class="brands-page__text-block">
      <div class="text-container text-spoiler text-spoiler--mobile js-spoiler">
        <p class="text-spoiler__announce">
          Производители виниловых напольных покрытий непрерывно совершенствуют продукцию, в&nbsp;том числе предельно упрощая монтаж. Однако, даже имея подробную инструкцию, укладка ПВХ плитки на&nbsp;пол&nbsp;&mdash; достаточно сложная процедура с&nbsp;множеством нюансов, которые может учесть только опытный мастер. При этом самое важное&nbsp;&mdash; тщательная подготовка основания: малейшие изъяны будут видны на&nbsp;финишном виниловом покрытии пола.
        </p>
        <div class="text-spoiler__body js-spoiler-body">
          <p>
            Производители виниловых напольных покрытий непрерывно совершенствуют продукцию, в&nbsp;том числе предельно упрощая монтаж. Однако, даже имея подробную инструкцию, укладка ПВХ плитки на&nbsp;пол&nbsp;&mdash; достаточно сложная процедура с&nbsp;множеством нюансов, которые может учесть только опытный мастер. При этом самое важное&nbsp;&mdash; тщательная подготовка основания: малейшие изъяны будут видны на&nbsp;финишном виниловом покрытии пола.
          </p>
        </div>
        <button class="text-spoiler__trigger js-toggle-spoiler"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
      </div>
      <div class="brands-page__logo">
        <div class="brands-page__logo-canvas">
          <img src="/f/tarkett.png" alt="">
        </div>
      </div>
    </div>

    <div class="brands-page__categories">
      <div class="brands-page__categories-caption h3 big">
        Категории бренда: Tarkett
      </div>
      <div class="text-container">
        <ul class="brands-page__categories-list">
          <li><a href="">Ламинат</a></li>
          <li><a href="">Паркетная доска</a></li>
          <li><a href="">Виниловый пол</a></li>
        </ul>
      </div>
    </div>
  </div>

</div>

<section class="email-section">
  <div class="wrapper">
    <div class="email-section__caption hero-caption">Будь первым</div>
    <div class="email-section__text">
      <p>
        Подпишись и&nbsp;получай важную информацию о&nbsp;новинках, скидках, акциях первым! Никакого спама, обещаем.
      </p>
    </div>
    <form class="email-form" action="/" method="post">
      <input class="inp" type="email" placeholder="E-mail">
      <button class="btn" type="submit"><i class="icon"></i></button>
    </form>
  </div>
</section>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('brands-critical.css')?>
