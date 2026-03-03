<h2>Add Transaction</h2>
<link rel="stylesheet" href="index.css">

<form method="post" action="create.php">
    Item: <input type="text" name="item" required><br><br>
    Price: <input type="number" name="price" step="0.01" required><br><br>
    Quantity: <input type="number" name="qty" required><br><br>
    <button type="submit">Save</button>
</form>

<br>
<a href="read.php">View Transactions</a>