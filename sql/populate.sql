-- 1. USERS & ADMIN
-- We need a mix of pure buyers, power sellers, and admins.
-- Passwords are hashed (using bcrypt).
INSERT INTO users (username, email, password, avatar_id) VALUES
('admin_user',  'admin@keyblitz.com',  '$2y$12$kSRBP3znlsKqa50OrtOcheflfKwEY8Oy7puTg1QT8Wp2f5Sl2g59y', NULL), -- admin
('seller_sam',  'sam@keyblitz.com',    '$2y$12$deHtAoZs6gXllouIfDdBf.MLa/DSYJR/BalM/XWMauE8b3wRnlQ7a', NULL), -- sam
('buyer_bob',   'bob@keyblitz.com',    '$2y$12$72sgRYF7TN6rtWK8bN6lk.uSc2WMvBwU.1v3SfT5S7.WV3LnhGadK', NULL), -- bob
('pro_gamer_x', 'gamerx@keyblitz.com', '$2y$12$72sgRYF7TN6rtWK8bN6lk.uSc2WMvBwU.1v3SfT5S7.WV3LnhGadK', NULL), -- ID 4 (Gold Seller) (pass: bob)
('indie_dev',   'dev@indie.com',       '$2y$12$72sgRYF7TN6rtWK8bN6lk.uSc2WMvBwU.1v3SfT5S7.WV3LnhGadK', NULL), -- ID 5 (New Seller) (pass: bob)
('alice_plays', 'alice@player.com',    '$2y$12$72sgRYF7TN6rtWK8bN6lk.uSc2WMvBwU.1v3SfT5S7.WV3LnhGadK', NULL); -- ID 6 (Active Buyer) (pass: bob)

-- Set up avatars (mock paths)
INSERT INTO image (path, name, game_id) VALUES
('/img/avatar/admin.png', 'Admin Avatar', NULL), -- 1
('/img/avatar/sam.png', 'Sam Avatar', NULL),     -- 2
('/img/avatar/gamerx.png', 'GamerX Avatar', NULL), -- 3
('/img/avatar/alice.png', 'Alice Avatar', NULL);   -- 4

UPDATE users SET avatar_id = 1 WHERE user_id = 1;
UPDATE users SET avatar_id = 2 WHERE user_id = 2;
UPDATE users SET avatar_id = 3 WHERE user_id = 4;
UPDATE users SET avatar_id = 4 WHERE user_id = 6;

-- 2. ROLES
INSERT INTO admin (user_id) VALUES (1);

INSERT INTO seller_profile (user_id, status, rep_badge, no_sales) VALUES
(2, 'approved', 'Silver', 50), -- seller_sam (ID 1 in seller_profile)
(4, 'approved', 'Gold', 500),  -- pro_gamer_x (ID 2 in seller_profile)
(5, 'approved', 'New', 0);     -- indie_dev (ID 3 in seller_profile)

-- 3. CARTS (Initialize carts for buyers)
INSERT INTO cart (user_id) VALUES (3), (6);

-- 4. CATEGORIES
INSERT INTO category (name, description) VALUES
('Action', 'High-octane combat and adventure.'),
('RPG', 'Role-playing games with deep stories.'),
('Strategy', 'Plan your way to victory.'),
('Sports', 'Simulation of real-world sports.'),
('Horror', 'Spooky, scary, and survival.'),
('Indie', 'Independent gems.');

-- 5. GAMES
INSERT INTO game (title, platform, description, release_date, rating) VALUES
('Cyberpunk 2077', 'PC', 'An open-world, action-adventure story set in Night City.', '2020-12-10', 4), -- ID 1
('Elden Ring', 'PC', 'Rise, Tarnished, and be guided by grace.', '2022-02-25', 5),                      -- ID 2
('EA SPORTS FC 26', 'Xbox Series X/S', 'The worlds game.', '2023-09-29', 3),                                   -- ID 3
('Zelda: Tears of the Kingdom', 'Nintendo Switch', 'An epic adventure in Hyrule.', '2023-05-12', 5),    -- ID 4
('Resident Evil 4', 'PlayStation 5', 'Survival is just the beginning.', '2023-03-24', 5),               -- ID 5
('Hollow Knight', 'PC', 'Forge your own path in Hallownest.', '2017-02-24', 5);                         -- ID 6

INSERT INTO image (path, name, game_id) VALUES
('cp77.jpg', 'Cyberpunk Cover', 1),
('elden.jpg', 'Elden Ring Cover', 2),
('eafc26.jpg', 'EA SPORTS FC 26 Cover', 3),
('zelda_totk.jpg', 'Zelda Cover', 4),
('re4.jpg', 'RE4 Cover', 5),
('hollow_knight.jpg', 'Hollow Knight Cover', 6);

INSERT INTO game_category (game_id, category_id) VALUES
(1, 1), (1, 2), -- Cyberpunk: Action, RPG
(2, 2), (2, 1), -- Elden Ring: RPG, Action
(3, 4),         -- EA SPORTS FC 26: Sports
(4, 1),         -- Zelda: Action
(5, 5), (5, 1), -- RE4: Horror, Action
(6, 6), (6, 1); -- Hollow Knight: Indie, Action

-- 6. LISTINGS & KEYS (The Inventory)

-- Listing 1: Cyberpunk (Seller: Sam)
INSERT INTO listing (status, price, game_id, seller_id, created_at) VALUES
('Ongoing', 29.99, 1, 1, NOW() - INTERVAL '10 days'); 
-- Keys for Listing 1 (Sam owns them initially)
INSERT INTO game_item (key_value, region, game_id, listing_id, owner_id) VALUES
('CP77-EU-001', 'EU', 1, 1, 2),
('CP77-EU-002', 'EU', 1, 1, 2),
('CP77-EU-003', 'EU', 1, 1, 2);

-- Listing 2: Elden Ring (Seller: GamerX - Gold Tier)
INSERT INTO listing (status, price, game_id, seller_id, created_at) VALUES
('Ongoing', 49.99, 2, 2, NOW() - INTERVAL '5 days');
-- Keys for Listing 2
INSERT INTO game_item (key_value, region, game_id, listing_id, owner_id) VALUES
('ELDEN-GL-001', 'Global', 2, 2, 4),
('ELDEN-GL-002', 'Global', 2, 2, 4),
('ELDEN-GL-003', 'Global', 2, 2, 4),
('ELDEN-GL-004', 'Global', 2, 2, 4);

-- Listing 3: Zelda (Seller: Sam) - SCARCE STOCK (Only 1 Key)
INSERT INTO listing (status, price, game_id, seller_id, created_at) VALUES
('Ongoing', 59.99, 4, 1, NOW() - INTERVAL '2 days');
INSERT INTO game_item (key_value, region, game_id, listing_id, owner_id) VALUES
('ZELDA-SW-001', 'EU', 4, 3, 2);

-- Listing 4: Hollow Knight (Seller: IndieDev) - CHEAP
INSERT INTO listing (status, price, game_id, seller_id, created_at) VALUES
('Ongoing', 9.99, 6, 3, NOW() - INTERVAL '15 days');
INSERT INTO game_item (key_value, region, game_id, listing_id, owner_id) VALUES
('HOLLOW-PC-001', 'Global', 6, 4, 5),
('HOLLOW-PC-002', 'Global', 6, 4, 5);

-- Listing 5: EA SPORTS FC 26 (Seller: GamerX) - Will make this SOLD OUT via orders
INSERT INTO listing (status, price, game_id, seller_id, created_at) VALUES
('Ongoing', 19.99, 3, 2, NOW() - INTERVAL '20 days');
INSERT INTO game_item (key_value, region, game_id, listing_id, owner_id) VALUES
('EAFC26-XB-001', 'EU', 3, 5, 4);

-- 7. SIMULATING ORDERS (This tests your triggers!)

-- SCENARIO A: Complete Order for Alice (Buying Elden Ring)
-- 1. Create Pending Order
INSERT INTO orders (status, total_price, user_id, created_at) VALUES
('Pending', 49.99, 6, NOW() - INTERVAL '3 days'); -- Order 1
-- 2. Link Listing
INSERT INTO order_listing (order_id, listing_id, price_at_purchase) VALUES
(1, 2, 49.99);
-- 3. Pay (Trigger `transfer_game_on_payment_completed` fires here!)
-- This moves one ELDEN-GL key to Alice and sets Order 1 to 'Completed'
INSERT INTO payment (payment_method, payment_status, order_id, date) VALUES
('PayPal', 'Completed', 1, NOW() - INTERVAL '3 days');

-- SCENARIO B: Complete Order for Bob (Buying Cyberpunk AND Hollow Knight)
-- 1. Create Pending Order
INSERT INTO orders (status, total_price, user_id, created_at) VALUES
('Pending', 39.98, 3, NOW() - INTERVAL '2 days'); -- Order 2
-- 2. Link Listings
INSERT INTO order_listing (order_id, listing_id, price_at_purchase) VALUES
(2, 1, 29.99), -- Cyberpunk
(2, 4, 9.99);  -- Hollow Knight
-- 3. Pay
INSERT INTO payment (payment_method, payment_status, order_id, date) VALUES
('MBWay', 'Completed', 2, NOW() - INTERVAL '2 days');

-- SCENARIO C: Buy the last EA SPORTS FC 26 key (Triggers Listing Close)
-- 1. Create Pending Order for Alice
INSERT INTO orders (status, total_price, user_id, created_at) VALUES
('Pending', 19.99, 6, NOW() - INTERVAL '1 day'); -- Order 3
-- 2. Link Listing (EA SPORTS FC 26)
INSERT INTO order_listing (order_id, listing_id, price_at_purchase) VALUES
(3, 5, 19.99);
-- 3. Pay
-- Trigger `transfer_game_on_payment_completed` moves the key.
-- Trigger `listing_close_or_open_on_stock_change` sees stock is 0 and sets Listing 5 status to 'Closed'.
INSERT INTO payment (payment_method, payment_status, order_id, date) VALUES
('Credit Card', 'Completed', 3, NOW() - INTERVAL '1 day');

-- SCENARIO D: An Active Cart (Pending)
-- Bob adds Zelda to his cart
INSERT INTO cart_listing (cart_id, listing_id) VALUES
((SELECT cart_id FROM cart WHERE user_id = 3), 3);
UPDATE cart SET total_value = 59.99 WHERE user_id = 3;

-- 8. REVIEWS (Only allowed for games bought in Scenario A, B, C)
INSERT INTO review (user_id, game_id, score, text, date) VALUES
(6, 2, 5, 'Elden Ring is a masterpiece. Thanks for the fast delivery!', NOW() - INTERVAL '2 days'), -- Alice on Elden Ring
(3, 1, 4, 'Cyberpunk runs great now.', NOW() - INTERVAL '1 day'), -- Bob on Cyberpunk
(6, 3, 3, 'Code worked, but game is just okay.', NOW()); -- Alice on EA SPORTS FC 26

-- 9. REPORTS & WISH LISTS
INSERT INTO wishlist (user_id, game_id) VALUES
(3, 4), -- Bob wants Zelda
(6, 5); -- Alice wants RE4

INSERT INTO report (user_id, listing_id, reason, status) VALUES
(3, 1, 'Wrong Information', 'InReview'); -- Bob reports Cyberpunk listing just to test system

-- 10. NOTIFICATIONS
INSERT INTO notification (message, type, read, user_id, date) VALUES
('Your order #1 was successful!', 'PaymentStatus', TRUE, 6, NOW() - INTERVAL '3 days'),
('Your order #3 was successful!', 'PaymentStatus', FALSE, 6, NOW() - INTERVAL '1 day'),
('Welcome to KeyBlitz!', 'Comment', TRUE, 3, NOW() - INTERVAL '5 days');
