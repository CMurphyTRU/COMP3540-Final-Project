<!DOCTYPE html>
<html>
  <head>
    <title>Forgot Password</title>
    
    <link rel="stylesheet" href="../../public/CSS/styles.css">

    <?php require_once '../views/miscellaneous/navigation-bar.php'; ?>
  </head>
  <body>
      <style>

      body {
            font-family: Arial, Helvetica, sans-serif;
            background: #3C1518 center / cover no-repeat fixed;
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

        .glasscard h1 {
            color:#D58936;
            font-size: 40px;
            margin: 20px;
        }

        .glasscard p {
            color:#F2F3AE;
            font-size: 30px;
            margin: 20px;
        }

        .glasscard a {
            text-decoration: none;
            color:#F2F3AE;
            margin-top: 30px;
            display: flex;
            font-size: 20px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .glasscard a:hover {
            opacity: 80%;
        }

        form {
            display: flex;
            flex-direction: column;
            margin: 20px;
        }

        form label {
            color:#D58936;
            font-size: 20px;
            margin-bottom: 10px;
        }

        form input {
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

        form input:hover {
            background: rgba(255, 255, 255, 0.55);
            border-color: #a44200;
        }

        form input:focus {
            background: rgba(255, 255, 255, 0.7);
            border-color: #a44200;

            box-shadow: 0 0 0 4px rgba(164, 66, 0, 0.15);
        }

        form input::placeholder {
            color: rgba(60, 21, 24, 0.55);
            font-size: 40px;
        }

        form button {
            background: #D58936;
            color: #F2F3AE; 
            text-transform: uppercase;
            font-weight: bold;
            font-size: 20px;
            border-radius: 8px;
            height: 60px;
            box-shadow: 0 8px 1px #A44200;
            border: none;
            width: 60%;
            margin-bottom: 5px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;  
            font-family: Georgia, serif;
            margin: auto auto;
            margin-top: 15px;
        }

        form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 1px #A44200;
        }

        form button:active {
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
            
            <h1>Forgot Password</h1>

            <p>Enter the email address that is associated with your account</p>

            <?php if (!empty($error)): ?>
                <p class="error-message">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <p class="success-message">
                    <?= htmlspecialchars($success) ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="index.php?controller=Auth&cmd=RequestPasswordReset">
                <label for="email">Email Address</label>

                <input type="email" id="email" name="email" maxlength="255" required>

                <button type="submit">Reset Password</button>
                
            </form>
            <a href="index.php?controller=Auth&cmd=Login">
                Back to login
            </a>

            
        </div>
      </div>
    <button id="scroll-up" class="scroll-arrow">↑</button>
    <button id="scroll-down" class="scroll-arrow">↓</button>

   
  </body>
</html>