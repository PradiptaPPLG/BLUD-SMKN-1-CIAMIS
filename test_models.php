<?php
$k = "AIzaSyAHrsPHzF6AxOYTcFZpBc8wd41FMq1sfSM";
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=$k";
$opts = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: PHP Test\r\n"
    ],
    "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false
    ]
];
$context = stream_context_create($opts);
$res = file_get_contents($url, false, $context);
$data = json_decode($res, true);
foreach ($data['models'] as $m) {
    if (isset($m['supportedGenerationMethods']) && in_array('generateContent', $m['supportedGenerationMethods'])) {
        echo $m['name'] . "\n";
    }
}
