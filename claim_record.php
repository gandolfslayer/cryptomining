<br><br>
<table>
<tr>
<td class="th22 zz11">ID</td>
<td class="th22 zz22">Account</td>
<td class="th22 zz22">Amount</td>
<td class="th22 zz22">Date</td>
</tr>
<?php
$sql="SELECT * FROM beta_claim ORDER BY b_id DESC LIMIT 10";
$result = $conn->query($sql);
if ($result->num_rows > 0){
echo "<table>";
    while($row=$result->fetch_assoc()){
        $cl_00 = $row['b_id'];
        $cl_01 = $row['b_acc'];
        $cl_02 = $row['b_amount'];
        $cl_03 = $row['b_date'];
        $cl_04 = number_format((float)$cl_02 / 1000000000, 9, '.', '');
        echo '<tr><td class="th11 zz11">'.$cl_00.'</td><td class="th11 zz22">'.$cl_01.'</td><td class="th11 zz22">'.$cl_04.'</td><td class="th11 zz22">'.$cl_03.'</td></tr>';
    }

}

?></table>
<br><br>