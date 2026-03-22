<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;

class PagesController extends AppController
{
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);


        $this->Authentication->addUnauthenticatedActions(['display', 'view']);
    }

    public function display(string ...$path): ?Response
    {
        if (!$path) {
            return $this->redirect('/');
        }
        if (in_array('..', $path, true) || in_array('.', $path, true)) {
            throw new ForbiddenException();
        }

        $page = $subpage = null;

        if (!empty($path[0])) {
            $page = $path[0];
        }
        if (!empty($path[1])) {
            $subpage = $path[1];
        }
        $this->set(compact('page', 'subpage'));

        try {
            return $this->render(implode('/', $path));
        } catch (MissingTemplateException $exception) {
            if (Configure::read('debug')) {
                throw $exception;
            }
            throw new NotFoundException();
        }
    }

    public function view(?string $slug = null)
    {
        $finalSlug = $slug ?? (string)$this->request->getParam('slug', '');

        if ($finalSlug === '') {
            throw new NotFoundException('Missing page identifier.');
        }

        $Pages = $this->fetchTable('Pages');

        $page = $Pages->find()
            ->where(['slug' => $finalSlug, 'is_published' => 1])
            ->firstOrFail();

        $this->set(compact('page'));
        $this->viewBuilder()->setLayout('admin');
        $this->render('view');
    }
}
