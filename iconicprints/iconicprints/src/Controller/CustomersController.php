<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;
use Cake\Routing\Router;

class CustomersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // Load the Authentication component
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('Flash');
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);


        $identity = $this->Authentication->getIdentity();

        if (!$identity) {
            $this->Flash->error('Please log in to access your dashboard.');
            return $this->redirect(['controller' => 'Auth', 'action' => 'login']);
        }

        if ($identity->get('role') !== 'customer') {
            $this->Flash->error('You do not have permission to access the customer dashboard.');
            return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
        }
    }

    /**
     * Customer dashboard page
     */
    public function dashboard()
    {
        $identity = $this->Authentication->getIdentity();

        // You can pass customer details to the view
        $this->set('customer', $identity);
    }
    public function wishlist()
    {
        $identity   = $this->Authentication->getIdentity();
        $customerId = (int)($identity->get('customer_id') ?? $identity->get('id'));

        $wishlistItems = $this->fetchTable('Wishlists')->find()
            ->where(['Wishlists.customer_id' => $customerId])
            ->contain(['Products'])
            ->orderAsc('Wishlists.id')

            ->all();

        $this->set(compact('wishlistItems'));
    }


    public function addToWishlist(int $productId)
    {
        $this->request->allowMethod(['post']);

        $identity   = $this->Authentication->getIdentity();
        $customerId = (int)($identity->get('customer_id') ?? $identity->get('id'));

        $Wishlists = $this->fetchTable('Wishlists');

        $exists = $Wishlists->find()
            ->where(['customer_id' => $customerId, 'product_id' => $productId])
            ->count();

        if (!$exists) {
            $entity = $Wishlists->newEntity([
                'customer_id' => $customerId,
                'product_id'  => $productId,
            ]);
            $Wishlists->save($entity);
            $link = Router::url(['controller' => 'Customers', 'action' => 'wishlist']);
            $this->Flash->success(
                'Added to your wishlist. <a href="'
                . $link . '" style="text-decoration: underline;
                color: #007bff;">View Wishlist</a>',
                ['escape' => false]
            );
        } else {
            $this->Flash->info('This product is already in your wishlist.');
        }

        return $this->redirect($this->referer(['controller' => 'Products', 'action' => 'catalogue'], true));
    }

}





























