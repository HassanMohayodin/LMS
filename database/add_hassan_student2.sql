USE LMS;
GO

-- ============================================================
-- Add Hassan as Student 2 (student2@lms.local)
-- Password: password123  (same hash used for other demo users)
-- ============================================================
IF NOT EXISTS (SELECT 1 FROM Users WHERE email = 'student2@lms.local')
BEGIN
    INSERT INTO Users (name, email, password_hash, role_id, semester)
    VALUES (
        'Hassan',
        'student2@lms.local',
        '$2y$10$qSH0eox.fveLQI8zShBiUOKzG1HcfFWX.qVFKQyZy7fzpYmOC6w3a',
        3,   -- Student role
        4    -- 4th semester
    );
    PRINT 'Inserted Student 2: Hassan (student2@lms.local)';
END
ELSE
BEGIN
    -- Update name in case user already exists with different name
    UPDATE Users SET name = 'Hassan', semester = 4 WHERE email = 'student2@lms.local';
    PRINT 'Updated existing student2@lms.local to Hassan.';
END
GO

-- ============================================================
-- Get Hassan's user ID and a book to issue
-- ============================================================
DECLARE @s2Id   INT = (SELECT TOP 1 id FROM Users WHERE email = 'student2@lms.local');
-- Pick a book that is currently 'available' for this demo
DECLARE @bookId INT = (SELECT TOP 1 id FROM Books WHERE isbn = '978-0131429383'); -- Intro to Relational Databases

PRINT 'Hassan user ID: ' + CAST(@s2Id AS VARCHAR);
PRINT 'Book ID:        ' + CAST(@bookId AS VARCHAR);

-- Clear any existing transactions/fines for Hassan (reset demo state)
DELETE FROM Fines        WHERE user_id = @s2Id;
DELETE FROM Transactions WHERE user_id = @s2Id;
PRINT 'Cleared old Hassan transactions/fines.';

-- Insert a transaction that is exactly 1 day overdue
-- Book issued 15 days ago, was due yesterday (1 day overdue)
INSERT INTO Transactions (book_id, user_id, issue_date, due_date, status)
VALUES (
    @bookId,
    @s2Id,
    DATEADD(DAY, -15, GETDATE()),   -- issued 15 days ago
    DATEADD(DAY, -1,  GETDATE()),   -- due yesterday → 1 day overdue
    'issued'
);

-- Mark book as issued
UPDATE Books SET status = 'issued' WHERE id = @bookId;
PRINT 'Inserted 1-day-overdue transaction for Hassan.';
GO

-- ============================================================
-- Insert the fine record for Hassan (1 day x 2 PKR = 2 PKR base)
-- The live calculation will show the real-time accruing amount
-- ============================================================
DECLARE @s2Id   INT = (SELECT TOP 1 id FROM Users WHERE email = 'student2@lms.local');
DECLARE @txnId  INT = (SELECT TOP 1 id FROM Transactions WHERE user_id = @s2Id AND status = 'issued');

IF @txnId IS NOT NULL AND NOT EXISTS (SELECT 1 FROM Fines WHERE transaction_id = @txnId)
BEGIN
    INSERT INTO Fines (user_id, transaction_id, amount, status, created_at)
    VALUES (
        @s2Id,
        @txnId,
        2.00,   -- base: 1 day x 2 PKR (live view will recalculate)
        'pending',
        GETDATE()
    );
    PRINT 'Inserted fine record for Hassan.';
END
GO

PRINT '=== Hassan (student2@lms.local) setup complete! ===';
PRINT 'Login: student2@lms.local / password123';
GO
