<?php

class Telegram {
    private $apiToken;
    private $apiURL;

    public function __construct($token) {
        $this->apiToken = $token;
        $this->apiURL = "https://api.telegram.org/bot{$this->apiToken}/";
    }

    // Отправка сообщения
    public function sendMessage($chatId, $text, $replyMarkup = null) {
        $params = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML'
        ];

        if ($replyMarkup) {
            $params['reply_markup'] = json_encode($replyMarkup);
        }

        return $this->sendRequest('sendMessage', $params);
    }

    // Получение обновлений
    public function getUpdates() {
        return $this->sendRequest('getUpdates');
    }

    // Отправка запроса к API
    private function sendRequest($method, $params = []) {
        $url = $this->apiURL . $method;

        if ($params) {
            $url .= '?' . http_build_query($params);
        }

        $response = file_get_contents($url);
       // echo $response;
        //echo $url;

        return json_decode($response, true);
    }
}
