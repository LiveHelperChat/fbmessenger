<?php

if (isset($_GET['hub_verify_token']) && is_string($_GET['hub_verify_token']) && (string)$ext->getPage()->verify_token !== '' && hash_equals((string)$ext->getPage()->verify_token, $_GET['hub_verify_token'])) {
    if (isset($_GET['hub_mode']) && $_GET['hub_mode'] == 'subscribe') {

        if ($ext->settings['enable_debug'] == true) {
            erLhcoreClassLog::write('VERIFIED');
        }

        header('Content-Type: text/plain; charset=utf-8');
        echo is_string($_GET['hub_challenge'] ?? null) ? $_GET['hub_challenge'] : '';
        exit;
    }
}

erLhcoreClassLog::write('Request from app directly - '.date('Y-m-d H:i:s'));

echo "all ok";
exit;
?>