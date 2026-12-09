<footer class="site-footer">
    <div class="footer-content">
        

        <h2>CARTRIDGE KINGS</h2>

        <p class="footer-description">
            Your destination for digital games and entertainment.
        </p>

        <div class="footer-links">
            <a href="index.php?controller=Information&cmd=AboutUs">About Us</a>

            <a href="index.php?controller=Information&cmd=PrivacyPolicy">Privacy Policy</a>

            <a href="index.php?controller=Information&cmd=TermsAndConditions">Terms & Conditions</a>

            <?php if (isset($_SESSION["user_id"]) && in_array((int)$_SESSION["user_id"], $admin_ids, true)): ?>
                <a href="index.php?controller=Admin">Control Panel</a>
            <?php endif; ?>
        </div>

        <hr>

        <p class="copyright">
            &copy; <?php echo date("Y"); ?> Cartridge Kings. All rights reserved.
        </p>

    </div>
</footer>

<style>
    .site-footer 
    {
        width: 100%;
        box-sizing: border-box;
        margin-top: 40px;
        padding: 35px 20px 20px;

        background: rgba(60, 21, 24, 0.92);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);

        border-top: 3px solid #D58936;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);

        font-family: Georgia, serif;
        text-align: center;
        margin-top: auto;
    }

    .footer-content 
    {
        max-width: 1100px;
        margin: auto;
    }

    .footer-content h2 
    {
        color: #D58936;
        font-size: 30px;
        margin: 0 0 10px;
    }

    .footer-description 
    {
        color: #F2F3AE;
        font-size: 16px;
        margin-bottom: 25px;
    }

    .footer-links 
    {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 35px;
        margin: 25px 0;
    }

    .footer-links a 
    {
        color: #D58936;
        text-decoration: none;
        font-size: 18px;
        transition: color 0.2s ease;
    }

    .footer-links a:hover 
    {
        color: #F2F3AE;
        text-decoration: underline;
    }

    .site-footer hr 
    {
        border: none;
        height: 2px;
        background: #A44200;
        margin: 25px 0 15px;
    }

    .copyright 
    {
        color: rgba(242, 243, 174, 0.7);
        font-size: 14px;
        margin: 0;
    }
</style>
