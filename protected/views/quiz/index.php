<?php
/**
 * @var \argilla\modules\quiz\controllers\QuizController $this
 * @var string $quizJsonData
 */
?>
<script language="JavaScript">
  window.quizData = <?php echo $quizJsonData?>;
</script>

<div class="quiz-page">
  <div class="wrapper">
    <section class="quiz-widget" id="js-quiz-widget" >
      <?php  /* debug info:
      {{currentQuestion}} {{questionsCounter}}
      {{isFormShow}}  -  isFormShow  |  {{showProducts}} -  showProducts |  {{quizCompleted}} -  quizCompleted
      */?>
      <div class="quiz-widget__questions-container" v-show="!quizCompleted" v-bind:class="{ wide: showSpecialLabel }">
        <h1 class="quiz-page__caption subcaption" v-show="!showSpecialLabel">
          Поможем подобрать напольное покрытие.<br>
          Вы потратите не&nbsp;более <span class="orange">1&nbsp;минуты</span> на&nbsp;тест!
        </h1>
        <div class="quiz-page__caption subcaption" v-show="showSpecialLabel">
          {{showSpecialLabel}}<br><br>
        </div>
        <div class="quiz-widget__container">
          <div class="quiz-widget__content">
            <form class="quiz-widget__form" action="/" method="post">
              <fieldset v-for="(item, index) in quiz.questions" class="quiz-widget__page" v-bind:data-index="item.id" v-show="currentQuestion == item.id">
                <div class="quiz-widget__question" v-html="item.question"></div>
                <div v-bind:class="answerClass('quiz-widget__variants', item)">
                  <div v-for="answerItem in item.answers" class="checkbox-item">

                    <label class="checkbox js-checkbox" v-show="answerItem.image == ''">
                      {{answerItem.text}}
                      <input type="checkbox" v-bind:name="item.id" v-bind:value="answerItem.id">
                    </label>

                    <label class="item checkbox js-checkbox" v-show="answerItem.image != ''">
                      <div class="item__image" v-html="decodeBase64(answerItem.image)"></div>
                      <div class="item__label">
                        {{answerItem.text}}
                      </div>
                      <input type="checkbox" v-bind:name="item.id" v-bind:value="answerItem.id">
                    </label>

                  </div>

                  <?php /*
                  <div v-for="answerItem in item.answers" class="radio-item">

                    <label class="radio js-radio" v-show="answerItem.image == ''">
                      {{answerItem.text}}
                      <input type="radio" v-bind:name="item.id" v-bind:value="answerItem.id">
                    </label>

                    <label class="item radio js-radio" v-show="answerItem.image != ''">
                      <div class="item__image" v-html="decodeBase64(answerItem.image)"></div>
                      <div class="item__label">
                        {{answerItem.text}}
                      </div>
                      <input type="radio" v-bind:name="item.id" v-bind:value="answerItem.id">
                    </label>

                  </div>
                  */ ?>
                </div>
              </fieldset>

              <fieldset class="quiz-widget__page" style="display: none" v-bind:data-index="questionsCounter" v-show="showProducts">
                <div class="quiz-widget__vitrine js-scrollbar">
                  <div class="vitrine vitrine--compact">
                      <label v-for="product in products" class="product checkbox js-checkbox">
                        <div class="product__image">
                          <img v-bind:src="product.image" alt="">
                        </div>
                        <div class="product__name">
                          {{product.name}}
                        </div>
                        <div class="product__footer">
                          <div class="product__price">
                            <div class="old-price" v-show="product.priceOld">{{product.priceOld}}</div>
                            <div class="price">{{product.price}}</div>
                          </div>
                          <div class="product__unit" v-show="product.unit">
                            /{{product.unit}}
                          </div>
                        </div>
                        <input type="checkbox" name="products" v-bind:value="product.id">
                      </label>
                  </div>
                </div>
              </fieldset>
            </form>
          </div>
          <div class="quiz-widget__footer">
            <div class="quiz-widget__progress">
              <div class="quiz-widget__progressbar" v-bind:style="progressPercentStyle"></div>
            </div>
            <button class="quiz-widget__prev" @click="prev()" v-show="currentQuestion != 1" v-bind:class="{ visible : currentQuestion != 1 }" style="display: none"><i class="icon"></i></button>
            <button class="quiz-widget__next" @click="next()">Далее<i class="icon"></i></button>
          </div>
        </div>
      </div>
      <div class="quiz-widget__results" v-show="quizCompleted" style="display: none">
        <div class="quiz-widget__results-form-container">
          <div class="subcaption">Вы&nbsp;прошли всё до&nbsp;конца</div>
          <div class="quiz-widget__results-text" v-show="!formSended" style="display: none">
            <p>Не&nbsp;нашли ничего подходящего?</p>
            <p>
              Заполните форму!<br>
              Мы&nbsp;перезвоним вам и&nbsp;сделаем более индивидуальную подборку.<br>
              Рассчитаем полный бюджет проекта с&nbsp;учетом доставки.
            </p>
          </div>
          <div v-show="!formSended" style="display: none">
            <?php echo $this->getQuizForm()->render();?>
          </div>
          <div class="quiz-widget__results-text" v-show="formSended" style="display: none">
            <p>
              Спасибо! Мы свяжемся с вами.
            </p>
            <p>
              <button class="quiz-widget__reset-button" @click="reset()">Пройти заново</button>
            </p>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('quiz-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
