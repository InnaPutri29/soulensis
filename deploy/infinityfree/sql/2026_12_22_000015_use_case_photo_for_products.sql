-- Run once in phpMyAdmin (InfinityFree) AFTER the deploy that uploads /images/soulensis-case.jpg is green.
-- Same as migration 2026_12_22_000015_use_case_photo_for_products.

UPDATE products
SET images = '["/images/soulensis-case.jpg"]'
WHERE images LIKE '%soulensis\_product.png%';

INSERT INTO migrations (migration, batch)
SELECT '2026_12_22_000015_use_case_photo_for_products', COALESCE(MAX(batch), 0) + 1 FROM migrations;
