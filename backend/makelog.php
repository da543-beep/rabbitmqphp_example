<?php

function makelog($message, $username = "system"){

	$env = getenv("APP_ENV") ?: "dev";

	if (!in_array($env, ["dev", "qa", "prod"], true)) {
		throw new RuntimeException("Invalid environment");
	}

	$logDir = __DIR__ ."/logs/" . $env;

	if (!is_dir($logDir)){
		mkdir($logDir, 0750, true);
	}

	$hostname = gethostname();
	$filename = $logDir . "/" . $hostname . "_log.txt";
	$datetime = date ("Y-m-d H:i:s");
	$message = str_replace(["\r", "\n"], " ", $message);
	$logMessage = "[$datetime] [$env] [$hostname] User: $username $message\n";
	file_put_contents($filename, $logMessage, FILE_APPEND | LOCK_EX);
	echo $logMessage;
}
?>
