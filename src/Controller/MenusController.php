<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\MenuListTable;

class MenusController extends AppController
{
    private MenuListTable $menuListTable;

    public function initialize(): void
    {
        parent::initialize();
        /** @var MenuListTable $menuListTable */
        $this->menuListTable = $this->fetchTable('MenuList');
    }

    /**
     * メニュー一覧取得
     * GET /v1/menus
     */
    public function index(): void
    {
        $menus = $this->menuListTable->find()
            ->contain(['EatingGenreLists', 'EatingCategoryLists'])
            ->all();

        $this->set(compact('menus'));
        $this->viewBuilder()->setOption('serialize', ['menus']);
    }

    /**
     * メニュー作成
     * POST /v1/menus
     */
    public function add(): void
    {
        $this->request->allowMethod(['post']);

        $data = (array)$this->request->getData();
        $menuName = (string)($data['menu_name'] ?? '');
        $genreIds = (array)($data['genre_ids'] ?? []);
        $categoryIds = (array)($data['category_ids'] ?? []);

        $menu = $this->menuListTable->newEmptyEntity();
        $menu->menu_name = $menuName;

        $menu->eating_genre_lists = !empty($genreIds)
            ? $this->menuListTable->EatingGenreLists->find()
                ->where(['genre_id IN' => $genreIds])
                ->all()
                ->toArray()
            : [];

        $menu->eating_category_lists = !empty($categoryIds)
            ? $this->menuListTable->EatingCategoryLists->find()
                ->where(['category_id IN' => $categoryIds])
                ->all()
                ->toArray()
            : [];

        if ($this->menuListTable->save($menu)) {
            $menu = $this->menuListTable->find()
                ->contain(['EatingGenreLists', 'EatingCategoryLists'])
                ->where(['menu_id' => $menu->menu_id])
                ->firstOrFail();

            $this->response = $this->response->withStatus(201);
            $this->set(compact('menu'));
            $this->viewBuilder()->setOption('serialize', ['menu']);

            return;
        }

        $errors = $menu->getErrors();
        $this->response = $this->response->withStatus(422);
        $this->set(compact('errors'));
        $this->viewBuilder()->setOption('serialize', ['errors']);
    }

    /**
     * メニュー更新
     * PUT /v1/menus/:id
     */
    public function edit(int $id): void
    {
        $this->request->allowMethod(['put', 'patch']);

        $menu = $this->menuListTable->find()
            ->contain(['EatingGenreLists', 'EatingCategoryLists'])
            ->where(['menu_id' => $id])
            ->firstOrFail();

        $data = (array)$this->request->getData();
        $genreIds = (array)($data['genre_ids'] ?? []);
        $categoryIds = (array)($data['category_ids'] ?? []);

        $menu->menu_name = (string)($data['menu_name'] ?? $menu->menu_name);

        $menu->eating_genre_lists = !empty($genreIds)
            ? $this->menuListTable->EatingGenreLists->find()
                ->where(['genre_id IN' => $genreIds])
                ->all()
                ->toArray()
            : [];
        $menu->setDirty('eating_genre_lists', true);

        $menu->eating_category_lists = !empty($categoryIds)
            ? $this->menuListTable->EatingCategoryLists->find()
                ->where(['category_id IN' => $categoryIds])
                ->all()
                ->toArray()
            : [];
        $menu->setDirty('eating_category_lists', true);

        if ($this->menuListTable->save($menu)) {
            $menu = $this->menuListTable->find()
                ->contain(['EatingGenreLists', 'EatingCategoryLists'])
                ->where(['menu_id' => $id])
                ->firstOrFail();

            $this->set(compact('menu'));
            $this->viewBuilder()->setOption('serialize', ['menu']);

            return;
        }

        $errors = $menu->getErrors();
        $this->response = $this->response->withStatus(422);
        $this->set(compact('errors'));
        $this->viewBuilder()->setOption('serialize', ['errors']);
    }

    /**
     * メニュー削除
     * DELETE /v1/menus/:id
     */
    public function delete(int $id): void
    {
        $this->request->allowMethod(['delete']);

        $menu = $this->menuListTable->find()
            ->where(['menu_id' => $id])
            ->firstOrFail();

        $deleted = $this->menuListTable->delete($menu);

        $this->set(compact('deleted'));
        $this->viewBuilder()->setOption('serialize', ['deleted']);
    }

    /**
     * ジャンル関連更新
     * PATCH /v1/menus/:id/genres
     */
    public function updateGenres(int $id): void
    {
        $this->request->allowMethod(['patch']);

        $menu = $this->menuListTable->find()
            ->contain(['EatingGenreLists', 'EatingCategoryLists'])
            ->where(['menu_id' => $id])
            ->firstOrFail();

        $genreIds = (array)$this->request->getData('genre_ids');

        $menu->eating_genre_lists = !empty($genreIds)
            ? $this->menuListTable->EatingGenreLists->find()
                ->where(['genre_id IN' => $genreIds])
                ->all()
                ->toArray()
            : [];
        $menu->setDirty('eating_genre_lists', true);

        if ($this->menuListTable->save($menu)) {
            $menu = $this->menuListTable->find()
                ->contain(['EatingGenreLists', 'EatingCategoryLists'])
                ->where(['menu_id' => $id])
                ->firstOrFail();

            $this->set(compact('menu'));
            $this->viewBuilder()->setOption('serialize', ['menu']);

            return;
        }

        $errors = $menu->getErrors();
        $this->response = $this->response->withStatus(422);
        $this->set(compact('errors'));
        $this->viewBuilder()->setOption('serialize', ['errors']);
    }

    /**
     * カテゴリ関連更新
     * PATCH /v1/menus/:id/categories
     */
    public function updateCategories(int $id): void
    {
        $this->request->allowMethod(['patch']);

        $menu = $this->menuListTable->find()
            ->contain(['EatingGenreLists', 'EatingCategoryLists'])
            ->where(['menu_id' => $id])
            ->firstOrFail();

        $categoryIds = (array)$this->request->getData('category_ids');

        $menu->eating_category_lists = !empty($categoryIds)
            ? $this->menuListTable->EatingCategoryLists->find()
                ->where(['category_id IN' => $categoryIds])
                ->all()
                ->toArray()
            : [];
        $menu->setDirty('eating_category_lists', true);

        if ($this->menuListTable->save($menu)) {
            $menu = $this->menuListTable->find()
                ->contain(['EatingGenreLists', 'EatingCategoryLists'])
                ->where(['menu_id' => $id])
                ->firstOrFail();

            $this->set(compact('menu'));
            $this->viewBuilder()->setOption('serialize', ['menu']);

            return;
        }

        $errors = $menu->getErrors();
        $this->response = $this->response->withStatus(422);
        $this->set(compact('errors'));
        $this->viewBuilder()->setOption('serialize', ['errors']);
    }
}
