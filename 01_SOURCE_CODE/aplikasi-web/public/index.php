<?php
// KOMIKVERSE - Front Controller CodeIgniter 4
$minPhpVersion = '8.1';
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    exit("Versi PHP minimal adalah {$minPhpVersion}. Versi saat ini: " . PHP_VERSION);
}
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
    chdir(FCPATH);
}
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require rtrim($paths->systemDirectory, '\\/ ') . DIRECTORY_SEPARATOR . 'Boot.php';
exit(CodeIgniter\Boot::bootWeb($paths));
