<?php
/**
 * Shared tracklist panel.
 *
 * Expected data:
 * - $tracks (array)          Track rows from TrackModel::getByAlbum().
 * - $totalDurationMs (int)   Optional pre-calculated total runtime.
 */
if (empty($tracks)) {
    return;
}

$totalDurationMs = $totalDurationMs ?? array_sum(array_map(
    static fn ($track) => (int) ($track['duration_ms'] ?? 0),
    $tracks
));

$totalDurationLabel = $totalDurationMs > 0
    ? ' · ' . format_duration_ms($totalDurationMs, true)
    : '';
?>
<aside class="review-tracklist-panel" aria-label="Tracklist">
    <div class="tracklist-header">
        <h3 class="tracklist-title">Tracklist</h3>
        <span class="tracklist-count">
            <?= count($tracks) ?> <?= count($tracks) === 1 ? 'Track' : 'Tracks' ?><?= esc($totalDurationLabel) ?>
        </span>
    </div>

    <ol class="review-tracklist-items">
        <?php foreach ($tracks as $track): ?>
            <li class="review-tracklist-item">
                <div class="review-track-main">
                    <span class="review-track-number"><?= str_pad((string) (int) $track['track_number'], 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="review-track-name"><?= esc($track['name']) ?></span>
                </div>
                <div class="review-track-meta">
                    <span class="review-track-duration">
                        <?= format_duration_ms($track['duration_ms'] ?? 0) ?>
                    </span>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</aside>
