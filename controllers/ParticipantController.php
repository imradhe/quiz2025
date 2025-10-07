<?php
class Participant
{   
    public const MIN_YEAR = 2008;
    public const MAX_YEAR = 2015;
    public const MIN_CLASS = 5;
    public const MAX_CLASS = 10;

    public const MIN_YEAR_TIMESTAMP = "2008-01-01";
    public const MAX_YEAR_TIMESTAMP = "2015-12-31";

    public $id1;
    public $id2;
    public $teamID;
    public $participantName1;
    public $participantName2;
    public $participantEmail1;
    public $participantEmail2;
    public $participantPhone1;
    public $participantPhone2;
    public $participantDOB1;
    public $participantDOB2;
    public $participantClass1;
    public $participantClass2;
    public $participantSchool1;
    public $participantSchool2;
    public $participantHomeTown1;
    public $participantHomeTown2;
    public $participantFatherName1;
    public $participantFatherName2;
    public $participantStatus1 = 'pending'; // Default value
    public $participantStatus2 = 'pending'; // Default value
    public $type;
    public $participantRegisteredAt1;
    public $participantRegisteredAt2;
    public $coordinatorRegisteredAt;
    public $participantVerifiedAt1;
    public $participantVerifiedAt2;
    public $coordinatorVerifiedAt;
    public $participantVerifiedBy1;
    public $participantVerifiedBy2;
    public $coordinatorVerifiedBy;
    public $errors;

    protected $emails;
    protected $phones;

    public function __construct()
    {
        $this->errors = "";
        $this->emails=[md5('')];
        $this->phones=[md5('')];
    }


    /**
     * Generates a participant ID based on the class.
     *
     * @param string $class The class of the participant.
     * @return string The generated participant ID.
     */
    public static function generateParticipantID($class)
    {
        DB::connect();
        if ($class < 7) {
            $lastID = DB::count("participants", "class<7 and class>4") + 1;
            $category = "J";
        } else if($class >=7 && $class < 9){
            $lastID = DB::count("participants", "class<9 and class>6") + 1;
            $category = "S";
        }
        else{
            $lastID = DB::count("participants", "class<11 and class>8") + 1;
            $category = "M";
        }

        DB::close();
        $formattedDigits = str_pad($lastID+1101, 4, '0', STR_PAD_LEFT);
        return "KE" . $category . $formattedDigits;
    }

    // get team category by team id
    public function getTeamCategory($teamID){
        DB::connect();
        $participant = DB::select('participants', '*', "teamID = '$teamID'")->fetchAll()[0];
        $category=substr($participant['id'], 2, 1);;
        DB::close() ;
        return $category;
    }


    /**
     * Get Participant with ID.
     *
     * @param string $id The id of the participant.
     * @return array The participant Data.
     */    public static function getParticipant($id){
        DB::connect();
        $participant = DB::select('participants', '*', "id = '$id'")->fetchAll()[0];
        DB::close() ;
        return $participant;
    }

    /**
     * Generates a unique team ID.
     *
     * @return string The generated team ID.
     */
    public static function generateTeamID()
    {
        DB::connect();
        $existingTeamsCount = count(DB::select("participants", "DISTINCT teamID")->fetchAll()) + 1;
        $formattedTeamNumber = str_pad($existingTeamsCount, 4, '0', STR_PAD_LEFT);
        DB::close();
        return "TKE" . $formattedTeamNumber;
    }
    /**
     * Check if a team is valid based on the given conditions.
     *
     * @param string $participantID The ID of the participant to check.
     * @param string $teamID The ID of the team to check against.
     * @return bool True if the team is valid, false otherwise.
     */
    public static function checkTeam($teamID, $participantID)
    {
        DB::connect();
        $participants = DB::select('participants', '*', "teamID = '$teamID' and status <> 'deleted'")->fetchAll();
        DB::close();
        $participantCount = count($participants);
        if ($participantCount === 1) {
            $participant = $participants[0];
            $participantCategory = substr($participant['id'], 2, 1);
            $providedCategory = substr($participantID, 2, 1);
            if ($participantCategory !== $providedCategory){
                    return false;
            }
            else{
                return true;
            }
        } else
            return false;

    }

    public static function checkParticipant($participantID,$dob)
    {
        DB::connect();
        $participants = DB::select('participants', '*', "id = '$participantID' and dob  = '$dob'")->fetchAll();
        DB::close();
        $participantCount = count($participants);
        if ($participantCount === 1) {
            return true;
            
        } else
            return false;

    }

    /**
     * Validates participant1 data.
     *
     * @return array An array containing validation results.
     */
    public function validateParticipant1($name, $email, $phone, $dob, $class, $type, $fatherName, $school, $homeTown)
    {
        $errors = [];
        $errorMsgs = [];

        DB::connect();
        $participants = DB::select('participants', '*', 'status = "pending" OR status = "verified"')->fetchAll();
        $check = DB::count('participants', "name='$name' and dob = '$dob' and class= '$class' and school = '$school' and type = '$type' and homeTown = '$homeTown'");
        DB::close();

        foreach ($participants as $participant) {
            $this->emails[] = md5($participant['email']);
            $this->phones[] = md5($participant['phone']);
        }

        // Count Validation
        if ($check) {
            $errors['count'] = true;
            $errorMsgs['count'] = "Duplicate entry not allowed";
        }else {
            $errors['count'] = false;
            $errorMsgs['count'] = "";
        }

        //  apply validation 
        // fields array
        $fields = [
        
            'participantName1' => [
                'value' => $this->participantName1,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Name can't be empty",
                    ],
                    [
                        'type' => 'minLength',
                        'message' => "Name can't be less than 6 characters",
                        'minLength' => 6,
                    ]
                ]
            ],
            'participantFatherName1' => [
                'value' => $this->participantFatherName1,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Father Name can't be empty",
                    ],
                    [
                        'type' => 'minLength',
                        'message' => "Name can't be less than 6 characters",
                        'minLength' => 6,
                    ]
                ]
            ],
             'participantSchool1' => [
                'value' => $this->participantSchool1,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Father Name can't be empty",
                    ],
                    [
                        'type' => 'minLength',
                        'message' => "Name can't be less than 6 characters",
                        'minLength' => 6,
                    ]
                ]
            ],
            'participantHomeTown1' => [
                'value' => $this->participantHomeTown1,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Name can't be empty",
                    ],
                    [
                        'type' => 'minLength',
                        'message' => "Name can't be less than 3 characters",
                        'minLength' => 3,
                    ]
                ]
            ],
            'participantEmail1' => [
                'value' => $this->participantEmail1,
                'rules' => [
                    [
                        'type' => 'email',
                        'message' => 'Email is invalid',
                    ],
                    [
                        'type' => 'custom',
                        'message' => 'Email already in use',
                        'validate' => function () {
                            if(in_array(md5($this->participantEmail1), $this->emails) && $type == 'individual'){
                              return false;
                            }
                            else{
                              return true;	
                            }
                        },
                    ],
                ],
            ],
            // 'participantPhone1' => [
            //     'value' => $this->participantPhone1,
            //     'rules' => [
            //         [
            //             'type' => 'required',
            //             'message' => "Phone can't be empty",
            //         ],
            //         [
            //             'type' => 'phone',
            //             'message' => "Invalid Phone",
            //         ],
            //         [
            //             'type' => 'custom',
            //             'message' => 'Phone already in use',
            //             'validate' => function () {
            //                 if(in_array(md5($this->participantPhone1), $this->phones) && $type == 'individual'){
            //                   return false;
            //                 } 
            //                 else{
            //                 	return true;
            //                 }
            //             },
            //         ],
            //     ]
            // ],
             'participantClass1' => [
                'value' => $this->participantClass1,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Class can't be empty",
                    ],
                    [
                        'type' => 'custom',
                        'message' => "Class not allowed",
                        'validate' => function(){
                            if ($this->participantClass1 < $this::MIN_CLASS || $this->participantClass1 >$this::MAX_CLASS) {
                                return false;
                            }
                            else{
                            	return true;
                            }
                        },
                    ],
                ]
            ],
            'participantDOB1' => [
                'value' => $this->participantDOB1,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "DOB can't be empty",
                    ],
                    [
                        'type' => 'custom',
                        'message' => "Invalid Date",
                        'validate' => function(){
                        	$dobParts = explode("-", $this->participantDOB1);
                            if (count($dobParts) !== 3 || !checkdate($dobParts[1], $dobParts[2], $dobParts[0])) {
                                return false;
                            }
                            else{
                            	return true;
                            }
                        },
                    ],
                    [
                        'type' => 'custom',
                        'message' => 'Birth Year must be between '.$this::MIN_YEAR.' to '.$this::MAX_YEAR,
                        'validate' => function () {
                            $dobTimestamp = strtotime($this->participantDOB1);
                            $minTimestamp = strtotime($this::MIN_YEAR_TIMESTAMP);
                            $maxTimestamp = strtotime($this::MAX_YEAR_TIMESTAMP);
                            if ($dobTimestamp < $minTimestamp || $dobTimestamp > $maxTimestamp) {
                                return false;
                            } else {
                                return true;
                            }

                        },
                    ],
                ]
            ],
            
        ];

        // Call the Validator::validate function
        $validate = Validator::validate($fields);
        return ['error' => $validate['error'], 'errorMsgs' => $validate['errorMsgs'],"date" => $dob];
    }

    /**
     * Validates participant2 data.
     *
     * @return array An array containing validation results.
     */
    public function validateParticipant2($teamID, $id, $name, $email, $phone, $dob, $class, $type, $fatherName, $school, $homeTown)
    {
        $errors = [];
        $errorMsgs = [];

        DB::connect();
        $participants = DB::select('participants', '*', 'status = "pending" OR status = "verified"')->fetchAll();
        $check = DB::count('participants', " status <> 'deleted' and name='$name' and dob = '$dob' and class= '$class' and school = '$school' and type = '$type' and homeTown = '$homeTown'");
        DB::close();

        $emails = [md5('')];
        $phones = [md5('')];
        foreach ($participants as $participant) {
            $emails[] = md5($participant['email']);
            $phones[] = md5($participant['phone']);
        }

        // Count Validation
        if ($check) {
            $errors['count'] = true;
            $errorMsgs['count'] = "Duplicate entry not allowed";
        }else {
            $errors['count'] = false;
            $errorMsgs['count'] = "";
        }

         //  apply validation 
        // fields array
        $fields = [
        
            'participantName2' => [
                'value' => $this->participantName2,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Name can't be empty",
                    ],
                    [
                        'type' => 'minLength',
                        'message' => "Name can't be less than 6 characters",
                        'minLength' => 6,
                    ]
                ]
            ],
            'participantFatherName2' => [
                'value' => $this->participantFatherName2,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Father Name can't be empty",
                    ],
                    [
                        'type' => 'minLength',
                        'message' => "Name can't be less than 6 characters",
                        'minLength' => 6,
                    ]
                ]
            ],
             'participantSchool2' => [
                'value' => $this->participantSchool2,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Father Name can't be empty",
                    ],
                    [
                        'type' => 'minLength',
                        'message' => "Name can't be less than 6 characters",
                        'minLength' => 6,
                    ]
                ]
            ],
            'participantHomeTown2' => [
                'value' => $this->participantHomeTown2,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Name can't be empty",
                    ],
                    [
                        'type' => 'minLength',
                        'message' => "Name can't be less than 3 characters",
                        'minLength' => 3,
                    ]
                ]
            ],
            'participantEmail2' => [
                'value' => $this->participantEmail2,
                'rules' => [
                    [
                        'type' => 'email',
                        'message' => 'Email is invalid',
                    ],
                    [
                        'type' => 'custom',
                        'message' => 'Email already in use',
                        'validate' => function () {
                            if(in_array(md5($this->participantEmail2), $this->emails) && $type == 'individual'){
                              return false;
                            }
                            else{
                              return true;	
                            }
                        },
                    ],
                ],
            ],
            // 'participantPhone2' => [
            //     'value' => $this->participantPhone2,
            //     'rules' => [
            //         [
            //             'type' => 'required',
            //             'message' => "Phone can't be empty",
            //         ],
            //         [
            //             'type' => 'phone',
            //             'message' => "Invalid Phone",
            //         ],
            //         [
            //             'type' => 'custom',
            //             'message' => 'Phone already in use',
            //             'validate' => function () {
            //                 if(in_array(md5($this->participantPhone2), $this->phones) && $type == 'individual'){
            //                   return false;
            //                 } 
            //                 else{
            //                 	return true;
            //                 }
            //             },
            //         ],
            //     ]
            // ],
             'participantClass2' => [
                'value' => $this->participantClass2,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "Class can't be empty",
                    ],
                    [
                        'type' => 'custom',
                        'message' => "Class not allowed",
                        'validate' => function(){
                            if ($this->participantClass2 < $this::MIN_CLASS || $this->participantClass2 >$this::MAX_CLASS) {
                                return false;
                            }
                            else{
                            	return true;
                            }
                        },
                    ],
                ]
            ],
            'participantDOB2' => [
                'value' => $this->participantDOB2,
                'rules' => [
                    [
                        'type' => 'required',
                        'message' => "DOB can't be empty",
                    ],
                    [
                        'type' => 'custom',
                        'message' => "Invalid Date",
                        'validate' => function(){
                        	$dobParts = explode("-", $this->participantDOB2);
                            if (count($dobParts) !== 3 || !checkdate($dobParts[1], $dobParts[2], $dobParts[0])) {
                                return false;
                            }
                            else{
                            	return true;
                            }
                        },
                    ],
                    [
                        'type' => 'custom',
                        'message' => 'Birth Year must be between '.$this::MIN_YEAR.' to '.$this::MAX_YEAR,
                        'validate' => function () {
                            $dobTimestamp = strtotime($this->participantDOB2);
                            $minTimestamp = strtotime($this::MIN_YEAR_TIMESTAMP);
                            $maxTimestamp = strtotime($this::MAX_YEAR_TIMESTAMP);
                            if ($dobTimestamp < $minTimestamp || $dobTimestamp > $maxTimestamp) {
                                return false;
                            } else {
                                return true;
                            }

                        },
                    ],
                ]
            ],
            
        ];

        // Call the Validator::validate function
        $validate = Validator::validate($fields);
        return ['error' => $validate['error'], 'errorMsgs' => $validate['errorMsgs'],"date" => $dob];

       
    }

    public function registerParticipant1($name, $email, $phone, $dob, $class, $type, $fatherName, $school, $homeTown)
    {   
        DB::connect();
        $this->participantName1 = trim(DB::sanitize($name));
        $this->participantEmail1 = strtolower(trim(DB::sanitize($email)));
        $this->participantPhone1 = trim(DB::sanitize($phone));
        $this->participantDOB1 = trim(DB::sanitize($dob));
        $this->participantClass1 = trim(DB::sanitize($class));
        $this->type = trim(DB::sanitize($type));
        $this->participantFatherName1 = trim(DB::sanitize($fatherName));
        $this->participantSchool1 = trim(DB::sanitize($school));
        $this->participantHomeTown1 = trim(DB::sanitize($homeTown));

        $this->errors = $this->validateParticipant1($this->participantName1,$this->participantEmail1, $this->participantPhone1, $this->participantDOB1, $this->participantClass1, $this->type, $this->participantFatherName1, $this->participantSchool1, $this->participantHomeTown1);

        DB::close();
        if($this->errors['error']) return $this->errors;
        else{
            $this->id1 = $this->generateParticipantID($this->participantClass1);
            $this->participantRegisteredAt1 = getTime();
            // $this->teamID = $this->generateTeamID();
            
            $participant = [
                'name' =>$this->participantName1,
                'email' =>$this->participantEmail1,
                'phone' =>$this->participantPhone1,
                'dob' =>$this->participantDOB1,
                'class' =>$this->participantClass1,
                'type' =>$this->type,
                'fatherName' =>$this->participantFatherName1,
                'school' =>$this->participantSchool1,
                'homeTown' =>$this->participantHomeTown1,
                'id' =>$this->id1,
                // 'teamID' =>$this->teamID,
                'registeredAt' =>$this->participantRegisteredAt1,
            ];

            DB::connect();
            $register = DB::insert('participants', $participant);
            DB::close();
            if($register){
                return $participant;   
            }
            else{
                $this->errors['registerParticipant1'] = 'Registration failed';
                return $sendemail['message'];
            }
        }
    }

    // create team
    public function createTeam($participantID1,$participantDOB1,$participantID2,$participantDOB2){
    
    DB::connect();
    $this->id1 = trim(DB::sanitize($participantID1));
    $this->participantDOB1 = trim(DB::sanitize($participantDOB1));
    $this->id2 = trim(DB::sanitize($participantID2));
    $this->participantDOB2 = trim(DB::sanitize($participantDOB2));
    $this->teamID = $this->generateTeamID();
    DB::close();

    if(!($this->checkParticipant($this->id1,$this->participantDOB1) && $this->checkParticipant($this->id2,$this->participantDOB2) )){
        return ['error' => true, 'errorMsgs' => "DOB does not matching"];
    }
    else{

        DB::connect();
        $this->errors = [];
        // Sanitize and update data
        $updatedData = ['teamID'=>$this->teamID];
        
        // Update participant with teamID
        $updateResult1 = DB::update('participants', $updatedData, "id = '$this->id1' and dob = '$this->participantDOB1' ");
        $updateResult2 = DB::update('participants', $updatedData, "id = '$this->id2' and dob = '$this->participantDOB2' ");
        DB::close();

        if ($updateResult1 && $updateResult2) {
            return $updatedData;
        } else {
            $this->errors['edit'] = 'Failed to update team ID';
            return ['errors'=>$this->errors];
        }

    }

}

    // create team schoolwise
public function schoolWiseTeam($participantID1,$participantID2,$school){
    
    DB::connect();
    $this->id1 = trim(DB::sanitize($participantID1));
    $this->id2 = trim(DB::sanitize($participantID2));
    $this->teamID = $this->generateTeamID();
    DB::close();

        DB::connect();
        $this->errors = [];
        // Sanitize and update data
        $updatedData = ['teamID'=>$this->teamID];
        
        // Update participant with teamID
        $updateResult1 = DB::update('participants', $updatedData, "id = '$this->id1' and school = '$school' ");
        $updateResult2 = DB::update('participants', $updatedData, "id = '$this->id2' and school = '$school' ");
        DB::close();

        if ($updateResult1 && $updateResult2) {
            return $updatedData;
        } else {
            $this->errors['edit'] = 'Failed to update team ID';
            return ['errors'=>$this->errors];
        }

}


    public function registerParticipant2($teamID, $name, $email, $phone, $dob, $class, $type, $fatherName, $school, $homeTown)
    {   
        DB::connect();
        $this->participantName2 = trim(DB::sanitize($name));
        $this->participantEmail2 = strtolower(trim(DB::sanitize($email)));
        $this->participantPhone2 = trim(DB::sanitize($phone));
        $this->participantDOB2 = trim(DB::sanitize($dob));
        $this->participantClass2 = trim(DB::sanitize($class));
        $this->type = trim(DB::sanitize($type));
        $this->participantFatherName2 = trim(DB::sanitize($fatherName));
        $this->participantSchool2 = trim(DB::sanitize($school));
        $this->participantHomeTown2 = trim(DB::sanitize($homeTown));
        $this->teamID = trim(DB::sanitize($teamID));
        $this->id2 = $this->generateParticipantID($this->participantClass2);


        $this->errors = $this->validateParticipant2($this->teamID, $this->id2, $this->participantName2,$this->participantEmail2, $this->participantPhone2, $this->participantDOB2, $this->participantClass2, $this->type, $this->participantFatherName2, $this->participantSchool2, $this->participantHomeTown2);

        DB::close();
        if($this->errors['error']) return $this->errors;
        else{
            $this->participantRegisteredAt2 = getTime();
            $participant = [
                'name' =>$this->participantName2,
                'email' =>$this->participantEmail2,
                'phone' =>$this->participantPhone2,
                'dob' =>$this->participantDOB2,
                'class' =>$this->participantClass2,
                'type' =>$this->type,
                'fatherName' =>$this->participantFatherName2,
                'school' =>$this->participantSchool2,
                'homeTown' =>$this->participantHomeTown2,
                'id' =>$this->id2,
                'teamID' =>$this->teamID,
                'registeredAt' =>$this->participantRegisteredAt2,
            ];

            DB::connect();
            $register = DB::insert('participants', $participant);
            DB::close();
            if($register) return $participant;
            else{
                $this->errors['registerParticipant2'] = 'Registration failed';
                return $this->errors;
            }
        }
    }

    /**
 * Edit participant data.
 *
 * @param string $participantID The ID of the participant to edit.
 * @param array $data An associative array containing the updated participant data.
 * @return array The updated participant data if successful, otherwise an array containing errors.
 */
    public function edit($id, $data)
    {
        DB::connect();
        $this->errors = [];
        // Sanitize and update data
        $updatedData = [];
        foreach ($data as $key => $value) {
            $updatedData[$key] = trim(DB::sanitize($value));
        }

        // Update participant data
        $updateResult = DB::update('participants', $updatedData, "id = '$id'");
        DB::close();

        if ($updateResult) {
            return $updatedData;
        } else {
            $this->errors['edit'] = 'Failed to edit participant data';
            return ['errors'=>$this->errors];
        }
    }

    public function updateResults($data){

        $teamId=$data['teamId'];
        $round=$data['round'];
        $position=$data['position'];

        DB::connect();
        $results = DB::select('results', '*', "teamId='$teamId'")->fetchAll();

        if(!empty($results[0]['teamId'])){
        
            $updateResult=DB::update('results',$data,"teamId = '$teamId'");
            if ($updateResult) {
                return $updateResult;
            } else {
                return ['errors'=>'Failed to edit results'];
            }
        }
        else{
            $insertResult=DB::insert('results',$data);
            if ($insertResult) {
                return $insertResult;
            } else {
                return ['errors'=>'Failed to edit results'];
            }
        }
        DB::close();

        return 0;

    }

     public function deleteResults($teamId,$round){

        // Connect to the database and delete the result
        DB::connect();
        $deleted = DB::delete('results', "teamId = '$teamId' AND round='$round' ");
        DB::close();

        // Return the result of the operation
        if ($deleted) {
            return ['error' => false, 'errorMsgs' => [], "message" => "Deleted Successfully"];
        } else
            return ['error' => true, 'errorMsgs' => ['deleteResult' => 'Result not found']];

    }

    public function schoolWiseRegistration1($data){

        DB::connect();
        // Participant 1 data
        $this->participantName1 = trim(DB::sanitize($data['name']));
        $this->participantDOB1 = trim(DB::sanitize($data['dob']));
        $this->participantClass1 = trim(DB::sanitize($data['class']));
        $this->type = trim(DB::sanitize($data['type']));
        $this->participantFatherName1 = trim(DB::sanitize($data['fatherName']));
        $this->participantSchool1 = trim(DB::sanitize($data['school']));
        $this->participantHomeTown1 = trim(DB::sanitize($data['homeTown']));
    
        // Generate IDs
        $this->id1 = $this->generateParticipantID($this->participantClass1);
        // $this->teamID = $this->generateTeamID();
    
        DB::close();
    
        // Validate Participant 1
        $this->errors = $this->validateParticipant1(
            $this->participantName1,
            "",
            "",
            $this->participantDOB1,
            $this->participantClass1,
            "school",
            $this->participantFatherName1,
            $this->participantSchool1,
            $this->participantHomeTown1
        );

        // Insert Participant 1 in participants table
        if($this->errors ['error']) return $this->errors;
        $participant1 = [
            'id' => $this->id1,
            'name' => $this->participantName1,
            'dob' => $this->participantDOB1,
            'class' => $this->participantClass1,
            'fatherName'=> $this->participantFatherName1,
            'school'=> $this->participantSchool1,
            'homeTown'=> $this->participantHomeTown1,
            // 'teamID'=> $this->teamID,
            'type' => 'school',
            'registeredAt' => getTime()
        ];
            DB::connect();
            $insert1 = DB::insert('participants', $participant1);
            DB::close();

        if($insert1) return $participant1;
        else return $this->errors;
    }

 public function schoolWiseRegistration2($data){     
        DB::connect();   
        // Participant 2 data
        $this->teamID = trim(DB::sanitize($data['teamID']));
        $this->participantName2 = trim(DB::sanitize($data['name']));
        $this->participantDOB2 = trim(DB::sanitize($data['dob']));
        $this->participantClass2 = trim(DB::sanitize($data['class']));
        $this->type = trim(DB::sanitize($data['type']));
        $this->participantFatherName2 = trim(DB::sanitize($data['fatherName']));
        $this->participantSchool2 = trim(DB::sanitize($data['school']));
        $this->participantHomeTown2 = trim(DB::sanitize($data['homeTown']));
        DB::close();
        
        $this->id2 = $this->generateParticipantID($this->participantClass2);

        // Validate Participant 1
        $validateParticipant2 = $this->validateParticipant2(
            $this->teamID,
            $this->id2,
            $this->participantName2,
            "",
            "",
            $this->participantDOB2,
            $this->participantClass2,
            "school",
            $this->participantFatherName2,
            $this->participantSchool2,
            $this->participantHomeTown2
        );
    
        if($validateParticipant2['error']) return $validateParticipant2;
        $participant2 = [
            'id' => $this->id2,
            'name' => $this->participantName2,
            'dob' => $this->participantDOB2,
            'class' => $this->participantClass2,
            'fatherName'=> $this->participantFatherName2,
            'school'=> $this->participantSchool2,
            'homeTown'=> $this->participantHomeTown2,
            'teamID'=> $this->teamID,
            'type' => 'school',
            'registeredAt' => getTime()
        ];
        DB::connect();
        $insert2 = DB::insert('participants', $participant2);
        DB::close();
        if($insert2) return $participant2;
        else return $validateParticipant2;
 }
}