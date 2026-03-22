<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;

class WishlistsController extends AppController

{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('Flash');
    }

    /**
     * Delete an item from the customer's wishlist.
     *
     * @param int|null $id :Wishlist item ID
     * @return \Cake\Http\Response|null :Redirects back to wishlist
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $identity = $this->Authentication->getIdentity();
        $customerId = (int)($identity->get('customer_id') ?? $identity->get('id'));

        $Wishlists = $this->fetchTable('Wishlists');
        $item = $Wishlists->find()
            ->where(['id' => $id, 'customer_id' => $customerId])
            ->first();

        if (!$item) {
            $this->Flash->error('Wishlist item not found.');
            return $this->redirect(['controller' => 'Customers', 'action' => 'wishlist']);
        }

        if ($Wishlists->delete($item)) {
            $this->Flash->success('Removed from wishlist.');
        } else {
            $this->Flash->error('Could not remove item from wishlist.');
        }

        return $this->redirect(['controller' => 'Customers', 'action' => 'wishlist']);
    }
}

