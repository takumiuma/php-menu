<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * EatingCategoryList Model
 *
 * @method \App\Model\Entity\EatingCategoryList newEmptyEntity()
 * @method \App\Model\Entity\EatingCategoryList|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 */
class EatingCategoryListTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('eating_category_list');
        $this->setDisplayField('category_name');
        $this->setPrimaryKey('category_id');

        $this->belongsToMany('MenuLists', [
            'joinTable' => 'menu_category_relation',
            'foreignKey' => 'category_id',
            'targetForeignKey' => 'menu_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('category_name')
            ->maxLength('category_name', 50)
            ->requirePresence('category_name', 'create')
            ->notEmptyString('category_name');

        return $validator;
    }
}
