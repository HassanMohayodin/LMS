USE LMS;
GO

-- ============================================================
-- Add a second book transaction for Hassan (student2@lms.local)
-- Book: Software Engineering 10th Ed (id=2, isbn 978-0133943030)
-- Due in 1 day => getDueSoonTransactions(2) will pick him up
-- so Admin can send him a Due Soon reminder
-- ============================================================
DECLARE @s2Id   INT = (SELECT TOP 1 id FROM Users WHERE email = 'student2@lms.local');
DECLARE @bookId INT = (SELECT TOP 1 id FROM Books WHERE isbn = '978-0133943030'); -- Software Engineering

PRINT 'Hassan ID: ' + CAST(@s2Id AS VARCHAR);
PRINT 'Book ID:   ' + CAST(@bookId AS VARCHAR);

-- Only insert if this book not already issued to Hassan
IF NOT EXISTS (
    SELECT 1 FROM Transactions 
    WHERE user_id = @s2Id AND book_id = @bookId AND status = 'issued'
)
BEGIN
    INSERT INTO Transactions (book_id, user_id, issue_date, due_date, status)
    VALUES (
        @bookId,
        @s2Id,
        DATEADD(DAY, -13, GETDATE()),   -- issued 13 days ago
        DATEADD(DAY,  1,  GETDATE()),   -- due tomorrow (1 day away)
        'issued'
    );

    -- Mark book as issued
    UPDATE Books SET status = 'issued' WHERE id = @bookId;

    PRINT 'Inserted due-soon transaction for Hassan (due in 1 day).';
END
ELSE
BEGIN
    PRINT 'Transaction already exists for this book + Hassan combo.';
END
GO

-- Verify
SELECT 
    u.name, 
    b.title, 
    t.due_date,
    DATEDIFF(DAY, GETDATE(), t.due_date) AS days_until_due,
    DATEDIFF(DAY, t.due_date, GETDATE()) AS days_overdue,
    t.status
FROM Transactions t
JOIN Users u ON u.id = t.user_id
JOIN Books b ON b.id = t.book_id
WHERE u.email = 'student2@lms.local'
ORDER BY t.due_date;
GO
