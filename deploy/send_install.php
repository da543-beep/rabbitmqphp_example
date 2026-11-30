#!/usr/bin/php
<?php
require_once(__DIR__ . '/../path.inc');
require_once(__DIR__ . '/../get_host_info.inc');
require_once(__DIR__ . '/../rabbitMQLib.inc');

if ($argc < 4)
{
	echo "incorrect arguments\n";
	exit (1);
}
$target = $argv[1];
$client = new rabbitMQClient("deploy.ini","$target");


$request = array();
$request['type'] = "install";
$request['name'] = $argv[2];
$request['version'] = $argv[3];
$response = $client->send_request($request);
//$response = $client->publish($request);

echo "client received response: ".PHP_EOL;
print_r($response);

if ($response['status'] !='ok') {exit(1);}
