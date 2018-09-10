<?php
/**
 * @var \UserProfileController $this
 * @var array $_data_
 *
 * @var \argilla\order\domains\Order $order
 * @var \oboima\model\ChatMessage[] $chatMessages
 * @var string[] $predefinedMessagesList
 * @var string[] $receiversList
 * @var \User|null $mainManager
 * @var \User|null $secondManager
 * @var \FForm $chatMessagesForm
 */

$today = date('Ymd');
$yesterday = date('Ymd', strtotime('yesterday'));

?>


<aside class="profile-page--aside profile-page--aside_chat chat">
    <div class="chat--caption"><span>Чат с менеджером<i class="chat--counter">2</i></span></div>
    <div class="chat--content">
        <?php /*
          <div class="chat--respondent">
            <div class="chat--respondent-pic">
              <img src="/f/images/chat-avatar.jpg" alt="" />
            </div>
            Директор, Сергей Грехов, доб. номер 222
          </div>
          */ ?>
        <div class="chat--body js-chat-body"
             data-more-messages-url="<?php echo $this->createUrl('userProfile/historyMoreMessages', ['id' => $order->id]) ?>"
             data-read-message-url="<?php echo $this->createUrl('userProfile/historyReadMessage', ['id' => $order->id]) ?>"
             data-send-message-url="<?php echo $this->createUrl('userProfile/historySendMessage', ['id' => $order->id]) ?>"
        >
            <?php $lastManagerGuid = '' ?>
            <?php $lastDate = '' ?>
            <?php foreach ($chatMessages as $message) {?>
                <?php
                $messageDate = $message->formatDate('Ymd');
                $showDate = ($lastDate != $messageDate);
                $lastDate = $messageDate;
                ?>
                <?php if ($showDate) {?>

                    <div class="chat-date-section--caption">
                    <?php if ($messageDate == $yesterday) {?>
                        Вчера
                    <?php } elseif ($messageDate == $today) {?>
                        Сегодня
                    <?php } else { ?>
                        <?php echo $message->formatDate('d.m.Y') ?>
                    <?php } ?>
                    </div>
                <?php } ?>


                <?php if ($message->isUserMessage()) {?>

                  <div class="item-wrapper"
                    data-guid=""
                    data-date="<?php echo $message->date ?>">

                    <article class="item item_user-message">
                        <?php echo nl2br($message->detail) ?>
                        <time class="item--time" datetime="<?php echo $message->formatDate() ?>"><?php echo $message->formatDate('H:i') ?></time>
                    </article>

                  </div>

                <?php } elseif ($message->isManagerMessage()) { ?>

                    <?php
                    $managerGuid = Arr::getValue($message, ['manager', 'external_id'], '');
                    $showManager = ($lastManagerGuid != $managerGuid);
                    $lastManagerGuid = $managerGuid;
                    ?>

                  <div class="item-wrapper"
                    data-guid=""
                    data-date="<?php echo $message->date ?>"
                    data-manager="<?php echo $managerGuid?>">

                    <?php if ($showManager) {?>
                      <?php /* В диалоге могут участвовать разные менеджеры, надо предусмотреть возможность, что у разных сообщений будут разные аватарки и имена */ ?>
                      <div class="chat--respondent">
                        <?php
                        /** @var FSingleImage $image */
                        $image = Arr::getValue($message, ['manager', 'profile', 'image'], null);
                        if ($image && $image->isNotEmpty())
                        {
                          ?>
                          <div class="chat--respondent-pic">
                            <img src="<?php echo $image ?>" alt="" />
                          </div>
                          <?php
                        }
                        echo implode(', ', array_filter([
                            Arr::getValue($message, ['manager', 'profile', 'position'], ''), // Должность
                            Arr::getValue($message, ['manager', 'profile', 'name'], ''),
                            Arr::getValue($message, ['manager', 'profile', 'phone'], ''),
                          ]));
                        ?>
                      </div>
                    <?php } ?>

                    <article class="item item_answer <?php if (!$message->hasUserRead()) {?>notread<?php } ?>">
                        <?php echo nl2br($message->detail) ?>
                        <time class="item--time" datetime="<?php echo $message->formatDate() ?>"><?php echo $message->formatDate('H:i') ?></time>
                    </article>

                  </div>

                <?php } ?>
            <?php } ?>
            <?php /*
            <article class="item item_answer">Добрый день, сейчас выставлю счет<time class="item--time" datetime="11:15">11:15</time></article>
            <article class="item item_user-message">Здравствуйте!
              завтра всё оплачу<time class="item--time" datetime="11:15">11:15</time></article>
            <article class="item item_answer">Спасибо!<time class="item--time" datetime="11:15">11:15</time></article>
            */ ?>
        </div>

        <?php echo $chatMessagesForm->renderBegin() ?>

          <div class="form-errors form-field form-field_hint form-field_hint-padding">
            <?php echo $chatMessagesForm->renderErrors() ?>
          </div>

          <?php echo $chatMessagesForm->renderElement('text') ?>
          <?php echo $chatMessagesForm->renderElement('predef') ?>
          <?php /*if (!empty($predefinedMessagesList)) {?>
            <div class="form-field form-field_hint-padding">
              <select class="js-ready-answer">
                <option disabled selected>Выберите готовый ответ</option>
                  <?php foreach ($predefinedMessagesList as $pdm) {?>
                    <option><?php echo $pdm ?></option>
                  <?php } ?>
              </select>
              <span class="chat--hint"></span>
            </div>
          <?php }*/ ?>

          <div class="form-field form-field_hint form-field_hint-padding">
            <div>Сообщение менеджеру(ам) по заказу</div>
              <?php if ($mainManager) {?>
                <div><?php echo Arr::getValue($mainManager, ['profile', 'name'], '')?> <?php echo Arr::getValue($mainManager, ['profile', 'phone'], '')?></div>
              <?php } ?>

              <?php if ($secondManager) {?>
                <div><?php echo Arr::getValue($secondManager, ['profile', 'name'], '')?> <?php echo Arr::getValue($secondManager, ['profile', 'phone'], '')?></div>
              <?php } ?>
          </div>

          <?php /*
          <div class="form-field form-field_hint-padding">
              <div>Отправить также</div>
              <select>
                  <?php foreach ($receiversList as $item) {?>
                      <option><?php echo $item ?></option>
                  <?php } ?>
              </select>
          </div>
          */?>

        <?php echo $chatMessagesForm->renderElement('file') ?>

          <div class="form-submit">
            <?php echo $chatMessagesForm->renderElement('submit') ?>
          </div>
        <?php echo $chatMessagesForm->renderEnd() ?>
    </div>
</aside>
