<?php declare(strict_types = 1);

use Tester\Environment;
use Tester\Helpers;

if (@!include __DIR__ . '/../vendor/autoload.php') {
	echo 'Install Nette Tester using `composer update --dev`';
	exit(1);
}

// Configure environment
Environment::setup();
date_default_timezone_set('Europe/Prague');

define('TMP_DIR', __DIR__ . '/tmp');
define('TEMP_DIR', TMP_DIR . '/tests/' . getmypid() . '/' . md5(uniqid((string) microtime(true), true) . mt_rand(0, 20) . microtime()));
@mkdir(TEMP_DIR, 0777, true);
Helpers::purge(TEMP_DIR);
