<h2>
<?php if (is_array($todo) && isset($todo['item_name'])): ?>
    <?php echo htmlspecialchars((string)$todo['item_name'], ENT_QUOTES, 'UTF-8'); ?>
<?php else: ?>
    Item
<?php endif; ?>
</h2>

<h2>
    <a class="big" href="/items/delete/<?php echo is_array($todo) && isset($todo['id']) ? (int)$todo['id'] : 0; ?>">
        Delete this item
    </a>
</h2>

<br/>
<a class="big" href="/items/viewall">Back to all items</a>