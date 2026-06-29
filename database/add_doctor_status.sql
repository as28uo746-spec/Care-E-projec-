-- Run this once in phpMyAdmin / MySQL on care_db
-- Adds an approval gate so self-registered doctors don't show up publicly
-- until admin approves them.

ALTER TABLE `doctors`
  ADD COLUMN `status` ENUM('pending','approved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' AFTER `bio`;

-- Mark your existing 3 seeded doctors as already approved
-- (otherwise they'll vanish from the public listing after this change)
UPDATE `doctors` SET `status` = 'approved' WHERE `id` IN (1,2,3);
