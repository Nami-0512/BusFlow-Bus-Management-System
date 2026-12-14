<?php

require_once '../includes/config.php';

$assetPrefix = '../';
$title = 'Admin Login';

$error = '';


// Redirect logged-in passengers
if (is_user() && !is_admin()) {
    redirect('../user/search.php');
}


// PHP 5.5 compatible password comparison
function safe_password_compare($known, $user) {

    if (strlen($known) !== strlen($user)) {
        return false;
    }

    $result = 0;

    for ($i = 0; $i < strlen($known); $i++) {
        $result |= ord($known[$i]) ^ ord($user[$i]);
    }

    return $result === 0;
}


// Admin login processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = isset($_POST['email'])
        ? trim($_POST['email'])
        : '';

    $password = isset($_POST['password'])
        ? $_POST['password']
        : '';

    if ($email == '' || $password == '') {

        $error = 'Please enter your email and password.';

    } else {

        $stmt = $pdo->prepare(
            'SELECT * FROM admins WHERE email=? LIMIT 1'
        );

        $stmt->execute(array($email));

        $admin = $stmt->fetch();

        $validPassword = false;

        if ($admin) {

            $storedPassword = (string)$admin['password'];

            // Legacy MD5 password support
            if (
                strlen($storedPassword) === 32 &&
                safe_password_compare(
                    $storedPassword,
                    md5($password)
                )
            ) {

                $validPassword = true;

            }
			
			// Plain text password support (legacy)
			elseif ($storedPassword === $password){
				$validPassword = true;
			}

            // Modern password hash support
            elseif (
                password_verify($password, $storedPassword)
            ) {

                $validPassword = true;

            }

        }


        if ($validPassword) {

            session_regenerate_id(true);

            clear_user_session();

            $_SESSION['admin_id'] = $admin['id'];

            $_SESSION['admin_name'] = $admin['name'];

            redirect('dashboard.php');

        } else {

            $error = 'Invalid admin email or password.';

        }

    }

}


include '../includes/header.php';

?>


<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow-soft auth-card">

                <div class="card-body p-4 p-md-5">

                    <div class="eyebrow mb-3">

                        <span class="eyebrow-dot"></span>

                        Restricted Area

                    </div>


                    <h2 class="mb-2">Admin Login</h2>

                    <p class="text-muted mb-4">
                        Authorized staff access only.
                    </p>


                    <?php if ($error != ''): ?>

                        <div class="alert alert-danger">
                            <?= e($error) ?>
                        </div>

                    <?php endif; ?>


                    <form method="post">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            class="form-control mb-3"
                            name="email"
                            type="email"
                            placeholder="Admin email"
                            required
                        >


                        <label class="form-label">
                            Password
                        </label>

                        <div class="input-group mb-3">

    <input
        class="form-control"
        id="adminPassword"
        name="password"
        type="password"
        placeholder="Password"
        required
    >

    <button
        class="btn btn-outline-secondary"
        type="button"
        id="togglePassword"
    >
        Show
    </button>

</div>


                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Login to Dashboard
                        </button>

                    </form>


                </div>

            </div>

        </div>

    </div>

</div>
<script>
document.getElementById('togglePassword').addEventListener('click', function() {

    var password = document.getElementById('adminPassword');

    if (password.type === 'password') {

        password.type = 'text';
        this.textContent = 'Hide';

    } else {

        password.type = 'password';
        this.textContent = 'Show';

    }

});
</script>


<?php include '../includes/footer.php'; ?>
