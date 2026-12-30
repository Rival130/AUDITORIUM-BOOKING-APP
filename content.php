<?php

function app_sanitize_rich_text(string $html): string
{
    if (!class_exists(DOMDocument::class)) {
        return nl2br(htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }

    $previousErrors = libxml_use_internal_errors(true);
    $document = new DOMDocument('1.0', 'UTF-8');
    $document->loadHTML(
        '<?xml encoding="UTF-8"><!DOCTYPE html><html><body><div id="app-rich-root">' . $html . '</div></body></html>',
        LIBXML_NONET
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previousErrors);

    $root = (new DOMXPath($document))->query('//*[@id="app-rich-root"]')->item(0);
    if (!$root instanceof DOMElement) {
        return nl2br(htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }

    app_sanitize_rich_children($root);
    $safeHtml = '';
    foreach ($root->childNodes as $child) {
        $safeHtml .= $document->saveHTML($child);
    }
    return $safeHtml;
}

function app_sanitize_rich_children(DOMNode $parent): void
{
    $allowed = ['a', 'blockquote', 'br', 'code', 'em', 'h2', 'h3', 'h4', 'hr', 'i', 'li', 'ol', 'p', 'pre', 'strong', 'u', 'ul'];
    $blocked = ['audio', 'embed', 'iframe', 'object', 'script', 'style', 'svg', 'template', 'video'];
    $children = [];
    foreach ($parent->childNodes as $child) {
        $children[] = $child;
    }

    foreach ($children as $child) {
        if ($child instanceof DOMComment) {
            $parent->removeChild($child);
            continue;
        }
        if (!$child instanceof DOMElement) {
            continue;
        }

        $tag = strtolower($child->tagName);
        if (in_array($tag, $blocked, true)) {
            $parent->removeChild($child);
            continue;
        }

        app_sanitize_rich_children($child);
        if (!in_array($tag, $allowed, true)) {
            while ($child->firstChild) {
                $parent->insertBefore($child->firstChild, $child);
            }
            $parent->removeChild($child);
            continue;
        }

        $href = $tag === 'a' && $child->hasAttribute('href')
            ? trim($child->getAttribute('href'))
            : '';
        while ($child->attributes->length > 0) {
            $child->removeAttributeNode($child->attributes->item(0));
        }
        if ($href !== '' && app_is_safe_rich_link($href)) {
            $child->setAttribute('href', $href);
        }
    }
}

function app_is_safe_rich_link(string $href): bool
{
    $scheme = strtolower((string)parse_url($href, PHP_URL_SCHEME));
    if (in_array($scheme, ['http', 'https', 'mailto'], true)) {
        return true;
    }
    return $scheme === '' && ($href[0] === '#' || ($href[0] === '/' && !str_starts_with($href, '//')));
}

function app_rich_text_excerpt(string $html, int $limit = 220): string
{
    $text = app_rich_text_plain($html);
    if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $limit) {
        return mb_substr($text, 0, $limit, 'UTF-8') . '…';
    }
    return strlen($text) > $limit ? substr($text, 0, $limit) . '...' : $text;
}

function app_rich_text_has_more(string $html, int $limit = 220): bool
{
    $text = app_rich_text_plain($html);
    return function_exists('mb_strlen')
        ? mb_strlen($text, 'UTF-8') > $limit
        : strlen($text) > $limit;
}

function app_rich_text_plain(string $html): string
{
    $text = html_entity_decode(strip_tags(app_sanitize_rich_text($html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
}
