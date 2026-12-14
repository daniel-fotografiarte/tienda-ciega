<?php
if (!defined('_PS_VERSION_')) { exit; }
require_once _PS_ROOT_DIR_ . '/classes/form/CustomerAddressFormatter.php';
$baseDir = dirname(__DIR__); // equivalente a __DIR__ . '/..'
$overridePath = $baseDir . '/override/CleVerifactuTypeDoc.php';
$defaultPath  = $baseDir . '/CleVerifactuTypeDoc.php';
if (is_readable($overridePath)) {
    require_once $overridePath;
} elseif (is_readable($defaultPath)) {
    require_once $defaultPath;
}
class CustomerAddressFormatter extends CustomerAddressFormatterCore
{
}
