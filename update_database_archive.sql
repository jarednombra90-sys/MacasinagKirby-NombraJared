-- SQL script to add 'archived' status to reports table
-- Run this in phpMyAdmin or MySQL command line

-- First, check current status enum values
-- Then update the enum to include 'archived'

ALTER TABLE `reports` 
MODIFY COLUMN `status` ENUM('pending', 'reviewed', 'in_progress', 'resolved', 'archived') DEFAULT 'pending';

-- If the above doesn't work, try this alternative:
-- ALTER TABLE `reports` CHANGE `status` `status` ENUM('pending', 'reviewed', 'in_progress', 'resolved', 'archived') DEFAULT 'pending';


