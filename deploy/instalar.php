<?php
// Instalador de una sola vez: lo sube el deploy junto con el zip la primera vez y se borra solo.
// Borra lo que quedó de una subida cortada (menos laravel/.env y t.php), extrae el zip y deja la marca .multitubemp3.
@set_time_limit(300);
header('Content-Type: text/plain; charset=utf-8');
$dir = __DIR__;
$zip = $dir . '/__ZIP__';
if (!is_file($zip)) { http_response_code(404); exit("no hay zip\n"); }

function rrm(string $p): void {
    if (is_dir($p) && !is_link($p)) {
        foreach (scandir($p) as $f) { if ($f !== '.' && $f !== '..') rrm("$p/$f"); }
        @rmdir($p);
    } else { @unlink($p); }
}

$z = new ZipArchive();
if ($z->open($zip) !== true) { http_response_code(500); exit("no pude abrir el zip\n"); }

$env = is_file("$dir/laravel/.env") ? file_get_contents("$dir/laravel/.env") : null;
$top = [];
for ($i = 0; $i < $z->numFiles; $i++) { $top[explode('/', $z->getNameIndex($i))[0]] = true; }
foreach (array_keys($top) as $t) { if ($t !== '' && $t !== 't.php' && file_exists("$dir/$t")) rrm("$dir/$t"); }

if (!$z->extractTo($dir)) { http_response_code(500); exit("falló la extracción\n"); }
$n = $z->numFiles;
$z->close();
if ($env !== null) file_put_contents("$dir/laravel/.env", $env);

file_put_contents("$dir/.multitubemp3", gmdate('c') . "\n");
@unlink($zip);
@unlink(__FILE__);
echo "ok $n archivos\n";
