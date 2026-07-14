<?php
$con=mysqli_connect("localhost","root","","connection");
if(mysqli_connect_error())
    {
        echo "failed to error".mysqli_connect_error();

    }
    $query=mysqli_query($con,"SELECT * from information");

    // fetch courses
    // 2. Fetch Course Data
$courseQuery = mysqli_query($con, "SELECT * FROM courses");

    require("vendor/autoload.php");


use Mpdf\Mpdf;
$report=new Mpdf();



// student information


   $html = '
   <h1 align="center">University of Sindh Jamshoro </h1>

<h2 style="text-align: center;">Student Report</h2>
 <img src="aisha.jpg" width="90" height="80" align="right">
<table border="1" width="100%" cellpadding="10">
<tr>

    <td width="20%">Name</td>
    <td width="15%">RollNo</td>
    <td width="20%">Department</td>
    <td width="20%">FatherName</td>
    <td width="15%">Semester</td>
    <td width="10%">Year</td>
</tr>
';
   while ($row = mysqli_fetch_assoc($query)) {
    $html .= '
    <tr>
        <td>'.$row['Name'].'</td>
        <td>'.$row['Rollno'].'</td>
        <td>'.$row['departmentCentre'].'</td>
        <td>'.$row['FatherName'].'</td>
        <td>'.$row['Semester'].'</td>
        <td>'.$row['AcademicYear'].'</td>
    </tr>';
}


$html1='

<h2 style="text-align: center;">Course Report</h2>
<table border="1" width="100%" cellpadding="10">
<tr>
        <th colspan="3" class="section-title">Course / Subjects</th>
    </tr>
    <tr>
        <th width="10%">S.No</th>
        <th width="25%">Course No</th>
        <th>Course Title</th>
    </tr>';
while ($row = mysqli_fetch_assoc($courseQuery)) {
    $html1 .= '
    <tr>
        <td>'.$row['sno'].'</td>
        <td>'.$row['courseno'].'</td>
        <td>'.$row['coursetite'].'</td>
    </tr>';
}

// course information
$html .= '</table>';
$html1 .= '</table>';
$report->WriteHTML($html);
$report->WriteHTML($html1);
$report->Output();
?>


