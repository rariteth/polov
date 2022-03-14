(function() {
  if (!$('#js-quiz-widget').length) return;

  const vm = new Vue({
    el: '#js-quiz-widget',
    data() {
      let data = window.quizData;
      return {
        currentQuestion: 1,
        questionsCounter: data.questions.length + 1,
        formSended: false,
        quiz: data,
        products: [],
        formShowFlag: false,
        quizCompleted: false,
        showProducts: false
      }
    },
    computed: {
      progressPercentStyle() {
        return {
          'width': this.currentQuestion * 100 / this.questionsCounter + '%'
        };
      },
      quizFindProduct() {
        //return this.currentQuestion == this.questionsCounter;
        return false;
      },
      isFormShow() {
        //return this.currentQuestion > this.questionsCounter;
        return this.currentQuestion == this.questionsCounter;
      },
      showSpecialLabel() {
        if( this.quiz.questions[this.currentQuestion-1] === undefined)
          return false;

        return this.quiz.questions[this.currentQuestion-1].specialLabel !== undefined ? this.quiz.questions[this.currentQuestion-1].specialLabel : false
      }
    },
    methods: {
      fillForm() {
        let textResult=[];
        let findCondition={};
        let self = this;

        $.each($.deparam($('.quiz-widget__form').serialize()),function(key, value) {
          if( key != "products" ) {
            let question = self.findField(self.quiz.questions, 'id', key);

            let valueList = Array.isArray(value) ? value : [value];

            let textAnswer=[];

            //console.log(valueList);

            for(let value of valueList) {
              //console.log(value);

              let answer = self.findField(question.answers, 'id', value);

              if( value != "" ) {
                textAnswer.push(answer.text);
                if (question.parameter !== undefined && answer.variant !== undefined) {

                  if( findCondition[question.parameter] === undefined )
                    findCondition[question.parameter] = {};

                  findCondition[question.parameter][answer.variant] = answer.variant;
                }
              }
            }

            textResult.push(question.question + ': ' + (textAnswer.length == 0 ? 'ответ не выбран' : textAnswer.join(', ')));
          }
        });

        let products = [];
        $.each($.deparam($('.quiz-widget__form').serialize())['products'], function(key) {
          products[key] = self.products[key];
        });

        $('#argilla_modules_quiz_models_QuizForm_result').val(textResult.join('\n'));
        $('#argilla_modules_quiz_models_QuizForm_products').val(JSON.stringify(products));

        return JSON.stringify(findCondition);
      },
      findField(array, field, value) {
        return array.find(function(element, index) {
          return element[field] == value;
        });
      },
      answerClass(baseClass, item) {
        if(item.images)
          baseClass += ' quiz-widget__variants--images';
        if(item.cssClass !== undefined)
          baseClass += ' '+item.cssClass;
        return baseClass;
      },
      decodeBase64(str) {
        return atob(str);
      },
      prev() {
        if (vm.currentQuestion > 1) {
          vm.currentQuestion -= 1;
          this.formShowFlag = false;
          this.showProducts = false;
          this.quizCompleted = false;
        }
        $(window).scrollTo(0, 200);
        setTimeout(() => { vm.updateVitrineScrollbar(); }, 200);
      },
      next() {
        vm.currentQuestion += 1;
        if (vm.quizFindProduct) {
          let conditions = this.fillForm();
          let self = this;
          $.mouseLoader(true);
          $.post('quiz_products', {'conditions' : conditions}, function(result) {
            self.products =  result.products;
            if(result.products.length > 0) {
              self.formShowFlag = false;
              self.showProducts = true;
            }
            else {
              self.formShowFlag = true;
              self.showProducts = false;
              self.quizCompleted = true;
            }

            $.mouseLoader(false);
          });
        }
        else if( vm.isFormShow ) {
          this.formShowFlag = true;
          this.showProducts = false;
          this.quizCompleted = true;
          this.fillForm();
        }
        else {
          this.formShowFlag = false;
          this.showProducts = false;
        }
        $(window).scrollTo(0, 200);
        setTimeout(() => { vm.updateVitrineScrollbar(); }, 200);
      },
      reset() {
        vm.currentQuestion = 1;
        vm.formSended = false;
        vm.quizCompleted = false;
        vm.formShowFlag = false;
        vm.quizCompleted = false;
        vm.showProducts = false;
        vm.products = [];
        $(this.$el).find('input[type="radio"], input[type="checkbox"]').each(function() {
          $(this).prop('checked', false).trigger('change');
        });
      },
      updateVitrineScrollbar() {
        if ($(window).width() > 812) {
          $(this.$el).find('.js-scrollbar').data('ps').update();
        }
      },
    },
    mounted() {
      //this.questionsCounter = $(this.$el).find('fieldset').length;
      /*      $('.js-quiz-feedback-form').submit(function(e) {
              e.preventDefault();
              vm.formSended = true;
            });*/
      document.addEventListener('DOMContentLoaded', function() {
        argilla.event.attachEventHandler('quizFromSubmit', function(data) {
          if(data.result === "quizSentSuccess") {
            vm.formSended = true;
          }
        })
      });

      $(this.$el).find('.js-scrollbar').each(function() {
        $(this).find('.ps__rail-x, .ps__rail-y').remove();
        if ($(window).width() > 812) {
          const ps = new PerfectScrollbar($(this)[0], {
            suppressScrollX: true
          });

          $(this).data('ps', ps);

          $(window).resize(function() {
            ps.update();
          });
        }
      });
    },
  });
})();
