-- TrendyWear sample product seed script
-- Compatible with current schema:
-- products(category_id, name, slug, description, short_description, price, sale_price, sku, stock_quantity, is_sale, is_new, is_active, image, meta_title, meta_description, created_at, updated_at)
--
-- Notes:
-- 1) This script maps products to SUBCATEGORY category_id values so parent and child category filters work.
-- 2) It inserts 3 products per subcategory (51 products total).
-- 3) "image_url" from your request is stored in the "image" column used by this project.

START TRANSACTION;

-- Resolve category IDs by parent + child names (works even if IDs differ per environment)
SET @cat_men_shirts = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Shirts' AND p.name = 'Men'
    LIMIT 1
);
SET @cat_men_pants = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Pants' AND p.name = 'Men'
    LIMIT 1
);
SET @cat_men_jackets = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Jackets' AND p.name = 'Men'
    LIMIT 1
);
SET @cat_men_suits = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Suits' AND p.name = 'Men'
    LIMIT 1
);

SET @cat_women_dresses = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Dresses' AND p.name = 'Women'
    LIMIT 1
);
SET @cat_women_tops = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Tops' AND p.name = 'Women'
    LIMIT 1
);
SET @cat_women_skirts = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Skirts' AND p.name = 'Women'
    LIMIT 1
);
SET @cat_women_shoes = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Shoes' AND p.name = 'Women'
    LIMIT 1
);

SET @cat_kids_boys = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Boys' AND p.name = 'Kids'
    LIMIT 1
);
SET @cat_kids_girls = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Girls' AND p.name = 'Kids'
    LIMIT 1
);
SET @cat_kids_baby = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Baby' AND p.name = 'Kids'
    LIMIT 1
);

SET @cat_accessories_bags = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Bags' AND p.name = 'Accessories'
    LIMIT 1
);
SET @cat_accessories_watches = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Watches' AND p.name = 'Accessories'
    LIMIT 1
);
SET @cat_accessories_jewelry = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Jewelry' AND p.name = 'Accessories'
    LIMIT 1
);

SET @cat_shoes_sneakers = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Sneakers' AND p.name = 'Shoes'
    LIMIT 1
);
SET @cat_shoes_boots = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Boots' AND p.name = 'Shoes'
    LIMIT 1
);
SET @cat_shoes_sandals = (
    SELECT c.id FROM categories c
    JOIN categories p ON c.parent_id = p.id
    WHERE c.name = 'Sandals' AND p.name = 'Shoes'
    LIMIT 1
);

INSERT INTO products (
    category_id,
    name,
    slug,
    description,
    short_description,
    price,
    sale_price,
    sku,
    stock_quantity,
    is_sale,
    is_new,
    is_active,
    image,
    meta_title,
    meta_description,
    created_at,
    updated_at
) VALUES
-- Men > Shirts
(@cat_men_shirts, 'Classic White Oxford Shirt', 'classic-white-oxford-shirt', 'A timeless white oxford shirt with breathable cotton fabric and a tailored silhouette for office and smart casual looks.', 'Breathable cotton oxford shirt with modern tailored fit.', 69.90, 54.90, 'MSH-001', 42, 1, 0, 1, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&h=1000&fit=crop', 'Classic White Oxford Shirt | TrendyWear', 'Shop the Classic White Oxford Shirt at TrendyWear. Clean tailoring, premium cotton comfort, and versatile style.', '2026-01-05 10:00:00', '2026-01-05 10:00:00'),
(@cat_men_shirts, 'Slim Fit Casual Denim Shirt', 'slim-fit-casual-denim-shirt', 'Soft wash denim shirt designed for everyday comfort with a slim profile and button-down collar.', 'Soft wash denim shirt for everyday wear.', 59.90, NULL, 'MSH-002', 36, 0, 1, 1, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&h=1000&fit=crop', 'Slim Fit Casual Denim Shirt | TrendyWear', 'Discover a slim fit denim shirt with lightweight comfort and easy styling for daily outfits.', '2026-01-09 09:30:00', '2026-01-09 09:30:00'),
(@cat_men_shirts, 'Formal Business Pinstripe Shirt', 'formal-business-pinstripe-shirt', 'Professional pinstripe shirt with crisp structure and easy-care fabric for long workdays.', 'Pinstripe business shirt with crisp formal finish.', 79.90, 64.90, 'MSH-003', 28, 1, 0, 1, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&h=1000&fit=crop', 'Formal Business Pinstripe Shirt | TrendyWear', 'Elevate your business wardrobe with this formal pinstripe shirt built for sharp and polished looks.', '2026-01-12 14:10:00', '2026-01-12 14:10:00'),

-- Men > Pants
(@cat_men_pants, 'Tailored Chino Trousers', 'tailored-chino-trousers', 'Refined chino trousers with stretch twill construction and clean taper for smart casual outfits.', 'Tailored stretch chinos with clean tapered leg.', 74.90, NULL, 'MPA-001', 31, 0, 0, 1, 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&h=1000&fit=crop', 'Tailored Chino Trousers | TrendyWear', 'Shop tailored chino trousers with modern fit and all-day comfort at TrendyWear.', '2026-01-14 11:15:00', '2026-01-14 11:15:00'),
(@cat_men_pants, 'Stretch Slim Fit Jeans', 'stretch-slim-fit-jeans', 'Classic slim denim jeans with stretch comfort and a deep indigo finish for versatile styling.', 'Slim fit stretch jeans in deep indigo wash.', 84.90, 69.90, 'MPA-002', 44, 1, 0, 1, 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&h=1000&fit=crop', 'Stretch Slim Fit Jeans | TrendyWear', 'Explore slim fit jeans with flexible stretch and premium finish for daily wear.', '2026-01-16 16:45:00', '2026-01-16 16:45:00'),
(@cat_men_pants, 'Relaxed Linen Drawstring Pants', 'relaxed-linen-drawstring-pants', 'Lightweight linen blend pants with relaxed fit and drawstring waist, ideal for warm weather.', 'Relaxed linen pants with drawstring comfort.', 64.90, NULL, 'MPA-003', 26, 0, 1, 1, 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&h=1000&fit=crop', 'Relaxed Linen Drawstring Pants | TrendyWear', 'Stay cool in relaxed linen drawstring pants designed for comfort and effortless style.', '2026-01-20 13:20:00', '2026-01-20 13:20:00'),

-- Men > Jackets
(@cat_men_jackets, 'Lightweight Bomber Jacket', 'lightweight-bomber-jacket', 'Urban bomber jacket with ribbed cuffs, zip front, and lightweight shell for all-season layering.', 'Lightweight bomber with modern urban silhouette.', 119.90, 99.90, 'MJA-001', 22, 1, 0, 1, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=1000&fit=crop', 'Lightweight Bomber Jacket | TrendyWear', 'Add edge to your wardrobe with this lightweight bomber jacket built for clean layered looks.', '2026-01-22 10:40:00', '2026-01-22 10:40:00'),
(@cat_men_jackets, 'Water-Resistant Field Jacket', 'water-resistant-field-jacket', 'Functional field jacket with multiple pockets and water-resistant fabric for everyday outdoor use.', 'Utility field jacket with water-resistant shell.', 139.90, NULL, 'MJA-002', 18, 0, 0, 1, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=1000&fit=crop', 'Water-Resistant Field Jacket | TrendyWear', 'Shop durable field jacket styling with practical pockets and weather-ready comfort.', '2026-01-25 12:00:00', '2026-01-25 12:00:00'),
(@cat_men_jackets, 'Wool Blend Winter Coat', 'wool-blend-winter-coat', 'Premium wool blend coat with structured cut and warm lining for elevated cold-weather dressing.', 'Warm wool blend coat with structured tailoring.', 189.90, 159.90, 'MJA-003', 12, 1, 0, 1, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=1000&fit=crop', 'Wool Blend Winter Coat | TrendyWear', 'Stay warm in style with this wool blend winter coat featuring premium tailoring and comfort.', '2026-01-28 15:35:00', '2026-01-28 15:35:00'),

-- Men > Suits
(@cat_men_suits, 'Modern Fit Two-Piece Suit', 'modern-fit-two-piece-suit', 'A polished two-piece suit with modern fit tailoring, ideal for weddings, events, and formal meetings.', 'Modern fit suit for formal and special occasions.', 249.90, NULL, 'MSU-001', 14, 0, 0, 1, 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=800&h=1000&fit=crop', 'Modern Fit Two-Piece Suit | TrendyWear', 'Shop a sharp modern fit two-piece suit tailored for sophisticated formal wear.', '2026-01-30 09:50:00', '2026-01-30 09:50:00'),
(@cat_men_suits, 'Charcoal Executive Suit', 'charcoal-executive-suit', 'Executive charcoal suit made with wrinkle-resistant fabric and clean finishing for boardroom-ready style.', 'Charcoal executive suit with premium finish.', 289.90, 249.90, 'MSU-002', 9, 1, 0, 1, 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=800&h=1000&fit=crop', 'Charcoal Executive Suit | TrendyWear', 'Command attention in this charcoal executive suit built for confidence and comfort.', '2026-02-02 11:10:00', '2026-02-02 11:10:00'),
(@cat_men_suits, 'Navy Wedding Suit Set', 'navy-wedding-suit-set', 'Refined navy suit set featuring elegant drape and premium construction for memorable formal occasions.', 'Navy suit set crafted for events and ceremonies.', 319.90, NULL, 'MSU-003', 7, 0, 1, 1, 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=800&h=1000&fit=crop', 'Navy Wedding Suit Set | TrendyWear', 'Discover this navy wedding suit set with elevated tailoring and timeless formal appeal.', '2026-02-05 16:25:00', '2026-02-05 16:25:00'),

-- Women > Dresses
(@cat_women_dresses, 'Floral Summer Dress', 'floral-summer-dress', 'Flowy floral dress with lightweight fabric and flattering waistline perfect for warm-weather outings.', 'Lightweight floral dress with airy flow.', 89.90, 69.90, 'WDR-001', 38, 1, 0, 1, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=800&h=1000&fit=crop', 'Floral Summer Dress | TrendyWear', 'Shop our floral summer dress designed for comfort, elegance, and effortless style.', '2026-02-07 10:00:00', '2026-02-07 10:00:00'),
(@cat_women_dresses, 'Elegant Evening Dress', 'elegant-evening-dress', 'An elegant evening dress with refined drape and statement silhouette for dinners and formal events.', 'Elegant evening dress with refined silhouette.', 179.90, NULL, 'WDR-002', 16, 0, 0, 1, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=800&h=1000&fit=crop', 'Elegant Evening Dress | TrendyWear', 'Turn heads with this elegant evening dress crafted for elevated evening styling.', '2026-02-09 13:35:00', '2026-02-09 13:35:00'),
(@cat_women_dresses, 'Casual Cotton Midi Dress', 'casual-cotton-midi-dress', 'Soft cotton midi dress with relaxed cut and breathable feel for daily wear and weekend comfort.', 'Casual midi dress in breathable cotton.', 99.90, NULL, 'WDR-003', 27, 0, 1, 1, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=800&h=1000&fit=crop', 'Casual Cotton Midi Dress | TrendyWear', 'Find comfort and style in this casual cotton midi dress made for everyday movement.', '2026-02-12 15:05:00', '2026-02-12 15:05:00'),

-- Women > Tops
(@cat_women_tops, 'Ribbed Knit Crop Top', 'ribbed-knit-crop-top', 'Soft ribbed knit crop top with stretch comfort and flattering cut for modern everyday styling.', 'Ribbed knit crop top with soft stretch fit.', 49.90, NULL, 'WTO-001', 52, 0, 0, 1, 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=800&h=1000&fit=crop', 'Ribbed Knit Crop Top | TrendyWear', 'Shop a ribbed knit crop top that pairs effortlessly with denim, skirts, and layered looks.', '2026-02-13 11:20:00', '2026-02-13 11:20:00'),
(@cat_women_tops, 'Satin Wrap Blouse', 'satin-wrap-blouse', 'Silky satin wrap blouse with elegant drape and versatile styling from office to evening.', 'Satin wrap blouse with polished drape.', 69.90, 54.90, 'WTO-002', 34, 1, 0, 1, 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=800&h=1000&fit=crop', 'Satin Wrap Blouse | TrendyWear', 'Elevate your wardrobe with this satin wrap blouse designed for effortless sophistication.', '2026-02-15 09:15:00', '2026-02-15 09:15:00'),
(@cat_women_tops, 'Oversized Graphic Tee', 'oversized-graphic-tee', 'Relaxed oversized graphic tee in soft cotton jersey for casual comfort and street-ready style.', 'Oversized graphic tee with relaxed silhouette.', 39.90, NULL, 'WTO-003', 47, 0, 1, 1, 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=800&h=1000&fit=crop', 'Oversized Graphic Tee | TrendyWear', 'Get an easy off-duty look with this oversized graphic tee in premium soft cotton.', '2026-02-18 14:50:00', '2026-02-18 14:50:00'),

-- Women > Skirts
(@cat_women_skirts, 'High-Waist Pleated Skirt', 'high-waist-pleated-skirt', 'Elegant pleated skirt with high-rise waist and flowing movement for day-to-night outfits.', 'High-waist pleated skirt with elegant flow.', 79.90, NULL, 'WSK-001', 29, 0, 0, 1, 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=800&h=1000&fit=crop', 'High-Waist Pleated Skirt | TrendyWear', 'Shop this high-waist pleated skirt for polished styling and flattering movement.', '2026-02-20 10:30:00', '2026-02-20 10:30:00'),
(@cat_women_skirts, 'A-Line Denim Skirt', 'a-line-denim-skirt', 'Classic A-line denim skirt with structured fit and versatile styling for casual city wear.', 'A-line denim skirt with classic structure.', 69.90, 54.90, 'WSK-002', 33, 1, 0, 1, 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=800&h=1000&fit=crop', 'A-Line Denim Skirt | TrendyWear', 'Explore this A-line denim skirt for everyday comfort and effortless pairings.', '2026-02-21 16:10:00', '2026-02-21 16:10:00'),
(@cat_women_skirts, 'Satin Slip Skirt', 'satin-slip-skirt', 'Smooth satin slip skirt with bias cut silhouette for minimalist styling and soft drape.', 'Satin slip skirt with smooth elegant drape.', 89.90, NULL, 'WSK-003', 21, 0, 1, 1, 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=800&h=1000&fit=crop', 'Satin Slip Skirt | TrendyWear', 'Style this satin slip skirt with knits or blouses for a refined modern look.', '2026-02-23 12:40:00', '2026-02-23 12:40:00'),

-- Women > Shoes
(@cat_women_shoes, 'Pointed Toe Heels', 'pointed-toe-heels', 'Elegant pointed toe heels with cushioned insole and sleek finish for formal and party looks.', 'Pointed heels with cushioned comfort.', 129.90, 99.90, 'WSH-001', 19, 1, 0, 1, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=800&h=1000&fit=crop', 'Pointed Toe Heels | TrendyWear', 'Step out in style with pointed toe heels designed for elegant all-day wear.', '2026-02-24 15:55:00', '2026-02-24 15:55:00'),
(@cat_women_shoes, 'Everyday White Sneakers', 'everyday-white-sneakers', 'Clean white sneakers with lightweight sole and soft lining built for daily urban wear.', 'Clean white sneakers for everyday wear.', 109.90, NULL, 'WSH-002', 24, 0, 0, 1, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=800&h=1000&fit=crop', 'Everyday White Sneakers | TrendyWear', 'Shop everyday white sneakers with versatile comfort and modern minimal design.', '2026-02-26 09:45:00', '2026-02-26 09:45:00'),
(@cat_women_shoes, 'Block Heel Ankle Boots', 'block-heel-ankle-boots', 'Stylish ankle boots with stable block heel and side zip closure for easy wear.', 'Ankle boots with stable block heel design.', 149.90, NULL, 'WSH-003', 15, 0, 1, 1, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=800&h=1000&fit=crop', 'Block Heel Ankle Boots | TrendyWear', 'Discover block heel ankle boots that combine confidence, comfort, and modern appeal.', '2026-02-27 11:05:00', '2026-02-27 11:05:00'),

-- Kids > Boys
(@cat_kids_boys, 'Boys Graphic Hoodie', 'boys-graphic-hoodie', 'Comfortable boys hoodie with playful graphics and soft fleece interior for daily activity.', 'Soft fleece hoodie with playful graphic print.', 44.90, NULL, 'KBO-001', 40, 0, 0, 1, 'https://images.unsplash.com/photo-1519235106638-35e35556b40d?w=800&h=1000&fit=crop', 'Boys Graphic Hoodie | TrendyWear', 'Keep kids cozy with this boys graphic hoodie made for active daily wear.', '2026-02-28 14:15:00', '2026-02-28 14:15:00'),
(@cat_kids_boys, 'Boys Slim Jogger Pants', 'boys-slim-jogger-pants', 'Stretch jogger pants for boys with elastic waistband and tapered leg for comfort and movement.', 'Slim jogger pants with stretch comfort.', 34.90, 27.90, 'KBO-002', 46, 1, 0, 1, 'https://images.unsplash.com/photo-1519235106638-35e35556b40d?w=800&h=1000&fit=crop', 'Boys Slim Jogger Pants | TrendyWear', 'Shop boys slim jogger pants for comfort, flexibility, and modern sporty style.', '2026-03-01 10:25:00', '2026-03-01 10:25:00'),
(@cat_kids_boys, 'Boys School Polo Shirt', 'boys-school-polo-shirt', 'School-ready polo shirt with breathable cotton blend, neat collar, and durable stitch quality.', 'School polo shirt in breathable cotton blend.', 24.90, NULL, 'KBO-003', 55, 0, 1, 1, 'https://images.unsplash.com/photo-1519235106638-35e35556b40d?w=800&h=1000&fit=crop', 'Boys School Polo Shirt | TrendyWear', 'Classic boys school polo shirt built for comfort and long-lasting daily use.', '2026-03-01 16:40:00', '2026-03-01 16:40:00'),

-- Kids > Girls
(@cat_kids_girls, 'Girls Ruffle Sleeve Dress', 'girls-ruffle-sleeve-dress', 'Cute ruffle sleeve dress for girls featuring soft fabric and playful silhouette for outings.', 'Ruffle sleeve dress with playful look.', 39.90, NULL, 'KGI-001', 42, 0, 0, 1, 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=800&h=1000&fit=crop', 'Girls Ruffle Sleeve Dress | TrendyWear', 'Shop this girls ruffle sleeve dress for charming style and all-day comfort.', '2026-03-02 09:10:00', '2026-03-02 09:10:00'),
(@cat_kids_girls, 'Girls Printed Leggings Set', 'girls-printed-leggings-set', 'Two-piece leggings set with soft stretch fabric and colorful print perfect for active play.', 'Printed leggings set with soft stretch comfort.', 32.90, 25.90, 'KGI-002', 48, 1, 0, 1, 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=800&h=1000&fit=crop', 'Girls Printed Leggings Set | TrendyWear', 'Discover a fun printed leggings set made for movement and everyday play.', '2026-03-02 12:30:00', '2026-03-02 12:30:00'),
(@cat_kids_girls, 'Girls Denim Jacket', 'girls-denim-jacket', 'Classic girls denim jacket with soft lining and durable stitching for layering in cooler weather.', 'Classic denim jacket for easy layering.', 49.90, NULL, 'KGI-003', 30, 0, 1, 1, 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=800&h=1000&fit=crop', 'Girls Denim Jacket | TrendyWear', 'A stylish girls denim jacket designed for versatile seasonal layering.', '2026-03-02 15:20:00', '2026-03-02 15:20:00'),

-- Kids > Baby
(@cat_kids_baby, 'Baby Cotton Romper Set', 'baby-cotton-romper-set', 'Soft cotton romper set for babies with easy snap buttons and gentle fabric for sensitive skin.', 'Cotton romper set with easy snap buttons.', 29.90, NULL, 'KBA-001', 60, 0, 0, 1, 'https://images.unsplash.com/photo-1522771753035-0a1524aaad94?w=800&h=1000&fit=crop', 'Baby Cotton Romper Set | TrendyWear', 'Keep baby comfortable in this breathable cotton romper set made for daily wear.', '2026-03-03 10:45:00', '2026-03-03 10:45:00'),
(@cat_kids_baby, 'Baby Knit Cardigan', 'baby-knit-cardigan', 'Warm knit cardigan for babies with button front and soft-touch yarn for gentle comfort.', 'Soft knit cardigan for cozy layering.', 34.90, 27.90, 'KBA-002', 35, 1, 0, 1, 'https://images.unsplash.com/photo-1522771753035-0a1524aaad94?w=800&h=1000&fit=crop', 'Baby Knit Cardigan | TrendyWear', 'A cozy baby knit cardigan perfect for layering on cooler days.', '2026-03-03 13:10:00', '2026-03-03 13:10:00'),
(@cat_kids_baby, 'Baby Soft Sole Shoes', 'baby-soft-sole-shoes', 'Lightweight soft sole baby shoes with secure fit and flexible comfort for first steps.', 'Soft sole baby shoes with flexible comfort.', 24.90, NULL, 'KBA-003', 50, 0, 1, 1, 'https://images.unsplash.com/photo-1522771753035-0a1524aaad94?w=800&h=1000&fit=crop', 'Baby Soft Sole Shoes | TrendyWear', 'Shop soft sole baby shoes designed for comfort and early movement support.', '2026-03-03 16:05:00', '2026-03-03 16:05:00'),

-- Accessories > Bags
(@cat_accessories_bags, 'Leather Tote Bag', 'leather-tote-bag', 'Spacious leather tote with durable handles and organized interior for work and daily carry.', 'Premium leather tote with roomy interior.', 119.90, 94.90, 'ABA-001', 20, 1, 0, 1, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=1000&fit=crop', 'Leather Tote Bag | TrendyWear', 'Carry your essentials in this premium leather tote bag with timeless style.', '2026-03-04 09:35:00', '2026-03-04 09:35:00'),
(@cat_accessories_bags, 'Mini Crossbody Bag', 'mini-crossbody-bag', 'Compact crossbody bag with adjustable strap and secure zip pockets for hands-free daily style.', 'Compact crossbody bag with adjustable strap.', 79.90, NULL, 'ABA-002', 26, 0, 0, 1, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=1000&fit=crop', 'Mini Crossbody Bag | TrendyWear', 'Shop a mini crossbody bag that blends convenience, security, and modern style.', '2026-03-04 12:00:00', '2026-03-04 12:00:00'),
(@cat_accessories_bags, 'Travel Backpack', 'travel-backpack', 'Versatile travel backpack with padded straps, laptop sleeve, and multiple compartments for commuting.', 'Travel backpack with laptop sleeve and organizers.', 99.90, NULL, 'ABA-003', 24, 0, 1, 1, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=1000&fit=crop', 'Travel Backpack | TrendyWear', 'Get organized on the go with this travel backpack built for comfort and utility.', '2026-03-04 15:30:00', '2026-03-04 15:30:00'),

-- Accessories > Watches
(@cat_accessories_watches, 'Stainless Steel Chronograph Watch', 'stainless-steel-chronograph-watch', 'Classic chronograph watch with stainless steel case and reliable movement for everyday luxury.', 'Chronograph watch with stainless steel finish.', 199.90, 169.90, 'AWA-001', 14, 1, 0, 1, 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=800&h=1000&fit=crop', 'Stainless Steel Chronograph Watch | TrendyWear', 'Elevate your look with a stainless steel chronograph watch crafted for precision and style.', '2026-03-05 10:20:00', '2026-03-05 10:20:00'),
(@cat_accessories_watches, 'Minimal Mesh Strap Watch', 'minimal-mesh-strap-watch', 'Minimalist watch with slim profile and mesh strap for clean modern styling.', 'Minimal watch with elegant mesh strap.', 149.90, NULL, 'AWA-002', 18, 0, 0, 1, 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=800&h=1000&fit=crop', 'Minimal Mesh Strap Watch | TrendyWear', 'Shop a minimalist mesh strap watch for understated everyday sophistication.', '2026-03-05 13:55:00', '2026-03-05 13:55:00'),
(@cat_accessories_watches, 'Sport Digital Watch', 'sport-digital-watch', 'Water-resistant sport digital watch with clear display and durable strap for active lifestyles.', 'Sport digital watch with durable build.', 89.90, NULL, 'AWA-003', 32, 0, 1, 1, 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=800&h=1000&fit=crop', 'Sport Digital Watch | TrendyWear', 'Track your day with this reliable sport digital watch built for performance.', '2026-03-05 16:15:00', '2026-03-05 16:15:00'),

-- Accessories > Jewelry
(@cat_accessories_jewelry, 'Gold Plated Hoop Earrings', 'gold-plated-hoop-earrings', 'Elegant gold plated hoop earrings with lightweight feel and polished shine for daily glam.', 'Gold plated hoops with lightweight comfort.', 59.90, NULL, 'AJE-001', 45, 0, 0, 1, 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800&h=1000&fit=crop', 'Gold Plated Hoop Earrings | TrendyWear', 'Add polished elegance to your look with gold plated hoop earrings.', '2026-03-06 09:40:00', '2026-03-06 09:40:00'),
(@cat_accessories_jewelry, 'Layered Pendant Necklace', 'layered-pendant-necklace', 'Layered pendant necklace set designed to elevate casual and evening outfits with subtle shine.', 'Layered necklace set with elegant pendant.', 69.90, 54.90, 'AJE-002', 37, 1, 0, 1, 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800&h=1000&fit=crop', 'Layered Pendant Necklace | TrendyWear', 'Shop this layered pendant necklace for effortless elegance and modern layering.', '2026-03-06 12:10:00', '2026-03-06 12:10:00'),
(@cat_accessories_jewelry, 'Sterling Silver Charm Bracelet', 'sterling-silver-charm-bracelet', 'Sterling silver charm bracelet with secure clasp and refined design for gift-ready style.', 'Sterling silver bracelet with delicate charms.', 79.90, NULL, 'AJE-003', 29, 0, 1, 1, 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800&h=1000&fit=crop', 'Sterling Silver Charm Bracelet | TrendyWear', 'Discover a sterling silver charm bracelet made for timeless accessory styling.', '2026-03-06 15:05:00', '2026-03-06 15:05:00'),

-- Shoes > Sneakers
(@cat_shoes_sneakers, 'Urban Street Sneakers', 'urban-street-sneakers', 'Street-style sneakers with cushioned sole and breathable upper for all-day urban comfort.', 'Street sneakers with cushioned comfort.', 129.90, NULL, 'SNE-001', 28, 0, 0, 1, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&h=1000&fit=crop', 'Urban Street Sneakers | TrendyWear', 'Step up your streetwear game with these cushioned urban sneakers.', '2026-03-07 10:00:00', '2026-03-07 10:00:00'),
(@cat_shoes_sneakers, 'Running Performance Sneakers', 'running-performance-sneakers', 'Performance running sneakers with responsive cushioning and lightweight support for active training.', 'Running sneakers with responsive cushioning.', 139.90, 114.90, 'SNE-002', 22, 1, 0, 1, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&h=1000&fit=crop', 'Running Performance Sneakers | TrendyWear', 'Train in comfort with performance sneakers built for speed and support.', '2026-03-07 12:20:00', '2026-03-07 12:20:00'),
(@cat_shoes_sneakers, 'Retro Low-Top Sneakers', 'retro-low-top-sneakers', 'Retro-inspired low-top sneakers with classic paneling and durable sole for everyday wear.', 'Retro low-top sneakers with timeless style.', 119.90, NULL, 'SNE-003', 25, 0, 1, 1, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&h=1000&fit=crop', 'Retro Low-Top Sneakers | TrendyWear', 'Shop retro low-top sneakers for classic style and everyday comfort.', '2026-03-07 15:40:00', '2026-03-07 15:40:00'),

-- Shoes > Boots
(@cat_shoes_boots, 'Leather Chelsea Boots', 'leather-chelsea-boots', 'Premium leather Chelsea boots with elastic side panels and sturdy sole for versatile wear.', 'Leather Chelsea boots with premium finish.', 179.90, NULL, 'SBO-001', 17, 0, 0, 1, 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=800&h=1000&fit=crop', 'Leather Chelsea Boots | TrendyWear', 'Discover leather Chelsea boots designed for comfort, durability, and timeless style.', '2026-03-08 09:15:00', '2026-03-08 09:15:00'),
(@cat_shoes_boots, 'Lace-Up Combat Boots', 'lace-up-combat-boots', 'Bold combat boots with lace-up front and rugged outsole for statement street styling.', 'Lace-up combat boots with rugged outsole.', 189.90, 159.90, 'SBO-002', 13, 1, 0, 1, 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=800&h=1000&fit=crop', 'Lace-Up Combat Boots | TrendyWear', 'Stand out with lace-up combat boots built for bold looks and durable wear.', '2026-03-08 11:50:00', '2026-03-08 11:50:00'),
(@cat_shoes_boots, 'Suede Desert Boots', 'suede-desert-boots', 'Classic suede desert boots with lightweight construction and cushioned footbed for comfort.', 'Suede desert boots with lightweight comfort.', 159.90, NULL, 'SBO-003', 16, 0, 1, 1, 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=800&h=1000&fit=crop', 'Suede Desert Boots | TrendyWear', 'Shop suede desert boots for smart casual style and all-day comfort.', '2026-03-08 14:30:00', '2026-03-08 14:30:00'),

-- Shoes > Sandals
(@cat_shoes_sandals, 'Strappy Flat Sandals', 'strappy-flat-sandals', 'Minimal strappy flat sandals with soft insole for breathable comfort in warm seasons.', 'Strappy flat sandals for easy summer wear.', 69.90, NULL, 'SSA-001', 41, 0, 0, 1, 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=800&h=1000&fit=crop', 'Strappy Flat Sandals | TrendyWear', 'Keep it effortless with strappy flat sandals designed for warm-weather comfort.', '2026-03-08 16:10:00', '2026-03-08 16:10:00'),
(@cat_shoes_sandals, 'Platform Slide Sandals', 'platform-slide-sandals', 'Comfortable platform slide sandals with modern silhouette and cushioned sole for daily use.', 'Platform slide sandals with modern profile.', 79.90, 62.90, 'SSA-002', 36, 1, 0, 1, 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=800&h=1000&fit=crop', 'Platform Slide Sandals | TrendyWear', 'Shop platform slide sandals offering comfort, lift, and clean everyday style.', '2026-03-08 18:05:00', '2026-03-08 18:05:00'),
(@cat_shoes_sandals, 'Comfort Sport Sandals', 'comfort-sport-sandals', 'Sport sandals with adjustable straps, grippy outsole, and ergonomic footbed for active days.', 'Sport sandals with adjustable strap support.', 89.90, NULL, 'SSA-003', 33, 0, 1, 1, 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=800&h=1000&fit=crop', 'Comfort Sport Sandals | TrendyWear', 'Explore comfort sport sandals made for movement, grip, and daily versatility.', '2026-03-08 20:15:00', '2026-03-08 20:15:00');

COMMIT;

-- Optional verification query (shows category + subcategory grouping)
SELECT
    p.id,
    p.name AS product_name,
    parent.name AS category,
    child.name AS subcategory,
    p.price,
    p.stock_quantity,
    p.created_at
FROM products p
JOIN categories child ON p.category_id = child.id
LEFT JOIN categories parent ON child.parent_id = parent.id
ORDER BY parent.name, child.name, p.name;
