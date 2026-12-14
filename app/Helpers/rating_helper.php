<?php

/**
 * Map a review rating (0–10) to a colour tier.
 *
 * @param int|float|string|null $rating
 *
 * @return string 'high', 'mid' or 'low'
 */
function rating_tier($rating): string
{
    $rating = (float) $rating;

    if ($rating >= 10) {
        return 'highest';
    }

    if ($rating >= 7) {
        return 'high';
    }

    if ($rating >= 5) {
        return 'mid';
    }

    return 'low';
}

/**
 * Map a review rating (0–10) to its album verdict.
 *
 * @param int|float|string|null $rating
 *
 * @return string The verdict label, e.g. 'Masterpiece', 'Amazing', 'Good'.
 */
function verdict_for_rating($rating): string
{
    $rating = (float) $rating;

    if ($rating >= 10) {
        return 'Masterpiece';
    }

    if ($rating >= 8) {
        return 'Amazing';
    }

    if ($rating >= 7) {
        return 'Good';
    }

    if ($rating >= 6) {
        return 'Decent';
    }

    if ($rating >= 5) {
        return 'OK';
    }

    if ($rating >= 1) {
        return 'Poor';
    }

    return 'Bad';
}
