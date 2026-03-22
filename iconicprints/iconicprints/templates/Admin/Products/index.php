<?php $this->assign('title', 'Manage Products'); ?>

<style>
  .black-btn {
    background-color: #000;
    color: #fff !important;
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    font-size: 1.2rem;
    transition: background-color 0.2s ease;
    cursor: pointer;
  }

  .black-btn:hover {
    background-color: #333;
  }

  table, th, td {
    color: #000;
  }
</style>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h2 style="margin:0;color:#000;">Products</h2>
    <?= $this->Html->link('Add Product', ['action'=>'add'], ['class'=>'black-btn']) ?>
</div>

<?= $this->Flash->render() ?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>

                <th>Name / Slug</th>
                <th style="width:130px;">Price</th>
                <th style="width:110px;">Active</th>
                <th style="width:200px;">Modified</th>
                <th style="width:220px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>

                <tr>
                    <td><?= h($p->id) ?></td>

                    <td>
                        <strong style="color:#000;"><?= h($p->name) ?></strong><br>
                        <small style="color:#555;"><?= h($p->slug) ?></small>
                    </td>
                    <td>$<?= number_format(((int)$p->price_cents)/100, 2) ?></td>
                    <td><?= $p->is_active ? 'Yes' : 'No' ?></td>
                    <td><?= h($p->modified) ?></td>
                    <td>
                        <?= $this->Html->link('Edit', ['action'=>'edit',$p->id], ['class'=>'black-btn']) ?>
                        <?= $this->Form->postLink('Delete', ['action'=>'delete',$p->id], [
                            'class'=>'black-btn',
                            'confirm'=>'Delete this product?'
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
