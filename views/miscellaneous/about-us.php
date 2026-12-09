<!DOCTYPE html>
<html>
  <head>
    <title>About us</title>
    
    <link rel="stylesheet" href="../../public/CSS/styles.css">

    <?php require_once 'navigation-bar.php'; ?>
  </head>
  <body>
      <style>

      body {
            font-size: 36px;
            color: #F2F3AE; 
            background-color: rgb(90, 21, 24);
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

        html
        {
            scrollbar-width: none;
        }

        html, body 
        {
            margin: 0;
            width: 100%;
            min-height: 100%;
        }

        .scroll-container 
        {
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

        .glasscard h2 {
            font-family: Georgia, serif;
            color:#D58936;
        }

        .glasscard h1 {
            font-family: Georgia, serif;
            color:#D58936;
        }

        #aboutusParagraph {
          margin: 30px 30px;
          font-size: 20px;
          font-family: Arial, Helvetica, sans-serif;
          color: #F2F3AE;
      }

      </style>
      <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>
      <div class="scroll-container">
        <div class="glasscard">
            <div id="aboutusParagraph"><h1>About Us</h1>

                <h2>Welcome to Cartridge Kings!</h2>

                At <b>Cartridge Kings</b>, we believe that great games should be just a few clicks away. We're an online digital video game store dedicated to making purchasing your favorite PC games simple, convenient, and affordable.

                Whether you're exploring massive open worlds, competing in fast-paced multiplayer matches, or discovering your next favorite indie game, Cartridge Kings is here to help you find your next adventure.

                <h2>What We Do</h2>

                Cartridge Kings specializes in selling **digital video game codes** for PC gamers. Instead of purchasing physical copies, our customers can browse our selection of games, purchase their favorites, and receive digital activation codes to redeem on supported gaming platforms.

                Our online store features a wide variety of games across different genres, from action and adventure to strategy, simulation, and role-playing games. Each game has its own dedicated page featuring descriptions, screenshots, and other important information to help customers make informed purchasing decisions.

                <h2>Why Choose Cartridge Kings?</h2>

                <ul>
                    <li><b>Instant Digital Convenience:</b> No physical discs, shipping, or waiting for deliveries. Purchase your games online and access your digital codes.<br></li>
                    <li><b>Wide Game Selection:</b> Explore popular releases, timeless classics, and hidden indie gems across multiple genres.<br></li>
                    <li><b>Simple Shopping Experience:</b> Our easy-to-use website makes browsing, searching, and purchasing games straightforward.<br></li>
                    <li><b>Secure Checkout:</b> We aim to provide a safe and reliable shopping experience while protecting customer information.<br></li>
                    <li><b>Purchase History:</b> Registered users can manage their accounts and review their previous game purchases in one convenient location.<br></li>
                </ul>
                

                <h2>Our Mission</h2>

                Our mission is to make digital PC gaming more accessible by providing a straightforward and enjoyable online shopping experience. We want gamers to spend less time searching for games and more time playing them.

                At Cartridge Kings, gaming is more than just entertainment. It's about discovering new worlds, overcoming challenges, and creating memorable experiences.

                <h2>Your Next Adventure Starts Here</h2>

                Whether you're a casual player or a dedicated gaming enthusiast, Cartridge Kings is your destination for digital PC games.

                <b>Browse. Buy. Play. Rule the Game.</b>
                
            </div>
            
        </div>
        <?php require_once __DIR__ . '/../miscellaneous/footer.php'; ?>
      </div>
    
    

    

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