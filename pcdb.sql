-- PCDB DB Import Script



-- Creating the database and selecting it

CREATE OR REPLACE DATABASE pcdb;

USE pcdb;



-- Creating client user with databse privileges

CREATE OR REPLACE USER 'pcdb'@'localhost' IDENTIFIED BY 'pcdb';

GRANT ALL PRIVILEGES ON pcdb.* TO 'pcdb'@'localhost';

FLUSH PRIVILEGES;



-- Creating database table(s)

CREATE TABLE pc (
	id 			INT			NOT NULL		PRIMARY KEY	AUTO_INCREMENT
	,serial		VARCHAR(11) NOT NULL
	,model		VARCHAR(4)	NOT NULL
	,modelYear	VARCHAR(4)	NOT NULL
	,psuPowerW	INT
	,psuBrand	VARCHAR(15)
	,ramSizeKB	INT
	,gpuType	VARCHAR(3)
	,slot1		VARCHAR(40)
	,slot2		VARCHAR(40)
	,slot3		VARCHAR(40)
	,slot4		VARCHAR(40)
	,slot5		VARCHAR(40)
	,slot6		VARCHAR(40)
	,slot7		VARCHAR(40)
	,slot8		VARCHAR(40)
	,fdd1SizeKB	INT
	,fdd1Brand	VARCHAR(15)
	,fdd2SizeKB	INT
	,fdd2Brand	VARCHAR(15)
	,hdd1SizeMB	INT 
	,hdd1Brand	VARCHAR(15)
	,hdd2SizeMB INT 
	,hdd2Brand	VARCHAR(15)
	,details	VARCHAR(255)
);
