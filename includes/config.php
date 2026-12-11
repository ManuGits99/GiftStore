<?php
define('SITE_ACCESS',true);

$scriptDir=str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']));
$basePath=preg_replace('#/(includes|assets)(/.*)?$#','',$scriptDir);

define('BASE_URL',rtrim($basePath,'/'));
define('SITE_NAME','Gift Store');
?>
