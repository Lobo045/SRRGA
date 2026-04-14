<?php
require __DIR__ . '/../vendor/autoload.php';  

use PhpOffice\PhpSpreadsheet\IOFactory;

$data = [];

if (isset($_POST['upload'])) {
    if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] == 0) {

        $fileTmpPath = $_FILES['excel_file']['tmp_name'];

        // Load Excel file
        $spreadsheet = IOFactory::load($fileTmpPath);
        $sheet = $spreadsheet->getActiveSheet();

        // Convert to array
        $data = $sheet->toArray();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Excel Reader</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        td, th {
            border: 1px solid #000;
            padding: 8px;
        }
    </style>
</head>
<body>

<h2>Upload Excel File</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="excel_file" accept=".xlsx,.xls" required>
    <button type="submit" name="upload">Upload & Read</button>
</form>

<br>

<?php if (!empty($data)): ?>
    <h3>Excel Data (First 6 Rows):</h3>
    <table>
        <?php 
        $maxRows = 16;
        $rowCount = 0;

        foreach ($data as $row): 
            if ($rowCount >= $maxRows) break;
        ?>
            <tr>
                <?php foreach ($row as $cell): ?>
                    <td><?php echo htmlspecialchars($cell); ?></td>
                <?php endforeach; ?>
            </tr>
        <?php 
            $rowCount++;
        endforeach; 
        ?>
    </table>
<?php endif; ?>
</body>
</html>