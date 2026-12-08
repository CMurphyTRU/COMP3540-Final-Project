<dialog id="editProfileModal" aria-labelledby="editProfileTitle">
    <div class="edit-profile-header">
        <h1 id="editProfileTitle">Edit Profile</h1>

        <button type="button"
                class="close-profile-button"
                id="closeEditProfile"
                aria-label="Close edit profile">
            &times;
        </button>
    </div>

    <div class="edit-profile-content">

    <?php if (!empty($profile_error)): ?>

            <div class="profile-error">
                <?= htmlspecialchars($profile_error) ?>
            </div>

    <?php endif; ?>

    <?php if (!empty($profile_success)): ?>

            <div class="profile-success">
                <?=  htmlspecialchars($profile_success) ?>
            </div>

    <?php endif; ?>

        <div class="edit-profile-section">
            <h2>Profile Picture</h2>

            <form id="profileImageForm"
                  method="POST"
                  enctype="multipart/form-data"
                  action="index.php?controller=User&cmd=UpdateProfileImage">

                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                
                  <div class="edit-profile-picture">
                    <img id="profileImagePreview" src="<?= !empty($user['profile_image']) ? 'index.php?controller=User&cmd=ProfileImage' : '../public/images/profile-images/pfp.webp' ?>" alt="Profile picture preview">

                    <div class="edit-profile-picture-options">
                        <div class="edit-profile-field">
                            <label for="profileImage">
                                Choose a new image
                            </label>

                            <input type="file"
                                   id="profileImage"
                                   name="profile_image"
                                   accept="image/jpeg,image/png,image/webp"
                                   require>
                        </div>

                        <p>JPG, PNG or WebP. Maximum 2 MB.</p>
                    </div>
                  </div>

                  <button type="submit"
                          class="profile-save-button">
                        Save Profile Picture
                  </button>
            </form>
        </div>

        <div class="edit-profile-section">

            <h2>Account Information</h2>

            <form id="accountInformationForm"
                method="POST"
                action="index.php?controller=User&cmd=UpdateProfile">

                <input type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <div class="edit-profile-field">

                    <label for="editUsername">Username</label>

                    <input type="text"
                        id="editUsername"
                        name="username"
                        maxlength="110"
                        value="<?= htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required>

                </div>

                <div class="edit-profile-field">

                    <label for="editEmail">Email Address</label>

                    <input type="email"
                        id="editEmail"
                        name="email"
                        maxlength="255"
                        value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        readonly>

                </div>

                <div class="edit-profile-field">

                    <label for="profileCurrentPassword">
                        Current Password
                    </label>

                    <input type="password"
                        id="profileCurrentPassword"
                        name="current_password"
                        autocomplete="current-password"
                        required>

                </div>

                <button type="submit" class="profile-save-button">
                    Save Account Information
                </button>

            </form>

        </div>

        <div class="edit-profile-section">
            <h2>Change Password</h2>

            <form id="changePasswordForm"
                  method="POST"
                  action="index.php?controller=User&cmd=ChangePassword">
            
                <div class="edit-profile-field">
                    <label for="currentPassword">Current Password</label>

                    <input type="password"
                           id="currentPassword"
                           name="current_password"
                           autocomplete="current-password"
                           required>
                </div>

                <div class="edit-profile-field">
                    <label for="newPassword">New Password</label>

                    <input type="password"
                        id="newPassword"
                        name="new_password"
                        autocomplete="new-password"
                        required>
                </div>

                <div class="edit-profile-field">
                    <label for="confirmPassword">Confirm New Password</label>

                    <input type="password"
                           id="confirmPassword"
                           name="confirm_password"
                           autocomplete="new-password"
                           required>
                </div>

                <button type="submit" class="profile-save-button">Change Password</button>

                <a class="forgot-password-link" href="index.php?controller=Auth&cmd=ForgotPassword">
                    Forgot your current password? 
                </a>
            </form>
        </div>
    </div>

    <div class="edit-profile-footer">
        <button type="button" id="cancelEditProfile">
            Close
        </button>
    </div>
</dialog>