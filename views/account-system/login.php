<!DOCTYPE html>
<html>
  <head>
    <title>Log in</title>
    
    <link rel="stylesheet" href="../../public/CSS/styles.css">

    <?php require_once __DIR__ . '/../miscellaneous/navigation-bar.php'; ?>
  </head>
  <body>
      <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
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
            width: min(900px, calc(100vw - 32px));
            height: auto;
            box-sizing: border-box;
            top: auto;
            margin: 24px 16px;
            flex-shrink: 0;
            background-color: #2a2a2a;
            border-radius: 15px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.63);
            display: flex;
            flex-direction: column;
            padding: 0 42px 36px;
        }

        .sunken-box {
            background: rgba(255, 255, 255, 0); 
            box-shadow: inset 0px 3px 6px rgba(0, 0, 0, 0.15), inset 0px -1px 0px rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            box-sizing: border-box;
            padding: 36px;
            margin: 30px 0;
            height: auto;
        }

        .login-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            min-width: 0;
        }

        .login-container h1 {
            box-sizing: border-box;
            width: 100%;
            font-size: 48px;
            line-height: 1.2;
            color: #F2F3AE;
            font-family: Georgia, serif;
            text-align: center;
            margin: 0 0 24px;
            padding-top: 36px;
            padding-bottom: 18px;
            border-bottom: 3px solid #A44200;
        }

        .login-container .sunken-box {
            width: 100%;
            display: block;
        }

        .sunken-box form {
            width: 100%;
            min-width: 0;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            width: 100%;
            box-sizing: border-box;
            margin: 0 0 30px;
        }

        .input-group label {
            font-size: 30px;
            font-weight: bold;
            color: #D58936;
            margin: 0 0 12px;
        }

        .input-group input:not([type="checkbox"]) {
            width: 100%;
            box-sizing: border-box;
            height: 87px;
            font-size: 27px;
            padding: 0 18px;

            background: rgba(255, 255, 255, 0.4);
            color: #3C1518;

            border: 2px solid rgba(105, 20, 14, 0.2);
            border-radius: 18px;

            outline: none;
            margin: 0;
            transition: all 0.25s ease;
        }

        .input-group input:not([type="checkbox"]):hover {
            background: rgba(255, 255, 255, 0.55);
            border-color: #a44200;
        }

        .input-group input:not([type="checkbox"]):focus {
            background: rgba(255, 255, 255, 0.7);
            border-color: #a44200;

            box-shadow: 0 0 0 4px rgba(164, 66, 0, 0.15);
        }

        .input-group input:not([type="checkbox"])::placeholder {
            color: rgba(60, 21, 24, 0.55);
            font-size: 24px;
        }

        .login-button
        {
            background: #D58936;
            color: #F2F3AE; 
            text-transform: uppercase;
            font-weight: bold;
            font-size: 30px;
            border-radius: 12px;
            height: 90px;
            box-shadow: 0 8px 1px #A44200;
            border: none;
            width: 100%;
            margin-bottom: 5px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;  
            font-family: Georgia, serif;
            box-sizing: border-box;
        }

        .login-button:hover
        {
            transform: translateY(-2px);
            box-shadow: 0 10px 1px #A44200;
        }

        .login-button:active
        {
            transform: translateY(6px);
            box-shadow: 0 2px 1px #A44200;
        }

        #signupPrompt {
            display: block;
            margin: 36px auto 0;
            color: #D58936;
            text-align: center;
            font-size: 27px;
            line-height: 1.5;
        }

        #signupPrompt a {
            color: #a44200;
            text-decoration: none;
        }

        #signupPrompt a:hover {
            text-decoration: underline;
        }

        .remember-group
        {
            margin: 0 0 30px;
        }

        .remember-label
        {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 24px;
            font-weight: bold;
            color: #D58936;
            cursor: pointer;
            margin: 0;
        }

        #remember_me
        {
            flex: 0 0 30px;
            width: 30px;
            height: 30px;
            margin: 0;
            padding: 0;
            cursor: pointer;
        }

        .forgotAndGuestContainer {
            display: flex;
            flex-direction: row;
            width: 100%;
            gap: 18px;
            justify-content: space-between;
        }

        .forgotPasswordButton {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1 1 0;
            min-width: 0;
            color: #F2F3AE;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 24px;
            font-family: Georgia, serif;
            border-radius: 8px;
            min-height: 72px;
            padding: 12px 18px;
            box-sizing: border-box;
            cursor: pointer;
            text-align: center;
            line-height: 1.25;
        }

        .forgotPasswordButton:hover {
            opacity: 80%;
        }

        .guest-button 
        {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1 1 0;
            min-width: 0;
            color: #F2F3AE;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 24px;
            font-family: Georgia, serif;
            border-radius: 8px;
            min-height: 72px;
            padding: 12px 18px;
            box-sizing: border-box;
            cursor: pointer;
            text-align: center;
            line-height: 1.25;
        }

        .guest-button:hover {
            opacity: 80%;
        }

        input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #555;
            background-color: #fff;
            cursor: pointer;
            border-radius: 5px;
            display: inline-grid;
            place-content: center;
        }

        input[type="checkbox"]:checked {
            background-color: #0066ff;
            border-color: #0066ff;
        }

        
      </style>
      <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>
      
      <div class="scroll-container">
        <div class="glasscard">
            <div class="login-container">
                <h1>Welcome to Cartridge Kings!</h1>

                <div class="sunken-box">
                    <form action="index.php" method="POST">
                        <input type="hidden" name="controller" value="Auth">
                        <input type="hidden" name="cmd" value="login-attempt">

                        <div class="input-group">
                            <label for="id">Email Address or Username</label>
                            <input type="text" id="id" name="id" placeholder="enter your username or email" required>
                        </div>

                        <div class="input-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="enter your password" required>
                        </div>

                        <div class="input-group remember-group">
                            <label class="remember-label" for="remember_me">
                                <input type="checkbox" id="remember_me" name="remember_me" value="1">
                                <span>Remember me</span>
                            </label>
                        </div>
                        
                        <?php if (!empty($error)) {echo "<p>" . htmlspecialchars($error) . "</p>"; } ?>

                        <button type="submit" class="login-button">Log In</button>
                        <div class="forgotAndGuestContainer">
                            <a href="index.php?controller=Auth&cmd=ForgotPassword" class="forgotPasswordButton">Forgot password?</a>
                            <a href="index.php?controller=Product&cmd=browse-products" class="guest-button">Continue as Guest</a>
                            
                        </div>
                        
                        <h2 id="signupPrompt">Don't have an account? <a href="index.php?controller=Auth&cmd=SignUp">Sign up</a></h2>
                    </form>
                </div>
            </div>
        </div>
      </div>
  </body>
</html>