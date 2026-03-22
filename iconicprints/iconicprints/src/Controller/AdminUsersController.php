<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\TableRegistry;

class AdminUsersController extends AppController
{
    protected $UsersTable;

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');

        // Load the Users table
        $this->UsersTable = TableRegistry::getTableLocator()->get('Users');
    }

    // Create a new user (admin dashboard)
    public function create()
    {
        $user = $this->UsersTable->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Map form field to DB column
            if (isset($data['full_name'])) {
                $data['name'] = $data['full_name'];
                unset($data['full_name']);
            }

            $user = $this->UsersTable->patchEntity($user, $data);

            if ($this->UsersTable->save($user)) {
                $this->Flash->success(__('User has been added successfully.'));
                return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
            } else {
                $this->Flash->error(__('Unable to add user. Please check the inputs.'));
            }
        }

        $this->set(compact('user'));

        $this->viewBuilder()->disableAutoLayout();

        // Use Users/create since that’s where your form file is
        $this->render('/Users/create');
    }
}






