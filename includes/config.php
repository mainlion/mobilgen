<?php
$max_block_digits     = 6;
$default_block_digits = 3;
$per_page_limit       = 10000; // server safety cap
$safety_list_limit    = 20000; // absolute limit for number list generation

$geo = null; // init geo container used later

// Country code map (extend as needed)
$cc_map = [
    '93' => 'Afghanistan',
    '355' => 'Albania',
    '213' => 'Algeria',
    '1684' => 'American Samoa',
    '376' => 'Andorra',
    '244' => 'Angola',
    '1264' => 'Anguilla',
    '1268' => 'Antigua and Barbuda',
    '54' => 'Argentina',
    '374' => 'Armenia',
    '297' => 'Aruba',
    '672' => 'Australia External Territories',
    '61' => 'Australia',
    '234' => 'Nigeria'
];
