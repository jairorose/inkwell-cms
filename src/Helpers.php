<?php

/**
 * Escape a value for safe output in HTML.
 */
function esc(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
