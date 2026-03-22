<?php

namespace App\Model\Table;
use Cake\ORM\Table;

class OrdersTable extends Table {
    public function initialize(array $config): void {
        parent::initialize($config);
        $this->setTable('orders');
        $this->hasMany('OrderItems', ['foreignKey' => 'order_id']);
    }
    public function beforeSave(\Cake\Event\EventInterface $event, \Cake\Datasource\EntityInterface $entity, \ArrayObject $options): void
    {
        if ($entity->isDirty('fulfilment_status')) {
            $allowed = ['new','pending','preparing','shipped','completed','cancelled'];
            if (!in_array($entity->fulfilment_status, $allowed, true)) {
                throw new \InvalidArgumentException('Invalid fulfilment status');
            }
        }
    }

}
