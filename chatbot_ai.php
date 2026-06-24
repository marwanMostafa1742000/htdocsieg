<?php
require_once 'inc/functions.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';
$lang = $input['lang'] ?? 'ar';

if (empty($userMessage)) {
    echo json_encode(['reply' => 'Please type a message.']);
    exit;
}

// استبدل YOUR_OPENAI_API_KEY بمفتاحك الفعلي من openai.com
$apiKey = 'YOUR_OPENAI_API_KEY';

if ($apiKey == 'YOUR_OPENAI_API_KEY') {
    // ردود افتراضية بدون API (للتجربة)
    $defaultReplies = [
        'ar' => 'شكراً لتواصلك. فريق الدعم سيرد عليك قريباً.',
        'en' => 'Thank you for contacting us. Support team will reply soon.'
    ];
    echo json_encode(['reply' => $defaultReplies[$lang]]);
    exit;
}

$systemPrompt = ($lang == 'ar') 
    ? 'أنت مساعد متخصص في الطباعة الصناعية لدى شركة IEGCO. أجب باختصار واحترافية عن أسئلة العملاء حول طابعات CIJ، TIJ، الليزر، والترميز.'
    : 'You are an assistant for IEGCO, an industrial printing solutions company. Answer concisely and professionally about CIJ, TIJ, laser printers, and coding machines.';

$data = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'system', 'content' => $systemPrompt],
        ['role' => 'user', 'content' => $userMessage]
    ],
    'temperature' => 0.7,
    'max_tokens' => 300
];

$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    $result = json_decode($response, true);
    $reply = $result['choices'][0]['message']['content'] ?? 'Sorry, no response.';
} else {
    $reply = ($lang == 'ar') ? 'عذراً، حدث خطأ في الاتصال بالمساعد الذكي.' : 'Sorry, an error occurred.';
}

echo json_encode(['reply' => $reply]);
?>