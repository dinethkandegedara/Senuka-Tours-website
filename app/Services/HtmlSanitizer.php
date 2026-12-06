<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Allowed HTML elements for rich travel blog articles.
     *
     * @var array<string, array<string>>
     */
    private const ALLOWED_TAGS = [
        'p' => ['class', 'style'],
        'br' => [],
        'hr' => ['class'],
        'h1' => ['class', 'style', 'id'],
        'h2' => ['class', 'style', 'id'],
        'h3' => ['class', 'style', 'id'],
        'h4' => ['class', 'style', 'id'],
        'h5' => ['class', 'style', 'id'],
        'h6' => ['class', 'style', 'id'],
        'strong' => ['class'],
        'b' => ['class'],
        'em' => ['class'],
        'i' => ['class'],
        'u' => ['class'],
        's' => ['class'],
        'del' => ['class'],
        'sub' => [],
        'sup' => [],
        'blockquote' => ['class', 'cite', 'style'],
        'ul' => ['class', 'style'],
        'ol' => ['class', 'style', 'start', 'type'],
        'li' => ['class', 'style'],
        'a' => ['href', 'title', 'target', 'rel', 'class'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'class', 'loading', 'style'],
        'figure' => ['class', 'style'],
        'figcaption' => ['class', 'style'],
        'table' => ['class', 'style', 'border', 'cellpadding', 'cellspacing'],
        'caption' => ['class', 'style'],
        'colgroup' => ['span'],
        'col' => ['span', 'style', 'width'],
        'thead' => ['class'],
        'tbody' => ['class'],
        'tfoot' => ['class'],
        'tr' => ['class', 'style'],
        'th' => ['class', 'style', 'colspan', 'rowspan', 'scope'],
        'td' => ['class', 'style', 'colspan', 'rowspan'],
        'div' => ['class', 'style'],
        'span' => ['class', 'style'],
        'pre' => ['class'],
        'code' => ['class'],
    ];

    /**
     * Tags whose entire subtree (including text content) must be stripped.
     *
     * @var array<string>
     */
    private const DROP_WITH_CONTENT = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'applet',
        'form',
        'input',
        'button',
        'select',
        'textarea',
        'svg',
        'math',
        'meta',
        'link',
        'base',
        'template',
        'noscript',
    ];

    /**
     * Allowed CSS properties inside inline style attributes.
     *
     * @var array<string>
     */
    private const ALLOWED_STYLE_PROPS = [
        'text-align',
        'width',
        'max-width',
        'height',
        'border-collapse',
        'vertical-align',
        'margin-left',
        'margin-right',
        'float',
    ];

    /**
     * Sanitize rich text HTML safely against XSS while preserving editorial formatting.
     */
    public function sanitize(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="__st_sanitize_root">'
            . $html
            . '</div></body></html>';

        $previousState = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML($wrapped, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $root = $dom->getElementById('__st_sanitize_root');
        if (!$root) {
            return '';
        }

        $this->cleanChildNodes($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private function cleanChildNodes(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);
                continue;
            }

            if ($node instanceof DOMElement) {
                $tag = strtolower($node->tagName);

                if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                    $parent->removeChild($node);
                    continue;
                }

                if (!array_key_exists($tag, self::ALLOWED_TAGS)) {
                    // Unwrap disallowed tag while keeping sanitized child content
                    $this->cleanChildNodes($node);
                    while ($node->firstChild) {
                        $parent->insertBefore($node->firstChild, $node);
                    }
                    $parent->removeChild($node);
                    continue;
                }

                $this->cleanAttributes($node, self::ALLOWED_TAGS[$tag]);
                $this->cleanChildNodes($node);
            }
        }
    }

    /**
     * @param array<string> $allowedAttrs
     */
    private function cleanAttributes(DOMElement $element, array $allowedAttrs): void
    {
        $attrNames = [];
        if ($element->hasAttributes()) {
            foreach ($element->attributes as $attr) {
                $attrNames[] = $attr->name;
            }
        }

        foreach ($attrNames as $attrName) {
            $lower = strtolower($attrName);

            // Always block event handlers or disallowed attributes
            if (str_starts_with($lower, 'on') || !in_array($lower, $allowedAttrs, true)) {
                $element->removeAttribute($attrName);
                continue;
            }

            $value = trim($element->getAttribute($attrName));

            if (in_array($lower, ['href', 'src', 'cite'], true)) {
                if (!$this->isSafeUrl($value, $lower === 'src')) {
                    $element->removeAttribute($attrName);
                }
                continue;
            }

            if ($lower === 'style') {
                $cleanStyle = $this->sanitizeStyle($value);
                if ($cleanStyle === '') {
                    $element->removeAttribute($attrName);
                } else {
                    $element->setAttribute('style', $cleanStyle);
                }
                continue;
            }

            if ($lower === 'target') {
                if (!in_array($value, ['_blank', '_self'], true)) {
                    $element->removeAttribute($attrName);
                }
            }
        }

        if (strtolower($element->tagName) === 'a' && $element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private function isSafeUrl(string $url, bool $isImageSrc): bool
    {
        if ($url === '') {
            return false;
        }

        // Decode entities/whitespace obfuscation before protocol check
        $normalized = preg_replace('/[\x00-\x20]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '';
        $lower = strtolower($normalized);

        if (str_starts_with($lower, 'javascript:') || str_starts_with($lower, 'vbscript:') || str_starts_with($lower, 'data:')) {
            return false;
        }

        // Allow anchor, root-relative, or safe relative asset paths
        if (str_starts_with($lower, '#') || (str_starts_with($lower, '/') && !str_starts_with($lower, '//')) || str_starts_with($lower, 'assets/') || str_starts_with($lower, 'media/')) {
            return true;
        }

        if (!$isImageSrc && (str_starts_with($lower, 'mailto:') || str_starts_with($lower, 'tel:'))) {
            return true;
        }

        return str_starts_with($lower, 'http://') || str_starts_with($lower, 'https://');
    }

    private function sanitizeStyle(string $style): string
    {
        $declarations = explode(';', $style);
        $kept = [];

        foreach ($declarations as $decl) {
            if (!str_contains($decl, ':')) {
                continue;
            }

            [$prop, $val] = explode(':', $decl, 2);
            $prop = strtolower(trim($prop));
            $val = trim($val);

            if (!in_array($prop, self::ALLOWED_STYLE_PROPS, true)) {
                continue;
            }

            $lowerVal = strtolower($val);
            if (
                str_contains($lowerVal, 'expression')
                || str_contains($lowerVal, 'javascript')
                || str_contains($lowerVal, 'url(')
                || str_contains($lowerVal, 'import')
            ) {
                continue;
            }

            if (preg_match('/^[a-zA-Z0-9\s#%.,+-]+$/', $val)) {
                $kept[] = "{$prop}: {$val}";
            }
        }

        return implode('; ', $kept);
    }
}
