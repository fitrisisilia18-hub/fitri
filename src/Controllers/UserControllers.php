<?php
class UserController {

    public function index() {
        $data = [
            ["id" => 1, "name" => "Admin"],
            ["id" => 2, "name" => "Novi"]
        ];

        echo json_encode(["success" => true, "data" => $data]);
    }

    public function show($id) {
        $data = ["id" => (int)$id, "name" => "User " . $id];
        echo json_encode(["success" => true, "data" => $data]);
    }
}