<?php

/**
 * Rich text helpers for admin-authored content.
 *
 * Content is stored as sanitized HTML. Legacy plain-text content is still
 * rendered safely with escaped line breaks.
 */
function rich_text_plain(string $content = ''): string
{
    $text = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", $text);
    $text = preg_replace('/<\/(p|div|li|blockquote|h[1-6]|pre)>/i', "\n", $text);
    $text = strip_tags($text);
    $text = str_replace(["\r\n", "\r"], "\n", $text);
    $text = preg_replace("/[ \t]+/", ' ', $text);
    $text = preg_replace("/\n{3,}/", "\n\n", trim($text));

    return trim((string) $text);
}

function rich_text_has_content(string $content = ''): bool
{
    return rich_text_plain($content) !== '';
}

function rich_text_sanitize(string $content = ''): string
{
    $content = trim($content);

    if ($content === '') {
        return '';
    }

    $allowedTags = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
        'ul', 'ol', 'li', 'blockquote', 'h2', 'h3', 'h4',
        'a', 'pre', 'code', 'hr',
    ];

    $dropContentTags = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'textarea'];

    $allowedAttributes = [
        'a' => ['href', 'title', 'target', 'rel'],
    ];

    $previous = libxml_use_internal_errors(true);

    $document = new DOMDocument('1.0', 'UTF-8');
    $wrapper = '<div id="rich-text-root">' . $content . '</div>';
    $document->loadHTML('<?xml encoding="utf-8" ?>' . $wrapper, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

    $root = $document->getElementById('rich-text-root');

    if (! $root instanceof DOMElement) {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return '';
    }

    sanitize_rich_text_node($root, $allowedTags, $dropContentTags, $allowedAttributes);

    $html = '';
    foreach (iterator_to_array($root->childNodes) as $child) {
        $html .= $document->saveHTML($child);
    }

    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $html = preg_replace('/^(<p>(?:\s|&nbsp;|<br\s*\/?>)*<\/p>)+/i', '', $html);
    $html = preg_replace('/(<p>(?:\s|&nbsp;|<br\s*\/?>)*<\/p>)+$/i', '', $html);
    $html = trim((string) $html);

    return rich_text_has_content($html) ? $html : '';
}

function sanitize_rich_text_node(DOMNode $node, array $allowedTags, array $dropContentTags, array $allowedAttributes): void
{
    if ($node->hasChildNodes()) {
        foreach (iterator_to_array($node->childNodes) as $child) {
            sanitize_rich_text_node($child, $allowedTags, $dropContentTags, $allowedAttributes);
        }
    }

    if (! $node instanceof DOMElement) {
        return;
    }

    $tag = strtolower($node->tagName);

    if ($tag === 'div' && $node->getAttribute('id') === 'rich-text-root') {
        return;
    }

    if (in_array($tag, $dropContentTags, true)) {
        $node->parentNode?->removeChild($node);
        return;
    }

    if (! in_array($tag, $allowedTags, true)) {
        unwrap_rich_text_node($node);
        return;
    }

    $allowed = $allowedAttributes[$tag] ?? [];

    foreach (iterator_to_array($node->attributes) as $attribute) {
        $name = strtolower($attribute->name);

        if (! in_array($name, $allowed, true)) {
            $node->removeAttribute($attribute->name);
            continue;
        }

        if ($tag === 'a' && $name === 'href') {
            $href = trim($attribute->value);
            $safe = preg_match('#^(https?:|mailto:|/|\#)#i', $href) === 1
                && preg_match('#^(javascript|data|vbscript):#i', $href) !== 1;

            if (! $safe) {
                $node->removeAttribute($attribute->name);
                continue;
            }

            $node->setAttribute('href', $href);
        }

        if ($tag === 'a' && $name === 'target') {
            $target = trim($attribute->value);
            if ($target !== '_blank') {
                $node->removeAttribute('target');
            }
        }

        if ($tag === 'a' && $name === 'rel') {
            $rel = trim($attribute->value);
            $node->setAttribute('rel', $rel !== '' ? $rel : 'noopener noreferrer');
        }
    }

    if ($tag === 'a' && $node->hasAttribute('target') && $node->getAttribute('target') === '_blank') {
        $rel = trim((string) $node->getAttribute('rel'));
        $parts = preg_split('/\s+/', $rel, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $parts = array_values(array_unique(array_merge($parts, ['noopener', 'noreferrer'])));
        $node->setAttribute('rel', implode(' ', $parts));
    }
}

function unwrap_rich_text_node(DOMElement $node): void
{
    $parent = $node->parentNode;

    if (! $parent) {
        return;
    }

    while ($node->firstChild) {
        $parent->insertBefore($node->firstChild, $node);
    }

    $parent->removeChild($node);
}

function render_rich_text(string $content = ''): string
{
    $content = trim($content);

    if ($content === '') {
        return '';
    }

    $looksLikeHtml = preg_match('/<\/?[a-z][\s\S]*>/i', $content) === 1;

    if ($looksLikeHtml) {
        $sanitized = rich_text_sanitize($content);

        if ($sanitized !== '') {
            return $sanitized;
        }
    }

    $escaped = htmlspecialchars($content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    return '<p>' . nl2br($escaped) . '</p>';
}
