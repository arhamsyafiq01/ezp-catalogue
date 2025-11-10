<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_products($id = FALSE)
    {
        if ($id === FALSE) {
            // Get all products
            $query = $this->db->get('products');
            return $query->result_array();
        }

        // Get a specific product by ID
        $query = $this->db->get_where('products', array('id' => $id));
        return $query->row_array();
    }

    // Add other CRUD methods here later (create, update, delete)
    public function set_product($data)
    {
        return $this->db->insert('products', $data);
    }

    public function update_product($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('products', $data);
    }

    public function delete_product($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('products');
    }
}
