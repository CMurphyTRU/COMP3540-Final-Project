    <!DOCTYPE html>
    <html>
    <head>
        <title>About us</title>
        <link rel="stylesheet" href="../../public/CSS/styles.css">

        <?php require_once '../views/miscellaneous/navigation-bar.php'; ?>
    </head>
    <body>
        <style>

            html, body 
            {
                margin: 0;
                width: 100%;
                min-height: 100%;
            }
            html
            {
                scrollbar-width: none;
            }

            body 
            {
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
            
            .termsAndConditions {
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
                <div class="termsAndConditions">
                    <h1>Terms and Conditions</h1>

                    <h2>Welcome to Cartridge Kings!</h2>

                    Welcome to <b>Cartridge Kings</b>, your destination for digital PC video games. These Terms and Conditions outline the rules and guidelines for using our website and purchasing digital video game codes.

                    By accessing our website, creating an account, or making a purchase, you agree to follow these Terms and Conditions. Please read them carefully before using our services.

                    <h2>1. Account Registration</h2>

                    To access certain features of Cartridge Kings, users may be required to create an account.

                    When registering an account, users agree to:

                    <ul>
                        <li>Provide accurate and up-to-date account information.</li>
                        <li>Keep their login credentials secure and confidential.</li>
                        <li>Take responsibility for activities performed through their account.</li>
                        <li>Notify Cartridge Kings of any suspected unauthorized account activity.</li>
                        <li>Avoid creating accounts for fraudulent or malicious purposes.</li>
                    </ul>
                    

                    Cartridge Kings reserves the right to suspend or restrict accounts that violate these Terms and Conditions, subject to applicable law.

                    <h2>2. Digital Products and Game Codes</h2>

                    Cartridge Kings specializes in selling digital activation codes for PC video games.

                    Unlike physical products, digital game codes are delivered electronically and must be redeemed through their supported gaming platforms.

                    Customers are responsible for reviewing product information before making a purchase, including:

                    <ul>
                        <li>Game title and edition.</li>
                        <li>Supported gaming platform, such as Steam or Epic Games.</li>
                        <li>Regional activation restrictions.</li>
                        <li>Minimum and recommended system requirements.</li>
                        <li>Any additional software or accounts required to activate the game.</li>
                    </ul>
                    

                    Once a digital code has been successfully redeemed, it may be permanently associated with the customer's gaming account.

                    <h2>3. Purchases and Payments</h2>

                    All purchases made through Cartridge Kings are subject to the prices and product information displayed at checkout.

                    By completing a purchase, customers agree to:
                    
                    <ul>
                        <li>Provide accurate payment information.</li>
                        <li>Use a payment method they are authorized to use.</li>
                        <li>Review their order before confirming payment.</li>
                        <li>Pay the displayed purchase price and any applicable taxes or fees.</li>
                    </ul>
                    

                    Cartridge Kings aims to maintain accurate pricing and product availability. However, errors may occasionally occur.

                    If a pricing or availability error affects an order, we may contact the customer to resolve the issue or cancel the order and provide an appropriate refund.

                    <h2>4. Digital Code Delivery</h2>

                    After a successful purchase, customers will receive access to their digital game activation codes.

                    Codes may be delivered through the customer's account purchase history or another delivery method specified during checkout.

                    Customers are responsible for keeping their activation codes secure and redeeming them on the correct gaming platform.

                    If a purchased code is missing, invalid, or does not function as advertised, customers should contact Cartridge Kings for assistance.

                    <h2>5. Refunds and Cancellations</h2>

                    Due to the nature of digital products, refunds and cancellations may be subject to certain restrictions.

                    Refund eligibility may depend on factors such as:
                    
                    <ul>
                        <li>Whether the activation code has already been redeemed.</li>
                        <li>Whether the code is defective or invalid.</li>
                        <li>Whether the purchased product matches its advertised description.</li>
                        <li>Any applicable consumer protection laws.</li>
                    </ul>
                    

                    Customers experiencing problems with their purchases are encouraged to contact customer support.

                    Cartridge Kings will review refund requests individually and provide refunds or other remedies when required by applicable law.

                    <h2>6. Acceptable Website Usage</h2>

                    Customers are expected to use Cartridge Kings responsibly and lawfully.

                    The following activities are prohibited:
                    
                    <ul>
                        <li>Attempting to gain unauthorized access to accounts or website systems.</li>
                        <li>Using stolen or unauthorized payment information.</li>
                        <li>Engaging in fraudulent purchases or transactions.</li>
                        <li>Distributing malicious software through the website.</li>
                        <li>Attempting to disrupt website functionality.</li>
                        <li>Using automated tools to abuse website services.</li>
                    </ul>
                    

                    Violations may result in account restrictions, suspension, or other appropriate action.

                    <h2>7. Intellectual Property</h2>

                    The Cartridge Kings name, website design, branding, and original website content are protected by applicable intellectual property laws.

                    Video game titles, artwork, logos, screenshots, and other materials associated with individual games remain the property of their respective publishers and copyright holders.

                    Purchasing a digital activation code does not transfer ownership of the game's intellectual property.

                    Customers receive access to the game according to the licensing terms established by the relevant publisher or gaming platform.

                    <h2>8. Third-Party Gaming Platforms</h2>

                    Digital game codes sold through Cartridge Kings may require activation through third-party services such as Steam, Epic Games, or other supported platforms.

                    These services operate independently and maintain their own terms of service and privacy policies.

                    Customers are responsible for complying with the requirements of the platform on which their purchased game is activated.

                    Cartridge Kings is not responsible for third-party service interruptions or account restrictions outside our control, except where responsibility is imposed by applicable law.

                    <h2>9. Privacy and Personal Information</h2>

                    Cartridge Kings respects customer privacy and aims to protect personal information collected through our website.

                    Information such as usernames, email addresses, and purchase histories is handled according to our Privacy Policy.

                    Customers are encouraged to review our Privacy Policy to understand how their information is collected, stored, and used.

                    <h2>10. Limitation of Liability</h2>

                    Cartridge Kings aims to provide accurate product information, reliable digital code delivery, and a secure shopping experience.

                    However, occasional technical problems, service interruptions, or third-party platform issues may occur.

                    To the extent permitted by applicable law, Cartridge Kings is not responsible for losses resulting from circumstances outside its reasonable control.

                    Nothing in these Terms and Conditions excludes or limits consumer rights or legal protections that cannot lawfully be waived.

                    <h2>11. Changes to These Terms and Conditions</h2>

                    Cartridge Kings may update these Terms and Conditions to reflect changes in website functionality, business practices, or applicable legal requirements.

                    Updated terms will be published on this page, along with their effective date.

                    Where required, customers will be notified of significant changes.

                    <h2>12. Contact Us</h2>

                    If you have any questions regarding these Terms and Conditions, your account, or a digital game purchase, please contact Cartridge Kings through the contact information provided on our website.

                    We aim to provide a convenient, transparent, and reliable shopping experience for every customer.

                    Thank you for choosing Cartridge Kings as your destination for digital PC gaming.

                    <b>Cartridge Kings — Browse. Buy. Play. Rule the Game.</b>
                </div>
            </div>
            <?php require_once __DIR__ . '/../miscellaneous/footer.php'; ?>
        </div>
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