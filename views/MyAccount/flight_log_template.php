<!DOCTYPE html>
<html>
<head>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }
        td, th {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
			font-weight:normal;
        }
        .header {
          
            text-align: left;
            font-size: 12pt;
        }
        .company-name {
            font-weight: bold;
            text-align: center;
            font-size: 12pt;
            font-family: Calibri, sans-serif;
        }
        .note {
            font-size: 6pt;
        }
        .maintenance {
            font-size: 10pt;
        }
    </style>
</head>
<body>
   <table>
        <tr>
            <td class="header">Flight Log & Load Manifest  <?php echo $Logbook->flightlogno; ?></td>
            <td class="company-name"><?=$username;?></td>
        </tr>
    </table>
	
    <table>
        <tr>
            <th>AIRCRAFT</th>
          
          
            <th>DATE</th>
        </tr>
        <tr>
            <td><?= $Logbook->aircrafttailnumber; ?></td>
           
           
            <td><?= date('m/d/Y', strtotime($Logbook->leg_off_time)); ?></td>
        </tr>
        <tr>
            <td colspan="1">PIC: <?= $Logbook->pilotname; ?></td>
            <td colspan="1">Crew Position: <?=$CrewPositions ?></td>
        </tr>
    </table>

    <table>
        <tr>
            <th>Maint Start</th>
            <th>Maint End</th>
            <th>Total Flight/ACTT</th>
         
        </tr>
        <tr>
            <td><?=$Logbook->hobbsstartreading  ?></td>
            <td><?php echo $Logbook->hobbsstopreading;  ?></td>
            <td><?php echo $Logbook->totalcycles  ?></td>
           
        </tr>
    </table>
    <table>
        <thead>
            <tr>
                <th style="">LEG</th>
                <th >FAR</th>
                <th >FROM</th>
                <th >To</th>
                <th >OUT</th>
                <th >IN</th>
                <th>BLOCK TIME</th>
                <th># of PAX</th>
                <th>TOW</th>
                <th >CG Limits*<br>Aft / CG /
Fwd</th>
                
            </tr>
        </thead>
        <tbody> <?php foreach ($legs as $index => $leg): ?>
            <tr>
                <td>1</td>
                <td><?= htmlspecialchars($leg['leg_type_name'] ?? 'N/A') ?></td>
                <td>
                    <?= htmlspecialchars($leg['departure_airport'] ?? 'N/A') ?><br>
                   
                </td>
                <td><?= htmlspecialchars($leg['arrival_airport'] ?? 'N/A') ?></td>
                <td><?= !empty($leg['leg_out_time']) ? date('H:i', strtotime($leg['leg_out_time'])) : 'N/A' ?></td>
                <td><?= !empty($leg['leg_in_time']) ? date('H:i', strtotime($leg['leg_in_time'])) : 'N/A' ?></td>
                <td><?=$leg['new_calculated_time'];?></td>
                <td></td>
                <td></td>
                <td>
                    <br>
                    <span class="indent"><?= $leg['cg_aft_limit'] ?? 'N/A' ?> / <?= $leg['actual_cg_location'] ?? 'N/A' ?> / <?= $leg['cg_forward_limit'] ?? 'N/A' ?> </span>
                </td>
                
            </tr>
			 <?php endforeach; ?>
            <!-- Additional rows would go here -->
        </tbody>
    </table>
	<p><?php echo $Logbook->notes  ?></p>
   <!--- <p class="note">*Enter CG Aft Limit / Actual CG / Forward Limit OR attach Plotter/graph form for compliance with 135.63(c)</p>
--->
 

    <p class="maintenance">Maint history reviewed, no open items, no discrepancies noted. PIC Signature: <?= $pic_signature ?></p>
</body>
</html>