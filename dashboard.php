<script type="text/javascript">
        var gk_isXlsx = false;
        var gk_xlsxFileLookup = {};
        var gk_fileData = {};
        function filledCell(cell) {
          return cell !== '' && cell != null;
        }
        function loadFileData(filename) {
        if (gk_isXlsx && gk_xlsxFileLookup[filename]) {
            try {
                var workbook = XLSX.read(gk_fileData[filename], { type: 'base64' });
                var firstSheetName = workbook.SheetNames[0];
                var worksheet = workbook.Sheets[firstSheetName];

                // Convert sheet to JSON to filter blank rows
                var jsonData = XLSX.utils.sheet_to_json(worksheet, { header: 1, blankrows: false, defval: '' });
                // Filter out blank rows (rows where all cells are empty, null, or undefined)
                var filteredData = jsonData.filter(row => row.some(filledCell));

                // Heuristic to find the header row by ignoring rows with fewer filled cells than the next row
                var headerRowIndex = filteredData.findIndex((row, index) =>
                  row.filter(filledCell).length >= filteredData[index + 1]?.filter(filledCell).length
                );
                // Fallback
                if (headerRowIndex === -1 || headerRowIndex > 25) {
                  headerRowIndex = 0;
                }

                // Convert filtered JSON back to CSV
                var csv = XLSX.utils.aoa_to_sheet(filteredData.slice(headerRowIndex)); // Create a new sheet from filtered array of arrays
                csv = XLSX.utils.sheet_to_csv(csv, { header: 1 });
                return csv;
            } catch (e) {
                console.error(e);
                return "";
            }
        }
        return gk_fileData[filename] || "";
        }
        </script><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin CMS Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .btn-primary { border-radius: 5px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">eSIM Management</a>
        </div>
    </nav>
    <div class="container mt-5">
        <h1>Admin CMS Dashboard</h1>
        <a href="index.php" class="btn btn-secondary mb-3">Back to Home</a>
        <ul class="nav nav-tabs" id="cmsTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="users-tab" data-bs-toggle="tab" href="#users" role="tab">Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="countries-tab" data-bs-toggle="tab" href="#countries" role="tab">Countries</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="plans-tab" data-bs-toggle="tab" href="#plans" role="tab">Plans</a>
            </li>
        </ul>
        <div class="tab-content mt-3">
            <div class="tab-pane fade show active" id="users" role="tabpanel">
                <h3>Users</h3>
                <?php
                require 'config.php';
                session_start();
                if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
                    header("Location: index.php");
                    exit;
                }
                $stmt = $pdo->query("SELECT * FROM users");
                echo '<table class="table"><tr><th>ID</th><th>Email</th><th>Admin</th></tr>';
                while ($user = $stmt->fetch()) {
                    echo '<tr><td>' . $user['id'] . '</td><td>' . htmlspecialchars($user['email']) . '</td><td>' . ($user['is_admin'] ? 'Yes' : 'No') . '</td></tr>';
                }
                echo '</table>';
                ?>
            </div>
            <div class="tab-pane fade" id="countries" role="tabpanel">
                <h3>Manage Countries</h3>
                <form action="add_country.php" method="POST" class="mb-3">
                    <div class="mb-3">
                        <label for="countryName" class="form-label">Country Name</label>
                        <input type="text" class="form-control" id="countryName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="imageUrl" class="form-label">Image URL</label>
                        <input type="url" class="form-control" id="imageUrl" name="image_url">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Country</button>
                </form>
                <?php
                $stmt = $pdo->query("SELECT * FROM countries");
                echo '<table class="table"><tr><th>ID</th><th>Name</th><th>Image URL</th><th>Actions</th></tr>';
                while ($country = $stmt->fetch()) {
                    echo '<tr><td>' . $country['id'] . '</td><td>' . htmlspecialchars($country['name']) . '</td><td>' . htmlspecialchars($country['image_url'] ?? '-') . '</td><td><a href="delete_country.php?id=' . $country['id'] . '" class="btn btn-danger btn-sm">Delete</a></td></tr>';
                }
                echo '</table>';
                ?>
            </div>
            <div class="tab-pane fade" id="plans" role="tabpanel">
                <h3>Manage Plans</h3>
                <form action="add_plan.php" method="POST" class="mb-3">
                    <div class="mb-3">
                        <label for="countryId" class="form-label">Country</label>
                        <select class="form-control" id="countryId" name="country_id" required>
                            <?php
                            $stmt = $pdo->query("SELECT * FROM countries");
                            while ($country = $stmt->fetch()) {
                                echo '<option value="' . $country['id'] . '">' . htmlspecialchars($country['name']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="dataAmount" class="form-label">Data Amount</label>
                        <input type="text" class="form-control" id="dataAmount" name="data_amount" required>
                    </div>
                    <div class="mb-3">
                        <label for="durationDays" class="form-label">Duration (Days)</label>
                        <input type="number" class="form-control" id="durationDays" name="duration_days" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                    </div>
                    <div class="mb-3">
                        <label for="calls" class="form-label">Calls (Minutes, optional)</label>
                        <input type="number" class="form-control" id="calls" name="calls">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Plan</button>
                </form>
                <?php
                $stmt = $pdo->query("SELECT p.*, c.name AS country_name FROM plans p JOIN countries c ON p.country_id = c.id");
                echo '<table class="table"><tr><th>ID</th><th>Country</th><th>Data</th><th>Duration (Days)</th><th>Price</th><th>Calls</th><th>Actions</th></tr>';
                while ($plan = $stmt->fetch()) {
                    echo '<tr><td>' . $plan['id'] . '</td><td>' . htmlspecialchars($plan['country_name']) . '</td><td>' . htmlspecialchars($plan['data_amount']) . '</td><td>' . $plan['duration_days'] . '</td><td>' . $plan['price'] . '</td><td>' . ($plan['calls'] ?? '-') . '</td><td><a href="delete_plan.php?id=' . $plan['id'] . '" class="btn btn-danger btn-sm">Delete</a></td></tr>';
                }
                echo '</table>';
                ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>