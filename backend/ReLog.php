<?php
require_once __DIR__ . '/../vendor/autoload.php';
use PhpAmqpLib\Connection\AMQPStreamConnection;
$config = parse_ini_file(__DIR__ . '/logging.ini', true);
$settings = $config['logging'];
$queueName = ($settings['queue'] ?? 'LoggingQueue') . ' ' . gethostname();
$connection = new AMQPStreamConnection($settings['host'], (int)$settings['port'], $settings['username'], $settings['password'], $settings['vhost']);
$channel = $connection->channel();
$channel->exchange_declare('LoggingExchange', 'fanout', false, true, false);
$channel->queue_declare($queueName, false, true, false, false);
$channel->queue_bind($queueName, 'LoggingExchange');
$logDir = __DIR__ . '/../logs';
if(!is_dir($logDir)){
	mkdir($logDir, 0750, true);
}
$logFile = $logDir . '/received-events.log';
$callback = function ($msg) use ($logFile) {
	try{
		$data = json_decode($msg->body, true, 512, JSON_THROW_ON_ERROR);
		if (!is_array($data)){
			throw new RuntimeException("Invalid log data");
		}
		$line = sprintf("[%s] [%s] [%s] [%s] %s\n", $data['timestamp'] ?? '', $data['hostname'] ?? '', $data['service'] ?? '',
			$data['level'] ?? '', str_replace(["\r", "\n"], ' ', (string)($data['message'] ?? '')));
		if (file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX) === false){
			throw new RuntimeException("Log write failed");
		}

		$msg->delivery_info['channel']->basic_ack($msg->delivery_info['delivery_tag']);
	} catch (Throwable $e){
		error_log($e->getMessage());

		sleep(2);
	}
};

$channel->basic_qos(null, 1, null);
$channel->basic_consume($queueName, '', false, false, false, false, $callback);
while (count($channel->callbacks)){
	$channel->wait();
}
 
?>
