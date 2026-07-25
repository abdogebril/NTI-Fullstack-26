<?php

namespace Abdullah\Mvc\Controllers;

use Abdullah\Mvc\Model\Customer;
use Abdullah\Mvc\View;
use Abdullah\Mvc\Validator;

class AuthController
{
    public function login(): void
    {
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rules = [
                'email' => [
                    'filter' => FILTER_VALIDATE_EMAIL,
                    'error'  => 'Please enter a valid email address',
                ],
                'password' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => '/^.{3,50}$/']],
                    'error'      => 'Password must be between 3 and 50 characters',
                ],
            ];

            [$errors, $values] = Validator::validate($rules);
            $customer = null;

            if (!$errors) {
                $customerModel = new Customer;
                $customer = $customerModel->findByEmail($values['email']);

                if (!$customer || !password_verify($values['password'], $customer['password'])) {
                    $errors['login'] = 'Invalid email or password';
                }
            }

            if ($errors) {
                $_SESSION['errors'] = $errors;
                header('Location: index.php?Auth/login');
                exit();
            }

            $_SESSION['customer_id']   = $customer['id'];
            $_SESSION['customer_name'] = $customer['first_name'];
            header('Location: index.php?Home/index');
            exit();
        }

        View::render('login.php', ['errors' => $errors]);
    }

    public function register(): void
    {
        $errors = $_SESSION['errors'] ?? [];
        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rules = [
                'first_name' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => "/^[a-zA-Z\s]{2,50}$/"]],
                    'error'      => 'First name must be 2-50 letters only',
                ],
                'last_name' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => "/^[a-zA-Z\s]{2,50}$/"]],
                    'error'      => 'Last name must be 2-50 letters only',
                ],
                'email' => [
                    'filter' => FILTER_VALIDATE_EMAIL,
                    'error'  => 'Please enter a valid email address',
                ],
                'password' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => '/^.{6,50}$/']],
                    'error'      => 'Password must be at least 6 characters',
                ],
                'gender' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => '/^(M|F)$/']],
                    'error'      => 'Please choose a gender',
                ],
                'city' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => "/^[a-zA-Z\s]{2,50}$/"]],
                    'error'      => 'City must be 2-50 letters only',
                ],
            ];

            [$errors, $values] = Validator::validate($rules);

            // Password confirmation is checked manually (needs two fields compared)
            $confirm = $_POST['confirm_password'] ?? '';
            if (empty($errors['password']) && $confirm !== ($_POST['password'] ?? '')) {
                $errors['confirm_password'] = 'Passwords do not match';
            }

            $customerModel = new Customer;
            if (empty($errors['email']) && isset($values['email']) && $customerModel->emailExists($values['email'])) {
                $errors['email'] = 'An account with this email already exists';
            }

            if ($errors) {
                $_SESSION['errors'] = $errors;
                $_SESSION['old'] = $_POST;
                header('Location: index.php?Auth/register');
                exit();
            }

            $customerModel->create([
                'first_name' => $values['first_name'],
                'last_name'  => $values['last_name'],
                'email'      => $values['email'],
                'password'   => password_hash($values['password'], PASSWORD_BCRYPT),
                'gender'     => $values['gender'],
                'city'       => $values['city'],
                'money'      => 0,
            ]);

            $_SESSION['success'] = 'Account created successfully. You can log in now.';
            header('Location: index.php?Auth/login');
            exit();
        }

        View::render('register.php', ['errors' => $errors, 'old' => $old]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?Auth/login');
        exit();
    }
}