<?php 

locked(['admin','moderator','coordinator']);

// Check if data is received
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true); 

if($input && isset($input['jsArrayData'])) {

    	controller('Participant');
    	$participant=new Participant();

        $data = json_decode($input['jsArrayData']);

        for ($i = 0; $i < count($data); $i += 2) {
                        $name1 = $data[$i]->name;
                        $name2 = $data[$i + 1]->name;
                        $dob1 = $data[$i]->dob;
                        $dob2 = $data[$i + 1]->dob;
                        $fatherName1 = $data[$i]->fatherName;
                        $fatherName2 = $data[$i + 1]->fatherName;
                        $class1 = $data[$i]->class;
                        $class2 = $data[$i + 1]->class;
                        // $email1 = $data[$i]->email;
                        // $email2 = $data[$i + 1]->email;
                        // $phone1 = $data[$i]->phone;
                        // $phone2 = $data[$i + 1]->phone;
                        $homeTown1 = $data[$i]->homeTown;
                        $homeTown2 = $data[$i + 1]->homeTown;
                        $school = $data[$i]->school;
                        $teamID = Participant::generateTeamID();
                        $participantID1 = Participant::generateParticipantID($class1);

                        $data1 = [
                            'teamID' => $teamID,
                            'id' => $participantID1,
                            'class' => $class1,
                            'name' => $name1,
                            'dob' => $dob1,
                            'fatherName' => $fatherName1,
                            // 'email' => $email1,
                            // 'phone'=>$phone1,
                            'school' => $school,
                            'homeTown' => $homeTown1,
                            'type' => 'school',
                            'registeredAt' => getTime(),
                            'verifiedBy' => App::getUser()['email']
                        ];
                        DB::connect();
                        $insert1 = DB::insert('participants', $data1);
                        DB::close();

                        if ($insert1) {
                            $participantID2 = Participant::generateParticipantID($class2);
                            $data2 = [
                                'teamID' => $teamID,
                                'id' => $participantID2,
                                'class' => $class2,
                                'name' => $name2,
                                'dob' => $dob2,
                                'fatherName' => $fatherName2,
                                // 'email' => $email2,
                                // 'phone'=>$phone2,
                                'school' => $school,
                                'homeTown' => $homeTown2,
                                'type' => 'school',
                                'registeredAt' => getTime(),
                                'verifiedBy' => App::getUser()['email']
                            ];
                            DB::connect();
                            $insert2 = DB::insert('participants', $data2);
                            DB::close();

                        
                        }
                    }

        $arr=array('error'=>false,'msg'=>"Data inserted successfully!");
         echo json_encode($arr);
                    
    } else {
        $arr=array('error'=>true,'msg'=>"Failed to insert data..");
		echo json_encode($arr);
    }