<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\ORM\TableRegistry;
use Cake\Event\EventInterface;

class DashboardController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->Flash->error('Please log in to access the dashboard.');
            return $this->redirect(['controller' => 'Auth', 'action' => 'login']);
        }

        if ($identity->get('role') !== 'admin') {
            $this->Flash->error('You do not have permission to access the admin dashboard.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }
    }

    public function index()
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $users = $usersTable->find('all')
            ->order(['created' => 'DESC'])
            ->toArray();

        $this->set(compact('users'));
    }
}








