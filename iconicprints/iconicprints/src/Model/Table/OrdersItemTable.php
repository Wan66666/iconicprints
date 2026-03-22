<?php

namespace App\Model\Table;
use Cake\ORM\Table;

class OrderItemsTable extends Table {
    public function initialize(array $config): void {
        parent::initialize($config);
        $this->setTable('order_items');
        $this->belongsTo('Orders');
    }
}
