<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Markdown & HTML Sanitizer Helper for RSIA PUTI BUNGSU
 * Compliant with PRD Section 23.5 and 23.8
 */

if (!function_exists('markdown_to_html')) {
    /**
     * Convert Markdown syntax to safe, sanitized HTML
     *
     * @param string $markdown
     * @return string
     */
    function markdown_to_html($markdown) {
        if (empty($markdown)) {
            return '';
        }

        // Normalize newlines
        $text = str_replace(["\r\n", "\r"], "\n", $markdown);

        // Pre-sanitize against raw dangerous script or iframe tags
        $text = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $text);
        $text = preg_replace('/<iframe\b[^>]*>(.*?)<\/iframe>/is', '', $text);
        $text = preg_replace('/on[a-z]+\s*=\s*(".*?"|\'.*?\'|[^\s>]+)/i', '', $text);
        $text = preg_replace('/javascript:/i', '', $text);

        $lines = explode("\n", $text);
        $html = '';
        $in_ul = false;
        $in_ol = false;
        $in_blockquote = false;
        $in_table = false;
        $table_buffer = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);

            // Table processing
            if (strpos($trimmed, '|') === 0 && substr($trimmed, -1) === '|') {
                // Check if this is a separator line like |---|---|
                if (preg_match('/^\|[\s\-:|]+\|$/', $trimmed)) {
                    // separator line, skip outputting as content
                    continue;
                }
                if (!$in_table) {
                    $in_table = true;
                    $table_buffer = [];
                }
                $table_buffer[] = $trimmed;
                continue;
            } else if ($in_table) {
                $html .= _render_markdown_table($table_buffer);
                $in_table = false;
                $table_buffer = [];
            }

            // Close list if non-list line
            if ($in_ul && !preg_match('/^[-*+]\s+/', $trimmed)) {
                $html .= "</ul>\n";
                $in_ul = false;
            }
            if ($in_ol && !preg_match('/^\d+\.\s+/', $trimmed)) {
                $html .= "</ol>\n";
                $in_ol = false;
            }

            // Close blockquote if non-blockquote line
            if ($in_blockquote && strpos($trimmed, '>') !== 0) {
                $html .= "</blockquote>\n";
                $in_blockquote = false;
            }

            // Empty line
            if ($trimmed === '') {
                continue;
            }

            // Headings (#, ##, ###, ####)
            if (preg_match('/^(#{1,4})\s+(.+)$/', $trimmed, $matches)) {
                $level = strlen($matches[1]);
                $heading_text = _format_inline_markdown($matches[2]);
                $class = ($level === 1) ? 'article-h1 mb-3' : (($level === 2) ? 'article-h2 mt-4 mb-3' : 'article-h3 mt-3 mb-2');
                $html .= "<h{$level} class=\"{$class}\">{$heading_text}</h{$level}>\n";
                continue;
            }

            // Horizontal Rule
            if (preg_match('/^(-{3,}|\*{3,}|_{3,})$/', $trimmed)) {
                $html .= "<hr class=\"article-divider my-4\">\n";
                continue;
            }

            // Blockquote (> quote)
            if (preg_match('/^>\s*(.*)$/', $trimmed, $matches)) {
                if (!$in_blockquote) {
                    $html .= "<blockquote class=\"article-blockquote p-3 my-3 border-start border-4 border-primary bg-light rounded-end\">\n";
                    $in_blockquote = true;
                }
                $quote_text = _format_inline_markdown($matches[1]);
                $html .= "<p class=\"mb-0 fst-italic text-secondary\">{$quote_text}</p>\n";
                continue;
            }

            // Unordered List (- or *)
            if (preg_match('/^[-*+]\s+(.+)$/', $trimmed, $matches)) {
                if (!$in_ul) {
                    $html .= "<ul class=\"article-list mb-3\">\n";
                    $in_ul = true;
                }
                $item_text = _format_inline_markdown($matches[1]);
                $html .= "<li>{$item_text}</li>\n";
                continue;
            }

            // Ordered List (1. 2.)
            if (preg_match('/^\d+\.\s+(.+)$/', $trimmed, $matches)) {
                if (!$in_ol) {
                    $html .= "<ol class=\"article-ordered-list mb-3\">\n";
                    $in_ol = true;
                }
                $item_text = _format_inline_markdown($matches[1]);
                $html .= "<li>{$item_text}</li>\n";
                continue;
            }

            // Images ![alt](url)
            if (preg_match('/^!\[(.*?)\]\((.*?)\)$/', $trimmed, $matches)) {
                $alt = html_escape($matches[1]);
                $src = html_escape($matches[2]);
                // Resolve relative base url if not absolute
                if (!preg_match('/^(http|https|\/\/)/', $src)) {
                    $src = base_url($src);
                }
                $html .= "<figure class=\"article-figure text-center my-4\">\n";
                $html .= "  <img src=\"{$src}\" alt=\"{$alt}\" class=\"img-fluid rounded-4 shadow-sm article-inline-img\">\n";
                if (!empty($alt)) {
                    $html .= "  <figcaption class=\"figure-caption text-muted small mt-2\">{$alt}</figcaption>\n";
                }
                $html .= "</figure>\n";
                continue;
            }

            // Regular Paragraph
            $para_text = _format_inline_markdown($trimmed);
            $html .= "<p class=\"article-p\">{$para_text}</p>\n";
        }

        // Close any pending tags
        if ($in_table) {
            $html .= _render_markdown_table($table_buffer);
        }
        if ($in_ul) {
            $html .= "</ul>\n";
        }
        if ($in_ol) {
            $html .= "</ol>\n";
        }
        if ($in_blockquote) {
            $html .= "</blockquote>\n";
        }

        return $html;
    }
}

if (!function_exists('_format_inline_markdown')) {
    /**
     * Inline formatting: bold, italic, strikethrough, code, links
     */
    function _format_inline_markdown($text) {
        // Escape special chars first to prevent arbitrary raw injection
        $text = html_escape($text);

        // Bold (**text** or __text__)
        $text = preg_replace('/(\*\*|__)(.*?)\1/', '<strong>$2</strong>', $text);

        // Italic (*text* or _text_)
        $text = preg_replace('/(\*|_)(.*?)\1/', '<em>$2</em>', $text);

        // Strikethrough (~~text~~)
        $text = preg_replace('/~~(.*?)~~/', '<del>$1</del>', $text);

        // Inline Code (`code`)
        $text = preg_replace('/`([^`]+)`/', '<code class="bg-light px-1 py-0.5 rounded text-primary">$1</code>', $text);

        // Links: [label](url)
        // Since we html_escaped, brackets and parens remain intact
        $text = preg_replace_callback('/\[(.*?)\]\((.*?)\)/', function($m) {
            $label = $m[1];
            $url = htmlspecialchars_decode($m[2], ENT_QUOTES);

            // Security check url scheme: allow only relative, http, https, mailto, tel
            if (preg_match('/^(javascript:|data:|vbscript:)/i', $url)) {
                return $label;
            }
            $escaped_url = html_escape($url);
            $is_external = preg_match('/^https?:\/\//i', $url);
            $target = $is_external ? ' target="_blank" rel="noopener noreferrer"' : '';
            return '<a href="' . $escaped_url . '" class="text-primary text-decoration-underline fw-semibold"' . $target . '>' . $label . '</a>';
        }, $text);

        return $text;
    }
}

if (!function_exists('_render_markdown_table')) {
    /**
     * Helper to render markdown table into responsive bootstrap table
     */
    function _render_markdown_table($rows) {
        if (empty($rows)) {
            return '';
        }
        $out = "<div class=\"table-responsive my-4\">\n<table class=\"table table-hover table-bordered align-middle rounded-3 overflow-hidden shadow-sm\">\n";
        $is_header = true;

        foreach ($rows as $row) {
            $cells = explode('|', trim($row, '|'));
            if ($is_header) {
                $out .= "  <thead class=\"table-primary text-primary-dark\">\n    <tr>\n";
                foreach ($cells as $cell) {
                    $out .= "      <th scope=\"col\" class=\"fw-bold py-2.5 px-3\">" . _format_inline_markdown(trim($cell)) . "</th>\n";
                }
                $out .= "    </tr>\n  </thead>\n  <tbody>\n";
                $is_header = false;
            } else {
                $out .= "    <tr>\n";
                foreach ($cells as $cell) {
                    $out .= "      <td class=\"py-2 px-3 text-secondary\">" . _format_inline_markdown(trim($cell)) . "</td>\n";
                }
                $out .= "    </tr>\n";
            }
        }

        $out .= "  </tbody>\n</table>\n</div>\n";
        return $out;
    }
}

if (!function_exists('estimate_reading_time')) {
    /**
     * Calculate estimated reading time in minutes
     *
     * @param string $text
     * @param int $wpm
     * @return int
     */
    function estimate_reading_time($text, $wpm = 200) {
        $word_count = str_word_count(strip_tags($text));
        $minutes = ceil($word_count / $wpm);
        return max(1, (int)$minutes);
    }
}

