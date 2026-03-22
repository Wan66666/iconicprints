<?php
declare(strict_types=1);

namespace App\Controller;

class ProductsController extends AppController
{
    /** @var \App\Model\Table\ProductsTable */
    protected $Products;

    /** @var \App\Model\Table\CategoriesTable */
    protected $Categories;

    public function initialize(): void
    {
        parent::initialize();

        $this->Products   = $this->fetchTable('Products');
        $this->Categories = $this->fetchTable('Categories');
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);


        $this->Authentication->addUnauthenticatedActions([
            'index', 'catalogue', 'flags', 'billboards', 'view'
        ]);
    }

    /**
     * Public product pages (no login required)
     */
    public function flags()
    {
        $flags = [
            ['title' => 'Australian Flags',  'image' => 'austrailia.jpg', 'description' => 'High-quality Australian flags for all occasions.'],
            ['title' => 'World Flags',       'image' => 'world.jpg',      'description' => 'Flags from countries all around the globe.'],
            ['title' => 'Table Flags',       'image' => 'table2.jpg',     'description' => 'Small, stylish flags for desks and tables.'],
            ['title' => 'Advertising Flags', 'image' => 'ad.jpg',         'description' => 'Promotional flags for your business or events.'],
        ];
        $this->set(compact('flags'));
    }

    public function billboards()
    {
        $billboards = [
            ['title' => 'Outdoor Advertising',  'image' => 'digital.png', 'description' => 'High visibility roadside billboards.'],
            ['title' => 'Digital LED',          'image' => 'outdoor.jpg', 'description' => 'Dynamic LED screens for modern ads.'],
            ['title' => 'Event/Promotional',    'image' => 'event.webp',  'description' => 'Temporary setups for events.'],
            ['title' => 'Storefront/Shopfront', 'image' => 'store.jpg',   'description' => 'Mounted outside stores to attract customers.'],
        ];
        $this->set(compact('billboards'));
    }

    public function view(string $slug)
    {
        $product = $this->Products->find()
            ->where(['slug' => $slug, 'is_active' => 1])
            ->firstOrFail();

        $this->set(compact('product'));
    }

    public function catalogue()
    {
        $q         = trim((string)$this->request->getQuery('q', ''));
        $catSingle = trim((string)$this->request->getQuery('category', ''));
        $catsMulti = (array)$this->request->getQuery('categories', []);
        $cats      = array_values(array_filter(array_unique(array_map('trim', array_merge($catsMulti, $catSingle ? [$catSingle] : [])))));

        $size      = trim((string)$this->request->getQuery('size', ''));
        $material  = trim((string)$this->request->getQuery('material', ''));
        $min       = $this->request->getQuery('min_price');
        $max       = $this->request->getQuery('max_price');
        $sort      = trim((string)$this->request->getQuery('sort', 'name'));
        $dir       = strtolower((string)$this->request->getQuery('dir', 'asc')) === 'desc' ? 'DESC' : 'ASC';

        $query = $this->Products->find()->where(['Products.is_active' => 1]);

        if ($q !== '') {
            $query->where([
                'OR' => [
                    'Products.name LIKE'        => "%{$q}%",
                    'Products.description LIKE' => "%{$q}%",
                ],
            ]);
        }

        if (!empty($cats)) {
            $query
                ->innerJoin(['pc' => 'products_categories'], 'pc.product_id = Products.id')
                ->innerJoin(['c'  => 'categories'], 'c.id = pc.category_id')
                ->where(['OR' => [
                    ['c.slug IN' => $cats],
                    ['c.name IN' => $cats],
                ]])
                ->distinct(['Products.id']);
        }

        if ($size !== '') {
            $query->where(['Products.size' => $size]);
        }
        if ($material !== '') {
            $query->where(['Products.material' => $material]);
        }
        if ($min !== '' && $min !== null) {
            $query->where(['Products.price_cents >=' => (int)round(((float)$min) * 100)]);
        }
        if ($max !== '' && $max !== null) {
            $query->where(['Products.price_cents <=' => (int)round(((float)$max) * 100)]);
        }

        $orderCol = $sort === 'price' ? 'Products.price_cents' : 'Products.name';
        $query->order([$orderCol => $dir]);

        $imageExpr = $query->newExpr(
            "(SELECT pi.url
              FROM product_images pi
             WHERE pi.product_id = Products.id
             ORDER BY pi.is_primary DESC, pi.id ASC
             LIMIT 1)"
        );

        $products = $query
            ->select([
                'id', 'slug', 'name', 'description', 'price_cents', 'size', 'material', 'is_active',
                'image_url' => $imageExpr,
            ])
            ->all();

        $categories = $this->Categories->find()
            ->select(['slug', 'name'])
            ->order(['name' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->combine('slug', 'name')
            ->toArray();

        $sizes = $this->Products->find()
            ->select(['size'])
            ->distinct(['size'])
            ->where(['size IS NOT' => null, 'size !=' => ''])
            ->order(['size' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->extract('size')
            ->toList();

        $materials = $this->Products->find()
            ->select(['material'])
            ->distinct(['material'])
            ->where(['material IS NOT' => null, 'material !=' => ''])
            ->order(['material' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->extract('material')
            ->toList();

        $func = $this->Products->find()->func();
        $bounds = $this->Products->find()
            ->select([
                'minp' => $func->min('price_cents'),
                'maxp' => $func->max('price_cents'),
            ])
            ->first();

        $priceMinAll = ($bounds && $bounds->minp) ? (int)floor($bounds->minp / 100) : 0;
        $priceMaxAll = ($bounds && $bounds->maxp) ? (int)ceil($bounds->maxp / 100) : 100;

        $this->set(compact(
            'products', 'q', 'cats', 'size', 'material', 'min', 'max', 'sort', 'dir',
            'categories', 'sizes', 'materials', 'priceMinAll', 'priceMaxAll'
        ));
    }
}



