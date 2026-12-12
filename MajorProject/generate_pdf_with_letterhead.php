<?php

require_once('tcpdf/tcpdf.php');
include "db.php";

$report_id = intval($_GET['report_id']);

$query = "

SELECT 
p.name,
p.age,
p.gender,
p.phone AS mobile,
p.created_at,
p.sample_collected,
pr.id AS register_no,

d.doctorName AS doctor_name,

tech.username AS technician_name,

md.username AS md_name,
md.signature AS md_signature,

t.test_name,
prt.description,

st.sub_test_id,
st.name AS sub_test_name,

ss.sub_sub_test_id,
ss.name AS sub_sub_test_name,

COALESCE(ss.unit, st.unit) AS unit,
COALESCE(ss.normal_range, st.normal_range) AS normal_range,

ptr.result_value

FROM patient_reports pr

JOIN patients p 
ON p.patient_id = pr.patient_id

LEFT JOIN doctor_master d
ON d.doctor_id = p.doctor_id

LEFT JOIN users tech
ON tech.userid = p.user_id

LEFT JOIN users md
ON md.userid = pr.approved_by

JOIN patient_report_tests prt 
ON prt.report_id = pr.id

JOIN test_master t 
ON t.test_id = prt.test_id

JOIN sub_test_master st 
ON st.test_id = t.test_id

LEFT JOIN sub_sub_test_master ss 
ON ss.sub_test_id = st.sub_test_id

LEFT JOIN patient_test_results ptr 
ON ptr.sub_test_id = COALESCE(ss.sub_sub_test_id, st.sub_test_id)
AND ptr.report_id = pr.id

WHERE pr.id = $report_id

ORDER BY st.sub_test_id, ss.sub_sub_test_id

";

$result = pg_query($conn,$query);

if(!$result){
die("Query Failed");
}

$row = pg_fetch_assoc($result);

$name = $row['name'];
$age = $row['age'];
$gender = $row['gender'];
$phone = $row['mobile'];
$sampleCollected = $row['sample_collected'];
$date = date("d-m-Y H:i:s", strtotime($row['created_at']));
$doctorName = $row['doctor_name'];
$registerNo = $row['register_no'];
$reportedOn = date("d-m-Y H:i:s");
$mainTest = $row['test_name'];
$description = $row['description'];
$technicianName = $row['technician_name'];
$mdName = $row['md_name'];

$mdSignature = "";

if(!empty($row['md_signature'])){
$mdSignature = "signatures/" . $row['md_signature'];
}

pg_result_seek($result,0);

$currentTest = "";
$currentSubTest = "";
$testRows = "";

while($r = pg_fetch_assoc($result)){

$testName = $r['test_name'];

$subTest = $r['sub_test_name'];
$subSubTest = $r['sub_sub_test_name'];

$result_value = $r['result_value'];
$unit = $r['unit'];
$range = $r['normal_range'];
$description = $r['description'];

$parameter = $subSubTest ? $subSubTest : $subTest;

if($currentTest != $testName){

if($currentTest != ""){
$testRows .= "</table><br><br><b>Description:</b> $prevDescription<br><br>";
}

$testRows .= "

<div id='testname'><center><b>$testName</b></center><div>
<br>
<table width='100%' cellpadding='2' cellspacing='0' style='table-layout:fixed;'>

<colgroup>
    <col width='45%'>
    <col width='15%'>
    <col width='15%'>
    <col width='25%'>
</colgroup>
<hr>
<tr>
<th align='left'><b>Test</b></th>
<th align='center'><b>Result</b></th>
<th align='center'><b>Unit</b></th>
<th align='center'><b>Range</b></th>
</tr>
<hr>


";

$currentTest = $testName;
$currentSubTest = "";
$prevDescription = $description;

}

if($subSubTest && $currentSubTest != $subTest){

$testRows .= "

<tr>
<td colspan='4'><b>$subTest</b></td>
</tr>

";

$currentSubTest = $subTest;

}

/* -------- Abnormal check -------- */

$resultColor = "black";

if($range && $result_value){

$parts = explode('-', $range);

if(count($parts)==2){

$min = floatval($parts[0]);
$max = floatval($parts[1]);
$value = floatval($result_value);

if($value < $min){
$resultColor = "red";
}

if($value > $max){
$resultColor = "red";
}

}

}

/* -------- Row -------- */

$testRows .= "

<tr>

<td>$parameter</td>

<td align='center'>
<font color='$resultColor'><b>$result_value</b></font>
</td>

<td align='center'>
$unit
</td>

<td align='center'>
$range
</td>

</tr>

";

}   
$testRows .= "
<br>
<br>
<br>
</table>
<br>
<b>Description:</b> $prevDescription
<br>
<br>

";

$template = file_get_contents("report_template.html");

$logoPath = __DIR__ . "/logo.jpeg";


$template = str_replace("{{logo}}",$logoPath,$template);
$template = str_replace("{{name}}",$name,$template);
$template = str_replace("{{age}}",$age,$template);
$template = str_replace("{{gender}}",$gender,$template);
$template = str_replace("{{date}}",$date,$template);
$template = str_replace("{{register_no}}",$registerNo,$template);
$template = str_replace("{{sample_collected}}",$sampleCollected,$template);
$template = str_replace("{{doctor_name}}",$doctorName,$template);
$template = str_replace("{{reported_on}}",$reportedOn,$template);
$template = str_replace("{{main_test}}",$mainTest,$template);
$template = str_replace("{{test_rows}}",$testRows,$template);
$template = str_replace("{{description}}",$description,$template);
$template = str_replace("{{technician_name}}",$technicianName,$template);
$template = str_replace("{{md_name}}",$mdName,$template);
$template = str_replace("{{md_signature}}",$mdSignature,$template);

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica','',11);
$pdf->writeHTML($template, true, false, true, false, '');
$pdf->Output("report.pdf","I");

?>