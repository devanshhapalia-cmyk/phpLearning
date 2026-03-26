<?php
// src/controllers/AddressController.php

class AddressController {

    private AddressModel $model;

    public function __construct() {
        $this->model = new AddressModel();
    }

    // GET /address
    public function index(): void {
        requireAuth();
        $userId    = (int) $_SESSION['user_id'];
        $addresses = $this->model->getByUser($userId);
        $pageTitle = 'My Addresses';
        require_once BASE_PATH . '/src/views/address/index.php';
    }

    // POST /address/save  (create or update)
    public function save(): void {
        requireAuth();

        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.');
            redirect('/address');
        }

        $userId = (int) $_SESSION['user_id'];

        // Validate required fields
        $required = ['full_name', 'line1', 'city', 'state', 'pincode'];
        $errors   = [];
        foreach ($required as $field) {
            if (empty(trim($_POST[$field] ?? ''))) {
                $errors[$field] = ucwords(str_replace('_', ' ', $field)) . ' is required.';
            }
        }

        if (!empty($errors)) {
            $addresses = $this->model->getByUser($userId);
            $old       = $_POST;
            $pageTitle = 'My Addresses';
            require_once BASE_PATH . '/src/views/address/index.php';
            return;
        }

        $this->model->save([
            'id'         => (int) ($_POST['address_id'] ?? 0),
            'user_id'    => $userId,
            'full_name'  => trim($_POST['full_name']),
            'phone'      => trim($_POST['phone']     ?? ''),
            'line1'      => trim($_POST['line1']),
            'line2'      => trim($_POST['line2']     ?? ''),
            'city'       => trim($_POST['city']),
            'state'      => trim($_POST['state']),
            'pincode'    => trim($_POST['pincode']),
            'is_default' => isset($_POST['is_default']) ? 1 : 0,
        ]);

        setFlash('success', 'Address saved successfully.');
        redirect('/address');
    }
}
