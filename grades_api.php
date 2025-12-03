<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

// Function to get grade color based on grade value
function getGradeColor($grade) {
    if (!$grade || $grade === '-') return '#A3D8FF'; // Default blue
    $grade = strtoupper(trim($grade));
    if (preg_match('/^A\+?$/', $grade)) return '#4CAF50'; // Green for A
    if (preg_match('/^B\+?$/', $grade)) return '#8BC34A'; // Light green for B
    if (preg_match('/^C\+?$/', $grade)) return '#FFC107'; // Yellow for C
    if (preg_match('/^D\+?$/', $grade)) return '#FF9800'; // Orange for D
    if (preg_match('/^F$/', $grade)) return '#F44336'; // Red for F
    return '#A3D8FF'; // Default
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Fetch subjects and grades
        try {
            $subjects = [];
            $stmt = $pdo->prepare("SELECT id, name, icon FROM subjects WHERE user_id = ? ORDER BY name");
            $stmt->execute([$user_id]);
            $subjectRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($subjectRows as $subject) {
                $grades = [];
                $stmt = $pdo->prepare("SELECT grade_name, grade_value FROM grades WHERE subject_id = ? ORDER BY id");
                $stmt->execute([$subject['id']]);
                $gradeRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($gradeRows as $grade) {
                    $grades[$grade['grade_name']] = $grade['grade_value'];
                }

                $subjects[] = [
                    'id' => $subject['id'],
                    'name' => $subject['name'],
                    'icon' => $subject['icon'],
                    'grades' => $grades
                ];
            }

            echo json_encode($subjects);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'POST':
        // Handle FormData from JavaScript
        $action = $_POST['action'] ?? null;
        $subject_name = $_POST['subject_name'] ?? null;

        if ($subject_name) {
            // Add new subject
            $subject_icon = $_POST['subject_icon'] ?? null;

            if (!$subject_name || !$subject_icon) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Missing subject name or icon']);
                exit;
            }

            try {
                $stmt = $pdo->prepare("INSERT INTO subjects (user_id, name, icon) VALUES (?, ?, ?)");
                $stmt->execute([$user_id, $subject_name, $subject_icon]);
                $subject_id = $pdo->lastInsertId();

                // Add default grades
                $defaultGrades = ['Grade 1', 'Grade 2', 'Grade 3', 'Final Grade'];
                foreach ($defaultGrades as $gradeName) {
                    $stmt = $pdo->prepare("INSERT INTO grades (subject_id, grade_name, grade_value) VALUES (?, ?, ?)");
                    $stmt->execute([$subject_id, $gradeName, '-']);
                }

                echo json_encode(['success' => true]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
            }
        } elseif ($action === 'delete_subject') {
            // Delete subject
            $subject_id = $_POST['subject_id'] ?? null;

            if (!$subject_id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Missing subject ID']);
                exit;
            }

            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("DELETE FROM grades WHERE subject_id = ?");
                $stmt->execute([$subject_id]);

                $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = ? AND user_id = ?");
                $stmt->execute([$subject_id, $user_id]);

                $pdo->commit();
                echo json_encode(['success' => true]);
            } catch (PDOException $e) {
                $pdo->rollBack();
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
            }
        } elseif ($action === 'update_grade') {
            // Update grade
            $subject_id = $_POST['subject_id'] ?? null;
            $grade_name = $_POST['grade_name'] ?? null;
            $grade_value = $_POST['grade_value'] ?? null;

            if (!$subject_id || !$grade_name) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Missing required fields']);
                exit;
            }

            try {
                // Check if grade exists
                $stmt = $pdo->prepare("SELECT id FROM grades WHERE subject_id = ? AND grade_name = ?");
                $stmt->execute([$subject_id, $grade_name]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existing) {
                    // Update
                    $stmt = $pdo->prepare("UPDATE grades SET grade_value = ? WHERE id = ?");
                    $stmt->execute([$grade_value, $existing['id']]);
                } else {
                    // Insert
                    $stmt = $pdo->prepare("INSERT INTO grades (subject_id, grade_name, grade_value) VALUES (?, ?, ?)");
                    $stmt->execute([$subject_id, $grade_name, $grade_value]);
                }

                $color = getGradeColor($grade_value);
                echo json_encode(['success' => true, 'color' => $color]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
            }
        } else {
            // Fallback for JSON input (if any)
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid input']);
                exit;
            }

            if (isset($input['subject_name'])) {
                // Add new subject
                if (!isset($input['subject_name']) || !isset($input['icon'])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Missing subject name or icon']);
                    exit;
                }

                try {
                    $stmt = $pdo->prepare("INSERT INTO subjects (user_id, name, icon) VALUES (?, ?, ?)");
                    $stmt->execute([$user_id, $input['subject_name'], $input['icon']]);
                    $subject_id = $pdo->lastInsertId();

                    // Add default grades
                    $defaultGrades = ['Grade 1', 'Grade 2', 'Grade 3', 'Final Grade'];
                    foreach ($defaultGrades as $gradeName) {
                        $stmt = $pdo->prepare("INSERT INTO grades (subject_id, grade_name, grade_value) VALUES (?, ?, ?)");
                        $stmt->execute([$subject_id, $gradeName, '']);
                    }

                    echo json_encode(['success' => true, 'subject_id' => $subject_id]);
                } catch (PDOException $e) {
                    http_response_code(500);
                    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
                }
            } elseif (isset($input['subject_id']) && isset($input['grade_name'])) {
                // Add or update grade
                if (!isset($input['grade_value'])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Missing grade value']);
                    exit;
                }

                try {
                    // Check if grade exists
                    $stmt = $pdo->prepare("SELECT id FROM grades WHERE subject_id = ? AND grade_name = ?");
                    $stmt->execute([$input['subject_id'], $input['grade_name']]);
                    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($existing) {
                        // Update
                        $stmt = $pdo->prepare("UPDATE grades SET grade_value = ? WHERE id = ?");
                        $stmt->execute([$input['grade_value'], $existing['id']]);
                    } else {
                        // Insert
                        $stmt = $pdo->prepare("INSERT INTO grades (subject_id, grade_name, grade_value) VALUES (?, ?, ?)");
                        $stmt->execute([$input['subject_id'], $input['grade_name'], $input['grade_value']]);
                    }

                    echo json_encode(['success' => true]);
                } catch (PDOException $e) {
                    http_response_code(500);
                    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
                }
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid request']);
            }
        }
        break;

    case 'PUT':
        // Update grade
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['subject_id']) || !isset($input['grade_name']) || !isset($input['grade_value'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            exit;
        }

        try {
            $stmt = $pdo->prepare("UPDATE grades SET grade_value = ? WHERE subject_id = ? AND grade_name = ?");
            $stmt->execute([$input['grade_value'], $input['subject_id'], $input['grade_name']]);

            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'DELETE':
        // Delete subject or grade
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid input']);
            exit;
        }

        if (isset($input['subject_id'])) {
            // Delete subject and all its grades
            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("DELETE FROM grades WHERE subject_id = ?");
                $stmt->execute([$input['subject_id']]);

                $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = ? AND user_id = ?");
                $stmt->execute([$input['subject_id'], $user_id]);

                $pdo->commit();
                echo json_encode(['success' => true]);
            } catch (PDOException $e) {
                $pdo->rollBack();
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
        } elseif (isset($input['subject_id']) && isset($input['grade_name'])) {
            // Delete specific grade
            try {
                $stmt = $pdo->prepare("DELETE FROM grades WHERE subject_id = ? AND grade_name = ?");
                $stmt->execute([$input['subject_id'], $input['grade_name']]);

                echo json_encode(['success' => true]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
