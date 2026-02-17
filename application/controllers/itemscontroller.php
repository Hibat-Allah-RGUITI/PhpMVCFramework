<?php

class ItemsController extends Controller
{
    function view($_id=null, $_name=null)
    {
        $item = $this->getModel()?->select($_id);
        $titleName = is_array($item) && isset($item['item_name']) ? $item['item_name'] : (($_name !== null) ? (string)$_name : 'Item');
        $this->set('title', $titleName . ' - My Todo List App');
		$this->set('todo', $item);
    }

    function viewall()
    {
        $this->set('title','All Items - My Todo List App');
        $this->set('todos', $this->getModel()?->select(null) ?? []);
    }

    function add()
    {
        $todo = $_POST['todo'] ?? '';
        $todo = trim((string)$todo);
		$this->set('title','Success - My Todo List App');
		if ($todo !== '') {
            $this->getModel()?->query(
                'INSERT INTO items (item_name) VALUES (:todo)',
                [':todo' => $todo]
            );
        }
		$this->set('todo', $todo);
    }

    function delete($_id=null)
    {
        $this->set('title','Success - My Todo List App');
        $id = (int)($_id ?? 0);
		if ($id > 0) {
            $this->getModel()?->query(
                'DELETE FROM items WHERE id = :id',
                [':id' => $id]
            );
        }
		$this->set('todo', ['id' => $id]);
    }
}
