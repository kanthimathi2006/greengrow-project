CREATE DATABASE greengrow;

USE greengrow;

//USERS

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    address TEXT,
    mobile VARCHAR(15),
    password VARCHAR(100)
);

//ADMIN LOGIN

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

//PLANTS

CREATE TABLE plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    category VARCHAR(50),
    price INT,
    image VARCHAR(255)
);
ALTER TABLE plants 

ADD offer_price DECIMAL(10,2),
ADD discount_percent INT,
ADD offer_type VARCHAR(50),
ADD offer_start DATETIME,
ADD offer_end DATETIME,
ADD festival_name VARCHAR(100),
ADD is_today_special TINYINT(1) DEFAULT 0;


//orders


CREATE TABLE orders (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100),
plant_name VARCHAR(100),
quantity INT,
price DECIMAL(10,2),
total DECIMAL(10,2),
payment_method VARCHAR(50),
status VARCHAR(50) DEFAULT 'Booked',
return_status VARCHAR(50) DEFAULT 'Not Returned',
order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



//order_items

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    plant_id INT,
    quantity INT,
    price DECIMAL(10,2)
);


//offers

CREATE TABLE offers (
id INT AUTO_INCREMENT PRIMARY KEY,
plant_id INT,
discount_percent INT,
offer_type VARCHAR(50),
start_date DATETIME,
end_date DATETIME,
festival_name VARCHAR(100)
);



//Weather 

CREATE TABLE weather_plants (
id INT AUTO_INCREMENT PRIMARY KEY,
plant_name VARCHAR(100),
weather_type VARCHAR(50),
temperature_range VARCHAR(50),
watering VARCHAR(100),
description TEXT,
image VARCHAR(255)
);

//season 


CREATE TABLE season_plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(100),
    season VARCHAR(50),
    description TEXT,
    image VARCHAR(200)
);


//plant_care

CREATE TABLE plant_care (
id INT AUTO_INCREMENT PRIMARY KEY,
category VARCHAR(100),
measurement VARCHAR(255),
tips TEXT,
advantages TEXT,
avoid TEXT
);

INSERT INTO plant_care(category,measurement,tips,advantages,avoid) VALUES

('Watering',
'Small plants – 150ml, Medium plants – 300ml, Large plants – 500ml. Frequency: Every 2–3 days.',
'Check soil moisture before watering. Morning watering is best. Use room temperature water.',
'Helps roots absorb nutrients properly. Improves plant growth and leaf freshness.',
'Avoid overwatering, avoid watering during extreme heat, avoid stagnant water in pot.'),

('Sunlight',
'Indoor plants: 4–6 hours indirect sunlight. Outdoor plants: 6–8 hours direct sunlight. Ideal temperature: 18°C – 30°C.',
'Place plants near windows or balcony. Rotate plants weekly for balanced growth.',
'Improves photosynthesis and leaf color. Helps flowering plants bloom better.',
'Avoid sudden exposure to strong sunlight. Avoid placing indoor plants in dark areas.'),

('Soil and Potting',
'Soil mix: 40% garden soil + 30% cocopeat + 20% compost + 10% sand.',
'Repot plants every 6–12 months. Use pots with drainage holes.',
'Provides good drainage and strong root development.',
'Avoid compact soil, avoid pots without drainage holes.'),

('Fertilizer',
'Apply organic compost every 15 days. Liquid fertilizer every 20 days.',
'Use vermicompost, cow manure or NPK fertilizer for flowering plants.',
'Boosts plant growth and increases flowering and fruit production.',
'Avoid excessive fertilizer because it can damage roots.'),

('Pest Control',
'Spray neem oil every 7 days. Soap water spray every 10 days.',
'Check leaves regularly for insects or spots.',
'Protects plants from aphids, mites and fungal infections.',
'Avoid chemical pesticides frequently as it can harm plant health.');


//cart

CREATE TABLE cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    plant_id INT,
    plant_name VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT,
    total DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

