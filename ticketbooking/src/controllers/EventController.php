<?php
// src/controllers/EventController.php
class EventController {
    private EventModel $model;
    public function __construct() { $this->model = new EventModel(); }

    public function index(): void {
        $events    = $this->model->getAll();
        $pageTitle = 'All Events';
        require_once BASE_PATH . '/src/views/events/index.php';
    }

    public function show(): void {
        $id    = (int) ($_GET['id'] ?? 0);
        $event = $this->model->getById($id);
        if (!$event) {
            http_response_code(404);
            require_once BASE_PATH . '/src/views/layouts/404.php';
            return;
        }
        $pageTitle = $event['title'];
        require_once BASE_PATH . '/src/views/events/show.php';
    }
}
