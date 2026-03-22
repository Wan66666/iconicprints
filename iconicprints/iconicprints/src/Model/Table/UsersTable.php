<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'Email is required');

        $validator
            ->scalar('password')
            ->requirePresence('password', 'create')
            ->notEmptyString('password', 'Password is required');

        return $validator;
    }

    public function validationResetPassword(Validator $validator): Validator
    {
        $validator
            ->minLength('password', 8, 'Password must be at least 8 characters long.')
            ->notEmptyString('password', 'Password is required.')
            ->add('password_confirm', 'compareWith', [
                'rule' => ['compareWith', 'password'],
                'message' => 'Passwords do not match.',
            ]);

        return $validator;
    }
}


