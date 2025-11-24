<?php
require("phpMQTT.php");

$server = "hivemq.com";
$port = 8883;
$topic = "TESTEMQTT";
$client_id = "phpmqtt-" . rand();

$username = "nome-da-placa";
$password = "senha-da-placa";
$cafile = __DIR__ . "/cacert.pem";
$message = "";



$mqtt = new Bluerhinos\phpMQTT($server, $port, $client_id);
$mqtt->cafile = $cafile;
if (!$mqtt->connect(true, NULL, $username, $password)) {
    echo "Não foi possível conectar ao broker";
    exit;
}

// Subscribing e coletando mensagens por 1-2 segundos
$mqtt->subscribe([
    $topic => [
        "qos" => 0,
        "function" => function ($topic, $msg) use (&$message) {
            if (!empty($msg)) {
                $message = $msg;
            }
        }
    ]
], 0);

$start = time();
while (time() - $start < 2) { // escuta 2 segundos
    $mqtt->proc();
}

$mqtt->close();

echo $message;
