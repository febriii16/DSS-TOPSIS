<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller
 *
 * Base controller that all other controllers extend.
 * Handles session authentication and role based access control.
 */
class MY_Controller extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        // Load session library if not autoloaded
        $this->load->library('session');
        // Load user model for role checks
        $this->load->model('User_model');
        // Verify login for all pages except auth routes
        $current = strtolower($this->router->fetch_class());
        $method = strtolower($this->router->fetch_method());
        if (!($current === 'auth' && in_array($method, ['index', 'proses_login']))) {
            $this->check_login();
        }
    }

    /**
     * Ensure the user is logged in. Redirect to login page if not.
     */
    protected function check_login()
    {
        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    /**
     * Verify that the logged‑in user has one of the allowed roles.
     *
     * @param array $allowed_roles List of role strings (e.g., ['admin','owner'])
     */
    protected function check_role(array $allowed_roles)
    {
        $role = $this->session->userdata('role');
        if (!in_array($role, $allowed_roles)) {
            // Simple forbidden page – could be improved later
            show_error('Access denied: insufficient permissions.', 403, 'Forbidden');
        }
    }
}
?>
