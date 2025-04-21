<?php
include('config.php');

// Handle registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $gender = $_POST['gender'];
    $age_group = $_POST['age_group'];
    $interests = implode(', ', $_POST['interest']); // Combine selected interests into a string
    $area_id = $_POST['area'];

    // Check for duplicate email in both tables
    $query = "SELECT * FROM residents WHERE email = ?";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        // Insert into `residents` table
        $insert_resident = "INSERT INTO residents (name, email, password, gender, age_group, interests, area_id) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_resident);
        if (!$stmt) {
            die("Error preparing resident insert: " . $conn->error);
        }
        $stmt->bind_param("ssssssi", $name, $email, $password, $gender, $age_group, $interests, $area_id);
        if ($stmt->execute()) {
            // Insert into `users` table
            $insert_user = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'Resident')";
            $stmt = $conn->prepare($insert_user);
            if (!$stmt) {
                die("Error preparing user insert: " . $conn->error);
            }
            $stmt->bind_param("sss", $name, $email, $password);
            if ($stmt->execute()) {
                $success = "Registration successful!";
            } else {
                $error = "Error saving user data: " . $conn->error;
            }
        } else {
            $error = "Error saving resident data: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register as Resident</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #f0f8ff, #e6f7ff);
            font-family: Arial, sans-serif;
            margin: 0;
            padding-top: 80px;
            /* Space for fixed header */
        }

        .header {
            background-color: #343a40;
            color: white;
            padding: 10px 20px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header a {
            text-decoration: none;
            font-weight: bold;
        }

        .header a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 500px;
            margin: auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 150px;
        }

        .form-title {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: bold;
            color: #343a40;
        }

        .footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 10px 20px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <div>
            <a href="index.php" class="d-flex align-items-center text-decoration-none text-white">
                <img src="logo.jpg" alt="Healthy Habitat Network Logo" style="height: 40px;">
                <span>Healthy Habitat Network</span>
            </a>
        </div>

    </div>

    <!-- Registration Form -->
    <div class="container">
        <!-- Logo -->
        <div class="logo">
            <img src="logo.jpg" alt="Healthy Habitat Network Logo">
        </div>

        <!-- Title -->
        <h2 class="form-title">Register as Resident</h2>

        <!-- Error/Success Messages -->
        <?php if (isset($error)) { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } elseif (isset($success)) { ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>

        <!-- Form -->
        <form action="" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-control" id="gender" name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="age_group" class="form-label">Age Group</label>
                <select class="form-control" id="age_group" name="age_group" required>
                    <option value="Child">Child</option>
                    <option value="Teen">Teen</option>
                    <option value="Adult">Adult</option>
                    <option value="Senior">Senior</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="interest" class="form-label">Areas of Interest</label>
                <div class="d-flex flex-wrap">
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" id="nutrition" name="interest[]" value="Nutrition">
                        <label class="form-check-label" for="nutrition">Nutrition</label>
                    </div>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" id="fitness" name="interest[]" value="Fitness">
                        <label class="form-check-label" for="fitness">Fitness</label>
                    </div>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" id="mental-health" name="interest[]" value="Mental Health">
                        <label class="form-check-label" for="mental-health">Mental Health</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="sustainability" name="interest[]" value="Sustainability">
                        <label class="form-check-label" for="sustainability">Sustainability</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="area" class="form-label">Area</label>
                <select class="form-control" id="area" name="area" required>
                    <?php
                    $area_query = "SELECT * FROM areas";
                    $areas = $conn->query($area_query);
                    while ($row = $areas->fetch_assoc()) {
                        echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Footer -->
    <div class="footer">
        <p>© 2025 Healthy Habitat Network. All rights reserved.</p>
    </div>
</body>
</html>
