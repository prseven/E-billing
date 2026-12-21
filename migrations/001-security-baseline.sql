-- Existing-database migration for the security branch.
-- BACK UP FIRST. Run once against a staging copy and verify all data before production.
-- This migration does not convert legacy monetary VARCHAR columns; see README-SECURITY.md.

ALTER TABLE users
  MODIFY COLUMN password VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'staff';

ALTER TABLE customers ENGINE=InnoDB;
ALTER TABLE invoices ENGINE=InnoDB;
ALTER TABLE invoice_items ENGINE=InnoDB;
ALTER TABLE products ENGINE=InnoDB;
ALTER TABLE store_customers ENGINE=InnoDB;

-- After migration, promote exactly one trusted account to administrator:
-- UPDATE users SET role = 'admin' WHERE id = <verified-user-id>;
-- Do not use an untrusted user ID. Change the account password before promotion.
