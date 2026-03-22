<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\I18n\FrozenTime;

class OrdersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
        $this->Orders = $this->fetchTable('Orders');
        $this->OrderItems = $this->fetchTable('OrderItems');
    }

    /**
     * Manage Orders — list all orders with basic filters
     */
    public function index()
    {
        $q = trim((string)$this->request->getQuery('q'));
        $pay = trim((string)$this->request->getQuery('payment_status'));
        $ful = trim((string)$this->request->getQuery('fulfilment_status'));

        $where = [];

        // Search: by order ID, customer name/email, or date
        if ($q !== '') {
            if (ctype_digit($q)) {
                $where['Orders.id'] = (int)$q;
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $q)) {
                $day = new FrozenTime($q);
                $where[] = [
                    'Orders.created >=' => $day->startOfDay(),
                    'Orders.created <=' => $day->endOfDay(),
                ];
            } else {
                $where[] = [
                    'OR' => [
                        'Orders.name LIKE'  => "%$q%",
                        'Orders.email LIKE' => "%$q%",
                    ],
                ];
            }
        }

        if ($pay !== '') {
            $where['Orders.payment_status'] = $pay;
        }
        if ($ful !== '') {
            $where['Orders.fulfilment_status'] = $ful;
        }

        // Fetch all orders
        $orders = $this->Orders->find()
            ->where($where)
            ->order(['Orders.created' => 'DESC'])
            ->all();

        $this->set(compact('orders', 'q', 'pay', 'ful'));
    }

    /**
     * Update fulfilment status
     */
    public function status($id = null)
    {
        $this->request->allowMethod(['post', 'put', 'patch']);

        $order = $this->Orders->get((int)$id);
        $new = (string)$this->request->getData('fulfilment_status');

        $allowed = ['new', 'pending', 'preparing', 'shipped', 'completed', 'cancelled'];
        if (!in_array($new, $allowed, true)) {
            $this->Flash->error('Invalid status value.');
            return $this->redirect($this->referer(['action' => 'index'], true));
        }

        $order->fulfilment_status = $new;
        if ($this->Orders->save($order)) {
            $this->Flash->success("Order #{$order->id} status updated to '{$new}'.");
        } else {
            $this->Flash->error('Failed to update order status.');
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * View one order with its items
     */
    public function view($id = null)
    {
        $order = $this->Orders->get((int)$id);
        $items = $this->OrderItems->find()
            ->where(['order_id' => $order->id])
            ->orderAsc('id')
            ->all();

        $this->set(compact('order', 'items'));
    }
}

