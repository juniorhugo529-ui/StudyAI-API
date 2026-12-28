<?php
if (!defined('STUDYAI_API')) {
    http_response_code(403);
    exit;
}
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');
