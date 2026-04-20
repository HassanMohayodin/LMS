CREATE DATABASE LMS;
GO
USE LMS;
GO

CREATE TABLE Roles (
    id INT IDENTITY(1,1) PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE Users (
    id INT IDENTITY(1,1) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    is_active BIT DEFAULT 1,
    created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (role_id) REFERENCES Roles(id) ON DELETE CASCADE
);

CREATE TABLE Books (
    id INT IDENTITY(1,1) PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(50) UNIQUE,
    course_code VARCHAR(50),
    degree_program VARCHAR(100),
    css BIT DEFAULT 0,  -- 1 if valid for CSS exams
    gat BIT DEFAULT 0,  -- 1 if valid for GAT
    status VARCHAR(50) DEFAULT 'available', -- 'available', 'issued', 'requested'
    added_at DATETIME DEFAULT GETDATE()
);

CREATE TABLE BookSuggestions (
    id INT IDENTITY(1,1) PRIMARY KEY,
    semester INT NOT NULL DEFAULT 1,
    course_code VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150),
    created_at DATETIME DEFAULT GETDATE()
);

CREATE TABLE PreIssueRequests (
    id INT IDENTITY(1,1) PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    status VARCHAR(50) DEFAULT 'pending', -- 'pending', 'approved', 'rejected'
    request_date DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (book_id) REFERENCES Books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE CASCADE
);

CREATE TABLE Transactions (
    id INT IDENTITY(1,1) PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    issue_date DATETIME DEFAULT GETDATE(),
    due_date DATETIME NOT NULL,
    return_date DATETIME NULL,
    status VARCHAR(50) DEFAULT 'issued', -- 'issued', 'returned'
    FOREIGN KEY (book_id) REFERENCES Books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE NO ACTION
);

CREATE TABLE Fines (
    id INT IDENTITY(1,1) PRIMARY KEY,
    user_id INT NOT NULL,
    transaction_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending', -- 'pending', 'paid', 'waived'
    created_at DATETIME DEFAULT GETDATE(),
    paid_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE CASCADE,
    FOREIGN KEY (transaction_id) REFERENCES Transactions(id) ON DELETE NO ACTION
);

CREATE TABLE Notifications (
    id INT IDENTITY(1,1) PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(50) NOT NULL, -- 'reminder', 'overdue', 'availability'
    is_read BIT DEFAULT 0,
    created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE CASCADE
);

-- Insert Default Roles
INSERT INTO Roles (name) VALUES ('Admin'), ('Teacher'), ('Student');

-- Insert Default Admin User (Password is 'password123' using PHP password_hash default algorithm)
-- Note: Replace password_hash below if needed. The hash here is for 'password123': $2y$10$wN2X.7d5K1/8yV10s1n7yO7tG.vWdI2O12YpZ2z8/I6j/N.R7D0X.
INSERT INTO Users (name, email, password_hash, role_id) 
VALUES ('Super Admin', 'admin@lms.local', '$2y$10$wN2X.7d5K1/8yV10s1n7yO7tG.vWdI2O12YpZ2z8/I6j/N.R7D0X.', 1);

-- Default Student
INSERT INTO Users (name, email, password_hash, role_id) 
VALUES ('Test Student', 'student@lms.local', '$2y$10$wN2X.7d5K1/8yV10s1n7yO7tG.vWdI2O12YpZ2z8/I6j/N.R7D0X.', 3);

-- Default Teacher
INSERT INTO Users (name, email, password_hash, role_id) 
VALUES ('Test Teacher', 'teacher@lms.local', '$2y$10$wN2X.7d5K1/8yV10s1n7yO7tG.vWdI2O12YpZ2z8/I6j/N.R7D0X.', 2);

-- Insert some dummy books
INSERT INTO Books (title, author, isbn, course_code, degree_program, css, gat)
VALUES 
('Introduction to Relational Databases', 'C.J. Date', '978-0131429383', 'CS301', 'BSCS', 1, 0),
('Software Engineering 10th Ed', 'Ian Sommerville', '978-0133943030', 'SE401', 'BSSE', 0, 1),
('Data Structures and Algorithms', 'Mark Allen Weiss', '978-0321370929', 'CS201', 'BSCS', 1, 1);

-- Dummy Book Suggestions (Semester-wise)
INSERT INTO BookSuggestions (semester, course_code, title, author) VALUES
-- Semester 1
(1, 'CS101', 'Introduction to Computing', 'Peter Norton'),
(1, 'ENG101', 'English for Academic Purposes', 'Glendinning & Holmstrom'),
(1, 'MTH101', 'Calculus and Analytical Geometry', 'Thomas & Finney'),
-- Semester 2
(2, 'CS102', 'Object-Oriented Programming', 'Robert Lafore'),
(2, 'MTH102', 'Linear Algebra', 'Gilbert Strang'),
(2, 'PHY101', 'Applied Physics', 'Halliday, Resnick & Krane'),
-- Semester 3
(3, 'CS201', 'Data Structures and Algorithms', 'Mark Allen Weiss'),
(3, 'CS202', 'Discrete Structures', 'Kenneth H. Rosen'),
(3, 'MTH201', 'Probability and Statistics', 'Walpole Myers'),
-- Semester 4
(4, 'CS301', 'Database Systems', 'Ramez Elmasri'),
(4, 'CS302', 'Computer Organization and Assembly Language', 'Patterson & Hennessy'),
(4, 'CS303', 'Digital Logic Design', 'Morris Mano'),
-- Semester 5
(5, 'SE401', 'Software Engineering', 'Ian Sommerville'),
(5, 'CS401', 'Operating Systems', 'Abraham Silberschatz'),
(5, 'CS402', 'Computer Networks', 'Andrew S. Tanenbaum'),
-- Semester 6
(6, 'CS501', 'Artificial Intelligence', 'Stuart Russell & Peter Norvig'),
(6, 'CS502', 'Theory of Automata', 'Michael Sipser'),
(6, 'CS503', 'Web Engineering', 'Jeffrey C. Jackson'),
-- Semester 7
(7, 'CS601', 'Machine Learning', 'Tom M. Mitchell'),
(7, 'CS602', 'Information Security', 'William Stallings'),
(7, 'CS603', 'Cloud Computing', 'Thomas Erl'),
-- Semester 8
(8, 'CS701', 'Compiler Construction', 'Alfred Aho & Jeffrey Ullman'),
(8, 'CS702', 'Software Project Management', 'Bob Hughes & Mike Cotterell'),
(8, 'CS703', 'Research Methodology for Computing', 'Wayne C. Booth');
