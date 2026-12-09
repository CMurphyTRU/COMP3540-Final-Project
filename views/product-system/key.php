<!DOCTYPE html>
<html>
  <head>
    <title>My Game Keys</title>

    <link rel="stylesheet" href="/COMP3540-Final-Project/public/CSS/styles.css">

    <?php require_once __DIR__ . '/../miscellaneous/navigation-bar.php'; ?>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #3C1518 center / cover no-repeat fixed;
        }

        html 
        {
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

        .scroll-container {
            position: fixed;

            top: 0px;
            bottom: 0;
            left: 0;
            right: 0;

            overflow-y: auto;
            overflow-x: hidden;

            display: flex;
            flex-direction: column;
            align-items: center;

            padding-top: 150px;
            box-sizing: border-box;

            scrollbar-width: none;
        }

        .glasscard
        {
            position: relative;
            width: 80%;
            height: auto;
            box-sizing: border-box;
            margin: 20px auto;
            flex-shrink: 0;
            background-color: #2a2a2a;
            border-radius: 15px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.63);
            display: flex;
            flex-direction: column;
            padding: 0 30px 20px;
        }

        

        .gameKeyContainer {
            display: flex;
            flex-direction: row;

            align-items: center;
            justify-content: center;

            margin: 50px;
            gap: 20px;
        }

        .keyView {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
        }
        

        .gameKeyContainer label {
            font-size: 36px;
            color: #F2F3AE; 
            font-family: Georgia, serif;
            margin-bottom: 20px;
        
        }

        .gameKeyContainer input {
            width: 100%;
            box-sizing: border-box;
            height: 80px;
            font-size: 40px;
            padding-left: 5px;

            background: rgba(255, 255, 255, 0.4);
            color: #3C1518;

            border: 2px solid rgba(105, 20, 14, 0.2);
            border-radius: 12px;

            outline: none;

            transition: all 0.25s ease;
        }

        .gameKeyContainer input:hover {
            background: rgba(255, 255, 255, 0.55);
            border-color: #a44200;
        }

        .gameKeyContainer input:focus {
            background: rgba(255, 255, 255, 0.7);
            border-color: #a44200;

            box-shadow: 0 0 0 4px rgba(164, 66, 0, 0.15);
        }

        .gameKeyContainer input::placeholder {
            color: rgba(60, 21, 24, 0.55);
            font-size: 40px;
        }

        .viewButton {
            display: flex;
            align-items: center;
            margin-top: 60px;
            
        }

        .showKey
        {
            background: #D58936;
            color: #F2F3AE;

            text-transform: uppercase;
            font-weight: bold;
            font-size: 20px;

            border-radius: 8px;
            height: 60px;

            box-shadow: 0 8px 1px #A44200;
            border: none;

            width: 100px;
            margin-bottom: 5px;

            transition: transform 0.2s ease, box-shadow 0.2s ease;

            cursor: pointer;
            font-family: Georgia, serif;
        }

        .showKey:hover
        {
            transform: translateY(-2px);
            box-shadow: 0 10px 1px #A44200;
        }

        .showKey:active
        {
            transform: translateY(6px);
            box-shadow: 0 2px 1px #A44200;
        }

        .empty-keys {
            color: #D58936;
            font-size: 22px;
            margin: 50px;
        }

    </style>
  </head>
  <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>
  <body>
    <div class="scroll-container">
        <div class="glasscard">
            <?php if (empty($ownedKeys)) { ?>
                <p class="empty-keys">You don't have any game keys yet.</p>
            <?php } else { ?>

                <?php foreach ($ownedKeys as $item) { ?>

                    <div class="gameKeyContainer">

                        <div class="keyView">
                            <label for="gameKey<?php echo $item['key_id']; ?>"> <?php echo htmlspecialchars($item['game_name']); ?></label>
                            <input type="password" class="gameKeyInput" id="gameKey<?php echo $item['key_id']; ?>" value="<?php echo htmlspecialchars($item['key_value']); ?>" readonly>
                        </div>


                        <div class="viewButton">
                            <button type="button" class="showKey">View</button>
                        </div>
                    </div>
                <?php } ?>

            <?php } ?>

        </div>
        <?php require_once __DIR__ . '/../miscellaneous/footer.php'; ?>
    </div>


    <script>
        let gameKeys = document.querySelectorAll(".gameKeyInput");

        let showButtons = document.querySelectorAll(".showKey");

        for (let i = 0; i < showButtons.length; i++)
        {
            let gameKey = gameKeys[i];
            let showKey = showButtons[i];

            showKey.addEventListener("click", function()
            {
                if (gameKey.type === "password")
                {
                    gameKey.type = "text";
                    showKey.textContent = "Hide";
                }
                else
                {
                    gameKey.type = "password";
                    showKey.textContent = "View";
                }
            });
        }
    </script>

    <button id="scroll-up" class="scroll-arrow">↑</button>
    <button id="scroll-down" class="scroll-arrow">↓</button>

    <script>
        var scrollContainer = document.querySelector(".scroll-container");

        var upButton = document.getElementById("scroll-up");
        var downButton = document.getElementById("scroll-down");

        function updateScrollButtons()
        {
            var scrollPosition = scrollContainer.scrollTop;
            var containerHeight = scrollContainer.scrollHeight;
            var visibleHeight = scrollContainer.clientHeight;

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

        scrollContainer.addEventListener("scroll", updateScrollButtons);

        window.addEventListener("resize", updateScrollButtons);

        upButton.addEventListener("click", function()
        {
            scrollContainer.scrollTo(0, 0);
        });

        downButton.addEventListener("click", function()
        {
            scrollContainer.scrollTo(0, scrollContainer.scrollHeight);
        });

        updateScrollButtons();
    </script>
  </body>
</html>