<?php
/**
 * @var ErrorController $this
 */
?>
<div class="error-page__content">
  <div class="error-page__caption">404</div>
  <div class="error-page__text">
    <p class="error-page__subcaption">
      Извините, но&nbsp;страница, которую вы&nbsp;ищете, не&nbsp;существует.
    </p>
    <p>
      Возможно, она была перенесена или удалена, либо<br class="not-small-mobile">
      вы&nbsp;допустили небольшую опечатку при вводе адреса.
    </p>
    <p>
      Воспользуйтесь поиском или вернитесь на&nbsp;<a href="<?php echo $this->createUrl('index/index')?>">главную&nbsp;страницу</a>
    </p>
    <div class="error-page__search">
      <form action="<?php echo $this->createUrl('search/index')?>" method="get" class="search-form">
        <?php
          $this->widget('SearchWidget', array(
            'inputOptions' => array(
              'class' => 'inp',
              'placeholder' => 'Поиск',
            )
          ));
        ?>
        <button class="btn" type="submit">
          <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12" cy="12" r="7.48527" transform="rotate(-45 12 12)" stroke="#fff" stroke-width="2"/>
            <path d="M17.5386 17.5385L20.7693 20.7692" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </button>
      </form>
      <div class="error-search-results" id="search-results"></div>
    </div>
  </div>
</div>
