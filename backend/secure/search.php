<?php
$q = $_GET['q'] ?? '';
echo "You searched for: " . htmlspecialchars($q);
?>
<form>
  <input name="q" placeholder="Search..." />
  <button type="submit">Search</button>
</form>
