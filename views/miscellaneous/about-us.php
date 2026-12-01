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
            /* From https://css.glass */
            position: relative;
            
            width: 80%;
            height: auto;

            top: auto;
            margin: 20px 0;
            flex-shrink: 0;
            
            
            background: rgba(255, 255, 255, 0);
            border-radius: 16px;
            
            box-shadow: 0 4px 30px rgba(0, 0, 0, 1);
            
            backdrop-filter: blur(13.6px);
            -webkit-backdrop-filter: blur(13.6px);
        }

        #aboutusParagraph {
          margin: 30px 30px;
          font-size: 20px;
          color: #F2F3AE;
      }
      </style>
      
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
      </div>
  </body>
</html>