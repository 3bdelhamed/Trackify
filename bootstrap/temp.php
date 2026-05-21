<?php

declare(strict_types=1);

$temporaryDirectory = dirname(__DIR__).DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'tmp';

if (! is_dir($temporaryDirectory) && ! mkdir($temporaryDirectory, 0775, true) && ! is_dir($temporaryDirectory)) {
    return;
}

if (! is_writable($temporaryDirectory)) {
    return;
}

foreach (['TMPDIR', 'TMP', 'TEMP'] as $variable) {
    putenv("{$variable}={$temporaryDirectory}");
    $_ENV[$variable] = $temporaryDirectory;
    $_SERVER[$variable] = $temporaryDirectory;
}

ini_set('sys_temp_dir', $temporaryDirectory);
