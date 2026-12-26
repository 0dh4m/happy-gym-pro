<?php
/**
 * Copyright (C) 2026 Adham Cherkaoui Eddeqaqi (0dh4m). All rights reserved.
 * Proprietary and confidential. Unauthorized copying or distribution is strictly prohibited.
 * Author: Adham Cherkaoui Eddeqaqi (0dh4m) <0dh4mm@gmail.com>
 * GitHub: https://github.com/0dh4m
 */

/**
 * Send a WhatsApp message through a local OpenWA server.
 * Does nothing until OPENWA_SESSION_ID and OPENWA_API_KEY are set.
 */
function send_whatsapp(string $toPhone, string $text): bool
{
    $sessionId = getenv('OPENWA_SESSION_ID') ?: '';
    $apiKey = getenv('OPENWA_API_KEY') ?: '';
    if ($sessionId === '' || $apiKey === '') {
        error_log('WhatsApp message skipped: OPENWA_SESSION_ID or OPENWA_API_KEY is not set.');
        return false;
    }

    $base = rtrim(getenv('OPENWA_URL') ?: 'http://localhost:2785', '/');
    $ch = curl_init($base . '/api/sessions/' . rawurlencode($sessionId) . '/messages/send-text');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode(['chatId' => preg_replace('/[^0-9]/', '', $toPhone) . '@c.us', 'text' => $text]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-api-key: ' . $apiKey, 'Authorization: Bearer ' . $apiKey],
        CURLOPT_TIMEOUT => 5,
    ]);
    curl_exec($ch);

    return curl_getinfo($ch, CURLINFO_RESPONSE_CODE) < 300 && curl_errno($ch) === 0;
}
