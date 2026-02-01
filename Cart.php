<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller {

    public function index() {
        $data['products'] = $this->db->get_where('products', ['status' => 1])->result_array();
         $mainpage = $this->load->view('mainpage', [
             "css"     => $this->load->view('layout/header', array(), true),
             "header"  => $this->load->view('include/css', array(), true),
             "content" => $this->load->view('products/index', $data, true),
             "footer"  => $this->load->view('layout/footer', array(), true),
             "js"      => $this->load->view('include/js', array(), true)
        ], true);

        echo $mainpage; 
    }

    public function update() {
        $id   = $this->input->post('id');
        $act  = $this->input->post('action');
        $cart = $this->session->userdata('my_cart') ?? [];

        switch ($act) {
            case 'add':
                if (isset($cart[$id])) {
                    $cart[$id]['qty']++;
                } else {
                    $cart[$id] = [
                        'id'    => $id,
                        'name'  => $this->input->post('name'),
                        'price' => $this->input->post('price'),
                        'qty'   => 1
                    ];
                }
                break;

            case 'remove':
                if (isset($cart[$id])) {
                    $cart[$id]['qty']--;
                    if ($cart[$id]['qty'] < 1) unset($cart[$id]);
                }
                break;

            case 'delete':
                unset($cart[$id]);
                break;
        }

        $this->session->set_userdata('my_cart', $cart);
        $this->_render($cart);
    }

    private function _render($cart) {
        $cart_html = $this->load->view('products/cart_list', ['cart' => $cart], true);
        $count = 0;
        foreach($cart as $it) 
        {
           $count += $it['qty'];
        }
        echo json_encode([
            'count' => $count, 
            'html'  => $cart_html
        ]);
    }
}