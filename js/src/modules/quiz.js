(function() {
  if (!$('#js-quiz-widget').length) return;

  const vm = new Vue({
    el: '#js-quiz-widget',
    data() {
      let data = window.quizData;
      return {
        currentQuestion: 1,
        questionsCounter: data.questions.length,
        formSended: false,
        quiz: data,
      }
    },
    computed: {
      progressPercentStyle() {
        return {
          'width': this.currentQuestion * 100 / this.questionsCounter + '%'
        };
      },
      quizCompleted() {
        return this.currentQuestion > this.questionsCounter;
      }
    },
    methods: {
      convertResult() {
        let textResult=[];
        let findCondition={};
        let self = this;
        $.each($.deparam($('.quiz-widget__form').serialize()),function(key, value) {
          let question = self.findField(self.quiz.questions, 'id', key);
          let answer = self.findField(question.answers, 'id', value);
          textResult.push(question.question+': '+(value == "" ? 'ответ не выбран' : answer.text));
          if( value != "" ) {
            if( question.parameter !== undefined && answer.variant !== undefined )
              findCondition[question.parameter] = answer.variant;
          }
        });

        $('#Quiz_result').val(textResult.join('\n'));
        $('#Quiz_condition').val(JSON.stringify(findCondition));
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
        }
        $(window).scrollTo(0, 200);
        setTimeout(() => { vm.updateVitrineScrollbar(); }, 200);
      },
      next() {
        vm.currentQuestion += 1;
        if (vm.quizCompleted) {
          this.convertResult();
          console.log('submit form here');
        }
        $(window).scrollTo(0, 200);
        setTimeout(() => { vm.updateVitrineScrollbar(); }, 200);
      },
      reset() {
        vm.currentQuestion = 1;
        vm.formSended = false;
        $(this.$el).find('input[type="radio"], input[type="checkbox"]').each(function() {
          $(this).prop('checked', false).trigger('change');
        });
      },
      updateVitrineScrollbar() {
        $(this.$el).find('.js-scrollbar').data('ps').update();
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
          if(data.result === "quizSentSuccess")
            vm.formSended = true;
          console.log(data);
        })
      });

      $(this.$el).find('.js-scrollbar').each(function() {
        $(this).find('.ps__rail-x, .ps__rail-y').remove();

        const ps = new PerfectScrollbar($(this)[0]);

        $(this).data('ps', ps);

        $(window).resize(function() {
          ps.update();
        });
      });
    },
  });
})();
