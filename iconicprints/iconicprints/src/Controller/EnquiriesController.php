<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Mailer\Mailer;

class EnquiriesController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        //$this->loadModel('Enquiries');

    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);


        $this->Authentication->addUnauthenticatedActions(['add']);
    }

    /**
     * Public: Contact form
     * Saves new enquiries as unresolved (resolved = 0)
     */
    public function add()
    {
        $enquiry = $this->Enquiries->newEmptyEntity();

        if ($this->request->is('post')) {

            $enquiry = $this->Enquiries->patchEntity(
                $enquiry,
                $this->request->getData() + ['resolved' => 0, 'email_sent' => 0]
            );

            $enquiry->resolved = 0;

            if ($this->Enquiries->save($enquiry)) {

                $mailer = new Mailer('default');
                $mailer->setFrom(['your_email@gmail.com' => 'IconicPrints'])
                    ->setTo('your_email@gmail.com')
                    ->setSubject('New Contact Form Enquiry')
                    ->deliver(
                        "Name: {$enquiry->full_name}\nEmail: {$enquiry->email}\nMessage:\n{$enquiry->body}"
                    );

                $this->Flash->success('Thank you! Your enquiry has been submitted.');
                return $this->redirect(['action' => 'add']);
            }
            $this->Flash->error('There was a problem submitting your enquiry. Please try again.');
        }

        $this->set(compact('enquiry'));
    }

    /**
     * Admin: List enquiries with status filter + search (still using paginator)
     *
     * /enquiries?status=all|resolved|unresolved&q=term
     */
    public function index()
    {
        $status = $this->request->getQuery('status') ?? 'all';
        $term   = trim((string)($this->request->getQuery('q') ?? ''));

        $query = $this->Enquiries->find();

        if ($status === 'resolved') {
            $query->where(['resolved' => 1]);
        } elseif ($status === 'unresolved') {
            $query->where(['resolved' => 0]);
        }

        if ($term !== '') {
            $or = [
                'full_name LIKE' => "%{$term}%",
                'email LIKE'     => "%{$term}%",
                'body LIKE'      => "%{$term}%",
            ];
            if (ctype_digit($term)) {
                $or[] = ['id' => (int)$term];
            }
            $query->where(['OR' => $or]);
        }

        $query->order(['created' => 'DESC']);

        $this->paginate = [
            'limit' => 20,
        ];
        $enquiries = $this->paginate($query);

        $this->set(compact('enquiries', 'status', 'term'));
    }

    /**
     * Admin: Toggle resolved/unresolved (POST)
     */
    public function resolve($id)
    {
        $this->request->allowMethod(['post']);
        $affected = $this->Enquiries->updateAll(
            ['resolved' => 1],
            ['id' => (int)$id]
        );

        $this->Flash->{$affected ? 'success' : 'error'}(
            $affected ? 'Marked as resolved.' : 'Could not mark as resolved.'
        );

        $status = $this->request->getQuery('status', 'all');
        $term = $this->request->getQuery('q', '');

        return $this->redirect([
            'action' => 'index',
            '?' => ['status' => $status, 'q' => $term]
        ]);
    }

    public function unresolve($id)
    {
        $this->request->allowMethod(['post']);
        $affected = $this->Enquiries->updateAll(
            ['resolved' => 0],
            ['id' => (int)$id]
        );

        $this->Flash->{$affected ? 'success' : 'error'}(
            $affected ? 'Marked as unresolved.' : 'Could not mark as unresolved.'
        );

        $status = $this->request->getQuery('status', 'all');
        $term = $this->request->getQuery('q', '');

        return $this->redirect([
            'action' => 'index',
            '?' => ['status' => $status, 'q' => $term]
        ]);
    }
}

