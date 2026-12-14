<?php

/**
 * Tina4 - This is not a 4ramework.
 * Copy-right 2007 - current Tina4
 * License: MIT https://opensource.org/licenses/MIT
 */

namespace Tina4;


// Data scans globals during bootstrap, before the application can run Initialize().
if (!defined('TINA4_DATABASE_TYPES')) {
    define('TINA4_DATABASE_TYPES', [
        DataMySQL::class, DataFirebird::class, DataSQLite3::class,
        DataMongoDb::class, DataPostgresql::class, DataMSSQL::class,
    ]);
}

//Get the sub folders etc using the data class
if (class_exists(Data::class, true)) {
    (new Data());
}

/**
 * Initialize function loads the library for use
 */
function Initialize(): void
{
    if (defined("TINA4_PROJECT_ROOT") && file_exists(TINA4_PROJECT_ROOT. DIRECTORY_SEPARATOR. "tina4php". DIRECTORY_SEPARATOR. "Tina4". DIRECTORY_SEPARATOR ."Initialize.php")) {
        require_once TINA4_PROJECT_ROOT. DIRECTORY_SEPARATOR. "tina4php". DIRECTORY_SEPARATOR. "Tina4". DIRECTORY_SEPARATOR ."Initialize.php";
    } else {
        require_once __DIR__."/Initialize.php";
    }
}
