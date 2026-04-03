<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Styled Table</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      margin: 0;
      padding: 20px;
      display: flex;
      justify-content: center;
    }

    table {
      border-collapse: collapse;
      background: #f0f0f0;
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 10px 15px;
      text-align: center;
      border: 1px solid #ccc;
    }

    th {
      background: #e0e0e0;
      font-weight: bold;
    }

    td {
      background: #fff;
    }

    tr:nth-child(odd) th {
      background: #ccc;
    }

    tr:nth-child(odd) td {
      background: #e7e7e7;
    }
  </style>  
</head>
<body>
<table>
  <tr>
    <th>&nbsp;</th>
    <?php 
      $start_time = strtotime('9:00');
      $end_time = strtotime('17:00');

      $time_slots = array();
      while ($start_time < $end_time) {
        $slot_start = date('H:i', $start_time);
        $start_time = strtotime('+1 hour', $start_time);
        $slot_end = date('H:i', $start_time);
        
        echo '<td>' . $slot_start . ' - ' . $slot_end . '</td>';
      }
    ?>
  </tr>
  <?php
    $today = date('Y-m-d');
    $dateArray = array();
    for ($i = 0; $i < 15; $i++) {
      echo '<tr>';
      echo '<th>' . date('d/m/Y', strtotime($today . ' + ' . $i . ' days')) . '</th>';
      for ($j = 0; $j < 8; $j++) {
        $random = rand(0, 1);
        if ($random == 0) {
            echo '<td style="background-color: #757170;">No availability</td>';
        } else {
            echo '<td style="background-color: #a9d08f;">Book now</td>';
        }
      }
      echo '</tr>';
    }
  ?>
</table>
</body>
</html>