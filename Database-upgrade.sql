-- Apply to a backed-up deployment before using adaptive password hashes.
ALTER TABLE patients MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE practitioner MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE admin MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE reviews MODIFY medicine_name VARCHAR(255) NOT NULL, MODIFY practitioner_name VARCHAR(255) NOT NULL;
