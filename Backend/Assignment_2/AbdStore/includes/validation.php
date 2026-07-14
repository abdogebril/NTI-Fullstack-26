<?php

function validateLoginForm($email, $password)
{
    $errors = [];

    // ----- Email: required + must be a valid email format -----
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    }

    // ----- Password: required + minimum length -----
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    return $errors;
}


function isValidPhone($phone)
{
    return (bool) preg_match('/^\+?[0-9]{8,15}$/', $phone);
}


function validateProfileForm($data)
{
    $errors = [];

    // ----- Username: required + minimum length -----
    if (empty($data['username'])) {
        $errors['username'] = "Username is required.";
    } elseif (strlen($data['username']) < 3) {
        $errors['username'] = "Username must be at least 3 characters long.";
    }

    // ----- Password: required + minimum length -----
    if (empty($data['password'])) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($data['password']) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    // ----- Email: required + valid format -----
    if (empty($data['email'])) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    }

    // ----- Phone: required + valid format (preg_match) -----
    if (empty($data['phone'])) {
        $errors['phone'] = "Phone number is required.";
    } elseif (!isValidPhone($data['phone'])) {
        $errors['phone'] = "Please enter a valid phone number (8-15 digits).";
    }

    // ----- Facebook URL: required + valid URL -----
    if (empty($data['facebook'])) {
        $errors['facebook'] = "Facebook profile URL is required.";
    } elseif (!filter_var($data['facebook'], FILTER_VALIDATE_URL)) {
        $errors['facebook'] = "Please enter a valid Facebook URL.";
    }

    // ----- Twitter (X) URL: required + valid URL -----
    if (empty($data['twitter'])) {
        $errors['twitter'] = "Twitter (X) profile URL is required.";
    } elseif (!filter_var($data['twitter'], FILTER_VALIDATE_URL)) {
        $errors['twitter'] = "Please enter a valid Twitter (X) URL.";
    }

    // ----- Instagram URL: required + valid URL -----
    if (empty($data['instagram'])) {
        $errors['instagram'] = "Instagram profile URL is required.";
    } elseif (!filter_var($data['instagram'], FILTER_VALIDATE_URL)) {
        $errors['instagram'] = "Please enter a valid Instagram URL.";
    }

    return $errors;
}
