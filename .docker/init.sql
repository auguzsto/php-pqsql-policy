CREATE USER application WITH PASSWORD 'application';
ALTER DEFAULT PRIVILEGES IN SCHEMA public 
GRANT SELECT, INSERT, UPDATE, DELETE ON TABLES TO application;
ALTER DEFAULT PRIVILEGES IN SCHEMA public 
GRANT USAGE, SELECT ON SEQUENCES TO application;

CREATE TABLE auth (
	id SERIAL PRIMARY KEY,
	username VARCHAR(50) UNIQUE,
	password TEXT
);

INSERT INTO auth (username, password) VALUES ('augusto', 123456);

CREATE TABLE roles (
	table_name TEXT,
	username text,
	can_select BOOLEAN,
	can_insert BOOLEAN,
	can_update BOOLEAN,
	can_delete BOOLEAN
);

CREATE TABLE orders (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50)
);

INSERT INTO orders (name) VALUES 
    ('Hardware Purchase'),
    ('Software License'),
    ('Monthly Subscription'),
    ('Technical Consulting'),
    ('Cloud Service Fee'),
    ('Preventive Maintenance'),
    ('Memory Upgrade'),
    ('Antivirus License'),
    ('Remote Support'),
    ('Internal Training'),
    ('Managed Backup'),
    ('Web Development'),
    ('24/7 Monitoring'),
    ('Network Configuration'),
    ('Security Audit');

ALTER TABLE orders ENABLE ROW LEVEL SECURITY;

CREATE POLICY orders_policy_select ON orders
FOR SELECT
USING (
	EXISTS(
		SELECT 1 FROM roles 
		WHERE table_name = 'orders' 
		AND username = (SELECT NULLIF(current_setting('myvars.user_auth', true), '')) 
		AND can_select = true
	)
);

CREATE POLICY orders_policy_insert ON orders
FOR INSERT
WITH CHECK (
	EXISTS(
		SELECT 1 FROM roles 
		WHERE table_name = 'orders' 
		AND username = (SELECT NULLIF(current_setting('myvars.user_auth', true), '')) 
		AND can_insert = true
	)
);

CREATE POLICY orders_policy_update ON orders
FOR UPDATE
WITH CHECK (
	EXISTS(
		SELECT 1 FROM roles 
		WHERE table_name = 'orders' 
		AND username = (SELECT NULLIF(current_setting('myvars.user_auth', true), '')) 
		AND can_update = true
	)
);

CREATE POLICY orders_policy_delete ON orders
FOR SELECT
USING (
	EXISTS(
		SELECT 1 FROM roles 
		WHERE table_name = 'orders' 
		AND username = (SELECT NULLIF(current_setting('myvars.user_auth', true), '')) 
		AND can_delete = true
	)
);