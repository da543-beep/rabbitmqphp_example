
<?php
require_once __DIR__ . '/../vendor/autoload.php';
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

function sendLog($message, $service = 'system', $level = 'ERROR'){
	$config = parse_ini_file(__DIR__ . '/logging.ini', true);
	$settings = $config['logging'];
	try {
		$connection = new AMQPStreamConnection($settings['host'], (int)$settings['port'], $settings['username'], $settings['password'], $settings['vhost']);
		$channel = $connection->channel();
		$channel->exchange_declare('LoggingExchange', 'fanout', false, true, false);
		$log = [ 'timestamp' => date ('Y-m-d H:i:s'), 'hostname' => gethostname(), 'service' => $service, 'level' => $level, 'message' => $message];
		$msg = new AMQPMessage(json_encode($log, JSON_THROW_ON_ERROR), ['delivery_mode' => 2]);
		$channel->basic_publish($msg, 'LoggingExchange', '');
		$channel->close();
		$connection->close();
		return true;
	} catch (Throwable $e) {
		error_log("Log pub failed: " . $e->getMessage());
		return false;
	}
}

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__){
		$service = $argv[1] ?? 'system';
		$level = $argv[2] ?? 'INFO';
		$message = $argv[3] ?? '';

		if ($message === ''){
			fwrite(STDERR, "Missing log message\n");
			exit(1);
		}
		exit(sendLog($message, $service, $level) ? 0 : 1);
}
 
?>
