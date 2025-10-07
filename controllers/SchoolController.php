<?php

/**
 * The School class represents a school entity and provides methods to interact with the schools in the system.
 */
class School
{
    public $id;
    public $name;
    public $city;
    public $moderatorEmail;
    public $coordinatorEmail;
    public $createdAt;
    public $updatedAt;
    public $status;
    private $errors;

    public function __construct()
    {
        $this->errors = "";
    }
    /**
     * Retrieves information about a school based on its unique identifier.
     *
     * @param string $id The unique identifier of the school.
     * @return array|false The school information if available, or false if not found.
     */
    public static function getSchool($id)
    {
        DB::connect();
        // Fetch a school excluding those with 'deleted' status
        $school = DB::select("schools", "*", "id = '$id' AND status <> 'deleted'")->fetchAll()[0];
        DB::close();
        return $school;
    }

    /**
     * Creates a new school based on the provided data.
     *
     * @param array $data The data to create the school, including name, city, moderatorEmail, and coordinatorEmail.
     * @return array An array containing the result of the operation, including any errors.
     */
    public function createSchool($data)
    {
        DB::connect();
        $this->name = str_replace("&", "", trim(DB::sanitize($data['name'])));
        $this->city = trim(DB::sanitize($data['city']));
        $this->moderatorEmail = trim(DB::sanitize($data['moderatorEmail']));
        $this->coordinatorEmail = trim(DB::sanitize($data['coordinatorEmail']));

        if(strlen($this->name) <= 5) return ['error' => true, 'errorMsgs' => ['createSchool' => 'School Name should be atleast 6 letters'], 'data'=> $data];

        $this->id = strtolower(str_replace(' ', '-', str_replace(".", "", $this->name)) . '-' . strtolower(str_replace(' ', '-', $this->city)));
        $this->createdAt = getTime();
        $data['id'] = $this->id;

        // Check if the school already exists
        $existingSchool = $this->getSchool($this->id);
        if ($existingSchool) {
            DB::close();
            return ['error' => true, 'errorMsgs' => ['createSchool' => 'School already exists'], 'data'=> $data];
        }

        

        // Set status based on user role
        if (App::getUser()['role'] == 'admin') $this->status = "verified"; else $this->status = "pending";
        $data['createdAt'] = $this->createdAt;
        $data['status'] = $this->status;

        // Check if the user role allows school creation
        if (App::getUserByEmail($this->coordinatorEmail)['role'] == "moderator" || App::getUserByEmail($this->moderatorEmail)['role'] == "coordinator") {
            DB::close();
            return ["error"=> true, 'errorMsgs' => ['createSchool' => 'Method Not allowed']];
        }

        // Check if the coordinator can create only one school
        $getSchoolByCoordinator = count(DB::select("schools", "*", "coordinatorEmail = '$this->coordinatorEmail'")->fetchAll());
        if($getSchoolByCoordinator) {
            DB::close();
            return ["error"=> true, 'errorMsgs' => ['createSchool' => 'Coordinator Limit Reached']];
        }

        // Validate input fields
        $fields = [
            'name' => [
                'value' => $this->name,
                'rules' => [
                    ['type' => 'required', 'message' => "School Name can't be empty"],
                    ['type' => 'minLength', 'message' => "School Name can't be less than 3 characters", 'minLength' => 3],
                ],
                'callbacks' => []
            ],
            'city' => [
                'value' => $this->city,
                'rules' => [
                    ['type' => 'required', 'message' => "City can't be empty"],
                ],
                'callbacks' => []
            ],
            'moderatorEmail' => [
                'value' => $this->moderatorEmail,
                'rules' => [
                    ['type' => 'required', 'message' => "Moderator email can't be empty"],
                    ['type' => 'email', 'message' => 'Invalid Moderator email'],
                ],
                'callbacks' => []
            ],
            'coordinatorEmail' => [
                'value' => $this->coordinatorEmail,
                'rules' => [
                    ['type' => 'required', 'message' => "Coordinator email can't be empty"],
                    ['type' => 'email', 'message' => 'Invalid Coordinator email'],
                ],
                'callbacks' => []
            ],
        ];

        // Perform validation
        $validationResult = Validator::validate($fields);

        // If validation fails, return errors
        if ($validationResult['error']) {
            DB::close();
            return ['error' => true, 'errorMsgs' => $validationResult['errorMsgs']];
        } else {
            // Insert the school into the database
            $inserted = DB::insert('schools', $data);
            DB::close();

            // Return the result of the operation
            if ($inserted) {
                return ['error' => false, 'errorMsgs' => [], 'data' => $data];
            } else {
                return ['error' => true, 'errorMsgs' => ['createSchool' => 'Failed to create school']];
            }
        }
    }

    /**
     * Updates an existing school based on the provided data and school identifier.
     *
     * @param string $id The unique identifier of the school to update.
     * @param array $data The data to update the school, including name, city, moderatorEmail, and coordinatorEmail.
     * @return array An array containing the result of the operation, including any errors.
     */
    public function updateSchool($id, $data)
    {
        // Check if the school exists
        if (!$this->getSchool($id))
            return ['error' => true, 'errorMsgs' => ['updateSchool' => 'School Not found']];

        // Connect to the database and sanitize input
        DB::connect();
        $this->id = $id;
        $this->name = trim(DB::sanitize($data['name']));
        $this->city = trim(DB::sanitize($data['city']));
        $this->moderatorEmail = trim(DB::sanitize($data['moderatorEmail']));
        $this->coordinatorEmail = trim(DB::sanitize($data['coordinatorEmail']));
        $this->status = trim(DB::sanitize($data['status']));
        $this->updatedAt = getTime();
        $data['updatedAt'] = $this->updatedAt;
        DB::close();

        // Validate input fields
        $fields = [
            'name' => [
                'value' => $this->name,
                'rules' => [
                    ['type' => 'required', 'message' => "Name can't be empty"],
                    ['type' => 'minLength', 'message' => "Name can't be less than 3 characters", 'minLength' => 3],
                ],
                'callbacks' => []
            ],
            'city' => [
                'value' => $this->city,
                'rules' => [
                    ['type' => 'required', 'message' => "City can't be empty"],
                ],
                'callbacks' => []
            ],
            'moderatorEmail' => [
                'value' => $this->moderatorEmail,
                'rules' => [
                    ['type' => 'required', 'message' => "Moderator email can't be empty"],
                    ['type' => 'email', 'message' => 'Invalid Moderator email format'],
                ],
                'callbacks' => []
            ],
            'coordinatorEmail' => [
                'value' => $this->coordinatorEmail,
                'rules' => [
                    ['type' => 'required', 'message' => "Coordinator email can't be empty"],
                    ['type' => 'email', 'message' => 'Invalid Coordinator email format'],
                ],
                'callbacks' => []
            ],
        ];

        // Perform validation
        $validationResult = Validator::validate($fields);

        // If validation fails, return errors
        if ($validationResult['error']) {
            return ['error' => true, 'errorMsgs' => $validationResult['errorMsgs']];
        } else {
            // Connect to the database and update the school
            DB::connect();
            $updated = DB::update('schools', $data, "id = '$this->id'");
            DB::close();

            // Return the result of the operation
            if ($updated) {
                return ['error' => false, 'errorMsgs' => [], "message" => "$id School Updated Successfully"];
            } else
                return ['error' => true, 'errorMsgs' => ['updateSchool' => 'School not found']];
        }
    }

    /**
     * Deletes a school based on its unique identifier.
     *
     * @param string $id The unique identifier of the school to delete.
     * @return array An array containing the result of the operation, including any errors.
     */
    public function deleteSchool($id)
    {
        // Check if the school exists
        if (!$this->getSchool($id))
            return ['error' => true, 'errorMsgs' => ['deleteSchool' => 'School Not found']];

        // Connect to the database and delete the school
        DB::connect();
        $deleted = DB::delete('schools', "id = '$id'");
        DB::close();

        // Return the result of the operation
        if ($deleted) {
            return ['error' => false, 'errorMsgs' => [], "message" => "$id School Deleted Successfully"];
        } else
            return ['error' => true, 'errorMsgs' => ['deleteSchool' => 'School not found']];
    }

    /**
     * Retrieves information about all schools in the system.
     *
     * @return array An array containing the list of schools or an error message if retrieval fails.
     */
    public function getAllSchools()
    {
        // Connect to the database and fetch all schools
        DB::connect();
        $schools = DB::select('schools', '*')->fetchAll();
        DB::close();

        // Return the result of the operation
        if ($schools) {
            return $schools;
        } else {
            return ['error' => true, 'errorMsgs' => ['getAllSchools' => 'Failed to fetch schools']];
        }
    }
}
