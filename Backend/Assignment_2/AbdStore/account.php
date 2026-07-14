<?php
/**
 * account.php - Account Page
 * -----------------------------------------------------------------------
 * Has two states:
 *   1) NOT logged in -> shows the Login form (email + password).
 *   2) Logged in     -> shows the Profile form (username, password, email,
 *                       phone, facebook, twitter, instagram).
 *
 * All validation is done in includes/validation.php using built-in PHP
 * functions only (filter_var, empty, trim, strlen, preg_match).
 */
session_start();
require_once 'includes/functions.php';
require_once 'includes/validation.php';

$pageTitle = "Account";
$errors = [];

// Is the user currently logged in?
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// ============================ LOGIN FORM HANDLING ============================
if (!$isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {

    // Retrieve and trim user input
    $email    = trim(filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW) ?? '');
    $password = trim(filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW) ?? '');

    // Validate
    $errors = validateLoginForm($email, $password);

    if (empty($errors)) {
        // Validation passed: store login state in the session
        $_SESSION['logged_in'] = true;
        $_SESSION['email']     = $email;

        // Redirect to the products page (PHP redirect)
        header("Location: products.php");
        exit;
    }
}

// ============================ PROFILE FORM HANDLING ============================
if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['profile_submit'])) {

    // Retrieve and trim every field of the profile form
    $data = [
        'username'  => trim(filter_input(INPUT_POST, 'username', FILTER_UNSAFE_RAW) ?? ''),
        'password'  => trim(filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW) ?? ''),
        'email'     => trim(filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW) ?? ''),
        'phone'     => trim(filter_input(INPUT_POST, 'phone', FILTER_UNSAFE_RAW) ?? ''),
        'facebook'  => trim(filter_input(INPUT_POST, 'facebook', FILTER_UNSAFE_RAW) ?? ''),
        'twitter'   => trim(filter_input(INPUT_POST, 'twitter', FILTER_UNSAFE_RAW) ?? ''),
        'instagram' => trim(filter_input(INPUT_POST, 'instagram', FILTER_UNSAFE_RAW) ?? ''),
    ];

    // Validate
    $errors = validateProfileForm($data);

    if (empty($errors)) {
        // Validation passed: store the profile data in the session
        $_SESSION['profile'] = $data;

        // Redirect to the home page (PHP redirect)
        header("Location: index.php");
        exit;
    } else {
        // Keep the submitted values so the user doesn't have to retype everything
        $oldProfile = $data;
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card form-card p-4 p-md-5">

                        <?php if (!$isLoggedIn): ?>
                            <!-- ========================= STATE 1: LOGIN FORM ========================= -->
                            <h3 class="text-center font-weight-bold mb-4">
                                <i class="fa-solid fa-right-to-bracket mr-2"></i>Login to AbdStore
                            </h3>

                            <form method="POST" action="account.php" novalidate>
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input
                                        type="text"
                                        name="email"
                                        id="email"
                                        class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo isset($email) ? e($email) : ''; ?>"
                                        placeholder="you@example.com"
                                    >
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['email']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                                        placeholder="Enter your password"
                                    >
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['password']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" name="login_submit" class="btn btn-primary btn-block rounded-pill mt-4">
                                    Login
                                </button>
                            </form>

                        <?php else: ?>
                            <!-- ========================= STATE 2: PROFILE FORM ========================= -->
                            <h3 class="text-center font-weight-bold mb-4">
                                <i class="fa-solid fa-id-card mr-2"></i>My Profile
                            </h3>

                            <?php if (isset($_SESSION['profile']) && empty($errors)): ?>
                                <div class="alert alert-success">
                                    <i class="fa-solid fa-circle-check mr-1"></i>Your profile has been saved successfully.
                                </div>
                            <?php endif; ?>

                            <?php
                                // Pre-fill with values just submitted (if invalid) or previously saved profile
                                $prof = isset($oldProfile) ? $oldProfile : ($_SESSION['profile'] ?? []);
                            ?>

                            <form method="POST" action="account.php" novalidate>
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" name="username" id="username"
                                        class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo isset($prof['username']) ? e($prof['username']) : ''; ?>">
                                    <?php if (isset($errors['username'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['username']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" id="password"
                                        class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>">
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['password']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" name="email" id="email"
                                        class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo isset($prof['email']) ? e($prof['email']) : ''; ?>">
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['email']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="text" name="phone" id="phone"
                                        class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo isset($prof['phone']) ? e($prof['phone']) : ''; ?>"
                                        placeholder="e.g. +201234567890">
                                    <?php if (isset($errors['phone'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['phone']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="facebook"><i class="fa-brands fa-facebook mr-1"></i>Facebook Profile URL</label>
                                    <input type="text" name="facebook" id="facebook"
                                        class="form-control <?php echo isset($errors['facebook']) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo isset($prof['facebook']) ? e($prof['facebook']) : ''; ?>"
                                        placeholder="https://facebook.com/yourprofile">
                                    <?php if (isset($errors['facebook'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['facebook']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="twitter"><i class="fa-brands fa-x-twitter mr-1"></i>Twitter (X) Profile URL</label>
                                    <input type="text" name="twitter" id="twitter"
                                        class="form-control <?php echo isset($errors['twitter']) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo isset($prof['twitter']) ? e($prof['twitter']) : ''; ?>"
                                        placeholder="https://x.com/yourprofile">
                                    <?php if (isset($errors['twitter'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['twitter']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="instagram"><i class="fa-brands fa-instagram mr-1"></i>Instagram Profile URL</label>
                                    <input type="text" name="instagram" id="instagram"
                                        class="form-control <?php echo isset($errors['instagram']) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo isset($prof['instagram']) ? e($prof['instagram']) : ''; ?>"
                                        placeholder="https://instagram.com/yourprofile">
                                    <?php if (isset($errors['instagram'])): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors['instagram']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" name="profile_submit" class="btn btn-primary btn-block rounded-pill mt-4">
                                    Save Profile
                                </button>
                            </form>

                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
