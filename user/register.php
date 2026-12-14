<?php
require_once '../includes/config.php';
$assetPrefix = '../';
$title = 'Register';
$errors = array();
$name = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
	$name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? strtolower(trim($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
	
    // Name validation
    if (empty($name)) {
        $errors['name'] = 'Full name is required.';
    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $name)) {
        $errors['name'] = 'Enter a valid full name.';
    }

    // Email validation
    if (empty($email)) {
        $errors['email'] = 'Email address is required.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Phone validation
    $cleanPhone = '';
    if (empty($phone)) {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^\+?[0-9\s().-]+$/', $phone)) {
        $errors['phone'] = 'Invalid phone number format.';
    } else {
        $cleanPhone = preg_replace('/[\s().-]/', '', $phone);
        if (preg_match('/^\+?91([6-9][0-9]{9})$/', $cleanPhone, $matches)) {
            $cleanPhone = $matches[1];
        }
        if (!preg_match('/^[6-9][0-9]{9}$/', $cleanPhone)) {
            $errors['phone'] = 'Enter a valid 10-digit Indian mobile number.';
        }
    }

    // Password validation
    if (empty($password)) {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must contain at least 8 characters.';
    } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Password must contain letters and numbers.';
    }

    // Confirm password validation
    if (empty($confirm_password)) {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // Duplicate email and phone check
    if (empty($errors)) {
        $check = $pdo->prepare("SELECT email, phone FROM users WHERE email = ? OR phone = ?");
        $check->execute(array($email, $cleanPhone));
        $existingUser = $check->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            if ($existingUser['email'] === $email) {
                $errors['email'] = 'This email is already registered.';
            }
            if ($existingUser['phone'] === $cleanPhone) {
                $errors['phone'] = 'This phone number is already registered.';
            }
        }
    }

    // Insert user
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute(array($name, $email, $cleanPhone, $hashedPassword));
            clear_admin_session();
            redirect('login.php');
        } catch (PDOException $e) {
            $errors['general'] = 'Registration failed. Please try again.';
        }
    }
}

include '../includes/header.php';
?>

<div class="container py-1">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-soft auth-card">
                <div class="card-body p-3 p-md-4">
                    <div class="eyebrow mb-3"><span class="eyebrow-dot"></span>New Passenger</div>
                    <h2>Create User Account</h2>
                    <p class="text-muted mb-4">Create an account to book tickets and manage your travel history.</p>

                    <?php if (isset($errors['general'])): ?>
                        <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-2">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your full name" value="<?= e($name) ?>" required>
                            <?php if (isset($errors['name'])): ?>
                                <small class="text-danger"><?= e($errors['name']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" value="<?= e($email) ?>" maxlength="254" required>
                            <?php if (isset($errors['email'])): ?>
                                <small class="text-danger"><?= e($errors['email']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" placeholder="Enter 10-digit mobile number" value="<?= e($phone) ?>" maxlength="15" required>
                            <?php if (isset($errors['phone'])): ?>
                                <small class="text-danger"><?= e($errors['phone']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimum 8 characters" minlength="8" required>
                            <?php if (isset($errors['password'])): ?>
                                <small class="text-danger"><?= e($errors['password']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                            <?php if (isset($errors['confirm_password'])): ?>
                                <small class="text-danger"><?= e($errors['confirm_password']) ?></small>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>

                    <p class="text-center mt-2 mb-0">Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
