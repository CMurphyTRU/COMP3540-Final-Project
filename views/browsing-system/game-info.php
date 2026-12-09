<!DOCTYPE html>
<html>
    <head>
        <title>Game Page</title>
        <?php require_once __DIR__ . '/../miscellaneous/navigation-bar.php'; ?>
        <style>
            html
            {
                /*https://www.w3schools.com/cssref/pr_background-attachment.php*/
                /*background-attachment: scroll|fixed|local|initial|inherit;*/
                
                background-color: rgb(90, 21, 24);
                scrollbar-width: none;
            }

            .scroll-arrow 
            {
                position: fixed;
                right: 25px;
                z-index: 1000;
                width: 45px;
                height: 45px;
                border: 2px solid #D58936;
                border-radius: 50%;
                background: #3C1518;
                color: #F2F3AE;
                font-size: 25px;
                cursor: pointer;
                display: none;
            }

            #scroll-up 
            {
                top: 170px;
            }

            #scroll-down 
            {
                bottom: 20px;
            }

            html, body 
            {
                min-height: 100%;
                margin: 0;
            }

            body 
            {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .page-container
            {
                max-width: 1200px;
                margin: 170px auto 40px auto;
                display: flex;
                flex-direction: column;
                gap: 20px;
                padding: 0 20px;
                flex: 1;
                width: 100%;
                box-sizing: border-box;
            }

            .banner
            {
                position: relative;
                background-color: #2a2a2a;
                border-radius: 15px;
                width: 100%;
                height: 350px;
                overflow: hidden;
                display: flex;
                align-items: flex-end;
            }

            .banner img
            {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                z-index: 1;
            }

            .banner-text
            {
                display: flex;
                flex-direction: column;
                padding: 20px;
                z-index: 2;
                text-shadow: 0 3px 3px rgba(0, 0, 0, 0.8), 0 1px 1px rgba(242, 243, 174, 0.12);
                font-family: Georgia, serif;
            }

            .category-tag   
            {
                background-color: #69140E;  
                color: #F2F3AE;
                border-radius: 20px;
                width: fit-content;
                padding: 3px 5px;
                text-transform: uppercase;
                font-weight: bold;
            }

            .game-name
            {
                margin-top: 0px;
                margin-bottom: 2px;
                color: #F2F3AE;
                font-weight: bold;
                text-transform: uppercase;
                font-size: 50px;
            }

            .info-pay-container
            {
                display: flex;
                flex-direction: row;
                gap: 20px;
                align-items: stretch;
            }

            .information
            {
                background-color: #2a2a2a;
                border-radius: 15px;
                padding: 20px;
                flex: 2;
            }

            .information h2
            {
                color: #F2F3AE; 
                font-family: Georgia, serif;
            }

            .game-description
            {   
                color: #e9e9e9;
                font-family: Arial, Helvetica, sans-serif;
            }

            .border-bar
            {
                height: 5px;
                border: none;
                border-radius: 2px;
                background: linear-gradient(90deg, #A44200 15%, #D58936 40%, #D58936 60%, #A44200 85%);
                box-shadow: 0 2px 8px rgba(213, 136, 54, 0.49);
                margin: 20px 0;
            }

            .screenshot-container
            {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                justify-content: flex-start;
                width: 100%;
            }

            .screenshot
            {
                background-color: #1a1a1a;
                border-radius: 15px;
                flex: 0 0 calc((100% - 24px) / 3);
                aspect-ratio: 11 / 6;
                overflow: hidden;
                box-shadow: 0 4px 1px #A44200;
            }

            .screenshot img
            {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .payment-container
            {
                display: flex;
                flex-direction: column;
                flex: 1;
            }

            .payment 
            {
                background-color: #2a2a2a;
                border-radius: 15px;
                padding: 20px;
                display: flex;
                flex-direction: column;
                flex: 1;
            }

            .price
            {
                color: #4ade80;
                font-family: Arial, Helvetica, sans-serif;
            }

            .add-to-cart-button
            {
                background: #D58936;
                color: #F2F3AE; 
                text-transform: uppercase;
                font-weight: bold;
                font-size: 20px;
                border-radius: 8px;
                height: 40px;
                box-shadow: 0 8px 1px #A44200;
                border: none;
                margin-bottom: 30px;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                cursor: pointer;  
                font-family: Georgia, serif;
            }

            .add-to-cart-button:not(:disabled):hover
            {
                transform: translateY(-2px);
                box-shadow: 0 10px 1px #A44200;
            }

            .add-to-cart-button:not(:disabled):active
            {
                transform: translateY(6px);
                box-shadow: 0 2px 1px #A44200;
            }

            .add-to-cart-button:disabled
            {
                background: #777777;
                color: #dddddd;
                box-shadow: 0 8px 1px #555555;
                cursor: not-allowed;
                opacity: 0.8;
            }

            .platform-title, .release-title, .delivery-title
            {
                display: inline-block;
                width: 100px;
                font-size: 20px;
                color: #D58936;
                margin-bottom: 3px;
                font-family: Arial, Helvetica, sans-serif;
            }

            .platform, .release, .delivery
            {
                color: #e9e9e9;
                padding-left: 15px;
                font-family: Arial, Helvetica, sans-serif;
            }

            .banner, .information, .payment
            {
                background-color: #2a2a2a;
                border-radius: 15px;
                box-shadow: 0 10px 24px rgba(0, 0, 0, 0.63);
            }
        </style>
        
        <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>
    </head>
    <body>
        <div class="page-container">
            <div class="banner">
                <img src="../..<?php
                        if (!empty($gameData['image_path'])) {
                            echo htmlspecialchars($gameData['image_path']);
                        } else {
                            echo '../../public/images/placeholder.jpg'; } ?>" alt="Game Banner">
                <div class="banner-text">
                    <span class="category-tag"><?php echo htmlspecialchars($gameData['genre'] ?? ''); ?></span>
                    <h1 class="game-name"><?php echo htmlspecialchars($gameData['game_name']); ?></h1>
                </div>
            </div>
            <div class="info-pay-container">
                <div class="information">
                    <h2>About this game</h2>
                    <span class="game-description">
                        <?php
                            if (!empty($gameData['full_description'])) {
                                echo nl2br(htmlspecialchars($gameData['full_description'])); //https://www.w3schools.com/php/func_string_nl2br.asp
                            } else {
                                echo htmlspecialchars($gameData['short_description'] ?? ''); }?>
                    </span>
                    <hr class="border-bar">
                    <h2>Screenshots</h2>
                    <div class="screenshot-container">
                        <?php if (!empty($gameScreenshots)) { ?>
                            <?php foreach ($gameScreenshots as $screenshot) { ?>
                                <div class="screenshot">
                                    <img src="../..<?php echo htmlspecialchars($screenshot['image_path']); ?>" alt="Game Screenshot">
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <p class="game-description">No screenshots available.</p>
                        <?php } ?>
                    </div>
                </div>
                <div class="payment-container">
                    <div class="payment">
                        <h1 class="price">
                            <?php
                                if ($gameData['price'] !== null) {
                                    echo "$" . number_format($gameData['price'], 2);
                                } else {
                                    echo "Price unavailable"; }?>
                        </h1>
                        <?php if ($gameData['price'] !== null) { ?>
                            <?php if ((int)$gameData['available_keys'] > 0) { ?>
                                <form action="index.php?controller=Product&cmd=AddToCart" method="POST">
                                    <input type="hidden" name="game_id" value="<?php echo (int)$gameData['game_id']; ?>">
                                    <button type="submit" class="add-to-cart-button">Add to Cart</button>
                                </form>
                            <?php } else { ?>
                                <button type="button" class="add-to-cart-button" disabled>NO MORE KEYS</button>
                            <?php } ?>
                        <?php } else { ?>
                            <button type="button" class="add-to-cart-button" disabled>Unavailable</button>
                        <?php } ?>
                        <?php if (!empty($cartError)) { ?>
                            <p class="game-description"><?php echo htmlspecialchars($cartError); ?></p>
                        <?php } ?>
                        <div>
                            <span class="platform-title">Platform</span>
                            <span class="platform"><?php echo htmlspecialchars($gameData['platform'] ?? 'Not specified'); ?></span>
                        </div>
                        <div>
                            <span class="release-title">Released</span>
                            <span class="release"><?php echo htmlspecialchars($gameData['release_date'] ?? 'Not specified'); ?></span>
                        </div>
                        <div>
                            <span class="delivery-title">Delivery</span>
                            <span class="delivery"><?php echo htmlspecialchars($gameData['delivery'] ?? 'Not specified'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../miscellaneous/footer.php'; ?>
        <button id="scroll-up" class="scroll-arrow">↑</button>
        <button id="scroll-down" class="scroll-arrow">↓</button>

        <script>
            var scrollContainer = document.querySelector(".scroll-container");

            if (!scrollContainer)
            {
                scrollContainer = document.querySelector(".confirmation-section");
            }

            var upButton = document.getElementById("scroll-up");
            var downButton = document.getElementById("scroll-down");

            function updateScrollButtons()
            {
                var scrollPosition;
                var containerHeight;
                var visibleHeight;

                if (scrollContainer)
                {
                    scrollPosition = scrollContainer.scrollTop;
                    containerHeight = scrollContainer.scrollHeight;
                    visibleHeight = scrollContainer.clientHeight;
                }
                else
                {
                    scrollPosition = window.scrollY;
                    containerHeight = document.documentElement.scrollHeight;
                    visibleHeight = window.innerHeight;
                }

                if (scrollPosition > 0)
                {
                    upButton.style.display = "block";
                }
                else
                {
                    upButton.style.display = "none";
                }

                if (scrollPosition + visibleHeight < containerHeight - 5)
                {
                    downButton.style.display = "block";
                }
                else
                {
                    downButton.style.display = "none";
                }
            }

            if (scrollContainer)
            {
                scrollContainer.addEventListener("scroll", updateScrollButtons);
            }
            else
            {
                window.addEventListener("scroll", updateScrollButtons);
            }

            window.addEventListener("resize", updateScrollButtons);

            upButton.addEventListener("click", function()
            {
                if (scrollContainer)
                {
                    scrollContainer.scrollTo(0, 0);
                }
                else
                {
                    window.scrollTo(0, 0);
                }
            });

            downButton.addEventListener("click", function()
            {
                if (scrollContainer)
                {
                    scrollContainer.scrollTo(0, scrollContainer.scrollHeight);
                }
                else
                {
                    window.scrollTo(0, document.documentElement.scrollHeight);
                }
            });

            updateScrollButtons();
        </script>
    </body>
</html>