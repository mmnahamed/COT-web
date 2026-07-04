create database tech_db;
use tech_db;
CREATE TABLE users (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
create table course (
	c_id int not null primary key auto_increment,
    c_name varchar(100) not null unique,
    c_duration int not null,
    c_level varchar(10),
    c_section varchar(50) not null
);
create table application (
	a_id int primary key auto_increment,
    username VARCHAR(50) NOT NULL,
    a_f_name varchar(255) not null,
    a_nic varchar(10) not null,
    a_address varchar(255) not null,
    a_email varchar(100) not null,
    a_contact varchar(10) not null,
    c_id int not null,
    applied_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (c_id) REFERENCES course(c_id)
);


insert into course (c_name,c_duration,c_level,c_section) 
values ('NDICT',12,'05','dip');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Construction Technology',12,'05','dip');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Automated Motor Technology',12,'05','dip');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Quantity Servaying',12,'05','dip');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Cert. ICT',6,'04','cert');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Advanced Career Skills',6,'04','cert');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Secretarial Practice',6,'04','cert');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Network Engineering',24,'06','ad_dip');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Plumbing',12,'','voc');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Gas & Arc Welding',12,'','voc');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Industrial Elecrician',12,'','voc');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Motor Technician',12,'','voc');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Fitter Technician',12,'','voc');
insert into course (c_name,c_duration,c_level,c_section) 
values ('Auto Mobile Electrician',12,'','voc');

#SELECT application.username, application.c_id, course.c_name, application.applied_at
#FROM application
#INNER JOIN course ON application.c_id=course.c_id;


#select*from users;
#insert into users (id,username,password,email,created_at) values ();