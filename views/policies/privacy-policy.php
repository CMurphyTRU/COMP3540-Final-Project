<!DOCTYPE html>
<html>
  <head>
    <title>About us</title>
    
    <link rel="stylesheet" href="../../public/CSS/styles.css">

    <?php require_once '../views/miscellaneous/navigation-bar.php'; ?>
  </head>
  <body>
      <style>
        html
        {
            scroll-behavior: smooth;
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

      body {
            font-size: 36px;
            color: #F2F3AE; 
            background-color: rgb(90, 21, 24);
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
            top: auto;
            margin: 20px 0;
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

        .privacyPolicy {
            margin: 30px 30px;
            font-size: 20px;
            color: #F2F3AE;
            font-family: Arial, Helvetica, sans-serif;

        }
      </style>
        <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>
      <div class="scroll-container">
        <div class="glasscard">
            <div class="privacyPolicy">
                <h1>Privacy Policy</h1>

                <h2>Welcome to Cartridge Kings!</h2>

                At <b>Cartridge Kings</b>, we value your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, store, and protect information when you visit our website, create an account, or purchase digital video game codes.

                By using our website, you acknowledge the data practices described in this policy.

                <h2>Information We Collect</h2>

                When using Cartridge Kings, we may collect certain information to provide a convenient and reliable shopping experience.

                This information may include:
                
                <ul>
                    <li><b>Account Information:</b> Your username, email address, and securely stored password.</li>
                    <li><b>Purchase Information:</b> Your order history, purchased games, and digital activation codes.</li>
                    <li><b>Payment Information:</b> Information required to process transactions through a secure payment provider.</li>
                    <li><b>Website Usage Information:</b> Information about how you interact with our website, including pages visited and games viewed.</li>
                </ul>
                

                We aim to collect only the information necessary to operate our services effectively.

                <h2>How We Use Your Information</h2>

                The information we collect is used to improve your experience with Cartridge Kings and provide the services you request.

                We may use your information to:
                
                <ul>
                    <li>Create and manage your account.</li>
                    <li>Process purchases and deliver digital game codes.</li>
                    <li>Maintain your purchase history.</li>
                    <li>Provide customer support.</li>
                    <li>Improve website functionality and user experience.</li>
                    <li>Detect fraudulent transactions and unauthorized account activity.</li>
                </ul>
                

                We do not sell your personal information to advertisers.

                <h2>How We Protect Your Information</h2>

                Protecting customer information is an important priority at Cartridge Kings.

                We aim to use appropriate security measures, including secure password storage, encrypted connections, and controlled access to sensitive information.

                Although we take precautions to protect user information, no online system can guarantee complete security.

                <h2>Cookies and Website Tracking</h2>

                Cartridge Kings may use cookies to improve website functionality and provide a more convenient browsing experience.

                Cookies may be used to maintain login sessions, remember shopping cart contents, and store website preferences.

                Users can manage or disable cookies through their browser settings, although some website features may not function correctly without them.

                <h2>Sharing Your Information</h2>

                Cartridge Kings does not sell or rent personal information to third parties.

                We may share limited information with trusted service providers when necessary to process payments, deliver purchases, or maintain website functionality.

                We may also disclose information when required by applicable law.

                <h2>Your Account and Privacy Rights</h2>

                We believe users should have control over their personal information.

                Depending on applicable privacy laws, users may have the right to:
                
                <ul>
                    <li>Access personal information associated with their account.</li>
                    <li>Update or correct inaccurate account details.</li>
                    <li>Request deletion of their account and associated personal information.</li>
                    <li>Ask questions about how their information is collected and used.</li>
                
                    <li>Access personal information associated with their account.</li>
                    <li>Update or correct inaccurate account details.</li>
                    <li>Request deletion of their account and associated personal information.</li>
                    <li>Ask questions about how their information is collected and used.</li>
                </ul>
                Certain purchase records may need to be retained for legal, financial, or security purposes.

                <h2>Third-Party Websites</h2>

                Our website may contain links to external gaming platforms, publishers, or other websites.

                Cartridge Kings is not responsible for the privacy practices of these third-party services. We encourage users to review their privacy policies before providing personal information.

                <h2>Changes to This Privacy Policy</h2>

                Cartridge Kings may update this Privacy Policy to reflect changes to our website, services, or applicable privacy requirements.

                Any updates will be published on this page, along with a revised effective date.

                <h2>Contact Us</h2>

                If you have questions or concerns about this Privacy Policy or how your information is handled, please contact Cartridge Kings through the contact information provided on our website.

                We are committed to providing a transparent, secure, and enjoyable shopping experience.

                <b>Cartridge Kings — Browse. Buy. Play. Rule the Game.</b>
            </div>
        </div>
        <?php require_once __DIR__ . '/../miscellaneous/footer.php'; ?>
      </div>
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