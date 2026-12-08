<div class="purchase-card">
    <div class="gameInfo">
        <?php if (!empty($purchase['image'])) { ?>
            <img src="../..<?php echo htmlspecialchars($purchase['image']); ?>" alt="Game Cover">
        <?php } ?>
        
        <div class="purchase-info">
            <h2><?php echo htmlspecialchars($purchase['title']); ?></h2>
            <p>Digital Key Owned</p>
        </div>
    </div>
    
    <div class="viewCodeButton">
        <a href="index.php?controller=User&cmd=Key&game_id=<?php echo (int)$purchase['game_id']; ?>">View Code</a>
    </div>
</div>