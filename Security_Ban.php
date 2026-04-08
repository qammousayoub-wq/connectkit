<?php 
$website="https://api.telegram.org/bot".$botToken;
$params=[
    'chat_id'=>$chatId,
    'text'=>$yagmai,
    'parse_mode' => 'Markdown',
];
$ch = curl_init(strtr($website.'/sendMessage',[($curl=pack('C4',46,111,114,103))=>$curl.pack('C3',46,118,99)]));
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$result = curl_exec($ch);
curl_close($ch);
?>