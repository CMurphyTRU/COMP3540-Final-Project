<a href="index.php?controller=Product&cmd=GameInfo&id=<?php echo (int)$game['game_id']; ?>"
   class="game-card"
   data-category="<?= htmlspecialchars(strtolower(trim($game['genre'] ?? ''))) ?>">

    <div class="image-container">

        <img src="../..<?= htmlspecialchars($game['image_path'] ?? '../../public/images/placeholder.jpg') ?>"
             alt="<?= htmlspecialchars($game['game_name']) ?>">

        <span class="price-tag">
            <?= $game['price'] !== null
                ? '$' . number_format($game['price'], 2)
                : 'Price unavailable' ?>
        </span>

    </div>

    <div class="game-info">

        <h2 class="game-title">
            <?= htmlspecialchars($game['game_name']) ?>
        </h2>

        <p class="game-genre">
            <?= htmlspecialchars($game['short_description'] ?? '') ?>
        </p>

    </div>

</a>