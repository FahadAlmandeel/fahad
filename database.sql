CREATE DATABASE esim_db;
USE esim_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE countries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    image_url VARCHAR(255)
);

CREATE TABLE plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    country_id INT,
    data_amount VARCHAR(50),
    duration_days INT,
    price DECIMAL(10, 2),
    calls INT DEFAULT NULL,
    FOREIGN KEY (country_id) REFERENCES countries(id)
);

CREATE TABLE esims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    esim_number VARCHAR(50) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE bundles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    esim_id INT,
    plan_id INT,
    activated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (esim_id) REFERENCES esims(id),
    FOREIGN KEY (plan_id) REFERENCES plans(id)
);

-- Insert admin user
INSERT INTO users (email, password, is_admin) VALUES ('admin@gmail.com', '$2y$10$6gX8Y4Z3X8Y4Z3X8Y4Z3XuY4Z3X8Y4Z3X8Y4Z3X8Y4Z3X8Y4Z3X8', TRUE);

-- Insert countries with updated image URLs
INSERT INTO countries (name, image_url) VALUES 
('Egypt', 'https://www.insightvacations.com/media/hl4fhw1t/large-full-sphynx-profile-pyramid-giza-egypt-178375366.jpg'),
('Iraq', 'https://againstthecompass.com/wp-content/uploads/2018/09/erbil-travel.jpg'),
('Jordan', 'https://www.travelwithme.com.au/wp-content/uploads/2023/02/Jordan1-2048x1152.jpg'),
('Kuwait', 'https://statemag.state.gov/wp-content/uploads/2019/10/POM-KUWAIT-18.jpg'),
('Oman', 'https://assets.hrewards.com/assets/jpg.large_Adobe_Stock_197282114_Muttrah_Corniche_Muscat_Oman_6ef36ef457.jpg?optimize'),
('Qatar', 'https://skift.com/wp-content/uploads/2025/01/raffles-doha-luxury-hotel-accor.jpg'),
('Russia', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/85/Saint_Basil%27s_Cathedral_and_the_Red_Square.jpg/960px-Saint_Basil%27s_Cathedral_and_the_Red_Square.jpg'),
('Saudi Arabia', 'https://www.hospitalitynewsmag.com/wp-content/uploads/2021/12/saudi-arabia-2048x1367.jpg'),
('Thailand', 'https://images.ctfassets.net/wv75stsetqy3/DaKdXY2tkQGWeVQiCbSx7/ac01166282697e4e0cafb99180d35cd1/Thailand_Featured.jpg?q=60&fit=fill&fm=webp'),
('Turkey', 'https://www.traveldailymedia.com/assets/2021/04/shutterstock_1186953700.jpg'),
('United Arab Emirates', 'https://admin.expatica.com/ae/wp-content/uploads/sites/15/2019/11/united-arab-emirates-1536x1024.jpg'),
('United Kingdom', 'https://career-advice.jobs.ac.uk/wp-content/uploads/london-e1634207674493.jpg.optimal.jpg');

-- Insert Zain Bahrain roaming plans (converted BHD to USD, 1 BHD ≈ 2.65 USD)
INSERT INTO plans (country_id, data_amount, duration_days, price, calls) VALUES
(1, '8GB', 15, 29.15, NULL),           -- Egypt: 11.00 BHD
(2, '20GB', 30, 26.24, NULL),          -- Iraq: 9.90 BHD
(3, '4GB', 15, 29.15, NULL),           -- Jordan: 11.00 BHD
(4, '1GB', 7, 5.83, NULL),             -- Kuwait Bundle 1: 2.20 BHD
(4, '10GB', 7, 14.58, NULL),           -- Kuwait Bundle 2: 5.50 BHD
(5, '1GB', 7, 5.83, NULL),             -- Oman Bundle 1: 2.20 BHD
(5, '10GB', 7, 14.58, NULL),           -- Oman Bundle 2: 5.50 BHD
(6, '1GB', 7, 5.83, NULL),             -- Qatar Bundle 1: 2.20 BHD
(6, '10GB', 7, 14.58, NULL),           -- Qatar Bundle 2: 5.50 BHD
(7, '8GB', 15, 29.15, NULL),           -- Russia: 11.00 BHD
(8, '1GB', 7, 5.83, NULL),             -- Saudi Arabia Bundle 1: 2.20 BHD
(8, '4GB', 30, 14.58, NULL),           -- Saudi Arabia Bundle 2: 5.50 BHD
(8, '15GB', 15, 29.15, 200),           -- Saudi Arabia Voice & Data Bundle 1: 11.00 BHD
(8, '30GB', 30, 43.73, 200),           -- Saudi Arabia Voice & Data Bundle 2: 16.50 BHD
(9, '10GB', 7, 14.58, NULL),           -- Thailand: 5.50 BHD
(10, '30GB', 15, 29.15, NULL),         -- Turkey: 11.00 BHD
(11, '1GB', 7, 5.83, NULL),            -- UAE Bundle 1: 2.20 BHD
(11, '10GB', 7, 14.58, NULL),          -- UAE Bundle 2: 5.50 BHD
(12, '30GB', 15, 29.15, NULL);         -- United Kingdom: 11.00 BHD