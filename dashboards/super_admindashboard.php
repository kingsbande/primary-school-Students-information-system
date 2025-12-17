<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Super Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>PSIS</h2>
        <ul>
            <li class="active">Dashboard</li>
            <li>Add School</li>
            <li>View Schools</li>
            <li>Users</li>
            <li>Reports</li>
            <li class="logout">Logout</li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Header -->
        <div class="header">
            <h1>Super Admin Dashboard</h1>
            <input type="text" placeholder="Search schools...">
        </div>

        <!-- Stats -->
        <div class="stats">
            <div class="card">
                <h3>Total Schools</h3>
                <p>12</p>
            </div>
            <div class="card">
                <h3>Total Users</h3>
                <p>145</p>
            </div>
            <div class="card">
                <h3>Active Schools</h3>
                <p>10</p>
            </div>
        </div>

        <!-- Add School -->
        <div class="section">
            <h2>Add New School</h2>
            <form>
                <input type="text" placeholder="School Name">
                <input type="text" placeholder="Location">
                <input type="email" placeholder="School Email">
                <button type="submit">Add School</button>
            </form>
        </div>

        <!-- Schools Table -->
        <div class="section">
            <h2>Registered Schools</h2>
            <table>
                <thead>
                    <tr>
                        <th>School ID</th>
                        <th>School Name</th>
                        <th>Location</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Bright Future Primary</td>
                        <td>Blantyre</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Hope Academy</td>
                        <td>Lilongwe</td>
                        <td>Inactive</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
