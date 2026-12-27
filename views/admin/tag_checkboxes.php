<?php $selectedTagIds = $selectedTagIds ?? []; ?>

<div class="panel box">
    <h2>Tags</h2>

    <?php if (empty($tags)): ?>
        <p>No tags yet. <a class="link" href="index.php?action=tag_create">Create the first tag</a>.</p>
    <?php else: ?>
        <div class="tag-picker">
            <?php foreach ($tags as $tag): ?>
                <label class="tag-option">
                    <input type="checkbox" name="tags[]" value="<?= esc($tag['id']) ?>"<?= in_array($tag['id'], $selectedTagIds) ? ' checked' : '' ?>>
                    <span><?= esc($tag['name']) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <a class="link" href="index.php?action=tag_index">Manage tags</a>
</div>