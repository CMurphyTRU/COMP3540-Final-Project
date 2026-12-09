<!DOCTYPE html>
<html>
  <head>
    <title>Sign up</title>
    
    <link rel="stylesheet" href="../../public/CSS/styles.css">

    <?php require_once __DIR__ . '/../miscellaneous/navigation-bar.php'; ?>
  </head>
  <body>
    <style>
      body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: rgb(90, 21, 24);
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

        .signup-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            min-width: 0;
        }

        .signup-container h1 {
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

        .signup-container .sunken-box {
            width: 100%;
            display: block;
        }

        .sunken-box form {
            width: 100%;
            min-width: 0;
        }

        #loginPrompt {
            display: block;
            margin: 36px auto 0;
            color: #D58936;
            text-align: center;
            font-size: 27px;
            line-height: 1.5;
        }

        #loginPrompt a {
            text-decoration: none;
            color:#a44200;
        }

        #loginPrompt a:hover {
            text-decoration: underline;
            opacity: 80%;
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

        .input-group input {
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
            font-size: 24px;
        }

        .signin-button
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
            box-sizing: border-box;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;  
            font-family: Georgia, serif;
        }

        .signin-button:hover
        {
            transform: translateY(-2px);
            box-shadow: 0 10px 1px #A44200;
        }

        .signin-button:active
        {
            transform: translateY(6px);
            box-shadow: 0 2px 1px #A44200;
        }


      </style>
      <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>

      <div class="scroll-container">
        <div class="glasscard">
            <div class="signup-container">
                <h1>Welcome to Cartridge Kings!</h1>

                <div class="sunken-box">
                    <form action="index.php" method="POST">
                         <input type="hidden" name="controller" value="Auth">
                        <input type="hidden" name="cmd" value="signup-attempt">   

                        <div class="input-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" placeholder="enter a username" required>
                        </div>
                    
                        <div class="input-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="enter your email" required>
                        </div>

                        <div class="input-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="enter your password" required>
                        </div>

                        <?php if (!empty($error)) { echo "<p>" . htmlspecialchars($error) . "</p>"; } ?>

                        <button type="submit" class="signin-button">Sign Up</button>
                    </form>

                    <h2 id="loginPrompt">Already have an account? <a href="index.php?controller=Auth&cmd=Login">Log in</a></h2>
                </div>
            </div>
        </div>
      </div>
  </body>
</html>