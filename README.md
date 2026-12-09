# COMP3540-Final-Project
Created by: Zechariah Montgomery (T00732672), Christian Murphy (T00693601)

Development was conducted mainly without the use of ai, please see paragraph outlineing ai usage in this project. Most elements displayed in this project where heavily inspired by slides covered in class, or on moodle, additional methods used that are not referenced in the class material where eaither preknown (this only really relates to Javascript methods), discovered using w3schools or other online coding websites, other methods where discovered using AI.

Coding distrabution was broken into sections where teammembers claimed a section, this exchange was documented on discord, code was also implemented into the project and documented on Github, for further information on contribution please contact each student individually.

**Details on how the web application was developed:**
Our web application was ordered using this file structure:
**controllers:** Handles requests and organizes pages.
**models:** Runs SQL queries and database logic.
**view:** Displays the HTML/PHP pages.
**public:** Entry point and static assets (CSS/JS).

__Outline__
We started the development of this web application by first creating the views and the public index. After the webpages where laid out Controllers where setup to connect webpages, the index page controlls which controller is currently active, each controller was responsibe for a different section of the website, controllers reference the views and commincate to the database through method calls to the models, models fetch data, verify data or incert data into the database.

For this project we started with creating a rough layout for all models setting up a switch case referencing commands that would direct the user to a different page, if a page required dynamic data injected into the front end we would start at the controller, then we would create a method in the model that would connect to the database and manipulate data so it was ready for the front end, then those methods where implemented into the controllers which made it accessable to views because the controller runs include (view name) which allows that view access to variables containing the data passed by the model, in a view there would usally be a loop that would repeatedly inject data onto the frontend using html tags.

Anouther important part of this project was the session handleing and cookies, sessions managed the users identity and allowed quick access when closing and reopening a tab, this was done by checking in controllers if a users session was currently valid and tied to an account, some controllers like the login controller (auth-controller) will pass the user onto the gallery without needing a login check. Then theres cookies because sessions expire faster than cookies the user can use a cookie to remember a token refernceing there account that allows them to login simaler to session without needing to preform a login check, because cookies are editable by the user cookies are also stored with there timestamp when they where created, so attackers cannot guess a token id, or reuse a existing token id. 

Then theres passwords, passwords was anouther important part of this project we stored passwords using hash functions and referenced them using password_verify() method, we choose Argon2id instead of the default bycrypt because its a stronger hashing function and prevents GPU brut force attacks if the database was ever exposed. We prevented SQL injection attacks by prepairing database queries, and also prevented html injection by calling data from the database and using htmlspecialchars() when using php to display html data in a view.

# Mention PHP, MySQL, XAMPP, VS Code, GitHub, and any other tools actually used.

# Explain how you designed the database tables and relationships, then connected them to your PHP models.

# Explain how you tested login, registration, sessions, cookies, database queries, forms, and other functionality.

# Explain how sections were assigned, how code was integrated, and how GitHub was used to track changes.

# How did we use merge the project, did we create branches did we just push to main every time?

Most styles where hosted individually by each view instead of importing a stylesheet, this was done for organizational purposes, and also personal perferences. Javascript was handled the same way.

Throughout this project some AI usage was used, during the creation of the frontend the tringle navigation button shape was created using AI, the background images where generated using AI, some of the code was refactored using AI, almost all methods where created without the use of ai, some small bug fixes solved using AI. Any code produced by AI was studied and understood for learning purposes so that we can reproduce or atleast explain the functionality. For further information on AI usage please inquire each team member for their personal usage.

**Database Structure details:**
Every table has a Unique ID, recorded data and time, and a created by column.

# explain each table could just a point form list explaining each column etc...

**Structure of the Webpages:**
- Entrance to the website is through index.php witch is a controller that directs the user to a login view
- on most pages you will see the (navigation-bar) and the (footer)
- the user can SignUp, Login, or Continue as Guest. If the user logins in they need a valid login checked against our database, if the user signs up they need to enter some valid account details
**if the user continues as guest they have the ability to** 
- login
- sign up
- forgot password (forgot password)
- browse games (gallery), 
- view details of games (gane-info), 
- read policies (privacy-policy), 
- read terms and conditions (terms), 
- or read about us (about-us).
**if the user logs in, they can do the same actions as a guest account, but they have access to**
- checkout a game; 
- they can add games to there shopping cart (shopping-cart), 
- they can proceed with there purchase and enter payment information (payment), 
- they can see conformation of the payment after they paid for a game (order),
- they can view their keys they purchased (key),
- they can view their account (account),
- they can edit their profile (editprofile),
- and they can view their purchase history (purchase-history).
**if the user logged in using a admin account**
- they can access the admin pannel (admin-control-panel) by using the footer.

**Tools and languages used in this application:**
Languages:
- HTML
- CSS
- JavaScript
- PHP
- SQL
Tools:
- XAMPP
- Apache
- MySQL 
- phpMyAdmin
- VS Code
- Claude code for images
- Copilot/Qwen for code cleanup

**To deploy the application the following steps need to be executed in order:**
1. download the file and place within XAMPP htdocs under the file name "COMP3540-Final-Project" if images in the project do not load your file name is incorrect.
2. Open XAMPP Control Panel.
3. Start Apache.
4. Start MySQL.
5. Open a browser.
6. type in the url: localhost/phpmyadmin
7. click on the tab import, local the project file and you will find under database two sql files import schema.sql first then game_store_sample_data.sql
8. go back to your url bar and type: localhost/COMP3540-Final-Project/public/index.php
9. You should see a login page pop. That means its working.

**Development Tools**
We developed our site using PHP, MySQL, HTML, CSS, and Javascript. XAMPP was used to host the website locally and give us an Apache web server to use for previews and the database. We used phpMyAdmin to create, manage, and inspect the database. Visual Studio code was used to write and maintain our code. We used github for version control and collaboration between group members

**Database Design and Integration**
we designed our database to handle the bulk of the main functions of the website. This includes user accounts, game listings, shopping carts, payment information, game keys, and orders. Primary and foreign keys were used to establish relationships between tables. We used mysqli to connect the database to our PHP models. To minimize sql injection risks, we used prepared statements.

**Testing**
testing was performed manually throughout the development process. We tested user registration, login, sessions, cookies, form submissions, database queries, shopping cart functionality, payment processing, etc. by manually performing each action. When we identified issues, we modified the code and tested the functionality again.

**Division of Work and Collaboration**
Our project was completed by two group members with the workloaded roughly evenly divided. Both members developed their assigned sections invididually before integrating them into the larger project. We used Github to track individual contributions and share code between members

**Branching and Code Integration**
Each group member worked on individual Git branches to develop their chosen sections without interfering with other group members work. After a group member completed a section they merged their branch into the main branch. When merge conflicts were encountered, the conflicts were fixed and merge was put through.

**Database Structure**

The game_store database consists of 12 tables that store and manage the information required for Cartridge Kings. The tables are connected through primary and foreign keys to maintain data integrity and establish relationships between users, games, purchases, and payment information.

**login**

Stores user account information and authentication credentials.

**user_id** – Primary key that uniquely identifies each user.

**username** – Unique username associated with the account.

**email** – Unique email address associated with the account.

**password_hash** – Securely hashed user password.

**remember_token_hash** – Hashed token used for persistent login sessions.

**remember_expires_at** – Expiration time of the remember-me token.

**reset_token_hash** – Hashed token used for password recovery.

**reset_expires_at** – Expiration date and time of the password reset token.

**created_at** – Date and time the account was created.

**created_by** – Foreign key referencing the user responsible for creating the record.

**account_settings**

Stores additional account information and user customization settings.

**user_id** – Primary and foreign key referencing the associated user account.

**profile_image** – File path of the user's profile picture.

**created_at** – Date and time the record was created.

**created_by** – User responsible for creating the record.

**admins**

Identifies which users have administrative privileges.

**user_id** – Primary and foreign key referencing an administrator's user account.

**created_at** – Date and time administrative access was added.

**created_by** – User responsible for creating the administrator record.

**gallery**

Stores the general information displayed for each game in the storefront.

**game_id** – Primary key that uniquely identifies each game.

**game_name** – Name of the game.

**short_description** – Brief description displayed in the storefront.

**genre** – Genre used to categorize and filter games.

**price** – Purchase price of the game.

**is_active** – Boolean indicating whether the game is active in the storefront.

**created_at** – Date and time the game was added.

**created_by** – User responsible for adding the game.

**gallery_images**

Stores the images associated with games displayed in the storefront gallery.

**gallery_image_id** – Primary key that uniquely identifies each gallery image.

**game_id** – Foreign key referencing the associated game.

**image_path** – File path of the gallery image.

**created_at** – Date and time the image record was created.

**created_by** – User responsible for adding the image.

**game_images**

Stores additional images displayed on individual game information pages.

**game_image_id** – Primary key that uniquely identifies each image.

**game_id** – Foreign key referencing the associated game.

**image_path** – File path of the image.

**image_type** – Identifies whether the image is a banner or screenshot.

**created_at** – Date and time the image record was created.

**created_by** – User responsible for adding the image.

**game_info**

Stores detailed information displayed on individual game information pages.

**game_id** – Primary and foreign key referencing the associated game.

**full_description** – Detailed description of the game.

**platform** – Platform on which the game is available.

**delivery** – Method through which the purchased game is delivered.

**release_date** – Official release date of the game.

**created_at** – Date and time the record was created.

**created_by** – User responsible for adding the game information.

**game_keys**

Stores digital game keys and tracks their availability and ownership.

**key_id** – Primary key that uniquely identifies each game key.

**game_id** – Foreign key referencing the game associated with the key.

**key_value** – Unique digital activation key.

**sold_to_user_id** – Foreign key referencing the customer who purchased the key. Remains NULL until assigned to a customer.

**status** – Indicates whether the key is available or sold.

**created_at** – Date and time the key was added to the system.

**created_by** – User responsible for adding the key, allowing keys to be traced back to individual administrators.

**orders**

Stores customer orders and their associated financial information.

**order_id** – Primary key that uniquely identifies each order.

**user_id** – Foreign key referencing the customer who placed the order.

**subtotal** – Total cost of the order before taxes.

**gst** – Goods and Services Tax applied to the order.

**pst** – Provincial Sales Tax applied to the order.

**total** – Final cost of the order, including taxes.

**status** – Current order status, which can be pending, paid, refunded, or cancelled.

**created_at** – Date and time the order was created.

**order_items**

Stores the individual games and game keys associated with each order.

**order_item_id** – Primary key that uniquely identifies each order item.

**order_id** – Foreign key referencing the associated order.

**game_id** – Foreign key referencing the purchased game.

**key_id** – Unique foreign key referencing the digital game key assigned to the purchase.

**price** – Price of the game at the time of purchase.

**payment_information**

Stores saved payment method information associated with customer accounts. Full card numbers and security codes are not stored.

**payment_id** – Primary key that uniquely identifies each saved payment method.

**user_id** – Foreign key referencing the owner of the payment method.

**payment_provider** – Payment provider associated with the payment method.

**card_type** – Type of payment card, such as Visa or Mastercard.

**cardholder_name** – Name of the cardholder.

**card_last_four** – Last four digits of the payment card.

**expiry_month** – Expiration month of the payment card.

**expiry_year** – Expiration year of the payment card.

**payment_token** – Unique token used to reference the saved payment method.

**created_at** – Date and time the payment information was saved.

**created_by** – User responsible for creating the payment record.

**shopping_cart**

Stores the games that customers have added to their shopping carts before completing a purchase.

**cart_item_id** – Primary key that uniquely identifies each shopping cart item.

**user_id** – Foreign key referencing the owner of the shopping cart item.

**game_id** – Foreign key referencing the game added to the cart.

**created_at** – Date and time the game was added to the cart.

**created_by** – User responsible for adding the game to the cart.

A unique constraint on user_id and game_id prevents customers from adding duplicate copies of the same game to their shopping cart.

**Database Relationships and Integrity**

Foreign key constraints are used throughout the database to maintain relationships between records and prevent invalid references. Depending on the relationship, cascading deletion, restricted deletion, or setting foreign keys to NULL is used to maintain referential integrity. The created_at and created_by columns also provide basic record tracking by identifying when records were created and which users were responsible for creating them.