<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Load events for the user, grouped by day_of_week
        try {
            $stmt = $pdo->prepare("SELECT id, subject, time_range, day_of_week, event_type, completed FROM events WHERE user_id = ? ORDER BY day_of_week, time_range");
            $stmt->execute([$user_id]);
            $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Group events by day_of_week
            $groupedEvents = [];
            foreach ($events as $event) {
                $day = $event['day_of_week'];
                if (!isset($groupedEvents[$day])) {
                    $groupedEvents[$day] = [];
                }
                $groupedEvents[$day][] = [
                    'id' => $event['id'],
                    'subject' => $event['subject'],
                    'time' => $event['time_range'],
                    'type' => $event['event_type'],
                    'completed' => (bool)$event['completed']
                ];
            }

            echo json_encode($groupedEvents);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'POST':
        // Add new event
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['subject']) || !isset($input['time_range']) || !isset($input['day_of_week'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            exit;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO events (user_id, subject, time_range, day_of_week, event_type) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $user_id,
                $input['subject'],
                $input['time_range'],
                $input['day_of_week'],
                $input['event_type'] ?? 'general'
            ]);

            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'PUT':
        // Update event completion
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['id']) || !isset($input['completed'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            exit;
        }

        try {
            $stmt = $pdo->prepare("UPDATE events SET completed = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$input['completed'] ? 1 : 0, $input['id'], $user_id]);

            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Event not found or not owned by user']);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'DELETE':
        // Delete event
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing event ID']);
            exit;
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM events WHERE id = ? AND user_id = ?");
            $stmt->execute([$input['id'], $user_id]);

            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Event not found or not owned by user']);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
