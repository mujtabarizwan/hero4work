<?php

/**
 * Define theme constants.
 *
 * @since 1.0.0
 */
define('THEME_VERSION', '1.0.0');
define('THEME_TEXT_DOMAIN', 'wplite');

define('THEME_DIR_PATH', get_template_directory());
define('THEME_DIR_URI', get_template_directory_uri());

require_once THEME_DIR_PATH . '/lib/init.php';
require_once THEME_DIR_PATH . '/hero4work/base/base.php';
require_once THEME_DIR_PATH . '/hero4work/auth/auth.php';
require_once THEME_DIR_PATH . '/hero4work/stripe/stripe.php';
require_once THEME_DIR_PATH . '/hero4work/users/users.php';
require_once THEME_DIR_PATH . '/hero4work/jobs/jobs.php';

