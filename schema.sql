-- Create users table
CREATE TABLE fiverr_clone_users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  contact_number VARCHAR(20),
  is_client BOOLEAN DEFAULT 0,
  bio_description TEXT,
  display_picture VARCHAR(255),
  date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create proposals table
CREATE TABLE proposals (
  proposal_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  description TEXT NOT NULL,
  min_price DECIMAL(10,2) NOT NULL,
  max_price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255),
  proposals_date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES fiverr_clone_users(user_id) ON DELETE CASCADE
);

-- Create offers table
CREATE TABLE offers (
  offer_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  proposal_id INT NOT NULL,
  description TEXT NOT NULL,
  offer_date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES fiverr_clone_users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (proposal_id) REFERENCES proposals(proposal_id) ON DELETE CASCADE
);
