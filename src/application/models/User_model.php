<?php defined('BASEPATH') or exit('No direct script access allowed');


class User_model extends CI_Model
{


    protected $table = 'users';


    public function all()
    {
        return $this->db->get($this->table)->result();
    }


    public function find($id)
    {
        return $this->db->where('id', $id)->get($this->table)->row();
    }


    public function create($data)
    {
        $data['password'] = hash('sha256', $data['password']);
        return $this->db->insert($this->table, $data);
    }


    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }


    public function delete($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
