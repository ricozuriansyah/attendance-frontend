<?php
class MY_Controller extends CI_Controller {
    protected function render($view, $data = []) {
        $data['content'] = $this->load->view($view, $data, true);
        $this->load->view('layouts/master', $data);
    }
}
