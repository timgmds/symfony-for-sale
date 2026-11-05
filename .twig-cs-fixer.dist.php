<?php

$config = new TwigCsFixer\Config\Config();
$config->setCacheFile(__DIR__.'/var/.twig-cs-fixer.cache');

return $config;
