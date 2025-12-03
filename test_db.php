<?php
include 'db.php';

try {
    // Check if subjects table exists
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'subjects'");
    $stmt->execute();
    $subjectsExists = $stmt->rowCount() > 0;

    // Check if grades table exists
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'grades'");
    $stmt->execute();
    $gradesExists = $stmt->rowCount() > 0;

    echo "Database Connection: SUCCESS\n";
    echo "Subjects table exists: " . ($subjectsExists ? "YES" : "NO") . "\n";
    echo "Grades table exists: " . ($gradesExists ? "YES" : "NO") . "\n";

    if ($subjectsExists) {
        // Check subjects table structure
        $stmt = $pdo->prepare("DESCRIBE subjects");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "\nSubjects table columns:\n";
        foreach ($columns as $col) {
            echo "- {$col['Field']}: {$col['Type']}\n";
        }

        // Check sample data
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM subjects WHERE user_id = 1");
        $stmt->execute();
        $count = $stmt->fetch()['count'];
        echo "\nSample subjects for user 1: $count\n";
    }

    if ($gradesExists) {
        // Check grades table structure
        $stmt = $pdo->prepare("DESCRIBE grades");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "\nGrades table columns:\n";
        foreach ($columns as $col) {
            echo "- {$col['Field']}: {$col['Type']}\n";
        }

        // Check sample data
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM grades");
        $stmt->execute();
        $count = $stmt->fetch()['count'];
        echo "\nTotal grades records: $count\n";
    }

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
?>
