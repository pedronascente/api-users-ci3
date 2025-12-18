<?php defined('BASEPATH') or exit('No direct script access allowed');


class Users extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        header('Content-Type: application/json');
    }


    public function index()
    {
        echo json_encode($this->User_model->all());
    }


    public function show($id)
    {
        echo json_encode($this->User_model->find($id));
    }


    public function store()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $this->User_model->create($data);
        echo json_encode(['created' => true]);
    }


    public function update($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $this->User_model->update($id, $data);
        echo json_encode(['updated' => true]);
    }


    public function delete($id)
    {
        $this->User_model->delete($id);
        echo json_encode(['deleted' => true]);
    }
}
