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
            background-image: url('../public/images/bg-10-crowns.svg');
            background-repeat: no-repeat;
            background-size: cover;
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
            width: 50vw;
            height: auto;
            box-sizing: border-box;
            top: auto;
            margin: 10px 0;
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

        .login-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .login-container h1 {
            font-size: 42px;
            color: #D58936;
            margin: 0 0 20px 0;
            
            padding-top: 32px;
            border-bottom: 3px solid #A44200;
        }

        .login-container .sunken-box {
            width: 80%;
            display: flex;
            justify-content: center;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            margin-top: 30px;
            margin-bottom: 30px;
            width: 40vw;
            
        }

        .input-group label {
            font-size: 26px;
            font-weight: bold;
            color: #D58936;
            margin-bottom: 10px;
            
        }

        .input-group input {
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

        .input-group input:hover {
            background: rgba(255, 255, 255, 0.55);
            border-color: #a44200;
        }

        .input-group input:focus {
            background: rgba(255, 255, 255, 0.7);
            border-color: #a44200;

            box-shadow: 0 0 0 4px rgba(164, 66, 0, 0.15);
        }

        .input-group input::placeholder {
            color: rgba(60, 21, 24, 0.55);
            font-size: 40px;
        }

        .login-button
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
            width: 100%;
            margin-bottom: 5px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;  
            font-family: Georgia, serif;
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
            margin: 50px auto;
            color: #D58936;
            text-align: center;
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
            margin-top: 10px;
            margin-bottom: 25px;
        }

        .remember-label
        {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: bold;
            color: #D58936;
            cursor: pointer;
        }

        #remember_me
        {
            width: 24px;
            height: 24px;
            cursor: pointer;
        }

        .forgotAndGuestContainer {
            display: flex;
            flex-direction: row;
            width: 100%;
            
            justify-content: space-between;
        }

        .forgotPasswordButton {
            display: flex;
            align-items: center;
            
            color: #F2F3AE;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 20px;
            font-family: Georgia, serif;

            border-radius: 8px;
            height: 60px;
            width: 30%;
            margin-top: 10px;

            box-sizing: border-box;
            cursor: pointer;
        }

        .forgotPasswordButton:hover {
            opacity: 80%;
        }

        .guest-button 
        {
            display: flex;
            align-items: center;
            
            color: #F2F3AE;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 20px;
            font-family: Georgia, serif;

            border-radius: 8px;
            height: 60px;
            
            margin-top: 10px;

            box-sizing: border-box;
            cursor: pointer;
        }

        .guest-button:hover {
            opacity: 80%;
        }

        
      </style>
      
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