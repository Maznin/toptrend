<?php

/**
 * Functions and definitions.
 */
define('THEME_URL', get_template_directory_uri());
define('THEME_PATH', get_template_directory());


// Include files from the functions directory
require_once THEME_PATH . '/functions/assets.php';
require_once THEME_PATH . '/functions/setup.php';
require_once THEME_PATH . '/functions/admin-emails.php';
require_once THEME_PATH . '/functions/roles.php';
require_once THEME_PATH . '/functions/amelia.php';
require_once THEME_PATH . '/functions/banner-handler.php';
require_once THEME_PATH . '/functions/booking-cta.php';
require_once THEME_PATH . '/functions/related-links.php';
require_once THEME_PATH . '/functions/page-intros.php';
require_once THEME_PATH . '/functions/faq.php';
require_once THEME_PATH . '/blocks/register-acf-blocks.php';