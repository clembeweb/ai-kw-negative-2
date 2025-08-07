<?php

namespace AiNegativeKW\Service;

/**
 * Handle keyword processing and shortcode rendering.
 */
class KeywordService
{
    /**
     * Sanitize keyword list.
     *
     * @param array<int, string> $keywords
     * @return array<int, string>
     */
    public function sanitizeKeywords(array $keywords): array
    {
        $clean = [];
        foreach ($keywords as $kw) {
            $kw = sanitize_text_field($kw);
            if ($kw !== '') {
                $clean[] = $kw;
            }
        }
        return array_values(array_unique($clean));
    }

    /**
     * Render shortcode output.
     */
    public function renderShortcode(): string
    {
        $template = plugin_dir_path(dirname(__DIR__)) . 'templates/admin/kw-results.php';
        ob_start();
        load_template($template, false, ['keywords' => $this->getKeywords()]);
        return ob_get_clean();
    }

    /**
     * Retrieve keywords from storage.
     *
     * @return array<int, string>
     */
    public function getKeywords(): array
    {
        return [];
    }
}
