<?php
/**
 * Copyright (C) 2026 Adham Cherkaoui Eddeqaqi (0dh4m). All rights reserved.
 * Proprietary and confidential. Unauthorized copying or distribution is strictly prohibited.
 * Author: Adham Cherkaoui Eddeqaqi (0dh4m) <0dh4mm@gmail.com>
 * GitHub: https://github.com/0dh4m
 */

require 'includes/security.php';
require 'includes/gemini.php';
start_secure_session();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('المرجو تسجيل الدخول أولاً.');
}
require_csrf();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['question'])) {
    $question = trim($_POST['question']);

    $prompt = "أنت مدرب لياقة بدنية وخبير تغذية كمال أجسام ذكي ومحترف. أجب باختصار واحترافية على هذا السؤال الرياضي: " . $question;

    $answer = gemini_generate([['text' => $prompt]]);
    if ($answer !== null) {
        echo nl2br(htmlspecialchars($answer));
    } else {
        echo "عذراً، لم أستطع الإجابة على هذا السؤال حالياً.";
    }
}
?>