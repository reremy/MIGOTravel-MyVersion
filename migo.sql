-- User Table
CREATE TABLE user (
    userID INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    pw VARCHAR(255) NOT NULL,
    phoneNum VARCHAR(15) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    createdAt TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP()
);

-- Package Table
CREATE TABLE package (
    packageID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('Budget', 'Honeymoon', 'Premium') NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    duration INT NOT NULL
);

-- Location Table
CREATE TABLE location (
    locationID INT AUTO_INCREMENT PRIMARY KEY,
    locationName VARCHAR(100) NOT NULL
);

-- Accommodation Table
CREATE TABLE accomodation (
    accID INT AUTO_INCREMENT PRIMARY KEY,
    accName VARCHAR(100) NOT NULL,
    locationID INT,
    roomtype VARCHAR(100) NOT NULL,
    availability BOOLEAN NOT NULL,
    FOREIGN KEY (locationID) REFERENCES location(locationID)
);

-- Activity Table
CREATE TABLE activity (
    activityID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    locationID INT,
    packageID INT,
    img VARCHAR(255),
    availability BOOLEAN NOT NULL,
    FOREIGN KEY (locationID) REFERENCES location(locationID),
    FOREIGN KEY (packageID) REFERENCES package(packageID)
);

-- Blog Table
CREATE TABLE blog (
    blogID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    img VARCHAR(255),
    author VARCHAR(50) NOT NULL,
    date DATE NOT NULL
);

-- Reservation Table
CREATE TABLE reservation (
    reservationID INT AUTO_INCREMENT PRIMARY KEY,
    userID INT,
    packageID INT,
    accomodationID INT,
    price DECIMAL(10, 2) NOT NULL,
    status ENUM('Paid', 'Unpaid') NOT NULL,
    date DATE NOT NULL,
    duration INT NOT NULL,
    pax INT NOT NULL DEFAULT 1,
    FOREIGN KEY (userID) REFERENCES user(userID),
    FOREIGN KEY (packageID) REFERENCES package(packageID),
    FOREIGN KEY (accomodationID) REFERENCES accomodation(accID)
);

-- Review Table
CREATE TABLE review (
    reviewID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    img VARCHAR(255),
    userID INT NOT NULL,
    date DATE NOT NULL,
    packageID INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    FOREIGN KEY (packageID) REFERENCES package(packageID),
    FOREIGN KEY (userID) REFERENCES user(userID)
);
