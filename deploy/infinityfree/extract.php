<?php
/*
 * One-time helper for free hosting without SSH: extracts soulensis-part*.zip in this folder, then deletes
 * the ZIP files and itself. Open https://your-site/extract.php once after uploading everything.
 */
declare(strict_types=1);
set_time_limit(0);
header('Content-Type: text/plain; charset=utf-8');

if (! class_exists(ZipArchive::class)) {
    exit('ZipArchive is not available on this server. Upload the extracted files with FileZilla instead.');
}

$dir = __DIR__;
$parts = glob($dir.'/soulensis-part*.zip') ?: [];
sort($parts);

if ($parts === []) {
    exit('No soulensis-part*.zip files found next to extract.php.');
}

foreach ($parts as $zipFile) {
    $zip = new ZipArchive();
    if ($zip->open($zipFile) !== true) {
        exit('Cannot open '.basename($zipFile).'. Upload it again and reload this page.');
    }
    $zip->extractTo($dir);
    $zip->close();
    echo 'OK  '.basename($zipFile).PHP_EOL;
    flush();
}

foreach ($parts as $zipFile) {
    @unlink($zipFile);
}
@unlink(__FILE__);

echo PHP_EOL.'Done. The ZIP files and extract.php were deleted. Open the website home page now.'.PHP_EOL;
