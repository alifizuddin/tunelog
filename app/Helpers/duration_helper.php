<?php

/**
 * Format a duration in milliseconds for display.
 *
 * @param int|float|string|null $ms         Duration in milliseconds.
 * @param bool                  $showHours  Include an hours segment when the value is an hour or longer.
 *
 * @return string e.g. "3:42", "48:15" or "1:05:48" (hours mode), or "–" when empty.
 */
function format_duration_ms($ms, bool $showHours = false): string
{
    $ms = (int) $ms;

    if ($ms <= 0) {
        return '–';
    }

    $totalSeconds = (int) round($ms / 1000);
    $hours        = intdiv($totalSeconds, 3600);
    $seconds      = $totalSeconds % 60;

    if ($showHours && $hours > 0) {
        $minutes = intdiv($totalSeconds % 3600, 60);

        return sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
    }

    $minutes = intdiv($totalSeconds, 60);

    return sprintf('%d:%02d', $minutes, $seconds);
}
