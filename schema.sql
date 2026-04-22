create table products(
	id int auto_increment primary key,
	title varchar(50) not null,
	price decimal(10, 2) not null,
	created_at timestamp default CURRENT_TIMESTAMP
);
