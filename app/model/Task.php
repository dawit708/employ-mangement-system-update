<?php
function insert_tasker(PDO $conn, array $data): bool
{
    $sql = "INSERT INTO tasks (title,description, assigned_to) VALUES (?, ?, ?)";

    try {
     
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            error_log("Task.php: Failed to prepare statement: " . implode(" ", $conn->errorInfo()));
            return false;
        }
        $result = $stmt->execute($data);

        return $result;

    } catch (PDOException $e) {
        error_log("Task.php: Database error: " . $e->getMessage());
        return false;
    }
}

?>

