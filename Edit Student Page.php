<?php
require_once 'config.php';

$error = '';
$student = null;

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?msg=Invalid student ID');
    exit();
}

$studentID = $_GET['id'];

// Fetch student data
try {
    $stmt = $pdo->prepare("SELECT * FROM student WHERE studentID = :studentID");
    $stmt->execute([':studentID' => $studentID]);
    $student = $stmt->fetch();

    if (!$student) {
        header('Location: index.php?msg=Student not found');
        exit();
    }
} catch(PDOException $e) {
    header('Location: index.php?msg=Error fetching student');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $birthDate = trim($_POST['birthDate'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $courseName = trim($_POST['courseName'] ?? '');
    $enrolledYear = trim($_POST['enrolledYear'] ?? '');
    $createdBy = trim($_POST['createdBy'] ?? '');

    // Validate required fields
    if (empty($firstName) || empty($lastName) || empty($email)) {
        $error = 'First Name, Last Name, and Email are required fields.';
    } else {
        try {
            // Update student
            $sql = "UPDATE student SET 
                    firstName = :firstName,
                    lastName = :lastName,
                    birthDate = :birthDate,
                    email = :email,
                    city = :city,
                    courseName = :courseName,
                    enrolledYear = :enrolledYear,
                    createdBy = :createdBy
                    WHERE studentID = :studentID";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':firstName' => $firstName,
                ':lastName' => $lastName,
                ':birthDate' => $birthDate ?: null,
                ':email' => $email,
                ':city' => $city ?: null,
                ':courseName' => $courseName ?: null,
                ':enrolledYear' => $enrolledYear ?: null,
                ':createdBy' => $createdBy ?: null,
                ':studentID' => $studentID
            ]);

            header('Location: index.php?msg=Student updated successfully');
            exit();
        } catch(PDOException $e) {
            $error = 'Error updating student: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-weight: bold;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 14px;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #007bff;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn:hover {
            background: #0056b3;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 20px;
        }
        
        .required:after {
            content: " *";
            color: red;
        }
        
        .readonly-info {
            background: #e9ecef;
            padding: 8px;
            border-radius: 3px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Student (ID: <?php echo htmlspecialchars($student['studentID']); ?>)</h1>
        
        <?php if($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="required">First Name:</label>
                <input type="text" name="firstName" value="<?php echo htmlspecialchars($student['firstName'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label class="required">Last Name:</label>
                <input type="text" name="lastName" value="<?php echo htmlspecialchars($student['lastName'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Birth Date:</label>
                <input type="text" name="birthDate" value="<?php echo htmlspecialchars($student['birthDate'] ?? ''); ?>" placeholder="YYYY-MM-DD">
            </div>
            
            <div class="form-group">
                <label class="required">Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>City:</label>
                <input type="text" name="city" value="<?php echo htmlspecialchars($student['city'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label>Course Name:</label>
                <input type="text" name="courseName" value="<?php echo htmlspecialchars($student['courseName'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label>Enrolled Year:</label>
                <input type="number" name="enrolledYear" value="<?php echo htmlspecialchars($student['enrolledYear'] ?? ''); ?>" min="1900" max="2099">
            </div>
            
            <div class="form-group">
                <label>Created By:</label>
                <input type="text" name="createdBy" value="<?php echo htmlspecialchars($student['createdBy'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn">Update Student</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>