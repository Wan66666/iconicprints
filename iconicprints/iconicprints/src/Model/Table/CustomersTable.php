<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class CustomersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('customers'); // matches your DB table
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp'); // automatically sets created & modified
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('username', 'Username is required')
            ->notEmptyString('password', 'Password is required')
            ->notEmptyString('email', 'Email is required')
            ->email('email', false, 'Please provide a valid email');

        return $validator;
    }
}

