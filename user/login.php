<?php
require_once '../includes/config.php';

$assetPrefix = '../';
$title = 'User Login';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    if (empty($email)) {

        $error = 'Email address is required.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (empty($password)) {

        $error = 'Password is required.';

    } else {

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->execute(array($email));

        $user = $stmt->fetch();

        $validPassword = false;

        if ($user) {

            // Support old MD5 passwords
            if (strlen($user['password']) == 32 &&
                ctype_xdigit($user['password'])) {

                $validPassword = (
                    $user['password'] === md5($password)
                );

                // Upgrade old password to secure hash
                if ($validPassword) {

                    $newHash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $update = $pdo->prepare(
                        "UPDATE users SET password = ? WHERE id = ?"
                    );

                    $update->execute(array(
                        $newHash,
                        $user['id']
                    ));
                }

            } else {

                $validPassword = password_verify(
                    $password,
                    $user['password']
                );
            }
        }

        if ($validPassword) {

            session_regenerate_id(true);

            clear_admin_session();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            redirect('search.php');

        } else {

            $error = 'Incorrect email or password.';
        }
    }
}

include '../includes/header.php';
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow-soft">

                <div class="card-body p-4 p-md-5">

                    <div class="eyebrow mb-3">
                        <span class="eyebrow-dot"></span>
                        Passenger Area
                    </div>

                    <h2>User Login</h2>

                    <p class="text-muted mb-4">
                        Login to book tickets and view your booking history.
                    </p>

                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger">
                            <?= e($error) ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST" action="">

                        <div class="mb-3">

                            <label class="form-label">Email Address</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                value="<?= e($email) ?>"
                                required
                            >

                        </div>

                        <div class="mb-4">

                            <label class="form-label">Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter your password"
                                required
                            >

                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <p class="text-center mt-4 mb-0">
                        Don't have an account?
                        <a href="register.php">Create account</a>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>