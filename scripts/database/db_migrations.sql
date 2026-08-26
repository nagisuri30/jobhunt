ALTER TABLE jobs CHANGE company_id school_id int(11) NULL;

ALTER TABLE favourite_applicants CHANGE company_id school_id int(11) NULL;

ALTER TABLE unlocked_users CHANGE company_id school_id int(50) DEFAULT NULL;


ALTER TABLE users ADD COLUMN vit_rego VARCHAR(100) DEFAULT NULL;

ALTER TABLE users ADD COLUMN id_photo varchar(100) DEFAULT NULL;

ALTER TABLE schools ADD COLUMN deligate VARCHAR(60) DEFAULT NULL;

ALTER TABLE schools ADD COLUMN student_enrollments int(11) DEFAULT '0';

ALTER TABLE schools ADD COLUMN abn varchar(155) DEFAULT NULL;

ALTER TABLE users ADD COLUMN IF NOT EXISTS vit_rego VARCHAR(100) DEFAULT NULL;

ALTER TABLE users ADD COLUMN IF NOT EXISTS deligate VARCHAR(60) DEFAULT NULL;
