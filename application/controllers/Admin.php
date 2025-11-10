<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->library('form_validation'); // Already autoloaded, but good to ensure
        $this->load->helper('url_helper');
        $this->load->model('product_model');
    }

    // Helper function to check if admin is logged in
    private function _check_login()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('admin/login');
        }
    }

    public function login()
    {
        $data['title'] = 'Admin Login';

        // Check if user is already logged in
        if ($this->session->userdata('logged_in')) {
            redirect('admin/dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('admin/login', $data);
            $this->load->view('templates/footer');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->user_model->login($username, $password);

            if ($user) {
                // Set session data
                $user_data = array(
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($user_data);

                $this->session->set_flashdata('success', 'You are now logged in!');
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid username or password.');
                redirect('admin/login');
            }
        }
    }

    public function logout()
    {
        $this->session->unset_userdata(array('user_id', 'username', 'email', 'role', 'logged_in'));
        $this->session->sess_destroy(); // Destroy all session data
        $this->session->set_flashdata('success', 'You have been logged out.');
        redirect('admin/login');
    }

    public function dashboard()
    {
        $this->_check_login(); // Protect this page

        $data['title'] = 'Product List';
        $data['products'] = $this->product_model->get_products(); // Load products for admin view

        $this->load->view('templates/header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    // You will add CRUD functions here later (add, edit, delete product)
    public function add_product()
    {
        $this->_check_login();
        $data['title'] = 'Add New Product';

        $this->form_validation->set_rules('name', 'Product Name', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('admin/add_product', $data);
            $this->load->view('templates/footer');
        } else {
            $config['upload_path'] = './uploads/'; // Path to your uploads folder
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 2048; // 2MB
            $config['max_width'] = 2000;
            $config['max_height'] = 2000;
            $config['encrypt_name'] = TRUE; // Encrypt file name for uniqueness

            $this->load->library('upload', $config);

            $image_file = 'default_product.jpg'; // Default image if no upload

            if (!empty($_FILES['product_image']['name'])) {
                if ($this->upload->do_upload('product_image')) {
                    $upload_data = $this->upload->data();
                    $image_file = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('admin/add_product');
                }
            }

            $product_data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'price' => $this->input->post('price'),
                'image' => $image_file,
            );

            if ($this->product_model->set_product($product_data)) {
                $this->session->set_flashdata('success', 'Product added successfully!');
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Failed to add product.');
                redirect('admin/add_product');
            }
        }
    }

    public function edit_product($id = NULL)
    {
        $this->_check_login();
        $data['product'] = $this->product_model->get_products($id);

        if (empty($data['product'])) {
            show_404();
        }

        $data['title'] = 'Edit Product: ' . $data['product']['name'];

        $this->form_validation->set_rules('name', 'Product Name', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('admin/edit_product', $data);
            $this->load->view('templates/footer');
        } else {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 2048;
            $config['max_width'] = 2000;
            $config['max_height'] = 2000;
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            $image_file = $data['product']['image']; // Keep existing image if no new upload

            if (!empty($_FILES['product_image']['name'])) {
                if ($this->upload->do_upload('product_image')) {
                    // Delete old image if it's not the default one
                    if ($data['product']['image'] != 'default_product.jpg' && file_exists('./uploads/' . $data['product']['image'])) {
                        unlink('./uploads/' . $data['product']['image']);
                    }
                    $upload_data = $this->upload->data();
                    $image_file = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('admin/edit_product/' . $id);
                }
            }

            $product_data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'price' => $this->input->post('price'),
                'image' => $image_file,
                'updated_at' => date('Y-m-d H:i:s')
            );

            if ($this->product_model->update_product($id, $product_data)) {
                $this->session->set_flashdata('success', 'Product "' . $product_data['name'] . '" has been updated successfully!');
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Failed to update product.');
                redirect('admin/edit_product/' . $id);
            }
        }
    }

    public function delete_product($id = NULL)
    {
        $this->_check_login();

        if ($id === NULL) {
            redirect('admin/dashboard'); // Or show error
        }

        $product = $this->product_model->get_products($id);

        if (empty($product)) {
            show_404();
        }

        // Delete the image file if it's not the default one
        if ($product['image'] != 'default_product.jpg' && file_exists('./uploads/' . $product['image'])) {
            unlink('./uploads/' . $product['image']);
        }

        if ($this->product_model->delete_product($id)) {
            $this->session->set_flashdata('success', 'Product deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete product.');
        }
        redirect('admin/dashboard');
    }
}
