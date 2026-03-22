<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Routing\Router;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class CartController extends AppController
{
    /** @var \App\Model\Table\ProductsTable */
    protected $Products;

    public function initialize(): void
    {
        parent::initialize();
        $this->Products = $this->fetchTable('Products');
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);

        $this->Authentication->addUnauthenticatedActions([
            'index', 'add', 'inc', 'dec', 'remove', 'clear', 'checkout', 'thankyou'
        ]);
    }

    private function cart(): array
    {
        return $this->getRequest()->getSession()->read('Cart') ?? [];
    }

    private function writeCart(array $cart): void
    {
        $this->getRequest()->getSession()->write('Cart', $cart);
    }

    public function index()
    {
        $cart = $this->cart();
        $items = $cart['items'] ?? [];
        $ids = array_keys($items);
        $lines = [];
        $total = 0;

        if ($ids) {
            $rows = $this->Products->find()
                ->where(['id IN' => $ids])
                ->all();

            foreach ($rows as $p) {
                $qty = (int)($items[$p->id] ?? 0);
                $line_cents = $p->price_cents * $qty;
                $total += $line_cents;

                $lines[] = [
                    'p' => $p,
                    'qty' => $qty,
                    'line_cents' => $line_cents
                ];
            }
        }

        $this->set(compact('lines', 'total'));
    }

    public function add(int $id)
    {
        $product = $this->Products->find()
            ->where(['id' => $id])
            ->first();

        if ($product) {
            $cart = $this->cart();
            $cart['items'][$id] = ($cart['items'][$id] ?? 0) + 1;
            $this->writeCart($cart);
            $this->Flash->success('Product added to cart.');
        } else {
            $this->Flash->error('Invalid product.');
        }

        return $this->redirect($this->referer(['controller'=>'Products','action'=>'catalogue'], true));
    }

    public function inc(int $id)
    {
        $cart = $this->cart();
        if (isset($cart['items'][$id])) {
            $cart['items'][$id]++;
            $this->writeCart($cart);
        }
        return $this->redirect(['action' => 'index']);
    }

    public function dec(int $id)
    {
        $cart = $this->cart();
        if (isset($cart['items'][$id])) {
            $cart['items'][$id]--;
            if ($cart['items'][$id] <= 0) {
                unset($cart['items'][$id]);
            }
            $this->writeCart($cart);
        }
        return $this->redirect(['action' => 'index']);
    }

    public function remove(int $id)
    {
        $cart = $this->cart();
        unset($cart['items'][$id]);
        $this->writeCart($cart);
        $this->Flash->success(__('Product has been removed from your cart.'));
        return $this->redirect(['action' => 'index']);
    }

    public function clear()
    {
        $this->getRequest()->getSession()->delete('Cart');
        return $this->redirect(['action' => 'index']);
    }



    public function checkout()
    {


        $session = $this->getRequest()->getSession();
        $cart = $session->read('Cart') ?? [];
        $items = $cart['items'] ?? [];

        if (empty($items)) {
            $this->Flash->error('Your cart is empty.');
            return $this->redirect(['action' => 'index']);
        }

        $Orders     = $this->fetchTable('Orders');
        $OrderItems = $this->fetchTable('OrderItems');
        $Products   = $this->fetchTable('Products');

        $productRows = [];
        $subtotal = 0;
        if ($items) {
            $rows = $Products->find()->where(['id IN' => array_keys($items)])->all();
            foreach ($rows as $p) {
                $qty  = (int)$items[$p->id];
                $line = $p->price_cents * $qty;
                $subtotal += $line;
                $productRows[] = ['p' => $p, 'qty' => $qty, 'line_cents' => $line];
            }
        }

        if ($this->request->is('post')) {
            // Save order header as PENDING
            $order = $Orders->newEmptyEntity();
            $order = $Orders->patchEntity($order, [
                'email'             => $this->request->getData('email'),
                'name'              => $this->request->getData('name'),
                'shipping_address'  => $this->request->getData('shipping_address'),
                'total_cents'       => $subtotal,
                'payment_status'    => 'pending',
                'fulfilment_status' => 'new',
            ]);
            $Orders->save($order);


            foreach ($productRows as $row) {
                $oi = $OrderItems->newEmptyEntity();
                $oi = $OrderItems->patchEntity($oi, [
                    'order_id'         => $order->id,
                    'product_id'       => $row['p']->id,
                    'product_name'     => $row['p']->name,
                    'unit_price_cents' => $row['p']->price_cents,
                    'qty'              => $row['qty'],
                ]);
                $OrderItems->save($oi);
            }


            $session->write('LastOrder.id', $order->id);

            // Create Stripe Checkout Session
            Stripe::setApiKey(\Cake\Core\Configure::read('Stripe.secret'));
            $lineItems = array_map(fn($row) => [
                'price_data' => [
                    'currency' => 'aud',
                    'product_data' => ['name' => $row['p']->name],
                    'unit_amount' => $row['p']->price_cents,
                ],
                'quantity' => $row['qty'],
            ], $productRows);


            $base    = Router::url(['action' => 'thankyou'], true);
            $success = $base . '?sid={CHECKOUT_SESSION_ID}';
            $cancel  = Router::url(['action' => 'index'], true);


            $checkout = StripeSession::create([
                'mode'                 => 'payment',
                'line_items'           => $lineItems,
                'client_reference_id'  => (string)$order->id,
                'success_url'          => $success,
                'cancel_url'           => $cancel,
            ]);

            return $this->redirect($checkout->url); // Directs to Stripe-hosted page
        }

        $this->set(compact('productRows', 'subtotal'));
    }

    public function thankyou(?int $id = null)
    {
        $session     = $this->getRequest()->getSession();
        $Orders      = $this->fetchTable('Orders');
        $OrderItems  = $this->fetchTable('OrderItems');

        $stripeSid = $this->request->getQuery('sid');
        $orderId = $id ?: (int)($session->read('LastOrder.id') ?? 0);

        if ($stripeSid) {
            Stripe::setApiKey((string)\Cake\Core\Configure::read('Stripe.secret'));

            try {
                $stripeSession = StripeSession::retrieve($stripeSid);

                if (!empty($stripeSession->client_reference_id)) {
                    $orderId = (int)$stripeSession->client_reference_id;
                }

                // If successful, change status to paid
                if ($stripeSession->payment_status === 'paid') {
                    $order = $Orders->get($orderId);
                    $order->payment_status = 'paid';
                    $Orders->save($order);

                    $session->delete('Cart');
                }
            } catch (\Exception $e) {
                $this->Flash->error('Unable to verify payment: ' . $e->getMessage());
                return $this->redirect(['controller' => 'Products', 'action' => 'catalogue']);
            }
        }

        if (!$orderId) {
            $this->Flash->error('No recent order to show.');
            return $this->redirect(['controller' => 'Products', 'action' => 'catalogue']);
        }

        $order = $Orders->get($orderId);
        $items = $OrderItems->find()->where(['order_id' => $orderId])->all();

        $session->delete('LastOrder.id');

        $this->set(compact('order', 'items'));
    }
}
