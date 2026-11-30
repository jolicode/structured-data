<?php

/*
 * This file is part of JoliCode's json-ld project.
 *
 * (c) jolicode.com <coucou@jolicode.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Castor\Context;

use function Castor\import;
use function Castor\io;
use function Castor\run;

defined('CASTOR_USE_CHDIR') || define('CASTOR_USE_CHDIR', true);

if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    io()->title('Installing dependencies');

    run(['composer', 'install', '-o'], new Context());
}

$loader = require_once __DIR__ . '/vendor/autoload.php';
$loader->unregister();
$loader->register(false);

// Every task lives in the ".castor" directory, one file per namespace.
import(__DIR__ . '/.castor');
