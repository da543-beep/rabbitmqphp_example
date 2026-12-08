<?php
require_once __DIR__ .'/SdLog.php';
$config = parse_ini_file(__DIR__ . '/logging.ini', true);
$watchFiles = $config['logging']['watch_files'] ?? '';
$files = explode(':', $watchFiles);
$positions = [];
foreach ($files as $file) {
	$file = trim ($file);
	if  (!is_file($file) || !is_readable($file)) {
		continue;
	}
	$positions[$file] = filesize($file);
}

if (empty($positions)) {
	die ("No files readable\n");
}
echo "Watching log files \n";

while (true) {
	foreach ($positions as $file => $position){
		clearstatcache(true, $file);
		$size = filesize($file);
		if ($size < $position) {
			$position = 0;
		}
		if ($size > $position) {
			$handle = fopen($file, 'r');
			if ($handle != false){
				fseek($handle, $position);
				while (($line = fgets($handle)) !== false) {
					$line = trim($line);
					if ($line !== '') {
						echo "Detected error: " . $line . "\n";
						sendLog($line, 'watcher', 'ERROR');
					}
				}
				$positions[$file] = ftell($handle);
				fclose($handle);
			}
		}else {
			$positions[$file] = $position;
		}
	}
	sleep(1);
}
?>
