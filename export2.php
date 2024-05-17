<?php
include('connection.php');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Buat instance objek Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Ambil data dari form
$namatable = $_POST['namatable'];

// Query untuk mendapatkan data dari tabel yang dipilih
$query = "SELECT * FROM $namatable";
$result = mysqli_query($connection, $query);

// Mendapatkan jumlah baris data
$row = 1;
while ($row_data = mysqli_fetch_assoc($result)) {
    $col = 'A'; 
    foreach ($row_data as $value) {
        $sheet->setCellValue($col . $row, $value);
        $col++; 
    }
    $row++;
}



// Membuat nama file Excel
$filename = 'data_export.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

exit;
?>
