<?php
include 'db.php';

try {
    // check if column exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS
                          WHERE TABLE_SCHEMA = DATABASE()
                          AND TABLE_NAME = 'todos'
                          AND COLUMN_NAME = 'tags'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("ALTER TABLE todos ADD COLUMN tags VARCHAR(255) DEFAULT NULL");
        echo "Column 'tags' added.\n";
    } else {
        echo "Column 'tags' already exists.\n";
    }

    // Create events table if it doesn't exist
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'events'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $pdo->exec("CREATE TABLE events (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            subject VARCHAR(255) NOT NULL,
            time_range VARCHAR(50) NOT NULL,
            day_of_week TINYINT NOT NULL COMMENT '0=Sunday, 1=Monday, etc.',
            event_type VARCHAR(50) DEFAULT 'general',
            completed BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        echo "Events table created.\n";

        // Insert sample events
        $sampleEvents = [
            [1, 'Math', '9:00-10:00', 1, 'math', false],
            [1, 'Science', '10:00-12:00', 1, 'science', false],
            [1, 'English', '1:00-3:00', 1, 'english', false],
            [1, 'History', '9:00-11:00', 2, 'history', false],
            [1, 'Physics', '11:00-1:00', 2, 'physics', false],
            [1, 'Science', '7:00-9:00', 3, 'science', false],
            [1, 'Math', '9:00-10:00', 3, 'math', false],
            [1, 'English', '10:00-12:00', 3, 'english', false],
            [1, 'Chemistry', '9:00-11:00', 4, 'chemistry', false],
            [1, 'Biology', '11:00-1:00', 4, 'biology', false],
            [1, 'Literature', '9:00-11:00', 5, 'literature', false],
            [1, 'Geography', '11:00-12:00', 5, 'geography', false],
            [1, 'Study Session', '10:00-12:00', 6, 'study', false],
            [1, 'Rest', 'All Day', 0, 'rest', false]
        ];

        $stmt = $pdo->prepare("INSERT INTO events (user_id, subject, time_range, day_of_week, event_type, completed) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($sampleEvents as $event) {
            $stmt->execute($event);
        }
        echo "Sample events inserted.\n";
    } else {
        echo "Events table already exists.\n";
    }

    // Create subjects table if it doesn't exist
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'subjects'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $pdo->exec("CREATE TABLE subjects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            icon VARCHAR(50) DEFAULT 'fas fa-book',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        echo "Subjects table created.\n";

        // Insert sample subjects
        $sampleSubjects = [
            [1, 'Mathematics', 'fas fa-calculator'],
            [1, 'Science', 'fas fa-flask'],
            [1, 'History', 'fas fa-book'],
            [1, 'English', 'fas fa-pen'],
            [1, 'Art', 'fas fa-palette']
        ];

        $stmt = $pdo->prepare("INSERT INTO subjects (user_id, name, icon) VALUES (?, ?, ?)");
        foreach ($sampleSubjects as $subject) {
            $stmt->execute($subject);
        }
        echo "Sample subjects inserted.\n";
    } else {
        echo "Subjects table already exists.\n";
    }

    // Create grades table if it doesn't exist
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'grades'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $pdo->exec("CREATE TABLE grades (
            id INT AUTO_INCREMENT PRIMARY KEY,
            subject_id INT NOT NULL,
            grade_name VARCHAR(50) NOT NULL,
            grade_value VARCHAR(10) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
        )");
        echo "Grades table created.\n";

        // Insert sample grades
        $sampleGrades = [
            [1, 'Grade 1', 'A'],
            [1, 'Grade 2', 'B+'],
            [1, 'Grade 3', 'A-'],
            [1, 'Final Grade', 'A'],
            [2, 'Grade 1', 'B'],
            [2, 'Grade 2', 'A'],
            [2, 'Grade 3', 'B+'],
            [2, 'Final Grade', 'A-'],
            [3, 'Grade 1', 'C'],
            [3, 'Grade 2', 'B'],
            [3, 'Grade 3', 'C+'],
            [3, 'Final Grade', 'B-'],
            [4, 'Grade 1', 'A+'],
            [4, 'Grade 2', 'A'],
            [4, 'Grade 3', 'B+'],
            [4, 'Final Grade', 'A'],
            [5, 'Grade 1', 'B'],
            [5, 'Grade 2', 'C'],
            [5, 'Grade 3', 'B-'],
            [5, 'Final Grade', 'B']
        ];

        $stmt = $pdo->prepare("INSERT INTO grades (subject_id, grade_name, grade_value) VALUES (?, ?, ?)");
        foreach ($sampleGrades as $grade) {
            $stmt->execute($grade);
        }
        echo "Sample grades inserted.\n";
    } else {
        // Check if table needs migration from old structure
        $stmt = $pdo->prepare("DESCRIBE grades");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (in_array('grade1', $columns)) {
            echo "Migrating grades table to new structure...\n";

            // Create new grades table
            $pdo->exec("CREATE TABLE grades_new (
                id INT AUTO_INCREMENT PRIMARY KEY,
                subject_id INT NOT NULL,
                grade_name VARCHAR(50) NOT NULL,
                grade_value VARCHAR(10) DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
            )");

            // Migrate existing data
            $stmt = $pdo->prepare("SELECT subject_id, grade1, grade2, grade3, final_grade FROM grades");
            $stmt->execute();
            $oldGrades = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $insertStmt = $pdo->prepare("INSERT INTO grades_new (subject_id, grade_name, grade_value) VALUES (?, ?, ?)");
            foreach ($oldGrades as $oldGrade) {
                if (!empty($oldGrade['grade1'])) {
                    $insertStmt->execute([$oldGrade['subject_id'], 'Grade 1', $oldGrade['grade1']]);
                }
                if (!empty($oldGrade['grade2'])) {
                    $insertStmt->execute([$oldGrade['subject_id'], 'Grade 2', $oldGrade['grade2']]);
                }
                if (!empty($oldGrade['grade3'])) {
                    $insertStmt->execute([$oldGrade['subject_id'], 'Grade 3', $oldGrade['grade3']]);
                }
                if (!empty($oldGrade['final_grade'])) {
                    $insertStmt->execute([$oldGrade['subject_id'], 'Final Grade', $oldGrade['final_grade']]);
                }
            }

            // Drop old table and rename new one
            $pdo->exec("DROP TABLE grades");
            $pdo->exec("RENAME TABLE grades_new TO grades");

            echo "Grades table migrated successfully.\n";
        } else {
            echo "Grades table already exists and is up to date.\n";
        }
    }
} catch (PDOException $e) {
    echo "Migration error: " . $e->getMessage();
}
