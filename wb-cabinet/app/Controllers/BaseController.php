<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form', 'session'];
    protected $session;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        $this->session = \Config\Services::session();
        
        // Проверка авторизации для защищенных страниц
        if (!in_array($this->request->getUri()->getSegment(1), ['auth', 'api']) && 
            !$this->session->get('user_id') && 
            $this->request->getUri()->getPath() !== '/') {
            return redirect()->to('/auth/login');
        }
    }

    protected function isLoggedIn()
    {
        return $this->session->get('user_id') !== null;
    }

    protected function getCurrentUser()
    {
        if ($this->isLoggedIn()) {
            $userModel = new \App\Models\UserModel();
            return $userModel->find($this->session->get('user_id'));
        }
        return null;
    }

    protected function jsonResponse($data, $status = 200)
    {
        return $this->response
            ->setStatusCode($status)
            ->setJSON($data);
    }
}