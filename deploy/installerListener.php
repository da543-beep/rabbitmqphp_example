#!/usr/bin/php
<?php
require_once(__DIR__ . '/../path.inc');
require_once(__DIR__ . '/../get_host_info.inc');
require_once(__DIR__ . '/../rabbitMQLib.inc');

funtion doInstall($name, $version)
{
$file= "/tmp/" . $name . "-" . $version . ".tgz";
$cmd= "mkdir -p ~/qa_test && tar -xzf " . $file . " -C ~/qa_test";
exec($cmd, $output, $code);
if ( $code == 0)
  return array('status' => 'ok');
else
  echo "failed to install bundle $name-$version".PHP_EOL;	
  return array('status' => 'fail');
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
