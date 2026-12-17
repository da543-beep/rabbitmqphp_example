#!/usr/bin/php
<?php
require_once(__DIR__ . '/../path.inc');
require_once(__DIR__ . '/../get_host_info.inc');
require_once(__DIR__ . '/../rabbitMQLib.inc');

function doInstall($name, $version)
{

global $argv;

$repoDir = __DIR__ . '/..';
$ini = parse_ini_file(__DIR__ . '/deploy.ini', true);
$section= $ini[$argv[1]];

if (isset($section['INSTALL_DIR'])) {
	$repoDir=$section['INSTALL_DIR'];
}

if (!preg_match('/^[A-Za-z0-9_-]+$/', $name) || !ctype_digit((string)$version)) {
	echo "incorrect name or version format" . PHP_EOL;
	return array('status' => 'fail', 'message' => "bundle failed to install");
}

$file= "/tmp/" . $name . "-" . $version . ".tgz";
$cmd= "cd " . $repoDir . " && tar -xzf " . escapeshellarg($file);
exec($cmd, $output, $code);
if ( $code == 0)
  return array('status' => 'ok', 'message' => "bundle $name-$version was installed");
else
  echo "failed to install bundle $name-$version".PHP_EOL;	
  return array('status' => 'fail', 'message' => "bundle $name-$version failed to install");
}

function requestProcessor($request)
{
  echo "received request".PHP_EOL;
  var_dump($request);
  if(!isset($request['type']))
  {
    return "ERROR: unsupported message type";
  }
  switch ($request['type'])
  {
    case "install":
      return doInstall($request['name'],$request['version']);
}
  return array('status' => 'fail', 'message' => 'inccorect type');
}

$server = new rabbitMQServer("deploy.ini", "$argv[1]");

echo "testRabbitMQServer BEGIN".PHP_EOL;
$server->process_requests('requestProcessor');
echo "testRabbitMQServer END".PHP_EOL;
exit();
?>
