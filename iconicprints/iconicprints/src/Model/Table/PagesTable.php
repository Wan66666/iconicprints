<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Utility\Text;
use Cake\Event\EventInterface;

class PagesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('pages');
        $this->setPrimaryKey('id');
        $this->setDisplayField('title');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $v): Validator
    {
        $v->requirePresence('title', 'create')->notEmptyString('title');
        $v->requirePresence('slug', 'create')->notEmptyString('slug')
          ->maxLength('slug', 200);
        $v->allowEmptyString('body');
        $v->boolean('is_published');
        return $v;
    }

    
    public function beforeMarshal(EventInterface $event, \ArrayObject $data, \ArrayObject $options): void
    {
        if (empty($data['slug']) && !empty($data['title'])) {
            $data['slug'] = Text::slug((string)$data['title']);
        } elseif (!empty($data['slug'])) {
            $data['slug'] = Text::slug((string)$data['slug']);
        }

        if (isset($data['is_published']) && $data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
    }
}
