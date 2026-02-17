<form action="/items/add" method="post">
<input type="text" value="I have to..." onclick="this.value=''" name="todo"> <input type="submit" value="add">
</form>
<br/><br/>
<?php $number = 0?>

<?php foreach($todos as $todo): ?>
    <h2>
        <a class="big" href="/items/view/<?php echo (int)$todo['id']; ?>">
            <?php echo $todo['item_name']; ?>
        </a>
    </h2>
    <?php $number++?>
<?php endforeach; ?>

