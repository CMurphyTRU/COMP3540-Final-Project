<!DOCTYPE html>
<html>
  <head>
    <title>Account</title>
    
    <link rel="stylesheet" href="/COMP3540-Final-Project/public/CSS/styles.css">

    <?php require_once __DIR__ . '/../miscellaneous/navigation-bar.php'; ?>
  </head>
  <body>
      <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: rgb(90, 21, 24);
        }

        html 
        {
            scrollbar-width: none;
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
            
            min-height: 100%;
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

        .dialogGlasscard {
            position: relative;
            width: 90%;
            height: auto;
            box-sizing: border-box;
            top: auto;
            margin: 30px auto;
            flex-shrink: 0;
            background-color: #2a2a2a;
            border-radius: 15px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.63);
            display: flex;
            flex-direction: column;
            padding: 0 30px 20px;
        }

        .profilePicture {
            margin: 0;
            width: auto;
        }

        .profilePicture img {
            width: 250px;
            height: 250px;
            
            object-fit: cover;
            border-radius: 50%;

            border: 5px solid rgba(255, 255, 255, 0.7);

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            
        }

        .userInformation {
            margin: 0;
        }

        .userInformation h1 {
            font-size: clamp(28px, 3vw, 48px);
            margin: 0 0 15px 0;
            color:#F2F3AE;
            font-family: Georgia, serif;
            
        }

        .userInformation p {
            font-size: 24px;
            margin: 0;
            color: #D58936;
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

        .pfpandinfo {
            display: flex;
            align-items: center;
            gap: 40px;

            padding: 30px;
            margin: 25px;

            
        }

        .recentPurchases {
            margin: 30px 25px;
        }

        .recentPurchases h1 {
            font-size: 32px;
            color: #A44200;
            margin: 0 0 20px 0;
            padding-bottom: 12px;
            
        }

        .purchase-card {
            display: flex;
            align-items: center;
            gap: 25px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .purchase-card img {
            width: 100px;
            height: 140px;
            object-fit: cover;
            border-radius: 5px;
        }

        .purchase-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 20px;
        }

        .purchase-info h2 {
            margin: 0;
            font-size: 24px;
            color:#F2F3AE;
        }

        .purchase-info p {
            margin: 0;
            font-size: 18px;
            color:#D58936;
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

        .viewCodeButton {
            margin-left: auto;
        }

        .viewCodeButton a {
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
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-sizing: border-box; /* https://www.w3schools.com/css/css3_box-sizing.asp */
            padding: 10px;
        }

        .viewCodeButton a:hover
        {
            transform: translateY(-2px);
            box-shadow: 0 10px 1px #A44200;
        }

        .viewCodeButton a:active
        {
            transform: translateY(6px);
            box-shadow: 0 2px 1px #A44200;
        }

        .RPHeader {
            display: flex;
            justify-content: space-between;
            
        }

        .RPHeader h1 {
            margin: 0;
            font-family: Georgia, serif;
            color:#F2F3AE;
        }

        .RPHeader a {
            text-decoration: none;
            color:#F2F3AE;
            font-family: Georgia, serif;
        }

        .RPHeader a:hover {
            opacity: 80%;
            text-decoration: underline;
        }

        #RPHR {
            height: 6px;
            background: #D58936;
            box-shadow: 0 2px 8px rgba(213, 136, 54, 0.49);
            border: none;
            border-radius: 3px;
        }

        .editProfileButton {
            background: #D58936;
            color: #F2F3AE; 
            text-transform: uppercase;
            font-weight: bold;
            font-size: 20px;
            border-radius: 8px;
            height: 40px;
            box-shadow: 0 8px 1px #A44200;
            border: none;
            width: 100%;
            margin-top: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;  
            font-family: Georgia, serif;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-sizing: border-box; /* https://www.w3schools.com/css/css3_box-sizing.asp */
        }

        .editProfileButton:hover 
        {
            transform: translateY(-2px);
            box-shadow: 0 10px 1px #A44200;
        }

        .editProfileButton:active
        {
            transform: translateY(6px);
            box-shadow: 0 2px 1px #A44200;
        }

        /*Edit Profile Popup */
        /*-------------------------------------------------*/

        #editProfileModal {
            width: 750px;
            max-width: 90vw;
            max-height: 85vh;
            padding: 0;
            border: 2px solid #D58936;
            border-radius: 16px;
            background: #3C1518;
            color: #F2F3AE;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            margin: auto;
        }

        #editProfileModal[open] {
            display: flex;
            flex-direction: column;
        }

        #editProfileModal::backdrop {
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(6px);
        }


        .edit-profile-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 30px;
            border-bottom: 3px solid #D58936;
            flex-shrink: 0;
        }

        .edit-profile-header h1 {
            margin: 0;
            font-size: 30px;
            color: #F2F3AE;
        }

        .close-profile-button {
            background: none;
            border: none;
            color: #F2F3AE;
            font-size: 35px;
            cursor: pointer;
        }

        .close-profile-button:hover {
            color: #D58936;
        }


        .edit-profile-content {
            padding: 25px;
            overflow-y: auto;
            min-height: 0;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #D58936 #3C1518;
        }


        .edit-profile-section {
            background: rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: inset 0 3px 6px rgba(0, 0, 0, 0.2);
        }

        .edit-profile-section h2 {
            color: #D58936;
            margin: 0 0 20px 0;
            font-size: 24px;
        }

        .edit-profile-section p {
            color: #F2F3AE;
            font-size: 14px;
            line-height: 1.5;
        }

        .edit-profile-picture {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .edit-profile-picture img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #F2F3AE;
        }

        .edit-profile-picture-options {
            flex: 1;
            min-width: 0;
        }

        .edit-profile-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .edit-profile-field label {
            color: #D58936;
            font-weight: bold;
            font-size: 16px;
        }

        .edit-profile-field input {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(213, 137, 54, 0.5);
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.2);
            color: #F2F3AE;
            font-size: 16px;
            box-sizing: border-box;
        }

        .edit-profile-field input:focus {
            outline: 2px solid #D58936;
        }

        .edit-profile-field input::placeholder {
            color: #bba9a9;
        }

        .profile-save-button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #D58936;
            color: #F2F3AE;
            border: none;
            border-radius: 8px;
            box-shadow: 0 5px 1px #A44200;
            font-family: Georgia, serif;
            font-weight: bold;
            font-size: 16px;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .profile-save-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 1px #A44200;
        }

        .profile-save-button:active {
            transform: translateY(4px);
            box-shadow: 0 1px 1px #A44200;
        }

        .edit-profile-footer {
            padding: 15px 30px;
            border-top: 2px solid #D58936;
            flex-shrink: 0;
        }

        .edit-profile-footer button {
            width: 100%;
            padding: 10px;
            border: 1px solid #D58936;
            border-radius: 8px;
            background: transparent;
            color: #F2F3AE;
            font-size: 16px;
            cursor: pointer;
        }

        .edit-profile-footer button:hover {
            background: rgba(213, 137, 54, 0.15);
        }

        .forgot-password-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #D58936;
        }

        @media (max-width: 600px) {
            .edit-profile-content {
                padding: 15px;
            }

            .edit-profile-section {
                padding: 15px;
            }

            .edit-profile-picture {
                flex-direction: column;
            }
        }

        .profile-error {
            background: rgba(255, 0, 0, 0.15);
            border: 1px solid #dc2626;
            color: #ffb4b4;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .profile-success {
            background: rgba(0, 255, 0, 0.1);
            border: 1px solid #22c55e;
            color: #bbf7d0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .gameInfo {
            display: flex;
            flex-direction: row;
            align-items: center;
        }
      </style>
        <script>
            const backgrounds = ['bg-1-controller-symbols.svg', 'bg-2-edge-stripes.svg', 'bg-3-sunburst.svg', 'bg-4-corner-arches.svg', 'bg-5-pixel-matrix.svg'];

            const pick = backgrounds[Math.floor(Math.random() * backgrounds.length)];
            document.documentElement.style.backgroundImage = "url(../public/images/" + pick + ")";
        </script>
      
      <div class="scroll-container">
        <div class="glasscard">
            <div class="pfpandinfo">
                <div class="profilePicture">
                    <img src="<?= !empty($user['profile_image']) ? 'index.php?controller=User&cmd=ProfileImage' : '../public/images/profile-images/pfp.webp' ?>" alt="Profile picture">
                </div>

                <div class="userInformation">
                    <h1><?php echo htmlspecialchars($user['username'] ?? 'Username unavailable'); ?></h1>
                    <p><?php echo htmlspecialchars($user['email'] ?? 'Email unavailable'); ?></p>
                    <button class="editProfileButton" id="openEditProfile" type="button">Edit Profile</button>
                </div>

                
            </div>
        <div class="recentPurchases">
            <div class="RPHeader">
                <h1>Your Games</h1>
                <h1 id="view-all-recent-purchases"><a href="index.php?controller=User&cmd=PurchaseHistory">View all</a></h2>
                
            </div>
            <hr id="RPHR">
            
            <div class="sunken-box">
                <?php
                    foreach ($purchases as $purchase) 
                    {
                        require __DIR__ . '/purchaseCard.php';
                    }
                ?>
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
    <?php require __DIR__ . '/editProfile.php'; ?>

    <script>
        const editProfileModal = document.getElementById("editProfileModal");
        const openEditProfile = document.getElementById("openEditProfile");
        const closeEditProfile = document.getElementById("closeEditProfile");
        const cancelEditProfile = document.getElementById("cancelEditProfile");

        openEditProfile.addEventListener("click", function() {
            editProfileModal.showModal();
        });

        closeEditProfile.addEventListener("click", function() {
            editProfileModal.close();
        });

        cancelEditProfile.addEventListener("click", function()  {
            editProfileModal.close();
        });

        editProfileModal.addEventListener("click", function(event) {
            const rect = editProfileModal.getBoundingClientRect();

            if (
                event.target === editProfileModal &&
                (
                    event.clientX < rect.left ||
                    event.clientX > rect.right ||
                    event.clientY < rect.top ||
                    event.clientY > rect.bottom
                )
            )
            {
                editProfileModal.close();
            }
        });

        const profileImage = document.getElementById("profileImage");

        const profileImagePreview = document.getElementById("profileImagePreview");
        const originalProfileImage = profileImagePreview.src;

        let previewURL = null;

        profileImage.addEventListener("change", function() {
            const file = profileImage.files[0];

            if (!file)
            {
                return;
            }

            const allowedTypes = [
                "image/jpeg",
                "image/png",
                "image/webp"
            ];

            if (!allowedTypes.includes(file.type))
            {
                alert("Please select a JPG, PNG, or WebP image.");

                profileImage.value = "";

                return;
            }

            if (file.size > 2 * 1024 * 1024)
            {
                alert("The image must be smaller than 2 MB.");

                profileImage.value = "";

                return;
            }

            if (previewURL)
            {
                URL.revokeObjectURL(previewURL);
            }

            previewURL = URL.createObjectURL(file);

            profileImagePreview.src = previewURL;
        });

        editProfileModal.addEventListener("close", function() {
            editProfileModal.querySelectorAll('input[type="password"]').forEach(function(input) {
                input.value = "";
            });

            if (previewURL)
            {
                URL.revokeObjectURL(previewURL);

                previewURL = null;
            }

            profileImage.value = "";

            profileImagePreview.src = originalProfileImage;
        });

        
    </script>

    <?php if (!empty($profile_error) || !empty($profile_success)): ?>
        <script>
            editProfileModal.showModal();
        </script>
    <?php endif; ?>
  </body>
</html>