<?php

require_once('tcpdf/tcpdf.php');
include "db.php";

$patient_id = intval($_GET['patient_id']);

$query = "
SELECT 
p.name,
p.age,
p.gender,
p.created_at,
t.test_name,
pt.price
FROM patients p
JOIN patient_tests pt ON pt.patient_id = p.patient_id
JOIN test_master t ON t.test_id = pt.test_id
WHERE p.patient_id = $patient_id
";

$result = pg_query($conn,$query);

if(!$result){
    die("Query Failed");
}

$row = pg_fetch_assoc($result);

$name = $row['name'];
$age = $row['age'];
$gender = $row['gender'];
$date = date("d-m-Y H:i:s", strtotime($row['created_at']));

pg_result_seek($result,0);

/* ---------- ROWS BUILD ---------- */
$rows = "
<tr>
    <td colspan='2'><b>Tests Carried Out</b></td>
</tr>
";

$total = 0;

while($r = pg_fetch_assoc($result)){

    $test = $r['test_name'];
    $price = $r['price'];

    $total += $price;

    $rows .= "
    <tr>
        <td>$test</td>
        <td class='right border-left'>$price</td>
    </tr>
    ";
}

/* ---------- HTML ---------- */

$html = "

<style>
    body { font-size: 12px; }

    .main-box {
        border: 1px solid black;
        padding: 8px;
    }

    .header-box {
        border-bottom: 1px solid black;
        text-align: center;
        padding: 5px;
    }

    .invoice-title {
        text-align: center;
        font-weight: bold;
        letter-spacing: 3px;
        margin-top: 5px;
        margin-bottom: 5px;
    }

    .info-box {
        border-bottom: 1px solid black;
        padding: 5px;
    }

    .table-box {
        border-bottom: 1px solid black;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    .table-box th, .table-box td {
        padding: 6px;
        border-top: 1px solid black;
    }

    .border-left {
        border-left: 1px solid black;
    }

    .right {
        text-align: right;
    }

</style>

<div class='main-box'>

    <!-- HEADER -->
    <div class='header-box'>
        <h2 style='margin:0;'>AAROGYAM CLINICAL LABORATORY</h2>
        <p style='margin:0;'>Near Niltara Hotel, Basement (Gala No. 4), Ichalkaranji - Hatkanangale Road, Korochi. 416109</p>
        <p style='margin:0;'>Ph No: 9767214461, 8208878207</p>
        <hr>
    </div>
    
    <!-- INVOICE -->
    <div class='invoice-title'><b>INVOICE</b></div>

    <!-- PATIENT INFO -->
    <div class='info-box'>
        <table>
            <tr>
                <td><b>Invoice No :</b> $patient_id</td>
                <td class='right'><b>Date :</b> $date</td>
            </tr>
            <tr>
                <td colspan='2'><b>Name :</b> $name</td>
            </tr>
        </table>
        
    </div>
    <hr>
    <!-- TEST TABLE -->
    <div class='table-box'>
        <table>
            <tr>
                <th width='70%'>Particulars</th>
                <th width='30%' class='border-left'>Amount</th>
            </tr>
             <hr>
            $rows

        </table>
    </div>

    <!-- SUMMARY -->
    <div class='info-box'>
        <table>
            <tr>
            <hr>
                <td class='right'><b>Net Amount</b></td>
                <td class='right border-left'><b>$total</b></td>
            </tr>
        </table>
    </div>

    <!-- AMOUNT WORDS -->
    <div style='padding:5px;'>
        <b>Amount In Words :</b> Rs. $total Only
    </div>

    <!-- SIGN -->
    <div style='text-align:right; padding:10px;'>
        For AAROGYAM LABORATORY
    </div>

</div>
";

/* ---------- PDF ---------- */

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica','',11);
$pdf->writeHTML($html,true,false,true,false,'');
$pdf->Output("bill.pdf","I");

?>