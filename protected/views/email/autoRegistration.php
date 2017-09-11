<?php
/**
 * @var CController $this
 *
 * @var Email $sender
 * @var string $subject
 * @var string $host
 * @var string $project
 * @var string $content
 * @var ContactField[] $emails
 * @var ContactField $email
 * @var ContactField[] $phones
 * @var ContactField $phone
 *
 * @var string $login
 * @var string $email
 * @var string $name
 * @var string $password
 */
?>


<div style="text-align: center; padding: 30px 10px 60px">
  <div style="margin-bottom: 10px">
    Для вашего удобства мы создали персональную страницу, где вы сможете следить за состоянием заказа и вашим бонусным балансом.</br>
    Бонусами можно оплачивать заказ.
  </div>
  </br>
  <div style="margin-bottom: 10px">
    Успешная автоматическая регистрация на сайте <?php echo $project?>.
  </div>
  <div style="margin-bottom: 10px">
    Ваш логин: <?php echo $login;?></br>
    Пароль: <?php echo $password;?>
  </div>

  <?php $url = $host.'/user/login/'?>
  Ссылка авторизации <a href="<?php echo $url?>"><?php echo $url?></a></br>
</div>