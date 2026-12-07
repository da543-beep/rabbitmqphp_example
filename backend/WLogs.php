<?php
require_once __DIR__ .'/SdLog.php';
$config = parse_ini_file(__DIR__ . '/logging.ini', true);
$watchFiles = $config['logging']['watch_file'] ?? '';
$files = explode(':', $watchFiles);
$position = [];
foreach ($files as $files) {
	$file = trim ($file);
	if  (!is_file($file) || !is_readable($file)) {
		continue;
	}
	$postions[$file] = filesize($file);
}

if (empty($postions)) {
	die ("No files readable\n");
}
echo "Watching log files \n";

while (true) {
	foreach ($postions as $file => $positon){
		clearstatcache(true, $file);
		$size = filesize($file);
		if ($size < $position) {
			$position = 0;
		}
		if ($size > $position) {
			$handle = fopen($file, 'r');
			if ($handle != false){
				fseek($handle, $position);
				while (($line = fgets($hadnle)) !== false) {
					$line = trim($line);
					if ($line !== '') {
						SdLog($line, 'watcher', 'ERROR');
					}
				}
				$positions[$file] = ftell($handle);
				fclose($hadnle);
			}
		}else {
			$positions[$file] = $position;
		}
	}
	sleep(1);
}
?>
