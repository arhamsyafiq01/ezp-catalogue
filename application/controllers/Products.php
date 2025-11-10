<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Products extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('product_model'); // Load the Product Model
        $this->load->helper('url_helper'); // Already autoloaded, but good to include for clarity
    }

    public function index()
    {
        $data['products'] = $this->product_model->get_products();
        $data['title'] = 'Our Product Perfume Catalog';

        $this->load->view('templates/header', $data);
        $this->load->view('products/index', $data);
        $this->load->view('templates/footer');
    }

    public function view($id = NULL)
    {
        $data['product'] = $this->product_model->get_products($id);

        if (empty($data['product'])) {
            show_404();
        }

        $data['title'] = $data['product']['name'];

        $this->load->view('templates/header', $data);
        $this->load->view('products/view', $data);
        $this->load->view('templates/footer');
    }
}
