<?php

    define("PUB_ROOT", __DIR__);
    define("CMS_ROOT", PUB_ROOT . "/../.." . "/keicms");

    if (file_exists(CMS_ROOT . "/init.php")) include_once(CMS_ROOT . "/init.php");
    else {
        http_response_code(503);
        header('Cache-Control: no-store');
        error_log('[Error] KeiCMS bootstrap is unavailable.');

        if (file_exists(PUB_ROOT . "/../maintenance.html")) include_once(PUB_ROOT . "/../maintenance.html");
        else echo '<h1>Service Unavailable</h1><p>The website is currently undergoing maintenance. Please check back later.</p>';
    }

    exit;

?>