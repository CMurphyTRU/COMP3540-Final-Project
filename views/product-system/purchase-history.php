<!DOCTYPE html>
<html>
  <head>
    <title>Log in</title>
    
    <link rel="stylesheet" href="/COMP3540-Final-Project/public/CSS/styles.css">

    <?php require_once __DIR__ . '/../miscellaneous/navigation-bar.php'; ?>
  </head>
  <body>
      <style>
        body {
            background-image: url('/COMP3540-Final-Project/public/images/bg-10-crowns.svg');
            background-repeat: no-repeat;
            background-size: cover;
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

        .glasscard
        {
            /* From https://css.glass */
            position: relative;
            width: 80%;
            height: auto;
            box-sizing: border-box;

            margin: 20px auto;
            flex-shrink: 0;

            background: rgba(255, 255, 255, 0);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 1);

            backdrop-filter: blur(13.6px);
            -webkit-backdrop-filter: blur(13.6px);
        }

        .sunken-box {
            background: rgba(255, 255, 255, 0); 
            box-shadow: inset 0px 3px 6px rgba(0, 0, 0, 0.15), inset 0px -1px 0px rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            padding: 20px;
            margin: 20px;
            height: auto;
        }

        

        .recentPurchases {
            margin: 30px 25px;
        }

        .recentPurchases h1 {
            font-size: 48px;
            color: #A44200;
            margin: 0 0 20px 0;
            padding-bottom: 12px;
            
        }

        .purchase-card {
            display: flex;
            align-items: center;
            gap: 25px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .purchase-card img {
            width: 100px;
            height: 140px;
            object-fit: cover;
            border-radius: 5px;
        }

        .purchase-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .purchase-info h2 {
            margin: 0;
            font-size: 24px;
            color:#F2F3AE;
        }

        .purchase-info p {
            margin: 0;
            font-size: 18px;
            color:#D58936;
        }

        .scroll-container {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;

            width: 100%;
            box-sizing: border-box;

            overflow-y: auto;
            overflow-x: hidden;

            display: flex;
            flex-direction: column;
            align-items: center;

            padding-top: 150px;
            scrollbar-width: none;
            
        }

        .viewCodeButton {
            margin-left: auto;
        }

        .viewCodeButton button {
            background: #D58936;
            color: #F2F3AE; 
            text-transform: uppercase;
            font-weight: bold;
            font-size: 20px;
            border-radius: 8px;
            height: 60px;
            box-shadow: 0 8px 1px #A44200;
            border: none;
            width: 100%;
            margin-bottom: 5px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;  
            font-family: Georgia, serif;
        }

        .viewCodeButton button:hover
        {
            transform: translateY(-2px);
            box-shadow: 0 10px 1px #A44200;
        }

        .viewCodeButton button:active
        {
            transform: translateY(6px);
            box-shadow: 0 2px 1px #A44200;
        }

        #RPHR {
            transform: translateY(-50%);
            height: 6px;
            background: #D58936;
            box-shadow: 0 2px 8px rgba(213, 136, 54, 0.49);
            border: none;
            border-radius: 3px;
        }

        
        

        
      </style>
      
      <div class="scroll-container">
        <div class="glasscard">
            <div class="purchaseHistoryContainer">
                <div class="recentPurchases">
                        <div class="RPHeader">
                            <h1>Your Game Library</h1>
                            <hr id="RPHR">
                        </div>
                        
                        <div class="sunken-box">
                            <?php
                            foreach ($purchases as $purchase) {
                                require __DIR__ . '/../account-system/purchaseCard.php';
                            }
                            ?>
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