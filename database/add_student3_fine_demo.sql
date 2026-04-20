USE LMS;
GO

-- ============================================================
-- Add Student 3 for Fine Management demo (61+ days overdue)
-- This student should show actual PKR 122 fine (61 days x 2 PKR)
-- NOT capped at PKR 100
-- ============================================================
IF NOT EXISTS (SELECT 1 FROM Users WHERE email = 'student3@lms.local')
BEGIN
    INSERT INTO Users (name, email, password_hash, role_id, semester)
    VALUES (
        'Ali Hassan',
        'student3@lms.local',
        '$2y$10$wN2X.7d5K1/8yV10s1n7yO7tG.vWdI2O12YpZ2z8/I6j/N.R7D0X.',
        3,   -- Student role
        3    -- 3rd semester
    );
    PRINT 'Inserted Student 3: Ali Hassan (student3@lms.local)';
END
ELSE
BEGIN
    UPDATE Users SET name = 'Ali Hassan', semester = 3 WHERE email = 'student3@lms.local';
    PRINT 'Updated existing student3@lms.local to Ali Hassan.';
END
GO

-- ============================================================
-- Clear and insert overdue transaction for student 3
-- 61 days overdue => fine = 61 x 2 = PKR 122
-- ============================================================
DECLARE @s3Id   INT = (SELECT TOP 1 id FROM Users WHERE email = 'student3@lms.local');
DECLARE @bookId INT = (SELECT TOP 1 id FROM Books WHERE isbn = '978-0132126953'); -- Computer Networks

PRINT 'Ali Hassan user ID: ' + CAST(@s3Id AS VARCHAR);
PRINT 'Book ID:            ' + CAST(@bookId AS VARCHAR);

-- Clear existing records
DELETE FROM Fines        WHERE user_id = @s3Id;
DELETE FROM Transactions WHERE user_id = @s3Id;
PRINT 'Cleared old Ali Hassan transactions/fines.';

-- 61-day-overdue transaction
INSERT INTO Transactions (book_id, user_id, issue_date, due_date, status)
VALUES (
    @bookId,
    @s3Id,
    DATEADD(DAY, -75, GETDATE()),   -- issued 75 days ago
    DATEADD(DAY, -61, GETDATE()),   -- due 61 days ago => 61 days overdue => PKR 122
    'issued'
);

-- Mark book as issued
UPDATE Books SET status = 'issued' WHERE id = @bookId;
PRINT 'Inserted 61-day-overdue transaction for Ali Hassan.';
GO

-- ============================================================
-- Insert fine record (base amount; live calc will show 122 PKR)
-- ============================================================
DECLARE @s3Id  INT = (SELECT TOP 1 id FROM Users WHERE email = 'student3@lms.local');
DECLARE @txnId INT = (SELECT TOP 1 id FROM Transactions WHERE user_id = @s3Id AND status = 'issued');

IF @txnId IS NOT NULL AND NOT EXISTS (SELECT 1 FROM Fines WHERE transaction_id = @txnId)
BEGIN
    INSERT INTO Fines (user_id, transaction_id, amount, status, created_at)
    VALUES (
        @s3Id,
        @txnId,
        122.00,   -- actual: 61 days x 2 PKR = 122 PKR (no cap)
        'pending',
        DATEADD(DAY, -61, GETDATE())
    );
    PRINT 'Inserted PKR 122 fine for Ali Hassan.';
END
GO

PRINT '=== Ali Hassan (student3@lms.local) setup complete! ===';
PRINT 'Login: student3@lms.local / password123';
GO
