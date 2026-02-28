<?php
require_once 'config.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?msg=Invalid student ID');
    exit();
}

$studentID = $_GET['id'];

try {
    // Delete student
    $stmt = $pdo->prepare("DELETE FROM student WHERE studentID = :studentID");
    $stmt->execute([':studentID' => $studentID]);

    if ($stmt->rowCount() > 0) {
        $msg = "Student deleted successfully";
    } else {
        $msg = "Student not found";
    }
} catch(PDOException $e) {
    $msg = "Error deleting student: " . $e->getMessage();
}

header('Location: index.php?msg=' . urlencode($msg));
exit();
?>