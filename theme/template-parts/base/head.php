<?php 
$error_alerts = im_get_error_alerts();
$success_alerts = im_get_success_alerts();
get_header();
?>
<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 mb-4">  
        <?php foreach ($error_alerts as $alert) {?>
        <div class="alert alert-danger" role="alert">
          <?=$alert?>
        </div>
        <?php } ?>
       <?php foreach ($success_alerts as $alert) {?>
        <div class="alert alert-success" role="alert">
          <?=$alert?>
        </div>
        <?php } ?>
      </div>
<?php
