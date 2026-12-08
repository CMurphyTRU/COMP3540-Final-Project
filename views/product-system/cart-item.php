
<div class="cart-item">
    <img src="../..<?php echo htmlspecialchars($item['image_path'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
         alt="<?php echo htmlspecialchars($item['game_name'], ENT_QUOTES, 'UTF-8'); ?>"
         class="cart-image">

    <div class="cart-info">
        <h2><?php echo htmlspecialchars($item['game_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
    </div>


    <div class="cart-price">
        <p>$<?php echo number_format($item['price'], 2); ?></p>
        <form action="index.php" method="POST">
            <input type="hidden" name="controller" value="Cart">
            <input type="hidden" name="cmd" value="RemoveItem">
            <input type="hidden" name="cart_item_id"
                value="<?php echo (int)$item['cart_item_id']; ?>">

            <button type="submit" class="deleteBtn">
                <svg fill="currentColor" width="800px" height="800px"
                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 6h-3.155a.949.949 0 0 0-.064-.125l-1.7-2.124A1.989 1.989 0 0 0 13.519 3h-3.038a1.987 1.987 0 0 0-1.562.75l-1.7 2.125A.949.949 0 0 0 7.155 6H4a1 1 0 0 0 0 2h1v11a2 2 0 0 0 1.994 2h10.011A2 2 0 0 0 19 19V8h1a1 1 0 0 0 0-2zm-9.519-1h3.038l.8 1H9.681zm6.524 14H7V8h10z"/>
                    <path d="M14 18a1 1 0 0 1-1-1v-7a1 1 0 0 1 2 0v7a1 1 0 0 1-1 1zM10 18a1 1 0 0 1-1-1v-7a1 1 0 0 1 2 0v7a1 1 0 0 1-1 1z"/>
                </svg>
            </button>
        </form>
    </div>
</div>
