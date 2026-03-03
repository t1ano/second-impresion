<div class="sidebar">
<h2>Test Koperasi</h2>
<ul>
<li><a href="dashboard.php">Dashboard</a></li>
<li><a href="uploads.php">Upload</a></li>
<?php if($_SESSION['role']=='admin'): ?>
<li><a href="users.php">Settings</a></li>
<?php endif; ?>
<li><a href="logout.php">Logout</a></li>
</ul>
</div>