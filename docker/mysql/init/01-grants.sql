-- Grant the app user access to the TEST database as well (dbname_suffix in test env)
GRANT ALL PRIVILEGES ON `patiss_test`.* TO 'symfony'@'%';
FLUSH PRIVILEGES;
