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
 */
?>
<!-- header -->
<div class="header" style="background: white; height: 87px; max-height: 87px;">
  <div class="container" style="padding: 0 20px;">
    <table style="height: 87px; max-height: 87px; width: 100%;">
      <tr>
        <td>
          <a href="<?php echo $host ?>" target="_blank" style="color: black; text-decoration: none;"><img src="<?php echo $host?>/i/email/sportiv-logo.png" alt="<?php echo Utils::ucfirst($project);?>"></a>
        </td>
        <td style="text-align: right;">
          <?php foreach($phones as $phone) {?>
            <div class="s15 bb m3" style="font-size: 15px; font-weight: bold; line-height: 1.5; margin-bottom: 0.3em;"><?php echo $phone->value.$phone->description?></div>
          <?php } ?>
        </td>
      </tr>
    </table>
  </div>
</div>
<div class="header-line" style="background: url(http://sportiv-new.dev.shogo.ru/i/email/header-line.png); height: 4px; max-height: 4px;"></div>
<!-- /header -->