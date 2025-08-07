<?php

use PHPUnit\Framework\TestCase;
use AiNegativeKW\Service\KeywordService;

if (!function_exists('sanitize_text_field')) {
    function sanitize_text_field($str) {
        return trim(strip_tags($str));
    }
}

final class KeywordServiceTest extends TestCase
{
    public function testSanitizeKeywords(): void
    {
        $svc = new KeywordService();
        $result = $svc->sanitizeKeywords(['  test ', 'test', '<b>bad</b>']);
        $this->assertSame(['test', 'bad'], $result);
    }
}
