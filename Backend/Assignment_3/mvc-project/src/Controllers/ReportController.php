<?php

namespace Abdullah\Mvc\Controllers;

use Abdullah\Mvc\Model\Customer;
use Abdullah\Mvc\Model\Order;
use Abdullah\Mvc\Model\Employee;
use Abdullah\Mvc\View;
use Abdullah\Mvc\Validator;

class ReportController
{
    /** 1. Customers whose balance is greater than 20,000 */
    public function richCustomers(): void
    {
        $customerModel = new Customer;
        $customers = $customerModel->moneyGreaterThan(20000);
        View::render('richCustomers.php', ['customers' => $customers]);
    }

    /** 2. Look up a single customer by ID */
    public function customerById(): void
    {
        $customer = null;
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rules = [
                'id' => [
                    'filter'     => FILTER_VALIDATE_INT,
                    'my_options' => ['options' => ['min_range' => 1, 'max_range' => 999999]],
                    'error'      => 'Please enter a valid numeric ID',
                ],
            ];
            [$errors, $values] = Validator::validate($rules);

            if (!$errors) {
                $customerModel = new Customer;
                $customer = $customerModel->findById($values['id']);
                if (!$customer) {
                    $errors['id'] = 'No customer found with this ID';
                }
            }
        }

        View::render('customerById.php', ['customer' => $customer, 'errors' => $errors]);
    }

    /** 3. Number of orders placed by each customer */
    public function ordersPerCustomer(): void
    {
        $orderModel = new Order;
        $rows = $orderModel->ordersCountPerCustomer();
        View::render('ordersPerCustomer.php', ['rows' => $rows]);
    }

    /** 4. Best selling products: quantity sold + revenue earned */
    public function topProducts(): void
    {
        $orderModel = new Order;
        $products = $orderModel->topSellingProducts();
        View::render('topProducts.php', ['products' => $products]);
    }

    /** 5. Every employee next to their manager (self-join) */
    public function employeesManagers(): void
    {
        $employeeModel = new Employee;
        $rows = $employeeModel->withManagers();
        View::render('employeesManagers.php', ['rows' => $rows]);
    }

    /** 6. Search customers by name */
    public function customerByName(): void
    {
        $customers = [];
        $errors = [];
        $searched = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rules = [
                'name' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => "/^[a-zA-Z\s]{2,50}$/"]],
                    'error'      => 'Please enter a valid name (letters only, 2-50 characters)',
                ],
            ];
            [$errors, $values] = Validator::validate($rules);
            $searched = true;

            if (!$errors) {
                $customerModel = new Customer;
                $customers = $customerModel->searchByName($values['name']);
            }
        }

        View::render('customerByName.php', [
            'customers' => $customers,
            'errors'    => $errors,
            'searched'  => $searched,
        ]);
    }

    /** 7. Customers filtered by city, ordered by name */
    public function customersByCity(): void
    {
        $customerModel = new Customer;
        $cities = $customerModel->distinctCities();
        $customers = [];
        $errors = [];
        $selectedCity = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rules = [
                'city' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => "/^[a-zA-Z\s]{2,50}$/"]],
                    'error'      => 'Please choose a valid city',
                ],
            ];
            [$errors, $values] = Validator::validate($rules);

            if (!$errors) {
                $selectedCity = $values['city'];
                $customers = $customerModel->byCity($selectedCity);
            }
        }

        View::render('customersByCity.php', [
            'cities'       => $cities,
            'customers'    => $customers,
            'selectedCity' => $selectedCity,
            'errors'       => $errors,
        ]);
    }

    /** 8. Products whose total quantity sold exceeds a chosen number (100-5000) */
    public function productsBySum(): void
    {
        $products = [];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rules = [
                'quantity' => [
                    'filter'     => FILTER_VALIDATE_INT,
                    'my_options' => ['options' => ['min_range' => 100, 'max_range' => 5000]],
                    'error'      => 'Please enter a number between 100 and 5000',
                ],
            ];
            [$errors, $values] = Validator::validate($rules);

            if (!$errors) {
                $orderModel = new Order;
                $products = $orderModel->productsWithQuantityAbove($values['quantity']);
            }
        }

        View::render('productsBySum.php', ['products' => $products, 'errors' => $errors]);
    }

    /** 9. Richest 2 customers in a chosen city */
    public function richestInCity(): void
    {
        $customerModel = new Customer;
        $cities = $customerModel->distinctCities();
        $customers = [];
        $errors = [];
        $selectedCity = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rules = [
                'city' => [
                    'filter'     => FILTER_VALIDATE_REGEXP,
                    'my_options' => ['options' => ['regexp' => "/^[a-zA-Z\s]{2,50}$/"]],
                    'error'      => 'Please choose a valid city',
                ],
            ];
            [$errors, $values] = Validator::validate($rules);

            if (!$errors) {
                $selectedCity = $values['city'];
                $customers = $customerModel->richestInCity($selectedCity, 2);
            }
        }

        View::render('richestInCity.php', [
            'cities'       => $cities,
            'customers'    => $customers,
            'selectedCity' => $selectedCity,
            'errors'       => $errors,
        ]);
    }

    /** 10. Full sales history for a single product */
    public function productHistory(): void
    {
        $info = null;
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rules = [
                'product_id' => [
                    'filter'     => FILTER_VALIDATE_INT,
                    'my_options' => ['options' => ['min_range' => 1, 'max_range' => 999999]],
                    'error'      => 'Please enter a valid product ID',
                ],
            ];
            [$errors, $values] = Validator::validate($rules);

            if (!$errors) {
                $orderModel = new Order;
                $info = $orderModel->productSalesInfo($values['product_id']);
            }
        }

        View::render('productHistory.php', ['info' => $info, 'errors' => $errors]);
    }
}
