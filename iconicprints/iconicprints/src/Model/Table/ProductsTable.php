<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ProductsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('products');
        $this->setPrimaryKey('id');
        $this->setDisplayField('name');
        $this->addBehavior('Timestamp');

        // products_categories: product_id, category_id
        $this->belongsToMany('Categories', [
            'joinTable' => 'products_categories',
            'foreignKey' => 'product_id',
            'targetForeignKey' => 'category_id',
        ]);

        
        $this->hasMany('ProductImages', [
            'foreignKey' => 'product_id',
        ]);
    }

    public function validationDefault(Validator $v): Validator
    {
        $v->requirePresence('name', 'create')->notEmptyString('name');
        $v->requirePresence('slug', 'create')->notEmptyString('slug');
        $v->integer('price_cents')->allowEmptyString('price_cents');
        $v->allowEmptyString('size')->allowEmptyString('material');
        $v->boolean('is_active')->allowEmptyString('is_active');
        return $v;
    }
}
