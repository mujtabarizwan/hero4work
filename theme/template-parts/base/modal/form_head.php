<?php get_template_part('template-parts/base/modal/head', null, ['id' => $args['id']]);?>
<form action="<?=home_url( $wp->request )?>" method="POST">
<?php get_template_part('template-parts/base/modal/header', null, ['title' => $args['title']]);?>
