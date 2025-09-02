<?php
/**
 * The template for displaying all pages.
 *
 * @package    WPLite
 * @subpackage Templates
 * @author     Idea Maker
 * @since      1.0.0
 */

$error_alerts = im_get_error_alerts();
get_header();
?>

<?php foreach ($error_alerts as $alert) {?>
  <div class="alert alert-danger" role="alert">
    <?=$alert?>
  </div>
<?php } ?>
<section class="py-5 position-relative">
  <div class="container position-relative z-1">
    <?php the_content() ?>
  </div>
</section>

<?php
im_clear_alerts();
get_footer();

