<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;

class AppController extends Controller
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


    }

    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        if ($this->request->getParam('prefix') === 'Admin') {
            $this->viewBuilder()->setLayout('admin');
        }
    }
}



