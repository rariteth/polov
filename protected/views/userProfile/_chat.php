<?php
/**
 * @var UserProfileController $this
 * @var array $_data_
 *
 * @var OrderHistory $model
 * @var \oboima\model\ChatMessage[] $chatMessages
 * @var string[] $predefinedMessagesList
 * @var string[] $receiversList
 */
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
             data-more-messages-url="<?php echo $this->createUrl('userProfile/historyMoreMessages', ['id' => $model->id]) ?>"
             data-read-message-url="<?php echo $this->createUrl('userProfile/historyReadMessage', ['id' => $model->id]) ?>"
             data-send-message-url="<?php echo $this->createUrl('userProfile/historySendMessage', ['id' => $model->id]) ?>"
        >
            <?php $managerLastGuid = '' ?>
            <?php foreach ($chatMessages as $message) {?>
                <?php if ($message->isUserMessage()) {?>

                    <article class="item item_user-message">
                        <?php echo nl2br($message->detail) ?>
                        <time class="item--time" datetime="<?php echo $message->formatDate() ?>"><?php echo $message->formatDate() ?></time>
                    </article>

                <?php } elseif ($message->isManagerMessage()) { ?>

                    <?php
                    $showManager = ($managerLastGuid != $message->manager_guid);
                    $managerLastGuid = $message->manager_guid;
                    ?>
                    <?php if ($showManager) {?>
                      <?php /* В диалоге могут участвовать разные менеджеры, надо предусмотреть возможность, что у разных сообщений будут разные аватарки и имена */ ?>
                      <div class="chat--respondent">
                        <div class="chat--respondent-pic">
                          <img src="<?php echo $message->manager_photo ?>" alt="" />
                        </div>
                        <?php
                        echo implode(', ', [
                          $message->manager_position,
                            $message->manager_name,
                            $message->manager_phone,
                          ]);
                        ?>
                      </div>
                    <?php } ?>

                    <article class="item item_answer <?php if (!$message->hasUserRead()) {?>notread<?php } ?>">

                        <?php if (false && $showManager) {?>
                            <div class="item_answer--manager_block">
                                <img src="<?php echo $message->manager_photo?>" />
                                <div>Имя: <?php echo $message->manager_name ?></div>
                                <div>Телефон: <?php echo $message->manager_phone ?></div>
                                <div>Должность: <?php echo $message->manager_position ?></div>
                            </div>
                        <?php } ?>

                        <?php echo nl2br($message->detail) ?>
                        <time class="item--time" datetime="<?php echo $message->formatDate() ?>"><?php echo $message->formatDate() ?></time>
                    </article>

                <?php } ?>
            <?php } ?>
            <?php /*
            <article class="item item_answer">Добрый день, сейчас выставлю счет<time class="item--time" datetime="11:15">11:15</time></article>
            <article class="item item_user-message">Здравствуйте!
              завтра всё оплачу<time class="item--time" datetime="11:15">11:15</time></article>
            <article class="item item_answer">Спасибо!<time class="item--time" datetime="11:15">11:15</time></article>
            */ ?>
        </div>
        <form class="form chat--answer js-chat-form" action="/" method="post">
            <div class="form-field">
                <textarea class="chat--input" placeholder="Введите ваш ответ" rows="2"></textarea>
            </div>
            <?php if (!empty($predefinedMessagesList)) {?>
                <div class="form-field form-field_hint-padding">
                    <select class="js-ready-answer">
                        <option disabled selected>Выберите готовый ответ</option>
                        <?php foreach ($predefinedMessagesList as $pdm) {?>
                            <option><?php echo $pdm ?></option>
                        <?php } ?>
                    </select>
                    <span class="chat--hint"></span>
                </div>
            <?php } ?>

            <div class="form-field form-field_hint-padding">
                <div>Сообщение менеджеру(ам) по заказу</div>
                <div><?php echo $model->main_manager['name']?> <?php echo $model->main_manager['phone']?></div>

                <?php if (!empty($model->second_manager)) {?>
                    <div><?php echo $model->second_manager['name']?> <?php echo $model->second_manager['phone']?></div>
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
            <div class="form-field form-field_fileinput">
                <label class="fileinput js-fileinput">
                    <input type="file" />
                    Выберите файл
                </label>
                <div class="fileinput-filename js-fileinput-filename">Файл не выбран</div>
            </div>
            <div class="form-submit">
                <button class="submit-button" type="submit">Отправить</button>
            </div>
        </form>
    </div>
</aside>
