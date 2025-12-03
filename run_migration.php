<?php
include 'db.php';

try {
    echo "<h1>Running Migration...</h1><pre>";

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
        echo "✅ Subjects table created.\n";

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
        echo "✅ Sample subjects inserted.\n";
    } else {
        echo "ℹ️ Subjects table already exists.\n";
    }

    // Create grades table if it doesn't exist
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'grades'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $pdo->exec("CREATE TABLE grades (
            id INT AUTO_INCREMENT PRIMARY KEY,
            subject_id INT NOT NULL,
            grade1 VARCHAR(10) DEFAULT NULL,
            grade2 VARCHAR(10) DEFAULT NULL,
            grade3 VARCHAR(10) DEFAULT NULL,
            final_grade VARCHAR(10) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
        )");
        echo "✅ Grades table created.\n";

        // Insert sample grades
        $sampleGrades = [
            [1, 'A', 'B+', 'A-', 'A'],
            [2, 'B', 'A', 'B+', 'A-'],
            [3, 'C', 'B', 'C+', 'B-'],
            [4, 'A+', 'A', 'B+', 'A'],
            [5, 'B', 'C', 'B-', 'B']
        ];

        $stmt = $pdo->prepare("INSERT INTO grades (subject_id, grade1, grade2, grade3, final_grade) VALUES (?, ?, ?, ?, ?)");
        foreach ($sampleGrades as $grade) {
            $stmt->execute($grade);
        }
        echo "✅ Sample grades inserted.\n";
    } else {
        echo "ℹ️ Grades table already exists.\n";
    }

    echo "</pre><h2>✅ Migration completed successfully!</h2>";
    echo "<p><a href='Grades.php'>Go to Grades Dashboard</a></p>";

} catch (PDOException $e) {
    echo "</pre><h2>❌ Migration error: " . htmlspecialchars($e->getMessage()) . "</h2>";
}
?>
