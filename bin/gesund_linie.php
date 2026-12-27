<?php
/* Angaben fuer den Healthcheck (bin/healthcheck, gesund.php). */
return array(
    'name' => 'Funkwacht',
    'bibliothek' => 'html/fw_lib.php',
    'lage' => 'fw_gesund_lage',
    'takt' => array('cron.01min'),
    'konfig' => array('funkwacht.json' => '.backup.json', 'zugang.json' => '.backup.zugang.json'),
);
