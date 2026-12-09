<?php
    $subtotal = 0;

    foreach ($shoppingCart as $item)
    {
        $subtotal += (float)$item['price'];
    }

    $gst = round($subtotal * 0.05, 2);
    $pst = round($subtotal * 0.07, 2);

    $taxes = $gst + $pst;
    $total = $subtotal + $taxes;
?>

<!DOCTYPE html>
<html>
  <head>
    <title>Log in</title>
    
    <link rel="stylesheet" href="./COMP3540-Final-Project/public/CSS/styles.css">

    <?php require_once __DIR__ . '/../miscellaneous/navigation-bar.php'; ?>
  </head>
  <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>
  <body>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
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

        .sunken-box {
            background: rgba(255, 255, 255, 0); 
            box-shadow: inset 0px 3px 6px rgba(0, 0, 0, 0.15), inset 0px -1px 0px rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            padding: 20px;
            margin: 20px;
            height: auto;
        }

        .shoppingCartContainer h1 {
            font-size: 40px;
            margin: 25px;
            color: #F2F3AE;
            font-family: Georgia, serif;
        }

        .shoppingCartContainer hr {
            margin-left: 20px;
            margin-right: 20px;
            border: none;              
            height: 2px;               
            background-color: #F2F3AE;
            opacity: 1; 
        }

        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 100%;
        }


        .cart-item {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
            width: 100%;
            padding: 15px 20px;
            box-sizing: border-box;

            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;

        }



        .cart-image {
            width: 85px;
            height: 115px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .cart-info {
            flex: 1;
            min-width: 0;
        }

        .cart-info h2 {
            font-size: 20px;
            margin: 0 0 10px 0;
            color:#D58936;
        }

        .cart-info p {
            font-size: 15px;
            margin: 0;
            opacity: 0.75;
        }

        .cart-price {
            display: flex;
            flex-direction: row;
            align-items: center;
            
            flex-shrink: 0;
            text-align: right;
            color:#F2F3AE;
            
        }

        .cart-price p {
            font-size: 36px;
            font-weight: bold;
            margin: 0;
        }

        .cart-price img {
            padding: 10px;
            width: 40px;
            height: 40px;
        }

        .cart-price img:hover {
            color: red;
        }

        .totalAndCheckout {
            display: flex;
            flex-direction: column;
            align-items: end;
            margin-right: 40px;
            
        }

        .totalAndCheckout h2 {
            color:#F2F3AE;
            font-weight: bold;
            margin-right: 10px;
            font-size: 40px;
        }

        .totalAndCheckout button {
            background: #D58936;
            color: #F2F3AE; 
            text-transform: uppercase;
            font-weight: bold;
            font-size: 20px;
            border-radius: 8px;
            height: 60px;
            box-shadow: 0 8px 1px #A44200;
            border: none;
            
            margin-bottom: 50px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;  
            font-family: Georgia, serif;
        }

        .totalAndCheckout button:hover
        {
            transform: translateY(-2px);
            box-shadow: 0 10px 1px #A44200;
        }

        .totalAndCheckout button:active
        {
            transform: translateY(6px);
            box-shadow: 0 2px 1px #A44200;
        }

        .purchaseInformation {
            display: flex;
            flex-direction: column;
            align-items: start;
            margin-right: 40px;
            
        }
        .purchaseInformation p {
            color:#D58936;
            font-weight: bold;
            
            font-size: 33px;
        }

        .purchaseInformationContainer {
            display: flex;
            flex-direction: row;
            justify-content: end;
        }

        #RPHR {
            transform: translateY(-50%);
            height: 6px;
            background: #D58936;
            box-shadow: 0 2px 8px rgba(213, 136, 54, 0.49);
            border: none;
            border-radius: 3px;
        }

        .deleteBtn {
            background-color: transparent;
            border: none;
        }

        .deleteBtn svg {
            width: 40px;
            height: 40px;
            margin: 10px;
        }

        .deleteBtn:hover {
            color: red;
            pointer-events: all;
        }

        .deleteBtn:hover svg {
            transform: scale(1.1);
        }

        #emptyCartText {
            font-size: 32px;
            font-weight: bold;
            color:#F2F3AE;
        }

    </style>
      
    <div class="scroll-container">
        <div class="glasscard">
            <div class="shoppingCartContainer">
                <h1>Your cart</h1>
                <hr id="RPHR">
                <div class="sunken-box">
                <?php 
                if (empty($shoppingCart))
                {
                    echo "<p id='emptyCartText'>Your shopping cart is empty.</p>";
                    echo "<style> .purchaseInformation p { display:none } </style>";
                }
                else
                {
                    echo "<style> .purchaseInformation p { display:block } </style>";
                    foreach ($shoppingCart as $item) 
                    {
                        require __DIR__ . '/cart-item.php';
                    }
                }
                ?>
                </div>
                <div class="purchaseInformationContainer">
                    <div class="purchaseInformation">
                        <p>Subtotal: $<?php echo number_format($subtotal, 2); ?></p>
                        <p>GST (5%): $<?php echo number_format($gst, 2); ?></p>
                        <p>PST (7%): $<?php echo number_format($pst, 2); ?></p>
                    </div>
                </div>
                <hr/>
                <div class="totalAndCheckout">
                    <h2>Total: $<?php echo number_format($total, 2); ?></h2>
                    <button type="button" id="checkoutButton" onclick="window.location.href='index.php?controller=Cart&cmd=Payment'">Checkout</button>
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
    </div>
  </body>
</html>