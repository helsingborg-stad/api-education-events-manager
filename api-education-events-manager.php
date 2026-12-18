<?php

/**
 * Plugin Name:       Education Events Manager
 * Plugin URI:        https://github.com/helsingborg-stad/api-education-events-manager
 * Description:       Creates an api for education offerings such as courses, workshops and bookable activities for schools
 * Version:           4.0.0
 * Requires PHP:      8.2
 * Author:            Helsingborg Stad
 * Author URI:        https://github.com/helsingborg-stad
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       api-education-events-manager
 * Domain Path:       /languages
 */

use EducationEventsManager\App;
use EducationEventsManager\AppConfig;
use EducationEventsManager\HooksRegistrar\HooksRegistrar;
use WpService\Implementations\NativeWpService;

// Protect against direct file access
if (!defined('WPINC')) {
    die;
}

define('INTERNAL_EVENTS_MANAGER_PATH', plugin_dir_path(__FILE__));
define('INTERNAL_EVENTS_MANAGER_URL', plugins_url('', __FILE__));

// Source checkouts have their own autoloader; Composer consumers load theirs.
if (is_file(INTERNAL_EVENTS_MANAGER_PATH . 'vendor/autoload.php')) {
    require_once INTERNAL_EVENTS_MANAGER_PATH . 'vendor/autoload.php';
}

foreach ([
    \EducationEventsManager\App::class,
    \AcfExportManager\AcfExportManager::class,
    \WpService\Implementations\NativeWpService::class,
] as $requiredClass) {
    if (!class_exists($requiredClass)) {
        throw new \RuntimeException('Education Events Manager requires its Composer dependencies and autoloader.');
    }
}

$hooksRegistrar = new HooksRegistrar();
$wpService      = new NativeWpService();

$app = new App(
    new AppConfig(),
    $wpService,
    $hooksRegistrar
);

$app->loadPluginTextDomain();
$app->setupAcfExportManager();
$app->disableGutenbergEditor();
$app->setupOfferingTypeConditionalFields();
$app->setupLegacyRegistrationDeadline();
$app->hideConditionalFieldsInRest();
$app->formatRestOutput();
$app->setupPostTypes();
$app->setupTaxonomies();
