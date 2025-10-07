<?php
errors();
controller('Participant');

$final = [];


// Check if a file is uploaded
if (isset($_FILES['file']['tmp_name']) && !empty($_FILES['file']['tmp_name'])) {
    $uploadedFilePath = $_FILES['file']['tmp_name'];

    // Example usage:
    $result = readCSV($uploadedFilePath);

    for ($i = 0; $i < count($result); $i+2) {
        
        $name1 = $result[$i]['name'];
        $name2 = $result[$i+1]['name'];
        $dob1 = $result[$i]['dob'];
        $dob2 = $result[$i+1]['dob'];
        $fatherName1 = $result[$i]['fatherName'];
        $fatherName2 = $result[$i+1]['fatherName'];
        $class1 = $result[$i]['class'];
        $class2 = $result[$i+1]['class'];
        $homeTown1 = $result[$i]['homeTown'];
        $homeTown2 = $result[$i+1]['homeTown'];
        $school = $result[$i]['school'];
        $teamID = Participant::generateTeamID();
        $participantID1 = Participant::generateParticipantID($class1);
    
        $data = [
            'teamID' => $teamID,
            'id' => $participantID,
            'class' => $class,
            'name' => $name1,
            'dob' => $dob1,
            'fatherName' => $fatherName1,
            'school' => $school,
            'homeTown' => $homeTown1,
        ];
        echo json_encode($data);
        exit;
        DB::connect();
        $insert = DB::insert('participants', $data);
        $participants = DB::count('participants');
        DB::close();
    
        $final[] = $data;
    }
    
    // Display the result
    if ($result !== false) {
        print_r($result);
    } else {
        echo 'Failed to read the CSV file.';
    }
}



echo json_encode($final);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSV File Upload</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="file">Choose a CSV file:</label>
        <input type="file" name="file" id="file" accept=".csv">
        <br>
        <input type="submit" value="Upload and Read">
    </form>
</body>
</html>
