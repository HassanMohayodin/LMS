USE LMS;
GO

-- ============================================================
-- STEP 1: Add semester column to Users
-- ============================================================
IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Users' AND COLUMN_NAME='semester')
BEGIN
    ALTER TABLE Users ADD semester INT NOT NULL DEFAULT 5;
    PRINT 'Added semester column to Users.';
END
GO

-- ============================================================
-- STEP 2: Add description to Books
-- ============================================================
IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Books' AND COLUMN_NAME='description')
BEGIN
    ALTER TABLE Books ADD description NVARCHAR(MAX) NULL;
    PRINT 'Added description column to Books.';
END
GO

-- ============================================================
-- STEP 3: Update existing books with descriptions
-- ============================================================
UPDATE Books SET description = 'A comprehensive guide to relational database theory and practice. Covers SQL, normalization, transactions, and database design principles used by professionals worldwide.'
WHERE isbn = '978-0131429383';

UPDATE Books SET description = 'The definitive textbook on software engineering. Covers requirements, design, testing, project management, and agile methodologies with real-world case studies.'
WHERE isbn = '978-0133943030';

UPDATE Books SET description = 'An in-depth exploration of data structures including arrays, linked lists, trees, graphs, and sorting algorithms. Essential reading for every CS student.'
WHERE isbn = '978-0321370929';
GO

-- ============================================================
-- STEP 4: Insert more dummy books (mix of available and issued)
-- ============================================================
IF (SELECT COUNT(*) FROM Books) < 6
BEGIN
    INSERT INTO Books (title, author, isbn, course_code, degree_program, css, gat, status, description) VALUES
    ('Operating Systems: Three Easy Pieces', 'Remzi Arpaci-Dusseau', '978-1985086593', 'CS401', 'BSCS', 0, 0, 'available',
     'A modern approach to operating systems covering virtualization, concurrency, and persistence. Written in a friendly, engaging style with practical examples.'),

    ('Computer Networks', 'Andrew S. Tanenbaum', '978-0132126953', 'CS402', 'BSCS', 0, 1, 'issued',
     'The definitive reference on computer networking. Covers physical layer, data link, network, transport and application layers with protocol details.'),

    ('Artificial Intelligence: A Modern Approach', 'Russell & Norvig', '978-0134610993', 'CS501', 'BSCS', 1, 0, 'available',
     'The world most popular AI textbook. Covers search, logic, planning, machine learning, natural language processing and robotics in depth.'),

    ('Introduction to the Theory of Computation', 'Michael Sipser', '978-1133187790', 'CS502', 'BSCS', 0, 0, 'available',
     'A clear and accessible introduction to automata, computability and complexity theory. Ideal preparation for advanced CS topics.'),

    ('Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', '978-0132350884', 'SE401', 'BSSE', 0, 0, 'issued',
     'Learn to write clean, maintainable code by studying good and bad examples. A must-read for every professional developer.'),

    ('Discrete Mathematics and Its Applications', 'Kenneth H. Rosen', '978-0073383095', 'CS202', 'BSCS', 1, 1, 'available',
     'Comprehensive coverage of discrete math topics including sets, logic, proofs, graphs, trees, and combinatorics with CS applications.'),

    ('Machine Learning', 'Tom M. Mitchell', '978-0070428072', 'CS601', 'BSCS', 0, 0, 'available',
     'A foundational text on machine learning covering decision trees, neural networks, Bayesian learning, and computational learning theory.');

    PRINT 'Inserted 7 additional books.';
END
GO

-- ============================================================
-- STEP 5: Get student user ID for transactions
-- ============================================================
DECLARE @studentId INT = (SELECT TOP 1 id FROM Users WHERE email = 'student@lms.local');
DECLARE @book1 INT = (SELECT TOP 1 id FROM Books WHERE isbn = '978-0133943030'); -- Software Eng (issued)
DECLARE @book2 INT = (SELECT TOP 1 id FROM Books WHERE isbn = '978-0131429383'); -- Databases
DECLARE @book3 INT = (SELECT TOP 1 id FROM Books WHERE isbn = '978-0132126953'); -- Computer Networks (issued)

-- Clear any existing test transactions for this student
DELETE FROM Fines WHERE user_id = @studentId;
DELETE FROM Transactions WHERE user_id = @studentId;
PRINT 'Cleared old student transactions and fines.';

-- Active issued book (due in 5 days)
INSERT INTO Transactions (book_id, user_id, issue_date, due_date, status)
VALUES (@book1, @studentId, DATEADD(DAY,-9, GETDATE()), DATEADD(DAY, 5, GETDATE()), 'issued');

-- Overdue book (issued 20 days ago, due 6 days ago)
INSERT INTO Transactions (book_id, user_id, issue_date, due_date, status)
VALUES (@book3, @studentId, DATEADD(DAY,-20, GETDATE()), DATEADD(DAY,-6, GETDATE()), 'issued');

-- Returned book (history record)
INSERT INTO Transactions (book_id, user_id, issue_date, due_date, return_date, status)
VALUES (@book2, @studentId, DATEADD(DAY,-30, GETDATE()), DATEADD(DAY,-16, GETDATE()), DATEADD(DAY,-18, GETDATE()), 'returned');

PRINT 'Inserted 3 transactions for Test Student.';
GO

-- ============================================================
-- STEP 6: Add fine for Test Student (for the overdue book, 2 days overdue = 4 PKR)
-- Use live calculation: the view will recalculate, but store base
-- ============================================================
DECLARE @studentId INT = (SELECT TOP 1 id FROM Users WHERE email = 'student@lms.local');
DECLARE @overdueTxn INT = (
    SELECT TOP 1 id FROM Transactions
    WHERE user_id = @studentId AND status = 'issued' AND due_date < GETDATE()
);

IF @overdueTxn IS NOT NULL AND NOT EXISTS (SELECT 1 FROM Fines WHERE transaction_id = @overdueTxn)
BEGIN
    INSERT INTO Fines (user_id, transaction_id, amount, status, created_at)
    VALUES (@studentId, @overdueTxn,
            CAST(DATEDIFF(DAY, (SELECT due_date FROM Transactions WHERE id = @overdueTxn), GETDATE()) * 2 AS DECIMAL(10,2)),
            'pending', GETDATE());
    PRINT 'Inserted live fine for Test Student.';
END
GO

-- ============================================================
-- STEP 7: Add second student for fines demo (50 days overdue = 100 PKR cap)
-- ============================================================
IF NOT EXISTS (SELECT 1 FROM Users WHERE email = 'student2@lms.local')
BEGIN
    INSERT INTO Users (name, email, password_hash, role_id, semester)
    VALUES ('Ali Hassan', 'student2@lms.local', '$2y$10$wN2X.7d5K1/8yV10s1n7yO7tG.vWdI2O12YpZ2z8/I6j/N.R7D0X.', 3, 3);
    PRINT 'Inserted second student Ali Hassan.';
END

DECLARE @student2Id INT = (SELECT TOP 1 id FROM Users WHERE email = 'student2@lms.local');
DECLARE @anyBook INT = (SELECT TOP 1 id FROM Books ORDER BY id);

-- Insert a 50-day-old transaction for student 2
IF NOT EXISTS (SELECT 1 FROM Transactions WHERE user_id = @student2Id)
BEGIN
    INSERT INTO Transactions (book_id, user_id, issue_date, due_date, status)
    VALUES (@anyBook, @student2Id, DATEADD(DAY,-65, GETDATE()), DATEADD(DAY,-50, GETDATE()), 'issued');
    PRINT 'Inserted overdue transaction for Ali Hassan.';
END

-- Insert capped fine for student 2 (100 PKR cap)
DECLARE @txn2 INT = (SELECT TOP 1 id FROM Transactions WHERE user_id = @student2Id AND status = 'issued');
IF @txn2 IS NOT NULL AND NOT EXISTS (SELECT 1 FROM Fines WHERE transaction_id = @txn2)
BEGIN
    INSERT INTO Fines (user_id, transaction_id, amount, status, created_at)
    VALUES (@student2Id, @txn2, 100.00, 'pending', DATEADD(DAY,-50, GETDATE()));
    PRINT 'Inserted 100 PKR capped fine for Ali Hassan.';
END
GO

-- ============================================================
-- STEP 8: Create IssueRequests table (for Request action tracking)
-- ============================================================
IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME = 'IssueRequests')
BEGIN
    CREATE TABLE IssueRequests (
        id INT IDENTITY(1,1) PRIMARY KEY,
        book_id INT NOT NULL,
        user_id INT NOT NULL,
        request_type VARCHAR(20) DEFAULT 'request', -- 'request' or 'preissue'
        status VARCHAR(20) DEFAULT 'pending',        -- 'pending', 'fulfilled', 'cancelled'
        created_at DATETIME DEFAULT GETDATE(),
        FOREIGN KEY (book_id) REFERENCES Books(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE CASCADE
    );
    PRINT 'Created IssueRequests table.';
END
GO

PRINT 'All done! Database ready.';
GO
