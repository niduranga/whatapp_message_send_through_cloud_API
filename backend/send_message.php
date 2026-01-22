<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $accessToken = 'ACCESS_TOKEN';
    $phoneNumberId = 'PHONE_NUMBER_ID';
    $recipientPhone = $_POST['phone'];

    $url = "https://graph.facebook.com/v17.0/" . $phoneNumberId . "/messages";

    $data = [
        "messaging_product" => "whatsapp",
        "to" => $recipientPhone,
        "type" => "template",
        "template" => [
            "name" => "hello_world",
            "language" => [ "code" => "en_US" ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        echo 'cURL Error: ' . curl_error($ch);
    }

    curl_close($ch);

    if ($httpCode == 200) {
        echo "<h2>Success!</h2> Message sent to " . htmlspecialchars($recipientPhone);
    } else {
        echo "<h2>Error!</h2> API Response: " . $response;
    }
}
