-- Run once to assign the local dummy avatar to all existing faculty records.
-- The database default assigns it to future records when profile_image is omitted.
ALTER TABLE faculty
MODIFY profile_image VARCHAR(255) DEFAULT 'assets/images/default-faculty-avatar.svg';

UPDATE faculty
SET profile_image = 'assets/images/default-faculty-avatar.svg'
WHERE profile_image IS NULL OR TRIM(profile_image) = '';
