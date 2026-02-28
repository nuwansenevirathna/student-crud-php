<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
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
            // Insert new student
            $sql = "INSERT INTO student (firstName, lastName, birthDate, email, city, courseName, enrolledYear, createdBy) 
                    VALUES (:firstName, :lastName, :birthDate, :email, :city, :courseName, :enrolledYear, :createdBy)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':firstName' => $firstName,
                ':lastName' => $lastName,
                ':birthDate' => $birthDate ?: null,
                ':email' => $email,
                ':city' => $city ?: null,
                ':courseName' => $courseName ?: null,
                ':enrolledYear' => $enrolledYear ?: null,
                ':createdBy' => $createdBy ?: null
            ]);

            $success = 'Student added successfully!';
            header('Location: index.php?msg=Student added successfully');
            exit();
        } catch(PDOException $e) {
            $error = 'Error adding student: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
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
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Student</h1>
        
        <?php if($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="required">First Name:</label>
                <input type="text" name="firstName" required>
            </div>
            
            <div class="form-group">
                <label class="required">Last Name:</label>
                <input type="text" name="lastName" required>
            </div>
            
            <div class="form-group">
                <label>Birth Date:</label>
                <input type="text" name="birthDate" placeholder="YYYY-MM-DD">
            </div>
            
            <div class="form-group">
                <label class="required">Email:</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>City:</label>
                <input type="text" name="city">
            </div>
            
            <div class="form-group">
                <label>Course Name:</label>
                <input type="text" name="courseName">
            </div>
            
            <div class="form-group">
                <label>Enrolled Year:</label>
                <input type="number" name="enrolledYear" min="1900" max="2099">
            </div>
            
            <div class="form-group">
                <label>Created By:</label>
                <input type="text" name="createdBy">
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn">Add Student</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>