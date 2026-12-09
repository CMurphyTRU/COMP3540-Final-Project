<!DOCTYPE html>
<html>
    <head>
        <title>Gallery Page</title>
        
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
            
            .filter-bar
            {
                display: flex;
                gap: 28px;
                max-width: 1200px;
                margin: 0 auto 30px auto;
                margin-top: 175px;
                border-bottom: 1px solid #69140E;
                background-color: #3C1518;
                border-radius: 10px;
                padding-left: 30px;
                padding-right: 30px;
                box-shadow:
                0 4px 6px rgba(0, 0, 0, 0.25),
                0 12px 24px rgba(0, 0, 0, 0.45),
                0 24px 45px rgba(0, 0, 0, 0.25),
                inset 0 1px 0 rgba(255, 255, 255, 0.12);

            }

            .filter-button
            {
                background: none;
                border: none;
                border-bottom: 2px solid transparent;
                color: #2B1012;
                font-family: Georgia, serif;
                font-size: 15px;
                font-weight: bold;
                letter-spacing: 1px;
                text-transform: uppercase;
                text-shadow: 0 -1px 1px rgba(0, 0, 0, 0.8), 0 1px 1px rgba(242, 243, 174, 0.12);
                padding: 12px 4px;
                cursor: pointer;
                white-space: nowrap;
                transition: color 0.3s ease, text-shadow 0.3s ease;
                margin-bottom: -1px;
            }

            .filter-button:not(.active):hover 
            {
                color: #F2F3AE;

                text-shadow: 0 0 3px #F2F3AE, 0 0 8px rgba(242, 243, 174, 0.8), 0 0 15px rgba(242, 243, 174, 0.5);
            }

            .filter-button.active 
            {
                color: #69140E;
                border-bottom-width: 3px;
                border-bottom-color: #69140E;
                background: linear-gradient(to top, #69140E 0%, transparent 15%);
            }

            .store-grid
            {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                align-content: flex-start;
                gap: 24px;
                margin: 0 auto;
                flex: 1;
                width: 80%;
            }

            .game-card
            {
                flex: 1 1 250px;
                max-width: 300px;
                align-self: flex-start;
                background-color: #1e1e1e;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                cursor: pointer;
                text-decoration: none;
                font-family: Arial, Helvetica, sans-serif;
                margin: 0;
            }

            .game-card:hover
            {
                transform: translateY(-6px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.8);
            }

            .image-container
            {
                position: relative;
                width: 100%;
                aspect-ratio: 3/4;
                background-color: #2a2a2a;
            }

            .image-container img
            {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .price-tag
            {
                position: absolute;
                bottom: 10px;
                right: 10px;
                background-color: rgba(15, 15, 15, 0.9);
                color: #4ade80;
                font-weight: bold;
                font-size: 15px;
                padding: 6px 12px;
                border-radius: 4px;
                border: 1px solid #333;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.8);
            }

            .price-tag.free
            {
                color: #38bdf8;
            }

            .game-info
            {
                color: #F2F3AE;
                padding: 14px;
            }

            .game-title
            {
                font-size: 1.05rem;
                font-weight: 600;
                margin-bottom: 4px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .game-genre 
            {
                font-size: 0.85rem;
                color: #9ca3af;
                height: 2.4em;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        </style>
        <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>
    </head>
    <body>
        <?php
            if (!empty($_SESSION["store_alert"]))
            {
        ?>
                <script>
                    alert("<?php echo $_SESSION["store_alert"]; ?>");
                </script>
        <?php
                unset($_SESSION["store_alert"]);
            }
        ?>
        <nav class="filter-bar">
            <button class="filter-button active" data-filter="all">All Games</button>
            <button class="filter-button" data-filter="rpg">RPG</button>
            <button class="filter-button" data-filter="action">Action</button>
            <button class="filter-button" data-filter="strategy">Strategy</button>
            <button class="filter-button" data-filter="racing">Racing</button>
            <button class="filter-button" data-filter="simulation">Simulation</button>
            <button class="filter-button" data-filter="metroidvania">Metroidvania</button>
        </nav>
        <main class="store-grid" id="game-gird">
            <?php foreach ($browseData as $game): ?>

                <?php include __DIR__ . "/game-card.php"; ?>
            <?php endforeach; ?>
        </main>
        <div style="margin-top: 25px"></div>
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

            const filterButtons = document.querySelectorAll(".filter-button");
            const gameCards = document.querySelectorAll(".game-card");

            filterButtons.forEach(function(button) {
                button.addEventListener("click", function() {
                    const selectedGenre = button.dataset.filter;

                    filterButtons.forEach(function(btn) {
                        btn.classList.remove("active");
                    });

                    button.classList.add("active");

                    gameCards.forEach(function(card) {
                        if (selectedGenre === "all" || selectedGenre === card.dataset.category)
                        {
                            card.style.display = "";
                        }
                        else
                        {
                            card.style.display = "none";
                        }
                    });

                    updateScrollButtons();
                });
            });
            
        </script>
    </body>
</html>