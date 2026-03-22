<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Event\EventInterface;
use Cake\Utility\Text;
use Cake\ORM\TableRegistry;

class ProductsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setLayout('admin');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $identity = $this->request->getAttribute('identity');
        if (!$identity || $identity->get('role') !== 'admin') {
            $this->Flash->error('You must be an admin to access this page.');
            $this->redirect(['controller' => 'Users', 'action' => 'login']);
            return;
        }
    }

    private function handleImageUpload(array $data): array
    {
        $uploaded = $this->request->getData('image_file');

        if ($uploaded && $uploaded->getError() === UPLOAD_ERR_OK) {
            // Validate file size (5MB)
            if ($uploaded->getSize() > 5242880) {
                $sizeMB = round($uploaded->getSize() / (1024 * 1024), 2);
                $this->Flash->error("File is too large ({$sizeMB} MB). Maximum size is 5 MB.");
                return $data;
            }

            $clientName = $uploaded->getClientFilename();
            $ext = strtolower(pathinfo($clientName, PATHINFO_EXTENSION));
            $mime = $uploaded->getClientMediaType();

            $okExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $okMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

            if (in_array($ext, $okExt, true) && in_array($mime, $okMime, true)) {
                // Determine subfolder based on first selected category
                $subfolder = 'products';

                if (!empty($data['categories']['_ids'])) {
                    $Categories = $this->fetchTable('Categories');
                    $categoryId = $data['categories']['_ids'][0];
                    $category = $Categories->get($categoryId);

                    $categorySlug = strtolower($category->slug ?? $category->name);
                    $subfolder = 'products/' . $categorySlug;
                }

                // Create directory
                $dir = WWW_ROOT . 'img' . DIRECTORY_SEPARATOR .
                    str_replace('/', DIRECTORY_SEPARATOR, $subfolder) . DIRECTORY_SEPARATOR;

                if (!is_dir($dir)) {
                    if (!mkdir($dir, 0775, true) && !is_dir($dir)) {
                        $this->Flash->error('Cannot create upload directory: ' . $dir);
                        return $data;
                    }
                }

                $customName = trim((string)$this->request->getData('custom_image_name'));

                if ($customName !== '') {
                    $customName = strtolower($customName);
                    $customName = preg_replace('/[^a-z0-9\-]/', '', $customName);

                    if ($customName === '') {
                        $this->Flash->warning('Invalid custom filename. Using auto-generated name.');
                        $filename = Text::uuid() . '.' . $ext;
                    } else {
                        $filename = $customName . '.' . $ext;

                        // Check if file already exists
                        if (file_exists($dir . $filename)) {
                            $this->Flash->warning("File '{$filename}' already exists. Adding timestamp.");
                            $filename = $customName . '-' . time() . '.' . $ext;
                        }
                    }
                } else {
                    // No custom name provided, use UUID
                    $filename = Text::uuid() . '.' . $ext;
                }

                $fullPath = $dir . $filename;

                // Move uploaded file
                $uploaded->moveTo($fullPath);

                // Store relative path in database
                $data['image_url'] = $subfolder . '/' . $filename;

            } else {
                $this->Flash->error('Invalid image type. Please upload JPG, PNG, WEBP or GIF.');
            }
        }

        return $data;
    }

    public function index()
    {
        $products = $this->fetchTable('Products')
            ->find()
            ->orderBy(['id' => 'ASC'])
            ->all();

        $this->set(compact('products'));
    }

    public function add()
    {
        $Products = $this->fetchTable('Products');
        $Categories = $this->fetchTable('Categories');

        $product = $Products->newEmptyEntity();
        $categoryOptions = $Categories->find('list')
            ->orderBy(['name' => 'ASC'])
            ->toArray();

        if ($this->request->is('post')) {
            $data = $this->handleImageUpload($this->request->getData());

            $product = $Products->patchEntity(
                $product,
                $data,
                ['associated' => ['Categories']]
            );

            if ($Products->save($product)) {
                // Save to product_images table
                if (!empty($data['image_url'])) {
                    $ProductImages = TableRegistry::getTableLocator()->get('ProductImages');
                    $image = $ProductImages->newEmptyEntity();
                    $image->product_id = $product->id;
                    $image->url = $data['image_url'];
                    $image->is_primary = 1;

                    if (!$ProductImages->save($image)) {
                        error_log("Failed to save to product_images table");
                    }
                }

                $this->Flash->success('Product created successfully!');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('Please fix the errors and try again.');
        }

        $this->set(compact('product', 'categoryOptions'));
        return $this->render('form');
    }

    public function edit(int $id)
    {
        $Products   = $this->fetchTable('Products');
        $Categories = $this->fetchTable('Categories');

        $product = $Products->get($id, [
            'contain' => ['Categories', 'ProductImages'] // you already have this
        ]);

        $categoryOptions = $Categories->find('list')
            ->orderBy(['name' => 'ASC'])
            ->toArray();

        // >>> NEW: decide what to show as "current" image
        $currentImageUrl = $product->image_url;

        if (empty($currentImageUrl) && !empty($product->product_images)) {
            // Prefer the primary image if flagged
            foreach ($product->product_images as $img) {
                if ((int)$img->is_primary === 1 && !empty($img->url)) {
                    $currentImageUrl = $img->url;
                    break;
                }
            }
            // Fallback to the first image if none marked as primary
            if (empty($currentImageUrl)) {
                $first = $product->product_images[0] ?? null;
                $currentImageUrl = $first?->url ?? null;
            }
        }
        $this->set(compact('currentImageUrl'));
        // <<< NEW

        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->handleImageUpload($this->request->getData());

            $product = $Products->patchEntity(
                $product,
                $data,
                ['associated' => ['Categories']]
            );

            if ($Products->save($product)) {
                if (!empty($data['image_url'])) {
                    $ProductImages = TableRegistry::getTableLocator()->get('ProductImages');

                    $existing = $ProductImages->find()
                        ->where(['product_id' => $product->id, 'is_primary' => 1])
                        ->first();

                    if ($existing) {
                        $existing->url = $data['image_url'];
                        $existing->is_primary = 1;
                        $ProductImages->save($existing);
                    } else {
                        $new = $ProductImages->newEmptyEntity();
                        $new->product_id = $product->id;
                        $new->url = $data['image_url'];
                        $new->is_primary = 1;
                        $ProductImages->save($new);
                    }
                }

                $this->Flash->success('Product updated successfully!');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('Please fix the errors and try again.');

            // If save failed, keep preview in the re-render (use new upload if any)
            if (!empty($data['image_url'])) {
                $currentImageUrl = $data['image_url'];
                $this->set(compact('currentImageUrl'));
            }
        }

        $this->set(compact('product', 'categoryOptions'));
        return $this->render('form');
    }

    public function delete(int $id)
    {
        $this->request->allowMethod(['post', 'delete']);

        $Products = $this->fetchTable('Products');

        try {
            $product = $Products->get($id);
        } catch (RecordNotFoundException $e) {
            $this->Flash->error('Product not found.');
            return $this->redirect(['action' => 'index']);
        }

        if ($Products->delete($product)) {
            $ProductImages = TableRegistry::getTableLocator()->get('ProductImages');
            $ProductImages->deleteAll(['product_id' => $id]);

            $this->Flash->success('Product deleted successfully!');
        } else {
            $this->Flash->error('Could not delete product.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
