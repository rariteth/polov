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

<table style="width: 100%; margin: 0; background:url(<?php echo $host?>/i/header-pattern.jpg)" background="<?php echo $host?>/i/header-pattern.jpg">
  <tr>
    <td style="padding: 20px 0">
      <table style="margin:auto;" cellpadding="0" cellspacing="0" width="800" align="center">
        <tr>
          <td style="vertical-align:middle;text-align:left;padding-left:10px;width:30%">
            <a style="color:#fff;text-decoration:none;" href="<?php echo $host?>">
              <img src="<?php echo $host?>/i/oboima-logo.png" alt="<?php echo Utils::ucfirst($project);?>" width="76" />
            </a>
          </td>
          <?php foreach($phones as $phone) {?>
            <td style="vertical-align:middle; padding-left: 50px">
              <a href="tel:<?php echo $phone->getClearPhone();?>" style="text-decoration:none;color:#000;font-size:24px;white-space: nowrap;"><?php echo $phone->value?> <?php echo $phone->description?></a>
            </td>
          <?php }?>
        </tr>
      </table>
    </td>
  </tr>
</table>

<!-- /header -->
