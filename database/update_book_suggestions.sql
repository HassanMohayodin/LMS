-- ============================================================
-- RUN THIS SCRIPT IN SQL SERVER MANAGEMENT STUDIO (SSMS)
-- This updates your existing LMS database with:
--   1. Adds the "semester" column to BookSuggestions table
--   2. Inserts 24 dummy book suggestions across 8 semesters
-- ============================================================

USE LMS;
GO

-- Step 1: Add "semester" column if it doesn't already exist
IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_NAME = 'BookSuggestions' AND COLUMN_NAME = 'semester'
)
BEGIN
    ALTER TABLE BookSuggestions ADD semester INT NOT NULL DEFAULT 1;
    PRINT 'Column "semester" added successfully.';
END
ELSE
BEGIN
    PRINT 'Column "semester" already exists — skipping.';
END
GO

-- Step 2: Insert dummy book suggestions (only if table is empty)
IF NOT EXISTS (SELECT 1 FROM BookSuggestions)
BEGIN
    INSERT INTO BookSuggestions (semester, course_code, title, author) VALUES
    -- Semester 1
    (1, 'CS101',  'Introduction to Computing',             'Peter Norton'),
    (1, 'ENG101', 'English for Academic Purposes',         'Glendinning & Holmstrom'),
    (1, 'MTH101', 'Calculus and Analytical Geometry',      'Thomas & Finney'),
    -- Semester 2
    (2, 'CS102',  'Object-Oriented Programming',           'Robert Lafore'),
    (2, 'MTH102', 'Linear Algebra',                        'Gilbert Strang'),
    (2, 'PHY101', 'Applied Physics',                       'Halliday, Resnick & Krane'),
    -- Semester 3
    (3, 'CS201',  'Data Structures and Algorithms',        'Mark Allen Weiss'),
    (3, 'CS202',  'Discrete Structures',                   'Kenneth H. Rosen'),
    (3, 'MTH201', 'Probability and Statistics',            'Walpole Myers'),
    -- Semester 4
    (4, 'CS301',  'Database Systems',                      'Ramez Elmasri'),
    (4, 'CS302',  'Computer Organization and Assembly Language', 'Patterson & Hennessy'),
    (4, 'CS303',  'Digital Logic Design',                  'Morris Mano'),
    -- Semester 5
    (5, 'SE401',  'Software Engineering',                  'Ian Sommerville'),
    (5, 'CS401',  'Operating Systems',                     'Abraham Silberschatz'),
    (5, 'CS402',  'Computer Networks',                     'Andrew S. Tanenbaum'),
    -- Semester 6
    (6, 'CS501',  'Artificial Intelligence',               'Stuart Russell & Peter Norvig'),
    (6, 'CS502',  'Theory of Automata',                    'Michael Sipser'),
    (6, 'CS503',  'Web Engineering',                       'Jeffrey C. Jackson'),
    -- Semester 7
    (7, 'CS601',  'Machine Learning',                      'Tom M. Mitchell'),
    (7, 'CS602',  'Information Security',                  'William Stallings'),
    (7, 'CS603',  'Cloud Computing',                       'Thomas Erl'),
    -- Semester 8
    (8, 'CS701',  'Compiler Construction',                 'Alfred Aho & Jeffrey Ullman'),
    (8, 'CS702',  'Software Project Management',           'Bob Hughes & Mike Cotterell'),
    (8, 'CS703',  'Research Methodology for Computing',    'Wayne C. Booth');

    PRINT '24 book suggestions inserted successfully.';
END
ELSE
BEGIN
    PRINT 'BookSuggestions table already has data — skipping inserts.';
END
GO

PRINT 'All done! Your BookSuggestions table is ready.';
GO
