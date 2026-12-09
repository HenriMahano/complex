<?php
require_once("connect.php");
require_once("database.php");
class schoolyear
{
    private $id;
    private $year;
    private $active;
    private $start_date;
    private $end_date;
    private $created_at;
    protected $con;

    public function __construct(
        $id = 0,
        $year = "",
        $active = "",
        $start_date = "",
        $end_date = "",
        $created_at = "",

    ) {
        $this->id = $id;
        $this->year = $year;
        $this->active = $active;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->created_at = $created_at;
        $this->con = Database::getConnection();
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setyear($year)
    {
        $this->year = $year;
    }
    public function getyear()
    {
        return $this->year;
    }
    public function setactive($active)
    {
        $this->active = $active;
    }
    public function getactive()
    {
        return $this->active;
    }
    public function setstart_date($start_date)
    {
        $this->start_date = $start_date;
    }
    public function getstart_date()
    {
        return $this->start_date;
    }
    public function setend_date($end_date)
    {
        $this->end_date = $end_date;
    }
    public function getend_date()
    {
        return $this->end_date;
    }
    public function setcreated_at($created_at)
    {
        $this->created_at = $created_at;
    }
    public function getcreated_at()
    {
        return $this->created_at;
    }
    public function insertData()
    {
        try {

            $stm = $this->con->prepare("INSERT INTO year_tb(year,active,start_date,end_date) values(?,?,?,?)");
            $stm->execute([$this->year, $this->active, $this->start_date, $this->end_date]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function fetchAll()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM year_tb ORDER BY id DESC");
            $stm->execute();
            return $stm->fetchAll();

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchOne()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM year_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchActive()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM year_tb WHERE active=1");
            $stm->execute();
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function update()
    {
        try {

            $stm = $this->con->prepare("UPDATE year_tb SET start_date=?, end_date=? WHERE id=?");
            $stm->execute([$this->start_date, $this->end_date, $this->id]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function updateActive()
    {
        try {
            $stm = $this->con->prepare("UPDATE year_tb SET active=0 WHERE active=1");
            $stm->execute();
            $stm = $this->con->prepare("UPDATE year_tb SET active=1 WHERE id=?");
            $stm->execute([$this->id]);

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function delete()
    {
        try {
            $stm = $this->con->prepare("DELETE FROM year_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function getActiveYear()
    {
        $stm = $this->con->prepare("SELECT * FROM year_tb WHERE active = 1 LIMIT 1");
        $stm->execute();
        return $stm->fetch(PDO::FETCH_ASSOC);
    }
    public function checkActive($id)
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM year_tb WHERE id='$id' AND active=1");
            $stm->execute();
            if ($stm->fetchColumn()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }

    }
    public function checkActiveYear($year)
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM year_tb WHERE year='$year' AND active=1");
            $stm->execute();
            if ($stm->fetchColumn()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }

    }
    public function checkyear($year)
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM year_tb WHERE year='$year'");
            $stm->execute();
            if ($stm->fetchColumn()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }

    }
}
class option
{
    private $id;
    private $options;
    private $code;
    protected $con;

    public function __construct(
        $id = 0,
        $options = "",
        $code = "",

    ) {
        $this->id = $id;
        $this->options = $options;
        $this->code = $code;
        $this->con = Database::getConnection();
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setoptions($options)
    {
        $this->options = $options;
    }
    public function getoptions()
    {
        return $this->options;
    }
    public function setcode($code)
    {
        $this->code = $code;
    }
    public function getcode()
    {
        return $this->code;
    }
    public function insertData()
    {
        try {

            $stm = $this->con->prepare("INSERT INTO option_tb(options,code) values(?,?)");
            $stm->execute([$this->options, $this->code]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function fetchAll()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM option_tb ORDER BY id ASC");
            $stm->execute();
            return $stm->fetchAll();

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchAllActive()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM option_tb WHERE is_active=1 ORDER BY id ASC");
            $stm->execute();
            return $stm->fetchAll();

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchOne()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM option_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function update()
    {
        try {

            $stm = $this->con->prepare("UPDATE option_tb SET options=?,code=? WHERE id=?");
            $stm->execute([$this->options, $this->code, $this->id]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function toggleOption($id, $status)
    {
        try {

            $stm = $this->con->prepare("UPDATE option_tb SET is_active=? WHERE id=?");
            $stm->execute([$status, $id]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function delete()
    {
        try {
            $stm = $this->con->prepare("DELETE FROM option_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function checkoption($options)
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM option_tb WHERE options='$options'");
            $stm->execute();
            if ($stm->fetchColumn()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }

    }
    public function countOptions()
    {
        $sql = "SELECT COUNT(*) as total FROM option_tb";
        $stmt = $this->con->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
class classes
{
    private $id;
    private $class;
    private $option_id;
    private $year_id;
    protected $con;

    public function __construct(
        $id = 0,
        $class = "",
        $option_id = "",
        $year_id = "",

    ) {
        $this->id = $id;
        $this->class = $class;
        $this->option_id = $option_id;
        $this->year_id = $year_id;
        $this->con = Database::getConnection();
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setclass($class)
    {
        $this->class = $class;
    }
    public function getclass()
    {
        return $this->class;
    }
    public function setoption_id($option_id)
    {
        $this->option_id = $option_id;
    }
    public function getoption_id()
    {
        return $this->option_id;
    }
    public function setyear_id($year_id)
    {
        $this->year_id = $year_id;
    }
    public function getyear_id()
    {
        return $this->year_id;
    }

    public function insertData()
    {
        try {

            $stm = $this->con->prepare("INSERT INTO class_tb(class,option_id,year_id) values(?,?,?)");
            $stm->execute([$this->class, $this->option_id, $this->year_id]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function fetchAll()
    {
        try {
            $sql = "
    SELECT 
        c.id,
        c.class,
        o.options AS option_nom,
        y.year AS annee
    FROM class_tb c
    JOIN option_tb o ON c.option_id = o.id
    JOIN year_tb y ON c.year_id = y.id
    WHERE y.active = 1
    ORDER BY c.id ASC
";

            $stm = $this->con->prepare($sql);
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchAllclasses()
    {
        try {
            $sql = "
    SELECT 
        c.id,
        c.class,
        o.options AS option_nom,
        y.year AS annee
    FROM class_tb c
    JOIN option_tb o ON c.option_id = o.id
    JOIN year_tb y ON c.year_id = y.id
    WHERE y.active=1
    ORDER BY c.id ASC
";

            $stm = $this->con->prepare($sql);
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchOne()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM class_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchClassesByYear($year_id)
    {
        $sql = "
            SELECT c.id, c.class, o.options AS option_nom
            FROM class_tb c
            JOIN option_tb o ON c.option_id = o.id
            WHERE c.year_id = ?
            ORDER BY c.class ASC
        ";
        $stm = $this->con->prepare($sql);
        $stm->execute([$year_id]);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getClassesWithOption()
    {

        $sql = "SELECT 
c.id,
c.option_id,
c.class,
option_tb.options

FROM class_tb c

LEFT JOIN option_tb
ON option_tb.id = c.option_id
JOIN year_tb y ON c.year_id = y.id
    WHERE y.active=1

ORDER BY c.class";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    public function delete()
    {
        try {
            $stm = $this->con->prepare("DELETE FROM class_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function checkclass($class, $option_id, $year_id)
    {
        try {
            $stm = $this->con->prepare(
                "SELECT * FROM class_tb WHERE class = :class AND option_id = :option AND year_id = :year"
            );
            $stm->execute([
                ':class' => $class,
                ':option' => $option_id,
                ':year' => $year_id
            ]);

            return $stm->fetchColumn() ? true : false;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function countClass()
    {
        $sql = "SELECT COUNT(DISTINCT c.id) as total
            FROM class_tb c
            JOIN student_enrollment_tb e ON e.class_id = c.id
            JOIN year_tb y ON e.year_id = y.id
            WHERE y.active = 1";

        $stmt = $this->con->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}


class student
{
    private $id;
    private $matricule;
    private $fname;
    private $lname;
    private $sname;
    private $sex;
    private $pob;
    private $dob;
    private $class_id;
    private $year_id;
    private $admission_year;
    private $image;
    private $phone;
    private $father;
    private $fatherprofession;
    private $mother;
    private $motherprofession;
    private $address;
    private $provschool;
    protected $con;

    public function __construct(
        $id = 0,
        $fname = "",
        $lname = "",
        $sname = "",
        $sex = "",
        $pob = "",
        $dob = "",
        $class_id = "",
        $year_id = "",
        $matricule = "",
        $image = "",
        $phone = "",
        $father = "",
        $fatherprofession = "",
        $mother = "",
        $motherprofession = "",
        $address = "",
        $provschool = "",
        $admission_year = "",




    ) {
        $this->id = $id;
        $this->fname = $fname;
        $this->lname = $lname;
        $this->sname = $sname;
        $this->sex = $sex;
        $this->pob = $pob;
        $this->dob = $dob;
        $this->class_id = $class_id;
        $this->year_id = $year_id;
        $this->matricule = $matricule;
        $this->image = $image;
        $this->admission_year = $admission_year;
        $this->phone = $phone;
        $this->father = $father;
        $this->fatherprofession = $fatherprofession;
        $this->mother = $mother;
        $this->motherprofession = $motherprofession;
        $this->address = $address;
        $this->provschool = $provschool;
        $this->con = Database::getConnection();
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setfname($fname)
    {
        $this->fname = $fname;
    }
    public function getfname()
    {
        return $this->fname;
    }
    public function setlname($lname)
    {
        $this->lname = $lname;
    }
    public function getlname()
    {
        return $this->lname;
    }
    public function setsname($sname)
    {
        $this->sname = $sname;
    }
    public function getsname()
    {
        return $this->sname;
    }
    public function setsex($sex)
    {
        $this->sex = $sex;
    }
    public function getsex()
    {
        return $this->sex;
    }
    public function setpob($pob)
    {
        $this->pob = $pob;
    }
    public function getpob()
    {
        return $this->pob;
    }
    public function setdob($dob)
    {
        $this->dob = $dob;
    }
    public function getdob()
    {
        return $this->dob;
    }
    public function setclass_id($class_id)
    {
        $this->class_id = $class_id;
    }
    public function getclass_id()
    {
        return $this->class_id;
    }
    public function setyear_id($year_id)
    {
        $this->year_id = $year_id;
    }
    public function getyear_id()
    {
        return $this->year_id;
    }

    public function setmatricule($matricule)
    {
        $this->matricule = $matricule;
    }
    public function getmatricule()
    {
        return $this->matricule;
    }
    public function setimage($image)
    {
        $this->image = $image;
    }
    public function getimage()
    {
        return $this->image;
    }
    public function setphone($phone)
    {
        $this->phone = $phone;
    }
    public function getphone()
    {
        return $this->phone;
    }
    public function setfather($father)
    {
        $this->father = $father;
    }

    public function getfather()
    {
        return $this->father;
    }

    public function setfatherprofession($fatherprofession)
    {
        $this->fatherprofession = $fatherprofession;
    }

    public function getfatherprofession()
    {
        return $this->fatherprofession;
    }

    public function setmother($mother)
    {
        $this->mother = $mother;
    }

    public function getmother()
    {
        return $this->mother;
    }

    public function setmotherprofession($motherprofession)
    {
        $this->motherprofession = $motherprofession;
    }

    public function getmotherprofession()
    {
        return $this->motherprofession;
    }

    public function setaddress($address)
    {
        $this->address = $address;
    }

    public function getaddress()
    {
        return $this->address;
    }

    public function setprovschool($provschool)
    {
        $this->provschool = $provschool;
    }

    public function getprovschool()
    {
        return $this->provschool;
    }
    public function setadmission_year($admission_year)
    {
        $this->admission_year = $admission_year;
    }
    public function getadmission_year()
    {
        return $this->admission_year;
    }
    public function getConnection()
    {
        return $this->con;
    }
    public function getStudentReport($whereSQL = '', $params = [])
    {
        try {
            $sql = "
        SELECT 
            s.id,
            s.matricule,
            s.fname,
            s.lname,
            s.sname,
            s.sex,
            c.class,
            o.options,
            y.year
        FROM student_tb s
        JOIN student_enrollment_tb e ON s.id = e.student_id
        JOIN class_tb c ON e.class_id = c.id
        JOIN option_tb o ON c.option_id = o.id
        JOIN year_tb y ON e.year_id = y.id
        $whereSQL
        ORDER BY c.class, s.lname, s.fname
        ";

            $stmt = $this->con->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur getStudentReport: " . $e->getMessage());
        }
    }

    public function fetchByYearActive()
    {
        try {
            $sql = "
                SELECT 
                    s.id,
                    s.matricule,
                    s.fname,
                    s.lname,
                    s.sname,
                    s.pob,
                    s.dob,
                    s.sex,
                    s.phone,
                    s.image,
                    c.class,
                    o.options,
                    y.year,
                    e.status
                FROM student_enrollment_tb e
                JOIN student_tb s ON e.student_id = s.id
                JOIN class_tb c ON e.class_id = c.id
                JOIN option_tb o ON c.option_id = o.id
                JOIN year_tb y ON e.year_id = y.id
                WHERE y.active = 1 AND e.status = 'active'
                ORDER BY s.matricule DESC, s.fname ASC
            ";
            $stm = $this->con->prepare($sql);
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erreur fetch élèves: " . $e->getMessage());
        }
    }
    public function fetchAll()
    {
        try {
            $sql = "
                SELECT 
                    id,
                    matricule,
                    image
                FROM student_tb
                ORDER BY matricule DESC
            ";
            $stm = $this->con->prepare($sql);
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erreur fetch élèves: " . $e->getMessage());
        }
    }
    // Insérer un nouvel élève (si pas existant)
    public function insertStudent(
        $fname,
        $lname,
        $sname,
        $pob,
        $dob,
        $sex,
        $phone,
        $father,
        $fatherprofession,
        $mother,
        $motherprofession,
        $address,
        $provschool,
        $file,
        &$matricule
    ) {
        try {

            // ==============================
// Gestion facultative de la photo
// ==============================
            $imageName = null;

            if (
                isset($file) &&
                is_array($file) &&
                isset($file['error']) &&
                $file['error'] === UPLOAD_ERR_OK &&
                !empty($file['tmp_name'])
            ) {
                $uploadDir = "images/student/";

                // Créer le dossier s'il n'existe pas
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $extension = strtolower(
                    pathinfo($file['name'], PATHINFO_EXTENSION)
                );

                // Vérifier que c'est bien une image
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                if (in_array($extension, $allowedExtensions, true)) {

                    // Nom temporaire unique
                    $imageName = uniqid('student_', true) . '.' . $extension;

                    $targetFile = $uploadDir . $imageName;

                    if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
                        $imageName = null;
                    }
                }
            }

            // Vérifier si l'élève existe déjà
            $sqlCheck = "SELECT * 
                     FROM student_tb
                     WHERE fname=?
                     AND lname=?
                     AND sname=?
                     AND pob=?
                     AND dob=?";

            $stmtCheck = $this->con->prepare($sqlCheck);
            $stmtCheck->execute([
                $fname,
                $lname,
                $sname,
                $pob,
                $dob
            ]);

            $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($existing) {

                $student_id = $existing['id'];
                $matricule = $existing['matricule'];

            } else {

                $admissionYear = date("Y");
                $startYear = date("Y");       // ex: 2026
                $endYear = $startYear + 1;    // ex: 2027

                $yearCode = $startYear . substr($endYear, -2); // 202627

                $sqlCount = "SELECT COUNT(*) 
                        FROM student_tb
                        WHERE admission_year=?";

                $stmtCount = $this->con->prepare($sqlCount);
                $stmtCount->execute([$startYear]);

                $count = $stmtCount->fetchColumn() + 1;

                $matricule = $yearCode . str_pad($count, 3, "0", STR_PAD_LEFT);

                $sqlInsert = "INSERT INTO student_tb
            (
                matricule,
                fname,
                lname,
                sname,
                pob,
                dob,
                sex,
                phone,
                father,
                fatherprofession,
                mother,
                motherprofession,
                address,
                provschool,
                image,
                admission_year
            )
            VALUES
            (
                ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?
            )";

                $stmtInsert = $this->con->prepare($sqlInsert);

                $stmtInsert->execute([
                    $matricule,
                    $fname,
                    $lname,
                    $sname,
                    $pob,
                    $dob,
                    $sex,
                    $phone,
                    $father,
                    $fatherprofession,
                    $mother,
                    $motherprofession,
                    $address,
                    $provschool,
                    $imageName,
                    $admissionYear
                ]);

                $student_id = $this->con->lastInsertId();
            }

            return $student_id;

        } catch (Exception $e) {

            die("Erreur insertStudent: " . $e->getMessage());

        }
    }

    // Insérer inscription annuelle
    public function insertEnrollment($student_id, $class_id)
    {
        try {
            $sqlYear = "SELECT id FROM year_tb WHERE active=1";
            $stmtYear = $this->con->prepare($sqlYear);
            $stmtYear->execute();
            $year_id = $stmtYear->fetchColumn();

            $sqlEnroll = "INSERT INTO student_enrollment_tb (student_id,class_id,year_id,status)
                          VALUES (?,?,?, 'active')";
            $stmtEnroll = $this->con->prepare($sqlEnroll);
            $stmtEnroll->execute([$student_id, $class_id, $year_id]);
        } catch (Exception $e) {
            die("Erreur insertEnrollment: " . $e->getMessage());
        }
    }

    // Récupérer un élève par IDpublic 
    public function fetchOneById($student_id)
    {
        try {
            $sql = "
            SELECT 
                s.*,
                e.class_id,
                c.class,
                o.options,
                y.year
            FROM student_tb s
            JOIN student_enrollment_tb e ON s.id = e.student_id
            JOIN class_tb c ON e.class_id = c.id
            JOIN option_tb o ON c.option_id = o.id
            JOIN year_tb y ON e.year_id = y.id
            WHERE s.id = :id
            AND y.active = 1 AND e.status='active'
        ";
            $stm = $this->con->prepare($sql);
            $stm->bindParam(':id', $student_id, PDO::PARAM_INT);
            $stm->execute();
            return $stm->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erreur fetchOneById: " . $e->getMessage());
        }
    }
    public function fetchOneByIdfin($student_id)
    {
        try {
            $sql = "
            SELECT 
                s.*,
                e.class_id,
                c.class,
                o.id AS option_id,
                o.options,
                y.year
            FROM student_tb s
            JOIN student_enrollment_tb e ON s.id = e.student_id
            JOIN class_tb c ON e.class_id = c.id
            JOIN option_tb o ON c.option_id = o.id
            JOIN year_tb y ON e.year_id = y.id
            WHERE s.id = :id
            AND y.active = 1 AND e.status='active'
        ";
            $stm = $this->con->prepare($sql);
            $stm->bindParam(':id', $student_id, PDO::PARAM_INT);
            $stm->execute();
            return $stm->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erreur fetchOneById: " . $e->getMessage());
        }
    }
    public function fetchStudentByMatricule()
    {
        try {

            $sql = "SELECT 
                    s.id,
                    s.matricule,
                    s.fname,
                    s.lname,
                    s.sname,

                    c.class AS class_name,
                    o.options AS option_name,
                    y.year AS school_year

                FROM student_tb s

                JOIN student_enrollment_tb e 
                    ON s.id = e.student_id

                JOIN class_tb c 
                    ON e.class_id = c.id

                JOIN option_tb o 
                    ON c.option_id = o.id

                JOIN year_tb y 
                    ON e.year_id = y.id

                WHERE s.matricule = ?
                AND y.active = 1 AND e.status = 'active'

                LIMIT 1";

            $stm = $this->con->prepare($sql);
            $stm->execute([$this->matricule]);

            return $stm->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {

            return false;

        }
    }
        public function update()
    {
        try {
            $sql = "UPDATE student_tb SET
                        fname=?, lname=?, sname=?, pob=?, dob=?, sex=?, phone=?,
                        father=?, fatherprofession=?, mother=?, motherprofession=?,
                        address=?, provschool=?";
            $params = [
                $this->fname, $this->lname, $this->sname, $this->pob, $this->dob,
                $this->sex, $this->phone, $this->father, $this->fatherprofession,
                $this->mother, $this->motherprofession, $this->address, $this->provschool
            ];

            // ✅ Image : seulement si une nouvelle photo a été uploadée
            if (!empty($this->image)) {
                $sql .= ", image=?";
                $params[] = $this->image;
            }

            $sql .= " WHERE id=?";
            $params[] = $this->id;

            $stm = $this->con->prepare($sql);
            $stm->execute($params);
            return true;

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function changeClass($student_id, $new_class_id)
    {
        try {
            // Récupérer l'année active
            $sqlYear = "SELECT id FROM year_tb WHERE active=1";
            $stmtYear = $this->con->prepare($sqlYear);
            $stmtYear->execute();
            $year_id = $stmtYear->fetchColumn();

            // Marquer l'enregistrement actuel comme "inactive"
            $sqlUpdate = "UPDATE student_enrollment_tb 
                      SET status='inactive', changed_at=NOW() 
                      WHERE student_id=? AND year_id=? AND status='active'";
            $stmtUpdate = $this->con->prepare($sqlUpdate);
            $stmtUpdate->execute([$student_id, $year_id]);

            // Ajouter un nouvel enregistrement pour la nouvelle classe
            $sqlInsert = "INSERT INTO student_enrollment_tb (student_id, class_id, year_id, status, changed_at)
                      VALUES (?, ?, ?, 'active', NOW())";
            $stmtInsert = $this->con->prepare($sqlInsert);
            $stmtInsert->execute([$student_id, $new_class_id, $year_id]);

        } catch (Exception $e) {
            die("Erreur changeClass avec historique : " . $e->getMessage());
        }
    }
    public function getClassHistory($student_id)
    {
        try {
            $sql = "SELECT e.*, c.class, o.options, y.year
                FROM student_enrollment_tb e
                JOIN class_tb c ON e.class_id = c.id
                JOIN option_tb o ON c.option_id = o.id
                JOIN year_tb y ON e.year_id = y.id
                WHERE e.student_id=?
                ORDER BY e.changed_at DESC";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([$student_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erreur getClassHistory : " . $e->getMessage());
        }
    }
    public function deleteStudent($student_id)
    {
        try {
            // Supprimer toutes les inscriptions de l'élève
            $sqlEnroll = "DELETE FROM student_enrollment_tb WHERE student_id=?";
            $stmtEnroll = $this->con->prepare($sqlEnroll);
            $stmtEnroll->execute([$student_id]);

            // Supprimer l'élève
            $sqlStudent = "DELETE FROM student_tb WHERE id=?";
            $stmtStudent = $this->con->prepare($sqlStudent);
            $stmtStudent->execute([$student_id]);

            return true;

        } catch (Exception $e) {
            die("Erreur deleteStudent: " . $e->getMessage());
        }
    }
    public function studentsByClass()
    {
        $sql = "SELECT CONCAT(c.class,' - ',o.options) as class_option, COUNT(s.id) as total
FROM student_enrollment_tb e
JOIN student_tb s ON e.student_id = s.id
JOIN class_tb c ON e.class_id = c.id
JOIN option_tb o ON c.option_id = o.id
JOIN year_tb y ON e.year_id = y.id AND y.active=1
GROUP BY c.class, o.options
ORDER BY c.class";

        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function countStudents()
    {
        $sql = "SELECT COUNT(*) as total FROM student_tb";
        $stmt = $this->con->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function countActiveStudents()
    {
        $sql = "SELECT COUNT(DISTINCT e.student_id) as total
            FROM student_enrollment_tb e
            JOIN year_tb y ON e.year_id = y.id
            WHERE y.active = 1 AND status='active'";

        $stmt = $this->con->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    public function countActiveStudentsMale()
    {
        $sql = "SELECT COUNT(DISTINCT e.student_id) AS total
FROM student_enrollment_tb e
JOIN student_tb s ON e.student_id = s.id
JOIN year_tb y ON e.year_id = y.id
WHERE y.active = 1
  AND e.status = 'active'
  AND s.sex = 'M'";

        $stmt = $this->con->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    public function countActiveStudentsFemale()
    {
        $sql = "SELECT COUNT(DISTINCT e.student_id) AS total
FROM student_enrollment_tb e
JOIN student_tb s ON e.student_id = s.id
JOIN year_tb y ON e.year_id = y.id
WHERE y.active = 1
  AND e.status = 'active'
  AND s.sex = 'F'";

        $stmt = $this->con->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    public function studentsByYear()
    {
        try {

            $sql = "SELECT 
                y.year,
                COUNT(DISTINCT e.student_id) as total
                FROM student_enrollment_tb e
                JOIN year_tb y ON e.year_id = y.id
                GROUP BY y.year
                ORDER BY y.year";

            $stmt = $this->con->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur studentsByYear: " . $e->getMessage());
        }
    }
    public function studentsByClassGender()
    {
        try {

            $sql = "SELECT 
    CONCAT(c.class,' ',o.options) AS class_option,
    SUM(CASE WHEN s.sex='M' THEN 1 ELSE 0 END) AS boys,
    SUM(CASE WHEN s.sex='F' THEN 1 ELSE 0 END) AS girls
FROM student_enrollment_tb e
JOIN student_tb s ON e.student_id = s.id
JOIN class_tb c ON e.class_id = c.id
JOIN option_tb o ON c.option_id = o.id
WHERE e.year_id = (SELECT id FROM year_tb WHERE active=1 LIMIT 1)
GROUP BY c.class, o.options
ORDER BY c.class";

            $stmt = $this->con->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur studentsByClassGender: " . $e->getMessage());
        }
    }

    public function getStudentsForMixing()
    {
        try {

            $sql = "SELECT 
                    s.id,
                    s.fname,
                    s.lname,
                    s.sname,
                    c.class,
                    o.options
                FROM student_tb s
                JOIN student_enrollment_tb se ON se.student_id = s.id
                JOIN class_tb c ON c.id = se.class_id
                LEFT JOIN option_tb o ON o.id = c.option_id
                JOIN year_tb y ON y.id = se.year_id
                WHERE y.active = 1
                AND se.status = 'active'
                ORDER BY c.class, o.options, s.fname";

            $stmt = $this->con->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            return [];
        }
    }
    public function mixStudentsByRooms($rooms)
    {
        $students = $this->getStudentsForMixing();

        $mix = [];
        $roomIndex = 0;

        foreach ($students as $student) {

            $mix[$roomIndex][] = $student;

            $roomIndex++;

            if ($roomIndex >= $rooms) {
                $roomIndex = 0;
            }
        }

        return $mix;
    }

    public function assignRFID($student_id, $rfid)
    {

        // vérifier si carte existe déjà
        $check = $this->con->prepare("SELECT id FROM rfid_cards_tb WHERE rfid=:rfid");
        $check->execute([':rfid' => $rfid]);

        if ($check->fetch()) {
            return "exist";
        }

        // vérifier si élève a déjà une carte
        $check2 = $this->con->prepare("SELECT id FROM rfid_cards_tb WHERE student_id=:student_id");
        $check2->execute([':student_id' => $student_id]);

        if ($check2->fetch()) {
            // update
            $sql = "UPDATE rfid_cards_tb SET rfid=:rfid WHERE student_id=:student_id";
        } else {
            // insert
            $sql = "INSERT INTO rfid_cards_tb(student_id,rfid) VALUES(:student_id,:rfid)";
        }

        $stmt = $this->con->prepare($sql);
        $stmt->execute([
            ':student_id' => $student_id,
            ':rfid' => $rfid
        ]);

        return "success";
    }


    public function searchStudents($search)
    {
        $sql = "SELECT 
    s.id, 
    s.fname, 
    s.lname, 
    s.sname, 
    s.matricule, 
    s.image

FROM student_tb s

-- 🔥 lien avec inscription
JOIN student_enrollment_tb se 
    ON se.student_id = s.id

-- 🔥 année active
JOIN year_tb y 
    ON y.id = se.year_id

WHERE y.active = 1
AND se.status = 'active'

AND (
    s.fname LIKE :search 
    OR s.lname LIKE :search
    OR s.sname LIKE :search
    OR s.matricule LIKE :search
)

LIMIT 10";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([':search' => "%$search%"]);
        return $stmt->fetchAll();
    }
    public function fetchPaginated($limit, $offset)
    {
        try {

            $sql = "SELECT *
                FROM student_tb
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";

            $stmt = $this->con->prepare($sql);

            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {

            die("Erreur fetchPaginated: " . $e->getMessage());

        }
    }

    public function countsStudents()
    {
        try {

            $sql = "SELECT COUNT(*) as total FROM student_tb";

            $stmt = $this->con->query($sql);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result['total'];

        } catch (Exception $e) {

            die("Erreur countStudents: " . $e->getMessage());

        }
    }


}

class motifs
{
    private $id;
    private $name;
    private $description;
    private $is_active;

    protected $con;

    public function __construct(
        $id = 0,
        $name = "",
        $description = "",
        $is_active = "",

    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->is_active = $is_active;
        $this->con = Database::getConnection();
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setname($name)
    {
        $this->name = $name;
    }
    public function getname()
    {
        return $this->name;
    }
    public function setdescription($description)
    {
        $this->description = $description;
    }
    public function getdescription()
    {
        return $this->description;
    }
    public function setis_active($is_active)
    {
        $this->is_active = $is_active;
    }
    public function getis_active()
    {
        return $this->is_active;
    }
    public function insertData()
    {
        try {

            $stm = $this->con->prepare("INSERT INTO payment_motifs_tb(name,description) values(?,?)");
            $stm->execute([$this->name, $this->description]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function fetchAll()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM payment_motifs_tb ORDER BY id ASC");
            $stm->execute();
            return $stm->fetchAll();

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchAllActive()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM payment_motifs_tb WHERE is_active=1 ORDER BY id ASC");
            $stm->execute();
            return $stm->fetchAll();

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function fetchOne()
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM payment_motifs_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function update()
    {
        try {

            $stm = $this->con->prepare("UPDATE payment_motifs_tb SET name=?,description=? WHERE id=?");
            $stm->execute([$this->name, $this->description, $this->id]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function toggleMotif($id, $status)
    {
        try {

            $stm = $this->con->prepare("UPDATE payment_motifs_tb SET is_active=? WHERE id=?");
            $stm->execute([$status, $id]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function checkname($name)
    {
        try {
            $stm = $this->con->prepare("SELECT * FROM payment_motifs_tb WHERE name='$name'");
            $stm->execute();
            if ($stm->fetchColumn()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }

    }

}
class schoolfees
{
    private $id;
    private $year_id;
    private $motif_id;
    private $option_id;
    private $class_id;
    private $amount;
    private $is_active;

    protected $con;

    public function __construct(
        $id = 0,
        $year_id = "",
        $motif_id = "",
        $option_id = "",
        $class_id = "",
        $amount = "",
        $is_active = "",

    ) {
        $this->id = $id;
        $this->year_id = $year_id;
        $this->motif_id = $motif_id;
        $this->option_id = $option_id;
        $this->class_id = $class_id;
        $this->amount = $amount;
        $this->is_active = $is_active;
        $this->con = Database::getConnection();
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setyear_id($year_id)
    {
        $this->year_id = $year_id;
    }
    public function getyear_id()
    {
        return $this->year_id;
    }
    public function setmotif_id($motif_id)
    {
        $this->motif_id = $motif_id;
    }
    public function getmotif_id()
    {
        return $this->motif_id;
    }
    public function setoption_id($option_id)
    {
        $this->option_id = $option_id;
    }
    public function getoption_id()
    {
        return $this->option_id;
    }
    public function setclass_id($class_id)
    {
        $this->class_id = $class_id;
    }
    public function getclass_id()
    {
        return $this->class_id;
    }
    public function setamount($amount)
    {
        $this->amount = $amount;
    }
    public function getamount()
    {
        return $this->amount;
    }
    public function setis_active($is_active)
    {
        $this->is_active = $is_active;
    }
    public function getis_active()
    {
        return $this->is_active;
    }

    public function insertFees($year_id, $motif_id, $option_id, $class_id, $amount)
    {
        try {
            $sql = "INSERT INTO school_fees_tb (year_id,motif_id,option_id,class_id,amount)
                    VALUES (?,?,?,?,?)";

            $stmt = $this->con->prepare($sql);
            return $stmt->execute([$year_id, $motif_id, $option_id, $class_id, $amount]);

        } catch (Exception $e) {
            die("Erreur insertFees: " . $e->getMessage());
        }
    }


    // Voir tous les frais
    public function fetchAllFees()
    {
        try {

            $sql = "SELECT 
    f.id,
    f.is_active AS year_active,
    y.year AS school_year,
    m.name AS motif_name,

    CASE 
        WHEN c.class IS NULL THEN 'Toutes les classes'
        ELSE c.class
    END AS class_name,

    CASE
        WHEN o.options IS NOT NULL THEN o.options
        WHEN oc.options IS NOT NULL THEN oc.options
        ELSE 'Toutes les options'
    END AS option_name,

    f.amount,
    f.created_at

FROM school_fees_tb f

JOIN year_tb y 
    ON f.year_id = y.id

JOIN payment_motifs_tb m 
    ON f.motif_id = m.id

LEFT JOIN option_tb o 
    ON f.option_id = o.id

LEFT JOIN class_tb c 
    ON f.class_id = c.id

LEFT JOIN option_tb oc 
    ON c.option_id = oc.id

WHERE y.active = 1

ORDER BY y.year DESC, motif_name ASC";

            $stmt = $this->con->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur fetchAllFees: " . $e->getMessage());
        }
    }
    public function fetchAllActiveFees()
    {
        try {

            $sql = "SELECT DISTINCT
    m.id,
    m.name AS motif_name
FROM school_fees_tb f

JOIN payment_motifs_tb m 
    ON f.motif_id = m.id

JOIN year_tb y 
    ON f.year_id = y.id

WHERE f.is_active = 1
AND y.active = 1

ORDER BY m.name ASC";

            $stmt = $this->con->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur fetchAllFees: " . $e->getMessage());
        }
    }

    // Un seul frais
    public function fetchOneFees()
    {
        try {

            $sql = "SELECT 
    f.id,
    f.motif_id,
    f.option_id,
    f.class_id,
    y.year AS school_year,
    y.active AS year_active,
    m.name AS motif_name,

    CASE 
        WHEN c.class IS NULL THEN 'Toutes les classes'
        ELSE c.class
    END AS class_name,

    CASE
        WHEN o.options IS NOT NULL THEN o.options
        WHEN oc.options IS NOT NULL THEN oc.options
        ELSE 'Toutes les options'
    END AS option_name,

    f.amount,
    f.created_at

FROM school_fees_tb f

JOIN year_tb y 
    ON f.year_id = y.id

JOIN payment_motifs_tb m 
    ON f.motif_id = m.id

LEFT JOIN option_tb o 
    ON f.option_id = o.id

LEFT JOIN class_tb c 
    ON f.class_id = c.id

LEFT JOIN option_tb oc 
    ON c.option_id = oc.id

-- AJOUT ICI
WHERE f.id = ?
AND y.active = 1";

            $stmt = $this->con->prepare($sql);
            $stmt->execute([$this->id]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur fetchAllFees: " . $e->getMessage());
        }
    }

    // Modifier frais
    public function updateFees($id, $motif_id, $option_id, $class_id, $amount)
    {
        try {

            $sql = "UPDATE school_fees_tb 
                  SET  motif_id=?, option_id=?, class_id=?, amount=? WHERE id=?";

            $stmt = $this->con->prepare($sql);

            return $stmt->execute([$motif_id, $option_id, $class_id, $amount, $id]);

        } catch (Exception $e) {
            die("Erreur updateFees: " . $e->getMessage());
        }
    }
    public function togglefees($id, $status)
    {
        try {

            $stm = $this->con->prepare("UPDATE school_fees_tb SET is_active=? WHERE id=?");
            $stm->execute([$status, $id]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function checkfees($motif_id, $options_id, $class_id, $year_id)
    {
        try {
            $sql = "SELECT id FROM school_fees_tb
                    WHERE motif_id = ?
                      AND year_id = ?
                      AND " . ($options_id === null ? "option_id IS NULL" : "option_id = ?") . "
                      AND " . ($class_id === null ? "class_id IS NULL" : "class_id = ?");

            $params = [$motif_id, $year_id];
            if ($options_id !== null)
                $params[] = $options_id;
            if ($class_id !== null)
                $params[] = $class_id;

            $stm = $this->con->prepare($sql);
            $stm->execute($params);

            return (bool) $stm->fetchColumn();
        } catch (Exception $e) {
            return false;
        }
    }

    public function deletefees()
    {
        try {
            $stm = $this->con->prepare("DELETE FROM school_fees_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function getStudentFees($class_id, $option_id)
    {
        try {
            $sql = "SELECT 
                    sf.id,
                    sf.motif_id,
                    m.name,
                    sf.amount
                FROM school_fees_tb sf
                JOIN year_tb y ON sf.year_id = y.id AND y.active = 1
                LEFT JOIN payment_motifs_tb m ON m.id = sf.motif_id
                WHERE 
                    (sf.class_id = :class_id OR sf.class_id IS NULL)
                    AND (sf.option_id = :option_id OR sf.option_id IS NULL)
                ORDER BY m.name";

            $stm = $this->con->prepare($sql);
            $stm->execute([
                ':class_id' => $class_id,
                ':option_id' => $option_id
            ]);

            return $stm->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            echo $e->getMessage();
            return [];
        }
    }
    public function getTotalFees($class_id, $option_id)
    {
        try {
            $sql = "SELECT SUM(amount) AS total_fees
                FROM school_fees_tb sf
                JOIN year_tb y ON sf.year_id = y.id AND y.active = 1
                WHERE 
                    (sf.class_id = :class_id OR sf.class_id IS NULL)
                    AND (sf.option_id = :option_id OR sf.option_id IS NULL)
                    AND sf.is_active = 1";

            $stm = $this->con->prepare($sql);
            $stm->execute([
                ':class_id' => $class_id ?? 0,
                ':option_id' => $option_id ?? 0
            ]);

            $row = $stm->fetch(PDO::FETCH_ASSOC);
            return $row['total_fees'] ?? 0;

        } catch (Exception $e) {
            return 0;
        }
    }
    public function getStudentFeesStatus($student_id, $class_id, $option_id)
    {
        $sql = "SELECT
                sf.id,
                m.name,
                sf.amount AS total_fees,
                COALESCE(SUM(p.p_amount),0) AS total_paid,
                (sf.amount - COALESCE(SUM(p.p_amount),0)) AS reste
            FROM school_fees_tb sf
            JOIN year_tb y ON sf.year_id = y.id AND y.active = 1
            JOIN payment_motifs_tb m ON m.id = sf.motif_id
            LEFT JOIN payment_tb p
                ON p.fees_id = sf.id
                AND p.student_id = :student_id
            WHERE
                (sf.class_id = :class_id OR sf.class_id IS NULL)
                AND (sf.option_id = :option_id OR sf.option_id IS NULL)
                AND sf.is_active = 1
            GROUP BY sf.id, m.name, sf.amount";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([
            ':student_id' => $student_id,
            ':class_id' => $class_id,
            ':option_id' => $option_id
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
class payment
{
    private $id;
    private $student_id;
    private $fees_id;
    private $cashier_id;
    private $p_amount;
    private $reference;
    protected $con;

    public function __construct(
        $id = 0,
        $student_id = "",
        $fees_id = "",
        $cashier_id = "",
        $p_amount = "",
        $reference = "",

    ) {
        $this->id = $id;
        $this->student_id = $student_id;
        $this->fees_id = $fees_id;
        $this->cashier_id = $cashier_id;
        $this->p_amount = $p_amount;
        $this->reference = $reference;
        $this->con = Database::getConnection();
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setstudent_id($student_id)
    {
        $this->student_id = $student_id;
    }
    public function getstudent_id()
    {
        return $this->student_id;
    }
    public function setfees_id($fees_id)
    {
        $this->fees_id = $fees_id;
    }
    public function getfees_id()
    {
        return $this->fees_id;
    }
    public function setcashier_id($cashier_id)
    {
        $this->cashier_id = $cashier_id;
    }
    public function getcashier_id()
    {
        return $this->cashier_id;
    }
    public function setp_amount($p_amount)
    {
        $this->p_amount = $p_amount;
    }
    public function getp_amount()
    {
        return $this->p_amount;
    }
    public function setreference($reference)
    {
        $this->reference = $reference;
    }
    public function getreference()
    {
        return $this->reference;
    }

    public function insertFeesPay($student_id, $fees_id, $cashier_id, $p_amount, $reference, $year_id)
    {
        try {
            $sql = "INSERT INTO payment_tb (student_id,fees_id,cashier_id,p_amount,reference,year_id)
                    VALUES (?,?,?,?,?,?)";

            $stmt = $this->con->prepare($sql);
            $stmt->execute([$student_id, $fees_id, $cashier_id, $p_amount, $reference, $year_id]);
            return $this->con->lastInsertId();

        } catch (Exception $e) {
            die("Erreur insertFees: " . $e->getMessage());
        }
    }

    // Modifier frais

    public function deletefees()
    {
        try {
            $stm = $this->con->prepare("DELETE FROM school_fees_tb WHERE id=?");
            $stm->execute([$this->id]);
            return $stm->fetchAll();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }




    public function getStudentPaymentId($payment_id)
    {
        try {
            $sql = "SELECT 
                    p.id AS payment_id,
                    p.reference,
                    p.p_amount,
                    p.payment_date,
                    s.id as student_id,
                    s.fname,
                    s.lname,
                    s.sname,
                    c.class,
                    o.options,
                    pm.name,
                    u.user_sname AS cashier_sname,
                    u.user_lname AS cashier_lname
                FROM payment_tb p
                JOIN student_tb s ON s.id = p.student_id
               LEFT JOIN student_enrollment_tb se ON se.student_id = s.id AND se.year_id = (SELECT id FROM year_tb WHERE active=1 LIMIT 1)
                LEFT JOIN class_tb c ON c.id = se.class_id
                LEFT JOIN option_tb o ON o.id = c.option_id
                LEFT JOIN school_fees_tb f ON f.id = p.fees_id
                LEFT JOIN payment_motifs_tb pm ON pm.id = f.motif_id
                LEFT JOIN user_tb u ON u.id = p.cashier_id
                WHERE p.id = :id 
                LIMIT 1";

            $stmt = $this->con->prepare($sql);
            $stmt->execute([':id' => $payment_id]);

            return $stmt->fetch(PDO::FETCH_ASSOC); // un seul paiement
        } catch (Exception $e) {
            die("Erreur getStudentPaymentId: " . $e->getMessage());
        }
    }




    public function getStudentPayments($student_id)
    {

        $sql = "SELECT  
    p.id,     
    p.p_amount,     
    p.payment_date,     
    m.name AS motif_name,     
    p.reference,     
    p.fees_id 

FROM payment_tb p

JOIN school_fees_tb f 
    ON p.fees_id = f.id

JOIN year_tb y 
    ON f.year_id = y.id

LEFT JOIN payment_motifs_tb m 
    ON m.id = f.motif_id  

WHERE 
    p.student_id = ?
    AND y.active = 1

ORDER BY p.payment_date DESC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([$student_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }




    public function getTotalPaid($student_id)
    {
        try {

            $sql = "SELECT SUM(p.p_amount) AS total_paid
FROM payment_tb p

JOIN school_fees_tb f 
    ON p.fees_id = f.id


JOIN year_tb y 
    ON f.year_id = y.id

WHERE 
    p.student_id = ?
    AND y.active = 1 ";

            $stm = $this->con->prepare($sql);
            $stm->execute([$student_id]);

            $result = $stm->fetch(PDO::FETCH_ASSOC);

            return $result['total_paid'] ?? 0;

        } catch (Exception $e) {
            return 0;
        }
    }



    public function getAllPayments()
    {
        $sql = "
    SELECT 
    s.matricule,
    s.fname,
    s.lname,
    s.sname,
    c.class,
    o.options,
    m.name,
    p.p_amount,
    p.reference,
    p.payment_date,
    u.user_lname AS cashier
FROM payment_tb p

LEFT JOIN student_tb s ON s.id = p.student_id
LEFT JOIN school_fees_tb sf ON sf.id = p.fees_id


LEFT JOIN year_tb y ON y.id = sf.year_id

LEFT JOIN student_enrollment_tb se 
    ON se.student_id = s.id 
    AND se.year_id = y.id

LEFT JOIN class_tb c ON c.id = se.class_id
LEFT JOIN option_tb o ON o.id = sf.option_id
LEFT JOIN payment_motifs_tb m ON m.id = sf.motif_id
LEFT JOIN user_tb u ON u.id = p.cashier_id

WHERE y.active = 1
AND se.status = 'active'

ORDER BY p.payment_date DESC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }




    public function getPaymentsReport($year_id = null, $class_id = null, $option_id = null, $motif_id = null)
    {

        $where = ["1=1"];
        $params = [];

        if ($year_id) {
            $where[] = "sf.year_id=?";
            $params[] = $year_id;
        }
        if ($class_id) {
            $where[] = "se.class_id=?";
            $params[] = $class_id;
        }
        if ($option_id) {
            $where[] = "sf.option_id=?";
            $params[] = $option_id;
        }
        if ($motif_id) {
            $where[] = "sf.motif_id=?";
            $params[] = $motif_id;
        }

        $whereSQL = implode(" AND ", $where);

        $sql = "
SELECT
    s.fname,
    s.lname,
    c.class,
    o.options,
    m.name,
    p.p_amount,
    p.payment_date,
    u.user_lname AS cashier
FROM payment_tb p
LEFT JOIN student_tb s
    ON s.id = p.student_id
LEFT JOIN school_fees_tb sf
    ON sf.id = p.fees_id
LEFT JOIN student_enrollment_tb se
    ON se.student_id = s.id
    AND se.status = 'active'
    AND se.year_id = (
        SELECT id
        FROM year_tb
        WHERE active = 1
        LIMIT 1
    )
LEFT JOIN class_tb c
    ON c.id = se.class_id
LEFT JOIN option_tb o
    ON o.id = sf.option_id
LEFT JOIN payment_motifs_tb m
    ON m.id = sf.motif_id
LEFT JOIN user_tb u
    ON u.id = p.cashier_id
WHERE $whereSQL
ORDER BY p.payment_date DESC;
";

        $stmt = $this->con->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getEligibleStudents($percent)
    {
        $sql = "
    SELECT 
        s.id,
        s.matricule,
        s.fname,
        s.lname,
        s.sname,
        c.class,
        o.options,
        COALESCE(SUM(DISTINCT sf.amount), 0)    AS total_fees,
        COALESCE(SUM(DISTINCT p.p_amount), 0)   AS total_paid,
        CASE 
            WHEN COALESCE(SUM(DISTINCT sf.amount), 0) = 0 THEN 0
            ELSE ROUND(
                (COALESCE(SUM(DISTINCT p.p_amount), 0) / SUM(DISTINCT sf.amount)) * 100,
                2
            )
        END AS percentage

    FROM student_tb s

    -- Inscription active sur l'année active
    INNER JOIN student_enrollment_tb se
        ON  se.student_id = s.id
        AND se.status     = 'active'
        AND se.year_id    = (SELECT id FROM year_tb WHERE active = 1 LIMIT 1)

    -- Classe et option
    INNER JOIN class_tb  c ON c.id = se.class_id
    LEFT  JOIN option_tb o ON o.id = c.option_id

    -- Frais actifs qui s'appliquent à cet élève :
    --   frais de sa classe spécifique  OU frais globaux (class_id IS NULL)
    --   frais de son option spécifique OU frais globaux (option_id IS NULL)
    LEFT JOIN school_fees_tb sf
        ON  sf.year_id    = (SELECT id FROM year_tb WHERE active = 1 LIMIT 1)
        AND sf.is_active  = 1
        AND (sf.class_id  = se.class_id  OR sf.class_id  IS NULL)
        AND (sf.option_id = c.option_id  OR sf.option_id IS NULL)

    -- Paiements de l'élève pour chacun de ces frais
    LEFT JOIN payment_tb p
        ON  p.student_id = s.id
        AND p.fees_id    = sf.id
        AND p.year_id    = (SELECT id FROM year_tb WHERE active = 1 LIMIT 1)

    GROUP BY
        s.id, s.matricule, s.fname, s.lname, s.sname,
        c.class, o.options

    HAVING percentage >= :percent

    ORDER BY
        c.class   ASC,
        o.options ASC,
        s.fname   ASC
    ";

        $stmt = $this->con->prepare($sql);
        $stmt->bindParam(':percent', $percent, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getDailyReport($date, $class_id = null, $option_id = null, $motif_id = null)
    {
        $sql = "SELECT 
       s.fname, s.lname, s.sname, c.class, o.options,
           m.name, p.p_amount, p.payment_date, u.user_lname AS cashier
    FROM payment_tb p
    LEFT JOIN student_tb s ON s.id = p.student_id
    LEFT JOIN school_fees_tb sf ON sf.id = p.fees_id
    LEFT JOIN student_enrollment_tb se ON se.student_id = s.id AND se.year_id = sf.year_id
    LEFT JOIN class_tb c ON c.id = se.class_id
    LEFT JOIN option_tb o ON o.id = sf.option_id
    LEFT JOIN payment_motifs_tb m ON m.id = sf.motif_id
    LEFT JOIN user_tb u ON u.id = p.cashier_id
    WHERE DATE(p.payment_date) = :date
    ";

        if (!empty($class_id)) {
            $sql .= " AND se.class_id = :class_id ";
        }
        if (!empty($option_id)) {
            $sql .= " AND se.option_id = :option_id ";
        }
        if (!empty($motif_id)) {
            $sql .= " AND sf.motif_id = :motif_id ";
        }

        $sql .= " ORDER BY c.class, o.options, s.fname, s.lname ";

        $stmt = $this->con->prepare($sql);
        $stmt->bindParam(":date", $date);

        if (!empty($class_id)) {
            $stmt->bindParam(":class_id", $class_id);
        }
        if (!empty($option_id)) {
            $stmt->bindParam(":option_id", $option_id);
        }
        if (!empty($motif_id)) {
            $stmt->bindParam(":motif_id", $motif_id);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getTotalPaymentsByDate($date1, $date2)
    {
        try {

            $sql = "SELECT 
                    COALESCE(pm.name,'Inconnu') AS name,
                    SUM(p.p_amount) AS p_amount
                FROM payment_tb p
                LEFT JOIN school_fees_tb sf ON sf.id = p.fees_id
                LEFT JOIN payment_motifs_tb pm ON pm.id = sf.motif_id
                WHERE p.payment_date BETWEEN :date1 AND :date2
                GROUP BY pm.name
                ORDER BY pm.name";

            $stmt = $this->con->prepare($sql);

            $stmt->execute([
                ':date1' => $date1,
                ':date2' => $date2
            ]);

            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return is_array($data) ? $data : [];

        } catch (Exception $e) {

            die("Erreur getTotalPaymentsByDate: " . $e->getMessage());

        }
    }

    public function getPaymentsReportdater($date1, $date2)
    {
        try {

            $sql = "SELECT 
    s.fname, s.lname, s.sname, 
    c.class, o.options,
    pm.name AS payment_motif, 
    p.p_amount, 
    p.payment_date, 
    u.user_lname AS cashier
FROM payment_tb p
JOIN student_tb s ON s.id = p.student_id
LEFT JOIN school_fees_tb f ON f.id = p.fees_id
LEFT JOIN payment_motifs_tb pm ON pm.id = f.motif_id
LEFT JOIN student_enrollment_tb se 
    ON se.student_id = s.id 
    AND se.year_id = (SELECT id FROM year_tb WHERE active = 1 AND status='active')
LEFT JOIN class_tb c ON c.id = se.class_id
LEFT JOIN option_tb o ON o.id = c.option_id
JOIN user_tb u ON u.id = p.cashier_id
WHERE DATE(p.payment_date) BETWEEN :date1 AND :date2
ORDER BY p.payment_date ASC";


            $stmt = $this->con->prepare($sql);

            $stmt->execute([
                ':date1' => $date1,
                ':date2' => $date2
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur getPaymentsReport: " . $e->getMessage());
        }
    }

    public function todayPayments()
    {
        $sql = "SELECT IFNULL(SUM(p.p_amount), 0) AS total
            FROM payment_tb p
            JOIN year_tb y 
                ON p.year_id = y.id 
                AND y.active = 1
            WHERE DATE(p.payment_date) = CURDATE()";

        $stmt = $this->con->query($sql);
        return $stmt->fetchColumn();
    }

    public function monthlyPayments()
    {
        $sql = "SELECT 
    MONTH(p.payment_date) AS month,
    SUM(p.p_amount) AS total

FROM payment_tb p

JOIN school_fees_tb f 
    ON p.fees_id = f.id

JOIN year_tb y 
    ON f.year_id = y.id

WHERE y.active = 1

GROUP BY MONTH(p.payment_date)

ORDER BY month";

        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    public function paymentByClass()
    {
        $sql = "SELECT 
                CONCAT(c.class, ' - ', COALESCE(o.options,'Sans option')) AS class_option, 
                SUM(p.p_amount) AS total
            FROM payment_tb p
            JOIN student_enrollment_tb se 
                ON se.student_id = p.student_id
                AND se.year_id = p.year_id
                AND se.status = 'active'
            JOIN class_tb c ON se.class_id = c.id
            LEFT JOIN option_tb o ON c.option_id = o.id
            JOIN year_tb y ON p.year_id = y.id
            WHERE y.active = 1
            GROUP BY c.class, o.options
            HAVING total > 0
            ORDER BY total DESC";

        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function monthlyPaymentsTotal()
    {
        $sql = "SELECT
                DATE_FORMAT(p.payment_date,'%Y-%m') AS month,
                SUM(p.p_amount) AS total
            FROM payment_tb p
            JOIN year_tb y ON p.year_id = y.id
            WHERE y.active = 1
            GROUP BY month
            ORDER BY month";
        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
    public function getFinanceGlobal($date1, $date2)
    {
        try {

            $sql = "
        SELECT 
            pm.name AS motif,

            SUM(DISTINCT p.p_amount) AS total_payments,

            (
                SELECT COALESCE(SUM(e.eamount),0)
                FROM expense_tb e
                INNER JOIN school_fees_tb sf2 
                ON sf2.id = e.fees_id
                WHERE sf2.motif_id = pm.id
                AND e.edate BETWEEN :date1 AND :date2
            ) AS total_expenses

        FROM payment_motifs_tb pm

        LEFT JOIN school_fees_tb sf 
        ON sf.motif_id = pm.id

        LEFT JOIN payment_tb p 
        ON p.fees_id = sf.id
        AND p.payment_date BETWEEN :date1 AND :date2

        GROUP BY pm.id
        ORDER BY pm.name
        ";

            $stmt = $this->con->prepare($sql);

            $stmt->execute([
                ':date1' => $date1,
                ':date2' => $date2
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {

            die($e->getMessage());

        }
    }

    // Paiements totaux par année
    public function yearlyPaymentsTotal()
    {
        $sql = "SELECT 
                y.year AS year,
                IFNULL(SUM(p.p_amount), 0) AS total
            FROM year_tb y
            LEFT JOIN payment_tb p ON p.year_id = y.id
            GROUP BY y.year
            ORDER BY y.year";

        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function yearlyExpensesTotal()
    {
        $sql = "SELECT 
                y.year AS year,
                IFNULL(SUM(e.eamount), 0) AS total
            FROM year_tb y
            LEFT JOIN expense_tb e ON e.year_id = y.id AND e.approval = 'Approved'
            GROUP BY y.year
            ORDER BY y.year";

        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function yearlyFinance()
    {
        $sql = "SELECT 
                y.id,
                y.year,
                COALESCE(SUM(DISTINCT p.id * 0 + p.p_amount),0) AS payments,
                COALESCE(SUM(DISTINCT e.id * 0 + e.eamount),0) AS expenses
            FROM year_tb y
            LEFT JOIN payment_tb p ON p.year_id = y.id
            LEFT JOIN expense_tb e ON e.year_id = y.id AND e.approval='Approved'
            GROUP BY y.id
            ORDER BY y.year";

        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
class expensemotif
{
    private $id;
    private $motif;
    protected $con;

    public function __construct(
        $id = 0,
        $motif = ""
    ) {
        $this->id = $id;
        $this->motif = $motif;
        $this->con = Database::getConnection();
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setMotif($motif)
    {
        $this->motif = $motif;
    }

    public function getMotif()
    {
        return $this->motif;
    }

    public function addExpenseMotif($motif)
    {
        try {
            $sql = "INSERT INTO expense_motifs_tb (motif) 
                    VALUES (:motif)";
            $stmt = $this->con->prepare($sql);
            return $stmt->execute([
                ':motif' => $motif
            ]);
        } catch (Exception $e) {
            die("Erreur addExpenseMotif: " . $e->getMessage());
        }
    }

    public function getExpenseMotifs()
    {
        try {
            $sql = "SELECT id, motif, is_active, date FROM expense_motifs_tb";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erreur getExpenseMotifs: " . $e->getMessage());
        }
    }
    public function getExpenseActiveMotifs()
    {
        try {
            $sql = "SELECT * FROM expense_motifs_tb WHERE is_active ='active'";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erreur getExpenseMotifs: " . $e->getMessage());
        }
    }

    public function deleteExpenseMotif($id)
    {
        try {
            $sql = "DELETE FROM expense_motifs_tb WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            return $stmt->execute([
                ':id' => $id
            ]);
        } catch (Exception $e) {
            die("Erreur deleteExpenseMotif: " . $e->getMessage());
        }
    }
    public function toggleMotif($id, $status)
    {
        try {

            $stm = $this->con->prepare("UPDATE expense_motifs_tb SET is_active=? WHERE id=?");
            $stm->execute([$status, $id]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
}

class expense
{
    private $id;
    private $fees_id;
    private $motif_id;
    private $eamount;
    private $created_by;
    protected $con;

    public function __construct(
        $id = 0,
        $fees_id = "",
        $motif_id = "",
        $eamount = "",
        $created_by = ""
    ) {
        $this->id = $id;
        $this->fees_id = $fees_id;
        $this->motif_id = $motif_id;
        $this->eamount = $eamount;
        $this->created_by = $created_by;
        $this->con = Database::getConnection();
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setFees_id($fees_id)
    {
        $this->fees_id = $fees_id;
    }

    public function getFees_id()
    {
        return $this->fees_id;
    }

    public function setMotif_id($motif_id)
    {
        $this->motif_id = $motif_id;
    }

    public function getMotif_id()
    {
        return $this->motif_id;
    }

    public function setEamount($eamount)
    {
        $this->eamount = $eamount;
    }

    public function getEamount()
    {
        return $this->eamount;
    }

    public function setCreated_by($created_by)
    {
        $this->created_by = $created_by;
    }

    public function getCreated_by()
    {
        return $this->created_by;
    }

    public function insertExpense($description, $fees_id, $motif_id, $eamount, $created_by, $year_id)
    {
        try {
            $sql = "INSERT INTO expense_tb 
                (description, fees_id, motif_id, eamount, created_by, year_id) 
                VALUES (:description, :fees_id, :motif_id, :eamount, :created_by, :year_id)";

            $stmt = $this->con->prepare($sql);
            $stmt->execute([
                ':description' => $description,
                ':fees_id' => $fees_id,
                ':motif_id' => $motif_id,
                ':eamount' => $eamount,
                ':created_by' => $created_by,
                ':year_id' => $year_id
            ]);

            return true;

        } catch (PDOException $e) {
            return false;
        }
    }
    public function getExpenses()
    {
        try {

            $sql = "SELECT 
                e.id,
                e.description,
                e.eamount,
                e.edate,
                e.approval,
                pm.name AS fee_desc,
                em.motif AS expense_motif,
                u.user_lname AS created_by

            FROM expense_tb e

            JOIN year_tb y ON y.id = e.year_id

            JOIN payment_motifs_tb pm 
                ON pm.id = e.fees_id

            JOIN expense_motifs_tb em 
                ON em.id = e.motif_id

            JOIN user_tb u 
                ON u.id = e.created_by

            WHERE y.active = 1

            ORDER BY e.edate DESC";

            $stmt = $this->con->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {

            die("Erreur getExpenses : " . $e->getMessage());

        }
    }
    public function approveExpense($id, $status, )
    {
        // status = 'Approved' ou 'Rejected'
        $sql = "UPDATE expense_tb 
            SET approval = :status, approved_at = NOW()
            WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }
    public function getExpensesReport($class_id = null, $option_id = null, $motif_id = null, $start_date = null, $end_date = null)
    {
        try {
            $sql = "SELECT 
                    e.id,
                    e.eamount,
                    e.edate,
                    e.approval,
                    f.id AS fees_id,
                    pm.name AS fee_desc,
                    em.motif AS expense_motif,
                    u.user_lname AS created_by,
                    c.class,
                    o.options
                FROM expense_tb e
                JOIN school_fees_tb f ON f.id = e.fees_id
                JOIN payment_motifs_tb pm ON pm.id = f.motif_id
                JOIN expense_motifs_tb em ON em.id = e.motif_id
                JOIN user_tb u ON u.id = e.created_by
                JOIN class_tb c ON c.id = f.class_id
                LEFT JOIN option_tb o ON o.id = f.option_id
                WHERE 1=1 ";

            $params = [];

            if ($class_id) {
                $sql .= " AND c.id = :class_id ";
                $params[':class_id'] = $class_id;
            }

            if ($option_id) {
                $sql .= " AND o.id = :option_id ";
                $params[':option_id'] = $option_id;
            }

            if ($motif_id) {
                $sql .= " AND em.id = :motif_id ";
                $params[':motif_id'] = $motif_id;
            }

            if ($start_date) {
                $sql .= " AND e.edate >= :start_date ";
                $params[':start_date'] = $start_date . " 00:00:00";
            }

            if ($end_date) {
                $sql .= " AND e.edate <= :end_date ";
                $params[':end_date'] = $end_date . " 23:59:59";
            }

            $sql .= " ORDER BY c.class, o.options, e.edate ASC";

            $stmt = $this->con->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur getExpensesReport: " . $e->getMessage());
        }
    }
    public function getTotalExpensesByDate($date1, $date2)
    {
        try {

            $sql = "SELECT SUM(e.eamount) AS total
                FROM expense_tb e
                WHERE DATE(e.edate) BETWEEN :date1 AND :date2
                AND e.approval='approved'";

            $stmt = $this->con->prepare($sql);

            $stmt->execute([
                ':date1' => $date1,
                ':date2' => $date2
            ]);

            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur getTotalExpensesByDate: " . $e->getMessage());
        }
    }
    public function getExpensesReportByDate($date1, $date2)
    {

        $sql = "SELECT 
            e.description,
            e.eamount,
            e.edate,
            em.motif AS expense_motif,
            u.user_lname AS cashier

            FROM expense_tb e

            JOIN expense_motifs_tb em 
            ON em.id = e.motif_id

            JOIN user_tb u 
            ON u.id = e.created_by

            WHERE DATE(e.edate) BETWEEN ? AND ? AND approval ='Approved'

            ORDER BY e.edate ASC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([$date1, $date2]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function todayExpenses()
    {
        $sql = "SELECT IFNULL(SUM(eamount),0) 
            FROM expense_tb e
            JOIN year_tb y ON e.year_id= y.id
            WHERE DATE(edate) = CURDATE() AND approval='Approved' AND y.active=1";


        $stmt = $this->con->query($sql);
        return $stmt->fetchColumn();
    }

    public function monthlyExpenses()
    {
        $sql = "SELECT 
    MONTH(e.edate) AS month,
    SUM(e.eamount) AS total

FROM expense_tb e

JOIN year_tb y 
    ON e.year_id = y.id

WHERE 
    y.active = 1
    AND e.approval = 'Approved'

GROUP BY MONTH(e.edate)

ORDER BY month";

        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function monthlyExpensesTotal()
    {
        $sql = "SELECT 
    DATE_FORMAT(e.edate,'%Y-%m') AS month,
    SUM(e.eamount) AS total

FROM expense_tb e

JOIN year_tb y 
    ON e.year_id = y.id

WHERE 
    y.active = 1
    AND e.approval = 'Approved'

GROUP BY month

ORDER BY month";

        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getExpensesWithPaymentMotif($date1, $date2)
    {
        $sql = "SELECT e.eamount, e.description, e.edate, 
                   em.motif AS expense_motif, 
                   pm.name AS payment_motif_name
            FROM expense_tb e
            LEFT JOIN payment_motifs_tb pm ON e.fees_id = pm.id
            LEFT JOIN expense_motifs_tb em ON e.motif_id = em.id
            WHERE e.edate BETWEEN :date1 AND :date2 AND approval='Approved'
            ORDER BY pm.name, em.motif";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([':date1' => $date1, ':date2' => $date2]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function yearlyExpensesTotal()
    {
        $sql = "SELECT 
                y.year AS year,
                SUM(e.eamount) AS total
            FROM expense_tb e
            JOIN year_tb y ON e.year_id = y.id
            WHERE e.approval = 'Approved'
            GROUP BY y.year
            ORDER BY y.year";
        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countPendingExpenses()
    {
        $sql = "SELECT COUNT(*) as total 
            FROM expense_tb 
            WHERE approval = 'Pending' OR approval IS NULL";

        $stmt = $this->con->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) $row['total'];
    }



}


class User
{
    // Mot de passe par défaut utilisé lors de la création d'un compte ou d'une restauration
    const DEFAULT_PASSWORD = 'user1234';

    private $id;
    private $username;
    private $user_fname;
    private $user_lname;
    private $user_sname;
    private $fonction;
    private $pwd;
    private $phone;
    private $image;
    private $active;
    private $force_password_change; // ✅ AJOUT
    protected $con;

    public function __construct(
        $id = 0,
        $username = "",
        $user_fname = "",
        $user_lname = "",
        $user_sname = "",
        $fonction = "",
        $pwd = "",
        $phone = "",
        $image = "",
        $active = "active",
        $force_password_change = 1 // ✅ AJOUT — par défaut, un nouveau compte doit changer son mdp
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->user_fname = $user_fname;
        $this->user_lname = $user_lname;
        $this->user_sname = $user_sname;
        $this->fonction = $fonction;
        $this->pwd = $pwd;
        $this->phone = $phone;
        $this->image = $image;
        $this->active = $active;
        $this->force_password_change = $force_password_change;
        $this->con = Database::getConnection();
    }

    // Getters & Setters
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }

    public function setUsername($username)
    {
        $this->username = $username;
    }
    public function getUsername()
    {
        return $this->username;
    }

    public function setUserFname($fname)
    {
        $this->user_fname = $fname;
    }
    public function getUserFname()
    {
        return $this->user_fname;
    }

    public function setUserLname($lname)
    {
        $this->user_lname = $lname;
    }
    public function getUserLname()
    {
        return $this->user_lname;
    }

    public function setUserSname($sname)
    {
        $this->user_sname = $sname;
    }
    public function getUserSname()
    {
        return $this->user_sname;
    }

    public function setFonction($fonction)
    {
        $this->fonction = $fonction;
    }
    public function getFonction()
    {
        return $this->fonction;
    }

    public function setPwd($pwd)
    {
        $this->pwd = password_hash($pwd, PASSWORD_DEFAULT);
    }
    public function getPwd()
    {
        return $this->pwd;
    }

    public function setPhone($phone)
    {
        $this->phone = $phone;
    }
    public function getPhone()
    {
        return $this->phone;
    }

    public function setImage($image)
    {
        $this->image = $image;
    }
    public function getImage()
    {
        return $this->image;
    }

    public function setActive($active)
    {
        $this->active = $active;
    }
    public function getActive()
    {
        return $this->active;
    }

    //  AJOUT — getter/setter pour force_password_change
    public function setForcePasswordChange($value)
    {
        $this->force_password_change = $value ? 1 : 0;
    }
    public function getForcePasswordChange()
    {
        return $this->force_password_change;
    }

    // Ajouter un utilisateur
    public function addUser()
    {
        try {
            // ✅ CORRECTION : ajout de force_password_change à l'insertion
            // Un nouvel utilisateur doit obligatoirement changer son mot de passe
            // par défaut (user1234) à sa première connexion.
            $sql = "INSERT INTO user_tb 
                    (username, user_fname, user_lname, user_sname, fonction, pwd, phone, image, force_password_change)
                    VALUES (:username, :user_fname, :user_lname, :user_sname, :fonction, :pwd, :phone, :image, 1)";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([
                ':username' => $this->username,
                ':user_fname' => $this->user_fname,
                ':user_lname' => $this->user_lname,
                ':user_sname' => $this->user_sname,
                ':fonction' => $this->fonction,
                ':pwd' => $this->pwd,
                ':phone' => $this->phone,
                ':image' => $this->image
            ]);
            return $this->con->lastInsertId();
        } catch (Exception $e) {
            die("Erreur addUser:" . $e->getMessage());
        }
    }

       // Modifier un utilisateur
    public function updateUser()
    {
        try {
            $fields = "user_fname=:user_fname, user_lname=:user_lname, user_sname=:user_sname,
                        phone=:phone";
            $params = [
                ':user_fname' => $this->user_fname,
                ':user_lname' => $this->user_lname,
                ':user_sname' => $this->user_sname,
                ':phone' => $this->phone,
                ':id' => $this->id
            ];

            // ✅ Image : mise à jour seulement si une nouvelle photo a été uploadée
            if (!empty($this->image)) {
                $fields .= ", image=:image";
                $params[':image'] = $this->image;
            }

            $sql = "UPDATE user_tb SET $fields WHERE id=:id";
            $stmt = $this->con->prepare($sql);
            return $stmt->execute($params);
        } catch (Exception $e) {
            die("Erreur updateUser: " . $e->getMessage());
        }
    }

    // Lister tous les utilisateurs
    public function getAllUsers()
    {
        try {
            $stmt = $this->con->query("SELECT * FROM user_tb ORDER BY created_at DESC");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            die("Erreur getAllUsers: " . $e->getMessage());
        }
    }

    // Récupérer un utilisateur par ID
    public function getUserById($id)
    {
        try {
            $stmt = $this->con->prepare("SELECT * FROM user_tb WHERE id=:id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            die("Erreur getUserById: " . $e->getMessage());
        }
    }

    // Authentification
    // (SELECT * inclut désormais force_password_change automatiquement
    //  une fois la colonne ajoutée à user_tb)
    public function login($username, $pwd)
    {
        try {
            $stmt = $this->con->prepare("SELECT * FROM user_tb WHERE username=:username AND active='1'");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();
            if ($user && password_verify($pwd, $user['pwd'])) {
                return $user;
            }
            return false;
        } catch (Exception $e) {
            die("Erreur login: " . $e->getMessage());
        }
    }

    // CORRECTION : suppression de la virgule traînante (style)
    public function toggleUser($id, $status)
    {
        // status = 'Approved' ou 'Rejected'
        $sql = "UPDATE user_tb 
            SET active = :status
            WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }

    // ✅ CORRECTION CRITIQUE :
    // - le mot de passe par défaut était stocké EN CLAIR (faille de sécurité)
    // - on hash désormais le mot de passe par défaut
    // - on force le changement de mot de passe à la prochaine connexion
    public function restaurePass($id)
    {
        $hashed = password_hash(self::DEFAULT_PASSWORD, PASSWORD_DEFAULT);

        $sql = "UPDATE user_tb 
            SET pwd = :pwd,
                force_password_change = 1
            WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([
            ':pwd' => $hashed,
            ':id' => $id
        ]);
    }

    // CORRECTION CRITIQUE :
    // - le nouveau mot de passe était stocké EN CLAIR (faille de sécurité)
    // - on hash désormais le nouveau mot de passe
    // - on lève le flag force_password_change après un changement réussi
    public function changePass($id, $pwd)
    {
        $hashed = password_hash($pwd, PASSWORD_DEFAULT);

        $sql = "UPDATE user_tb 
            SET pwd = :pwd,
                force_password_change = 0
            WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([
            ':pwd' => $hashed,
            ':id' => $id
        ]);
    }

    public function checkPassword($pwd, $id)
    {
        try {

            $stm = $this->con->prepare("SELECT pwd FROM user_tb WHERE id = :id");
            $stm->execute([
                ':id' => $id
            ]);

            $user = $stm->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($pwd, $user['pwd'])) {
                return true;
            } else {
                return false;
            }

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    // AJOUT — vérifie en base si l'utilisateur doit changer son mot de passe
    // (utile en complément de la session, par ex. dans permission.php)
    public function mustChangePassword($id)
    {
        try {
            $stmt = $this->con->prepare("SELECT force_password_change FROM user_tb WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return (bool) $stmt->fetchColumn();
        } catch (Exception $e) {
            die("Erreur mustChangePassword: " . $e->getMessage());
        }
    }

    public function addUserSession($user_id, $ip)
    {
        try {

            // Fermer toutes les anciennes sessions
            $sql = "UPDATE user_session_tb
                    SET logout_time = NOW()
                    WHERE user_id = :user_id
                    AND logout_time IS NULL";

            $stm = $this->con->prepare($sql);
            $stm->execute([
                ':user_id' => $user_id
            ]);

            // Créer la nouvelle session
            $sql = "INSERT INTO user_session_tb
                    (user_id, login_time, ip_address, last_activity)
                    VALUES (:user_id, NOW(), :ip, NOW())";

            $stm = $this->con->prepare($sql);
            $stm->execute([
                ':user_id' => $user_id,
                ':ip' => $ip
            ]);

            return $this->con->lastInsertId();

        } catch (Exception $e) {
            die("Erreur addUserSession : " . $e->getMessage());
        }
    }

    // NOTE : méthode quasi-identique à login(), mais avec un filtre
    // actif différent ("active = 'active'" au lieu de "active = '1'").
    // Conservée pour compatibilité, mais alignée sur le même filtre que login()
    // pour éviter une incohérence si la colonne 'active' contient '0'/'1'.
    public function loginUser($username, $password)
    {
        try {
            $sql = "SELECT * FROM user_tb WHERE username = :username AND active = '1'";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([':username' => $username]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['pwd'])) {
                return $user;
            } else {
                return false;
            }

        } catch (Exception $e) {
            die("Erreur loginUser: " . $e->getMessage());
        }
    }

    public function logoutUserSession($id)
    {
        try {

            $sql = "UPDATE user_session_tb 
                SET logout_time = NOW()
                WHERE id = :id";

            $stm = $this->con->prepare($sql);
            return $stm->execute([
                ':id' => $id
            ]);

        } catch (Exception $e) {
            die("Erreur logoutUserSession: " . $e->getMessage());
        }
    }

    public function isUserLoggedIn($user_id)
    {
        $sql = "
            SELECT COUNT(*)
            FROM user_session_tb
            WHERE user_id = :user_id
            AND logout_time IS NULL
            AND last_activity > DATE_SUB(NOW(), INTERVAL 120 MINUTE)
        ";

        $stm = $this->con->prepare($sql);
        $stm->execute([
            ':user_id' => $user_id
        ]);

        return $stm->fetchColumn() > 0;
    }

    public function updateLastActivity($session_id)
    {
        try {

            $sql = "UPDATE user_session_tb
                    SET last_activity = NOW()
                    WHERE id = :session_id";

            $stm = $this->con->prepare($sql);

            return $stm->execute([
                ':session_id' => $session_id
            ]);

        } catch (Exception $e) {
            die("Erreur updateLastActivity : " . $e->getMessage());
        }
    }

    public function checkCurrentSession($session_id)
    {
        try {

            $sql = "SELECT id
                    FROM user_session_tb
                    WHERE id = :session_id
                    AND logout_time IS NULL
                    AND last_activity > DATE_SUB(NOW(), INTERVAL 120 MINUTE)";

            $stm = $this->con->prepare($sql);
            $stm->execute([
                ':session_id' => $session_id
            ]);

            return $stm->fetch();

        } catch (Exception $e) {
            die("Erreur checkCurrentSession : " . $e->getMessage());
        }
    }

    public function getOnlineUsers()
    {
        try {

            $sql = "SELECT user_id 
                FROM user_session_tb
                WHERE logout_time IS NULL";

            $stm = $this->con->prepare($sql);
            $stm->execute();

            return $stm->fetchAll(PDO::FETCH_COLUMN);

        } catch (Exception $e) {
            die("Erreur getOnlineUsers: " . $e->getMessage());
        }
    }

    public function getUserSessions()
    {
        try {
            $sql = "SELECT 
                    u.id AS user_id,    
                    u.user_fname,
                    u.user_lname,
                    u.user_sname,
                    u.username,
                    s.ip_address,
                    s.login_time,
                    s.logout_time
                FROM user_session_tb s
                JOIN user_tb u 
                ON u.id = s.user_id
                ORDER BY s.login_time DESC";

            $stm = $this->con->prepare($sql);
            $stm->execute();

            return $stm->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur getUserSessions: " . $e->getMessage());
        }
    }

    public function countOnlineUsers()
    {
        $sql = "SELECT COUNT(DISTINCT user_id) 
            FROM user_session_tb 
            WHERE logout_time IS NULL";
        $stmt = $this->con->query($sql);
        return $stmt->fetchColumn();
    }

    public function countUsers()
    {
        $sql = "SELECT COUNT(*) FROM user_tb WHERE active=1";
        $stmt = $this->con->query($sql);
        return $stmt->fetchColumn();
    }
}

class library
{
    private $id;
    private $title;
    private $author;
    private $quantity;
    private $available;
    private $create_at;
    private $shelf;
    protected $con;

    public function __construct(
        $id = 0,
        $title = "",
        $author = "",
        $quantity = "",
        $shelf = "",
        $available = "",

    ) {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->quantity = $quantity;
        $this->shelf = $shelf;
        $this->available = $available;
        $this->con = Database::getConnection();
    }

    // Getters & Setters
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }

    public function settitle($title)
    {
        $this->title = $title;
    }
    public function gettitle()
    {
        return $this->title;
    }


    public function setauthor($author)
    {
        $this->author = $author;
    }
    public function getauthor()
    {
        return $this->author;
    }

    public function setquantity($quantity)
    {
        $this->quantity = $quantity;
    }
    public function getquantity()
    {
        return $this->quantity;
    }

    public function setshelf($shelf)
    {
        $this->shelf = $shelf;
    }
    public function getshelf()
    {
        return $this->shelf;
    }

    public function setavailable($available)
    {
        $this->available = $available;
    }
    public function getavailable()
    {
        return $this->available;
    }

    public function addBook($title, $author, $shelf, $quantity)
    {

        $sql = "INSERT INTO books_tb(title,author,shelf,quantity,available)
            VALUES(:title,:author,:shelf,:quantity,:quantity)";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':shelf' => $shelf,
            ':quantity' => $quantity
        ]);
    }
    public function getBooks()
    {

        $sql = "SELECT * FROM books_tb ORDER BY title";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getBook($id)
    {

        $sql = "SELECT * FROM books_tb WHERE id=:id";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function borrowBook($student_id, $book_id, $year_id)
    {
        try {
            // Début de transaction
            $this->con->beginTransaction();

            $sql = "SELECT COUNT(*) as total
                FROM borrow_tb
                WHERE student_id = :student_id
                  AND status = 'borrowed'";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([':student_id' => $student_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result['total'] >= 1) {
                $this->con->rollBack();
                return "limit"; // limite atteinte
            }

            $sql2 = "SELECT available
                 FROM books_tb
                 WHERE id = :book_id";
            $stmt2 = $this->con->prepare($sql2);
            $stmt2->execute([':book_id' => $book_id]);
            $book = $stmt2->fetch(PDO::FETCH_ASSOC);

            if (!$book || (int) $book['available'] <= 0) {
                $this->con->rollBack();
                return "not_available"; // livre non disponible
            }

            $yearObj = new schoolyear();
            $year = $yearObj->fetchActive();

            if (!$year) {
                $this->con->rollBack();
                die("Erreur : aucune année active trouvée !");
            }

            $year_id = $year[0]['id'];

            $sql3 = "INSERT INTO borrow_tb
                 (student_id, book_id, borrow_date, due_date, status, year_id)
                 VALUES
                 (:student_id, :book_id, NOW(), DATE_ADD(NOW(), INTERVAL 5 DAY), 'borrowed', :year_id)";
            $stmt3 = $this->con->prepare($sql3);
            if (
                !$stmt3->execute([
                    ':student_id' => $student_id,
                    ':book_id' => $book_id,
                    ':year_id' => $year_id
                ])
            ) {
                $this->con->rollBack();
                die("Erreur insertion borrow_tb : " . implode(", ", $stmt3->errorInfo()));
            }

            $sql4 = "UPDATE books_tb
                 SET available = available - 1
                 WHERE id = :book_id";
            $stmt4 = $this->con->prepare($sql4);
            if (!$stmt4->execute([':book_id' => $book_id])) {
                $this->con->rollBack();
                die("Erreur mise à jour stock : " . implode(", ", $stmt4->errorInfo()));
            }

            $this->con->commit();
            return "success";

        } catch (PDOException $e) {
            $this->con->rollBack();
            die("Erreur PDO : " . $e->getMessage());
        }
    }
    public function returnBook($borrow_id, $book_id)
    {

        $sql = "UPDATE borrow_tb 
          SET status='returned', return_date=NOW()
          WHERE id=:id";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([':id' => $borrow_id]);

        // augmenter disponible
        $sql2 = "UPDATE books_tb 
           SET available=available+1 
           WHERE id=:id";

        $stmt2 = $this->con->prepare($sql2);
        $stmt2->execute([':id' => $book_id]);
    }

    public function getBorrowedBooks()
    {
        $sql = "SELECT 
                b.id,
                b.book_id,
                s.matricule,
                b.student_id,
                s.fname,
                s.lname,
                s.sname,
                bk.title,
                b.borrow_date,
                b.return_date,
                b.status,
                CONCAT(c.class, ' - ', COALESCE(o.options,'Sans option')) AS class_option
            FROM borrow_tb b
            JOIN student_tb s ON s.id = b.student_id
            JOIN books_tb bk ON bk.id = b.book_id
            LEFT JOIN class_tb c ON c.id = (
                SELECT se.class_id 
                FROM student_enrollment_tb se
                WHERE se.student_id = s.id 
                  AND se.status = 'active' 
                  AND se.year_id = b.year_id
                LIMIT 1
            )
            LEFT JOIN option_tb o ON o.id = c.option_id
            WHERE b.year_id = (SELECT id FROM year_tb WHERE active = 1 LIMIT 1)
            ORDER BY b.status ASC, b.borrow_date DESC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteBook($id)
    {

        $sql = "DELETE FROM books_tb WHERE id=:id";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

    public function getLibraryStats()
    {
        $sql = "SELECT 
                bk.title,
                COUNT(b.id) AS total_borrow
            FROM borrow_tb b
            JOIN books_tb bk ON bk.id = b.book_id
            WHERE b.year_id = (SELECT id FROM year_tb WHERE active = 1 LIMIT 1)
            GROUP BY b.book_id
            ORDER BY total_borrow DESC
            LIMIT 5";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getLateBooks()
    {
        $sql = "SELECT 
                b.id,
                s.matricule,
                s.fname,
                s.lname,
                s.sname,
                CONCAT(c.class, ' - ',o.options) AS class_option,
                bk.title,
                b.borrow_date,
                b.due_date,
                bk.id as book_id
            FROM borrow_tb b
            JOIN student_tb s ON s.id = b.student_id
            JOIN student_enrollment_tb se 
                ON se.student_id = s.id
                AND se.year_id = (SELECT id FROM year_tb WHERE active = 1 LIMIT 1)
                AND se.status = 'active'
            JOIN class_tb c ON se.class_id = c.id
            LEFT JOIN option_tb o ON c.option_id = o.id
            JOIN books_tb bk ON bk.id = b.book_id
            WHERE b.status = 'borrowed'
            AND b.due_date < CURDATE()
            ORDER BY b.due_date ASC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function monthlyBorrowedAndLate()
    {
        $yearObj = new schoolyear();
        $year = $yearObj->getActiveYear();
        $year_id = $year['id'];

        $sql = "SELECT 
                DATE_FORMAT(b.borrow_date, '%Y-%m') AS month,
                COUNT(*) AS borrowed,
                SUM(
                    CASE 
                        WHEN b.due_date < NOW() 
                             AND b.return_date IS NULL 
                        THEN 1 
                        ELSE 0 
                    END
                ) AS late
            FROM borrow_tb b
            WHERE b.year_id = :year_id
            GROUP BY month";

        $stmt = $this->con->prepare($sql);
        $stmt->execute(['year_id' => $year_id]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 🔹 transformer en tableau clé => valeur
        $map = [];
        foreach ($data as $row) {
            $map[$row['month']] = [
                'borrowed' => (int) $row['borrowed'],
                'late' => (int) $row['late']
            ];
        }

        // générer tous les mois
        $months = [];
        $borrowedTotals = [];
        $lateTotals = [];

        $start = new DateTime($year['start_date']);
        $end = new DateTime($year['end_date']);
        $end->modify('+1 month');

        while ($start < $end) {
            $m = $start->format('Y-m');

            $months[] = $m;
            $borrowedTotals[] = $map[$m]['borrowed'] ?? 0;
            $lateTotals[] = $map[$m]['late'] ?? 0;

            $start->modify('+1 month');
        }

        return [
            'months' => $months,
            'borrowed' => $borrowedTotals,
            'late' => $lateTotals
        ];
    }


}


class Attendance
{
    private $id;
    private $rfid_code;
    protected $con;

    public function __construct($id = 0, $rfid_code = "")
    {
        $this->id = $id;
        $this->rfid_code = $rfid_code;
        $this->con = Database::getConnection();
    }

    // Récupère l'étudiant via la carte RFID
    public function getStudentByRFID($rfid)
    {
        $sql = "SELECT s.*, se.class_id, c.class, o.options AS option_name
                FROM rfid_cards_tb r
                LEFT JOIN student_tb s ON s.id = r.student_id
                LEFT JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status='active'
                LEFT JOIN class_tb c ON c.id = se.class_id
                LEFT JOIN option_tb o ON o.id = c.option_id
                JOIN year_tb y ON se.year_id = y.id
                WHERE r.rfid = :rfid  AND y.active=1";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([':rfid' => $rfid]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Marque la présence de l'étudiant scanné
    public function markAttendance($student_id, $rfid)
    {
        try {

            /*
            -----------------------------
            Vérifier si déjà présent aujourd’hui
            -----------------------------
            */
            $sqlCheck = "SELECT id 
                     FROM attendance_tb 
                     WHERE student_id = :student_id 
                     AND attendance_date = CURDATE()";

            $stmtCheck = $this->con->prepare($sqlCheck);
            $stmtCheck->execute([
                ':student_id' => $student_id
            ]);

            if ($stmtCheck->rowCount() > 0) {
                return "already_marked";
            }

            /*
            -----------------------------
            Enregistrer la présence
            -----------------------------
            */
            $sql = "INSERT INTO attendance_tb 
                (student_id, rfid_code, status, attendance_date, created_at)
                VALUES 
                (:student_id, :rfid, 'present', CURDATE(), NOW())";

            $stmt = $this->con->prepare($sql);

            $stmt->execute([
                ':student_id' => $student_id,
                ':rfid' => $rfid
            ]);
            return "success";

        } catch (PDOException $e) {

            return "error";
        }
    }
    public function getAttendanceByPeriod($class_id, $start, $end)
    {
        $sql = "SELECT 
                s.id as student_id,
                s.matricule,
                s.fname,
                s.lname,
                s.sname,
                c.class,
                o.options,
                a.attendance_date
            FROM student_tb s
            INNER JOIN student_enrollment_tb se 
                ON se.student_id = s.id AND se.status='active'
            INNER JOIN class_tb c ON c.id = se.class_id
            LEFT JOIN option_tb o ON o.id = c.option_id
            JOIN year_tb y ON se.year_id = y.id
            LEFT JOIN attendance_tb a 
                ON a.student_id = s.id 
                AND a.attendance_date BETWEEN :start AND :end
            WHERE se.class_id = :class_id  AND y.active=1
            ORDER BY s.fname ASC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([
            ':class_id' => $class_id,
            ':start' => $start,
            ':end' => $end
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function getDaysBetween($start, $end)
    {
        $days = [];
        $current = strtotime($start);
        $end = strtotime($end);

        while ($current <= $end) {
            if (date('N', $current) != 7) { // skip dimanche
                $days[] = date('Y-m-d', $current);
            }
            $current = strtotime("+1 day", $current);
        }
        return $days;
    }
    // Dans la classe Attendance, ajoutez cette méthode :

    // Récupère les statistiques de présence du jour pour une classe ou toutes les classes
    public function getTodayAttendanceStats($class_id = null)
    {
        $sql = "SELECT 
                COUNT(DISTINCT s.id) AS total_students,
                COUNT(DISTINCT a.student_id) AS present_count,
                COUNT(DISTINCT s.id) - COUNT(DISTINCT a.student_id) AS absent_count
            FROM student_tb s
            INNER JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status = 'active'
            JOIN year_tb y ON se.year_id = y.id AND y.active = 1";

        $params = [];

        if ($class_id) {
            $sql .= " WHERE se.class_id = :class_id";
            $params[':class_id'] = $class_id;
        }

        $sql .= " LEFT JOIN attendance_tb a ON a.student_id = s.id AND a.attendance_date = CURDATE()";

        $stmt = $this->con->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Récupère l'évolution des présences par jour sur une période
    public function getAttendanceEvolution($days = 7)
    {
        $sql = "SELECT 
                attendance_date,
                COUNT(*) AS present_count
            FROM attendance_tb
            WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
            GROUP BY attendance_date
            ORDER BY attendance_date ASC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([':days' => $days]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupère les présences par classe pour aujourd'hui
    public function getTodayAttendanceByClass()
    {
        $sql = "SELECT 
                c.class,
                o.options AS option_name,
                COUNT(DISTINCT s.id) AS total,
                COUNT(DISTINCT a.student_id) AS present,
                COUNT(DISTINCT s.id) - COUNT(DISTINCT a.student_id) AS absent,
                ROUND(COUNT(DISTINCT a.student_id) / COUNT(DISTINCT s.id) * 100, 1) AS attendance_rate
            FROM student_tb s
            INNER JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status = 'active'
            INNER JOIN class_tb c ON c.id = se.class_id
            LEFT JOIN option_tb o ON o.id = c.option_id
            JOIN year_tb y ON se.year_id = y.id AND y.active = 1
            LEFT JOIN attendance_tb a ON a.student_id = s.id AND a.attendance_date = CURDATE()
            GROUP BY c.id, o.id
            ORDER BY attendance_rate DESC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}

class Grade
{
    protected $con;

    public function __construct()
    {
        $this->con = Database::getConnection();
    }

    // -------------------------------------------------------
    // MATIÈRES
    // -------------------------------------------------------
    public function getCoursesByClass($class_id)
    {
        $stmt = $this->con->prepare(
            "SELECT * FROM course_tb WHERE class_id=? ORDER BY ordre ASC, name ASC"
        );
        $stmt->execute([$class_id]);
        return $stmt->fetchAll();
    }
    public function getCourseById($id)
    {
        $stmt = $this->con->prepare("
        SELECT * FROM course_tb WHERE id = ? LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(); // IMPORTANT
    }

    public function addCourse($name, $code, $coefficient, $max_periode, $class_id, $ordre = 0)
    {
        $stmt = $this->con->prepare(
            "INSERT INTO course_tb (name,code,coefficient,max_periode,class_id,ordre)
             VALUES (?,?,?,?,?,?)"
        );
        return $stmt->execute([$name, $code, $coefficient, $max_periode, $class_id, $ordre]);
    }

    public function updateCourse($id, $name, $code, $coefficient, $max_periode, $ordre)
    {
        $stmt = $this->con->prepare(
            "UPDATE course_tb SET name=?,code=?,coefficient=?,max_periode=?,ordre=? WHERE id=?"
        );
        return $stmt->execute([$name, $code, $coefficient, $max_periode, $ordre, $id]);
    }

    public function deleteCourse($id)
    {
        $stmt = $this->con->prepare("DELETE FROM course_tb WHERE id=?");
        return $stmt->execute([$id]);
    }

    // -------------------------------------------------------
    // NOTES
    // type = 'p1'|'p2'|'exam1'|'p3'|'p4'|'exam2'
    // -------------------------------------------------------
    public function saveGrade($student_id, $course_id, $year_id, $type, $points)
    {
        $sql = "INSERT INTO grade_tb (student_id,course_id,year_id,type,points)
                VALUES (?,?,?,?,?)
                ON DUPLICATE KEY UPDATE points=VALUES(points)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$student_id, $course_id, $year_id, $type, $points]);
    }

    public function getGradesByClass($class_id, $year_id)
    {
        $sql = "SELECT g.student_id,g.course_id,g.type,g.points
                FROM grade_tb g
                JOIN course_tb c ON c.id=g.course_id
                WHERE c.class_id=? AND g.year_id=?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$class_id, $year_id]);
        $map = [];
        foreach ($stmt->fetchAll() as $r) {
            $map[$r['student_id']][$r['course_id']][$r['type']] = (float) $r['points'];
        }
        return $map;
    }

    public function getGradesByStudent($student_id, $class_id, $year_id)
    {
        $sql = "SELECT g.course_id,g.type,g.points
                FROM grade_tb g
                JOIN course_tb c ON c.id=g.course_id
                WHERE g.student_id=? AND c.class_id=? AND g.year_id=?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$student_id, $class_id, $year_id]);
        $map = [];
        foreach ($stmt->fetchAll() as $r) {
            $map[$r['course_id']][$r['type']] = (float) $r['points'];
        }
        return $map;
    }

    // -------------------------------------------------------
    // REPÊCHAGE
    // -------------------------------------------------------
    public function saveRepechage($student_id, $course_id, $year_id, $points)
    {
        $sql = "INSERT INTO repechage_tb (student_id,course_id,year_id,points)
                VALUES (?,?,?,?)
                ON DUPLICATE KEY UPDATE points=VALUES(points)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$student_id, $course_id, $year_id, $points]);
    }

    public function getRepechageByStudent($student_id, $class_id, $year_id)
    {
        $sql = "SELECT r.course_id, r.points
                FROM repechage_tb r
                JOIN course_tb c ON c.id=r.course_id
                WHERE r.student_id=? AND c.class_id=? AND r.year_id=?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$student_id, $class_id, $year_id]);
        $map = [];
        foreach ($stmt->fetchAll() as $r) {
            $map[$r['course_id']] = (float) $r['points'];
        }
        return $map;
    }

    // -------------------------------------------------------
    // CONDUITE (manuelle, par période : sem=1,2,3,4)
    // APPLICATION (automatique, calculée)
    // -------------------------------------------------------

    /**
     * Calcule automatiquement l'application selon le % d'une période
     */
    public static function calcApplication($pct)
    {
        if ($pct === null)
            return '';
        if ($pct >= 75)
            return 'A'; // Excellent
        if ($pct >= 60)
            return 'B'; // Bien
        if ($pct >= 50)
            return 'C'; // Satisfaisant
        if ($pct >= 40)
            return 'D'; // Insuffisant
        return 'E'; // Très insuffisant
    }

    public function getConductData($student_id, $year_id)
    {
        // sem 1=P1, 2=P2, 3=P3, 4=P4
        $stmt = $this->con->prepare(
            "SELECT sem, conduite FROM conduct_tb WHERE student_id=? AND year_id=?"
        );
        $stmt->execute([$student_id, $year_id]);
        $data = [
            1 => ['conduite' => ''],
            2 => ['conduite' => ''],
            3 => ['conduite' => ''],
            4 => ['conduite' => ''],
        ];
        foreach ($stmt->fetchAll() as $r) {
            $data[(int) $r['sem']] = ['conduite' => $r['conduite']];
        }
        return $data;
    }

    public function saveConduct($student_id, $year_id, $sem, $conduite)
    {
        $sql = "INSERT INTO conduct_tb (student_id,year_id,sem,conduite)
                VALUES (?,?,?,?)
                ON DUPLICATE KEY UPDATE conduite=VALUES(conduite)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$student_id, $year_id, $sem, $conduite]);
    }

    // -------------------------------------------------------
    // CALCULS BULLETIN
    // -------------------------------------------------------
    public function computeBulletin($student_id, $class_id, $year_id)
    {
        $courses = $this->getCoursesByClass($class_id);
        $gradeMap = $this->getGradesByStudent($student_id, $class_id, $year_id);
        $conduct = $this->getConductData($student_id, $year_id);
        $repMap = $this->getRepechageByStudent($student_id, $class_id, $year_id);

        $rows = [];
        $grand_total = 0;
        $grand_max = 0;
        $sem1_total = 0;
        $sem1_max = 0;
        $sem2_total = 0;
        $sem2_max = 0;
        $groupes = [];

        // Totaux par période pour calcul application auto
        $sum_p1 = 0;
        $sum_p2 = 0;
        $sum_p3 = 0;
        $sum_p4 = 0;
        $max_p1 = 0;
        $max_p2 = 0;
        $max_p3 = 0;
        $max_p4 = 0;

        // Cours échoués (tot_gen < 50% du max)
        $cours_echoues = [];

        foreach ($courses as $c) {
            $mp = (int) $c['max_periode'];
            $me = $mp * 2;
            $ms = $mp + $mp + $me;   // max par semestre
            $ordre = (int) $c['ordre'];

            $g = $gradeMap[$c['id']] ?? [];
            $p1 = $g['p1'] ?? null;
            $p2 = $g['p2'] ?? null;
            $exam1 = $g['exam1'] ?? null;
            $p3 = $g['p3'] ?? null;
            $p4 = $g['p4'] ?? null;
            $exam2 = $g['exam2'] ?? null;
            $rep = $repMap[$c['id']] ?? null;

            $has_s1 = ($p1 !== null || $p2 !== null || $exam1 !== null);
            $has_s2 = ($p3 !== null || $p4 !== null || $exam2 !== null);

            $tot_s1 = ($p1 ?? 0) + ($p2 ?? 0) + ($exam1 ?? 0);
            $tot_s2 = ($p3 ?? 0) + ($p4 ?? 0) + ($exam2 ?? 0);
            $tot_g = $tot_s1 + $tot_s2;
            $max_g = ($has_s1 ? $ms : 0) + ($has_s2 ? $ms : 0);

            if ($has_s1) {
                $sem1_total += $tot_s1;
                $sem1_max += $ms;
            }
            if ($has_s2) {
                $sem2_total += $tot_s2;
                $sem2_max += $ms;
            }
            $grand_total += $tot_g;
            $grand_max += $max_g;

            // Totaux colonnes périodes (pour application auto)
            if ($p1 !== null) {
                $sum_p1 += $p1;
                $max_p1 += $mp;
            }
            if ($p2 !== null) {
                $sum_p2 += $p2;
                $max_p2 += $mp;
            }
            if ($p3 !== null) {
                $sum_p3 += $p3;
                $max_p3 += $mp;
            }
            if ($p4 !== null) {
                $sum_p4 += $p4;
                $max_p4 += $mp;
            }

            // MAXIMA groupe = valeur fixe d'UNE matière (identique pour tout le groupe)
            // MAXIMA GÉNÉRAUX = sum_réelle calculée séparément après la boucle
            if (!isset($groupes[$ordre])) {
                $groupes[$ordre] = [
                    'mp' => $mp,    // max période  — affiché dans ligne MAXIMA groupe
                    'me' => $me,    // max examen   — affiché dans ligne MAXIMA groupe
                    'ms' => $ms,    // max semestre — affiché dans ligne MAXIMA groupe
                    'sum_gen' => $ms * 2,  // max annuel   — affiché dans ligne MAXIMA groupe
                ];
            }
            // Pas de cumul ici : le MAXIMA du groupe est celui d'une seule matière

            // Cours échoué ? (<50% du max)
            if ($max_g > 0 && ($tot_g / $max_g) < 0.5) {
                $cours_echoues[] = $c['code'];
            }

            // TG après repêchage = moyenne(tot_gen + rep) / max_gen
            // Logique : (tot_gen + rep) / 2 ramenée sur max_gen
            // → donne un % combiné; si ≥ 50% la matière est réussie
            $tot_gen_rep = null;
            $rep_pct = null;
            if ($rep !== null && $max_g > 0) {
                $rep_pct = round($rep / $ms * 100, 1); // % repêchage sur max_sem
                // TG combiné = moyenne des deux totaux (annuel + repêchage ramenée sur même base)
                // On normalise rep sur max_g pour comparer à tot_g
                $rep_sur_max_g = ($ms > 0) ? ($rep / $ms) * $max_g : 0;
                $tot_gen_rep = round(($tot_g + $rep_sur_max_g) / 2, 1);
            }

            $rows[] = [
                'id' => $c['id'],
                'name' => $c['name'],
                'code' => $c['code'],
                'coefficient' => $c['coefficient'],
                'max_periode' => $mp,
                'max_exam' => $me,
                'max_sem' => $ms,
                'ordre' => $ordre,
                'p1' => $p1,
                'p2' => $p2,
                'exam1' => $exam1,
                'tot_sem1' => $has_s1 ? $tot_s1 : null,
                'p3' => $p3,
                'p4' => $p4,
                'exam2' => $exam2,
                'tot_sem2' => $has_s2 ? $tot_s2 : null,
                'tot_gen' => ($has_s1 || $has_s2) ? $tot_g : null,
                'max_gen' => $max_g,
                'repechage' => $rep,
                'rep_pct' => $rep_pct,          // % du repêchage seul
                'tot_gen_rep' => $tot_gen_rep,  // TG combiné après repêchage
            ];
        }

        // Calcul exact SANS arrondi pour la décision, arrondi uniquement pour l'affichage
        $pct_general_exact = $grand_max > 0 ? ($grand_total / $grand_max * 100) : null;
        $pct_general = $pct_general_exact !== null ? round($pct_general_exact, 1) : null;

        // Application automatique par période
        $pct_p1 = $max_p1 > 0 ? round($sum_p1 / $max_p1 * 100, 1) : null;
        $pct_p2 = $max_p2 > 0 ? round($sum_p2 / $max_p2 * 100, 1) : null;
        $pct_p3 = $max_p3 > 0 ? round($sum_p3 / $max_p3 * 100, 1) : null;
        $pct_p4 = $max_p4 > 0 ? round($sum_p4 / $max_p4 * 100, 1) : null;

        // Application automatique par semestre = % moyen des 2 périodes du semestre
        $sum_s1_mp = $sum_p1 + $sum_p2;
        $max_s1_mp = $max_p1 + $max_p2;
        $sum_s2_mp = $sum_p3 + $sum_p4;
        $max_s2_mp = $max_p3 + $max_p4;
        $pct_s1_app = $max_s1_mp > 0 ? round($sum_s1_mp / $max_s1_mp * 100, 1) : null;
        $pct_s2_app = $max_s2_mp > 0 ? round($sum_s2_mp / $max_s2_mp * 100, 1) : null;

        $application = [
            1 => self::calcApplication($pct_p1),
            2 => self::calcApplication($pct_p2),
            's1' => self::calcApplication($pct_s1_app), // semestre 1
            3 => self::calcApplication($pct_p3),
            4 => self::calcApplication($pct_p4),
            's2' => self::calcApplication($pct_s2_app), // semestre 2
        ];

        // Conduite semestre automatique = conduite la moins bonne des 2 périodes
        // Ordre : A > B > C > D > E (A=meilleur, E=pire)
        $ordre_cond = ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1, '' => 0];
        $cond_sem = function ($c1, $c2) use ($ordre_cond) {
            $v1 = $ordre_cond[$c1] ?? 0;
            $v2 = $ordre_cond[$c2] ?? 0;
            if ($v1 === 0 && $v2 === 0)
                return '';
            if ($v1 === 0)
                return $c2;
            if ($v2 === 0)
                return $c1;
            // Retourner la moins bonne (min)
            return $v1 <= $v2 ? $c1 : $c2;
        };
        $conduct['s1'] = ['conduite' => $cond_sem($conduct[1]['conduite'], $conduct[2]['conduite'])];
        $conduct['s2'] = ['conduite' => $cond_sem($conduct[3]['conduite'], $conduct[4]['conduite'])];

        // Décision finale — comparaison sur valeur EXACTE (sans arrondi)
        $nb_echoues = count($cours_echoues);
        $pct_cmp = $pct_general_exact;

        if ($pct_cmp === null) {

            $decision = 'INCONNU';

        } elseif ($pct_cmp >= 50 && $nb_echoues === 0) {

            $decision = 'PASSE';


        } elseif ($pct_cmp >= 50) {

            if ($nb_echoues > 0 && $nb_echoues <= 4) {
                $decision = 'REPECHAGE_COURS';
            } else {
                $decision = 'PASSE';
            }
        } else {
            $decision = 'DOUBLE';
        }

        // Étape 2 : vérifier le repêchage pour TOUS les cas (y compris DOUBLE)
        // Règle : si l'élève a des cours échoués ET que TOUS ces cours ont >= 50% au repêchage
        // → il passe quelle que soit sa décision de base
        if (!empty($cours_echoues) && !empty($repMap)) {
            $rep_all_pass = true;
            foreach ($rows as $row) {
                // Ce cours est-il échoué ?
                if (
                    $row['max_gen'] > 0 && $row['tot_gen'] !== null
                    && ($row['tot_gen'] / $row['max_gen']) < 0.5
                ) {
                    $rep = $repMap[$row['id']] ?? null;
                    // Pas de note de repêchage OU note < 50% du max_sem → repêchage échoué
                    if (
                        $rep === null || $row['max_sem'] <= 0
                        || ($rep / $row['max_sem'] * 100) < 50
                    ) {
                        $rep_all_pass = false;
                        break;
                    }
                }
            }
            if ($rep_all_pass) {
                $decision = 'PASSE'; // tous les cours échoués réussis au repêchage → passage
            } else {
                $decision = 'DOUBLE'; // au moins un cours échoué non rattrapé → double
            }
        }

        // MAXIMA GÉNÉRAUX = somme réelle de TOUTES les matières (chaque matière compte)
        $global_sum_mp = array_sum(array_column($rows, 'max_periode'));
        $global_sum_me = array_sum(array_column($rows, 'max_exam'));
        $global_sum_ms = array_sum(array_column($rows, 'max_sem'));
        $global_sum_gen = $global_sum_ms * 2;

        // Dénominateurs pourcentages = idem MAXIMA GÉNÉRAUX
        $denom_mp = $global_sum_mp;
        $denom_me = $global_sum_me;

        return [
            'rows' => $rows,
            'groupes' => $groupes,
            'global_sum_mp' => $global_sum_mp,
            'global_sum_me' => $global_sum_me,
            'global_sum_ms' => $global_sum_ms,
            'global_sum_gen' => $global_sum_gen,
            'denom_mp' => $denom_mp,
            'denom_me' => $denom_me,
            'sem1_total' => $sem1_total,
            'sem1_max' => $sem1_max,
            'sem2_total' => $sem2_total,
            'sem2_max' => $sem2_max,
            'grand_total' => $grand_total,
            'grand_max' => $grand_max,
            'pct_general' => $pct_general,
            'decision' => $decision,
            'cours_echoues' => $cours_echoues,
            'conduct' => $conduct,
            'application' => $application,
        ];
    }

    // -------------------------------------------------------
    // RANGS
    // -------------------------------------------------------
    public function getAnnualRank($student_id, $class_id, $year_id)
    {
        $sql = "SELECT g.student_id, SUM(g.points) AS total
                FROM grade_tb g JOIN course_tb c ON c.id=g.course_id
                WHERE c.class_id=? AND g.year_id=?
                GROUP BY g.student_id ORDER BY total DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$class_id, $year_id]);
        $results = $stmt->fetchAll();
        $rank = 1;
        $total = count($results);
        foreach ($results as $r) {
            if ((int) $r['student_id'] === (int) $student_id)
                return ['rank' => $rank, 'total' => $total];
            $rank++;
        }
        return ['rank' => '-', 'total' => $total];
    }

    public function getPeriodRank($student_id, $class_id, $year_id, $types)
    {
        $ph = implode(',', array_fill(0, count($types), '?'));
        $sql = "SELECT g.student_id, SUM(g.points) AS total
              FROM grade_tb g JOIN course_tb c ON c.id=g.course_id
              WHERE c.class_id=? AND g.year_id=? AND g.type IN ($ph)
              GROUP BY g.student_id ORDER BY total DESC";
        $params = array_merge([$class_id, $year_id], $types);
        $stmt = $this->con->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        $rank = 1;
        $total = count($results);
        foreach ($results as $r) {
            if ((int) $r['student_id'] === (int) $student_id)
                return ['rank' => $rank, 'total' => $total];
            $rank++;
        }
        return ['rank' => '-', 'total' => $total];
    }

    // Alias pour compatibilité
    public function getSemesterRank($student_id, $class_id, $year_id, $types)
    {
        return $this->getPeriodRank($student_id, $class_id, $year_id, $types);
    }
}

class DashboardStats
{
    protected $con;
    protected $year_id;
    protected $year;

    public function __construct()
    {
        $this->con = Database::getConnection();

        // Récupérer l'année active
        $stmt = $this->con->query(
            "SELECT id, year, start_date, end_date FROM year_tb WHERE active=1 LIMIT 1"
        );
        $this->year = $stmt->fetch() ?: ['id' => 0, 'year' => '', 'start_date' => date('Y-01-01'), 'end_date' => date('Y-12-31')];
        $this->year_id = $this->year['id'];
    }

    // ────────────────────────────────────────────────────────────
    // FINANCES
    // ────────────────────────────────────────────────────────────

    /** Total des paiements aujourd'hui */
    public function todayPayments(): float
    {
        $r = $this->con->query(
            "SELECT IFNULL(SUM(p_amount),0) FROM payment_tb
             WHERE year_id={$this->year_id} AND DATE(payment_date)=CURDATE()"
        )->fetchColumn();
        return (float) $r;
    }

    /** Total des dépenses approuvées aujourd'hui */
    public function todayExpenses(): float
    {
        $r = $this->con->query(
            "SELECT IFNULL(SUM(eamount),0) FROM expense_tb
             WHERE year_id={$this->year_id}
               AND DATE(edate)=CURDATE() AND approval='Approved'"
        )->fetchColumn();
        return (float) $r;
    }

    /** Dépenses en attente d'approbation */
    public function pendingExpenses(): int
    {
        return (int) $this->con->query(
            "SELECT COUNT(*) FROM expense_tb WHERE approval='Pending' OR approval IS NULL"
        )->fetchColumn();
    }

    /**
     * Paiements et dépenses mois par mois (année active)
     * Retourne : ['months'=>[], 'payments'=>[], 'expenses'=>[], 'balance'=>[]]
     */
    public function monthlyFinance(): array
    {
        // Paiements
        $payRows = $this->con->query(
            "SELECT DATE_FORMAT(payment_date,'%Y-%m') AS m, SUM(p_amount) AS total
             FROM payment_tb
             WHERE year_id={$this->year_id}
             GROUP BY m ORDER BY m"
        )->fetchAll();

        // Dépenses
        $expRows = $this->con->query(
            "SELECT DATE_FORMAT(edate,'%Y-%m') AS m, SUM(eamount) AS total
             FROM expense_tb
             WHERE year_id={$this->year_id} AND approval='Approved'
             GROUP BY m ORDER BY m"
        )->fetchAll();

        // Indexer par mois
        $payMap = [];
        foreach ($payRows as $r)
            $payMap[$r['m']] = (float) $r['total'];
        $expMap = [];
        foreach ($expRows as $r)
            $expMap[$r['m']] = (float) $r['total'];

        // Générer tous les mois de l'année active
        $months = [];
        $payments = [];
        $expenses = [];
        $balance = [];
        $start = new DateTime($this->year['start_date'] ?: date('Y-01-01'));
        $end = new DateTime($this->year['end_date'] ?: date('Y-12-31'));
        $end->modify('+1 month');

        while ($start < $end) {
            $m = $start->format('Y-m');
            $p = $payMap[$m] ?? 0;
            $e = $expMap[$m] ?? 0;
            $months[] = $m;
            $payments[] = $p;
            $expenses[] = $e;
            $balance[] = $p - $e;
            $start->modify('+1 month');
        }

        return compact('months', 'payments', 'expenses', 'balance');
    }

    /**
     * Finance annuelle (toutes les années)
     * Retourne : [['year'=>, 'payments'=>, 'expenses'=>], ...]
     */
    public function yearlyFinance(): array
    {
        $sql = "SELECT y.year,
                       IFNULL(SUM(DISTINCT p.id*0+p.p_amount),0) AS payments,
                       IFNULL(SUM(DISTINCT e.id*0+e.eamount),0)  AS expenses
                FROM year_tb y
                LEFT JOIN payment_tb p ON p.year_id=y.id
                LEFT JOIN expense_tb e ON e.year_id=y.id AND e.approval='Approved'
                GROUP BY y.id, y.year ORDER BY y.year";
        return $this->con->query($sql)->fetchAll() ?: [];
    }

    /**
     * Paiements totaux par classe (année active)
     * Retourne : [['class_option'=>, 'total'=>], ...]
     */
    public function paymentByClass(): array
    {
        $sql = "SELECT CONCAT(c.class,' - ',COALESCE(o.options,'Sans option')) AS class_option,
                       SUM(p.p_amount) AS total
                FROM payment_tb p
                JOIN student_enrollment_tb se
                     ON se.student_id=p.student_id AND se.year_id=p.year_id AND se.status='active'
                JOIN class_tb c ON se.class_id=c.id
                LEFT JOIN option_tb o ON c.option_id=o.id
                WHERE p.year_id={$this->year_id}
                GROUP BY c.id, o.id HAVING total>0 ORDER BY total DESC";
        return $this->con->query($sql)->fetchAll() ?: [];
    }

    // ────────────────────────────────────────────────────────────
    // ÉLÈVES
    // ────────────────────────────────────────────────────────────

    public function totalStudents(): int
    {
        return (int) $this->con->query("SELECT COUNT(*) FROM student_tb")->fetchColumn();
    }

    public function activeStudents(): int
    {
        return (int) $this->con->query(
            "SELECT COUNT(*) FROM student_enrollment_tb
             WHERE year_id={$this->year_id} AND status='active'"
        )->fetchColumn();
    }

    public function activeStudentsMale(): int
    {
        return (int) $this->con->query(
            "SELECT COUNT(*) FROM student_enrollment_tb se
             JOIN student_tb s ON s.id=se.student_id
             WHERE se.year_id={$this->year_id} AND se.status='active' AND s.sex='M'"
        )->fetchColumn();
    }

    public function activeStudentsFemale(): int
    {
        return (int) $this->con->query(
            "SELECT COUNT(*) FROM student_enrollment_tb se
             JOIN student_tb s ON s.id=se.student_id
             WHERE se.year_id={$this->year_id} AND se.status='active' AND s.sex='F'"
        )->fetchColumn();
    }

    /**
     * Élèves par classe et genre (année active)
     * Retourne : [['class_option'=>, 'boys'=>, 'girls'=>], ...]
     */
    public function studentsByClassGender(): array
    {
        $sql = "SELECT CONCAT(c.class,' ',COALESCE(o.options,'')) AS class_option,
                       SUM(s.sex='M') AS boys, SUM(s.sex='F') AS girls
                FROM student_enrollment_tb se
                JOIN student_tb s ON s.id=se.student_id
                JOIN class_tb c ON c.id=se.class_id
                LEFT JOIN option_tb o ON o.id=c.option_id
                WHERE se.year_id={$this->year_id} AND se.status='active'
                GROUP BY c.id ORDER BY c.class";
        return $this->con->query($sql)->fetchAll() ?: [];
    }

    /**
     * Évolution du nombre d'élèves par année scolaire
     * Retourne : [['year'=>, 'total'=>], ...]
     */
    public function studentsByYear(): array
    {
        $sql = "SELECT y.year, COUNT(se.student_id) AS total
                FROM year_tb y
                LEFT JOIN student_enrollment_tb se ON se.year_id=y.id AND se.status='active'
                GROUP BY y.id ORDER BY y.year";
        return $this->con->query($sql)->fetchAll() ?: [];
    }

    /**
     * Total élèves par classe (année active, pour donut)
     * Retourne : [['class_option'=>, 'total'=>], ...]
     */
    public function studentsByClass(): array
    {
        $sql = "SELECT CONCAT(c.class,' ',COALESCE(o.options,'')) AS class_option,
                       COUNT(se.student_id) AS total
                FROM student_enrollment_tb se
                JOIN class_tb c ON c.id=se.class_id
                LEFT JOIN option_tb o ON o.id=c.option_id
                WHERE se.year_id={$this->year_id} AND se.status='active'
                GROUP BY c.id ORDER BY total DESC";
        return $this->con->query($sql)->fetchAll() ?: [];
    }

    // ────────────────────────────────────────────────────────────
    // UTILISATEURS
    // ────────────────────────────────────────────────────────────

    public function totalUsers(): int
    {
        return (int) $this->con->query("SELECT COUNT(*) FROM user_tb WHERE active=1")->fetchColumn();
    }

    public function onlineUsers(): int
    {
        return (int) $this->con->query(
            "SELECT COUNT(DISTINCT user_id) FROM user_session_tb WHERE logout_time IS NULL"
        )->fetchColumn();
    }

    // ────────────────────────────────────────────────────────────
    // STRUCTURE SCOLAIRE
    // ────────────────────────────────────────────────────────────

    public function totalClasses(): int
    {
        return (int) $this->con->query("SELECT COUNT(*) FROM class_tb")->fetchColumn();
    }

    public function totalOptions(): int
    {
        return (int) $this->con->query("SELECT COUNT(*) FROM option_tb")->fetchColumn();
    }

    // ────────────────────────────────────────────────────────────
    // BIBLIOTHÈQUE
    // ────────────────────────────────────────────────────────────

    /**
     * Emprunts et retards mois par mois (année active)
     * Retourne : ['months'=>[], 'borrowed'=>[], 'late'=>[]]
     */
    public function monthlyBorrowedAndLate(): array
    {
        $sql = "SELECT DATE_FORMAT(b.borrow_date,'%Y-%m') AS m,
                       COUNT(*) AS borrowed,
                       SUM(CASE WHEN b.due_date < NOW() AND b.return_date IS NULL THEN 1 ELSE 0 END) AS late
                FROM borrow_tb b
                WHERE b.year_id={$this->year_id}
                GROUP BY m ORDER BY m";

        try {
            $rows = $this->con->query($sql)->fetchAll();
        } catch (Exception $e) {
            $rows = [];
        }

        $map = [];
        foreach ($rows as $r) {
            $map[$r['m']] = ['borrowed' => (int) $r['borrowed'], 'late' => (int) $r['late']];
        }

        $months = [];
        $borrowed = [];
        $late = [];
        $start = new DateTime($this->year['start_date'] ?: date('Y-01-01'));
        $end = new DateTime($this->year['end_date'] ?: date('Y-12-31'));
        $end->modify('+1 month');

        while ($start < $end) {
            $m = $start->format('Y-m');
            $months[] = $m;
            $borrowed[] = $map[$m]['borrowed'] ?? 0;
            $late[] = $map[$m]['late'] ?? 0;
            $start->modify('+1 month');
        }

        return compact('months', 'borrowed', 'late');
    }

    // ────────────────────────────────────────────────────────────
    // RÉSULTATS ACADÉMIQUES (via Grade::computeBulletin)
    // ────────────────────────────────────────────────────────────

    /**
     * Résultats académiques par classe
     * Appelle computeBulletin pour chaque élève.
     * Retourne : [
     *   'labels'   => [],  // noms des classes
     *   'moy'      => [],  // % moyen par classe
     *   'passe'    => [],  // nb passent
     *   'repechage'=> [],  // nb repêchage
     *   'double'   => [],  // nb doublent
     *   'totaux'   => [],  // nb élèves évalués
     *   'top5'     => [],  // top 5 élèves
     * ]
     */
    public function academicResults(): array
    {
        // Vérifier que la classe Grade existe
        if (!class_exists('Grade')) {
            return ['labels' => [], 'moy' => [], 'passe' => [], 'repechage' => [], 'double' => [], 'totaux' => [], 'top5' => []];
        }

        $gradeObj = new Grade();
        $classes = $this->con->query(
            "SELECT c.id, CONCAT(c.class,' ',COALESCE(o.options,'')) AS label
             FROM class_tb c LEFT JOIN option_tb o ON o.id=c.option_id ORDER BY c.class"
        )->fetchAll();

        $labels = [];
        $moy = [];
        $passe = [];
        $rep = [];
        $dbl = [];
        $totaux = [];
        $top5 = [];

        foreach ($classes as $cl) {
            $cid = $cl['id'];
            $studs = $this->con->prepare(
                "SELECT se.student_id FROM student_enrollment_tb se
                 WHERE se.class_id=? AND se.status='active' AND se.year_id=?"
            );
            $studs->execute([$cid, $this->year_id]);
            $students = $studs->fetchAll(PDO::FETCH_COLUMN);

            if (empty($students))
                continue;

            $sumPct = 0;
            $nb = 0;
            $pa = 0;
            $re = 0;
            $do = 0;

            foreach ($students as $sid) {
                try {
                    $bul = $gradeObj->computeBulletin($sid, $cid, $this->year_id);
                } catch (Exception $e) {
                    continue;
                }

                if ($bul['pct_general'] === null)
                    continue;

                $sumPct += $bul['pct_general'];
                $nb++;

                // Top 5
                $info = $this->con->prepare(
                    "SELECT fname, lname, image FROM student_tb WHERE id=?"
                );
                $info->execute([$sid]);
                $s = $info->fetch();
                if ($s) {
                    $top5[] = [
                        'image' => strtoupper($s['image']),
                        'name' => strtoupper($s['fname']) . ' ' . $s['lname'],
                        'classe' => $cl['label'],
                        'pct' => $bul['pct_general'],
                    ];
                }

                switch ($bul['decision']) {
                    case 'PASSE':
                        $pa++;
                        break;
                    case 'REPECHAGE_COURS':
                        $re++;
                        break;
                    default:
                        $do++;
                        break;
                }
            }

            if ($nb === 0)
                continue;

            $labels[] = $cl['label'];
            $moy[] = round($sumPct / $nb, 1);
            $passe[] = $pa;
            $rep[] = $re;
            $dbl[] = $do;
            $totaux[] = $nb;
        }

        // Top 5 global
        $top5 = array_filter($top5, fn($x) => $x['pct'] !== null);
        usort($top5, fn($a, $b) => $b['pct'] <=> $a['pct']);
        $top5 = array_slice($top5, 0, 5);

        return [
            'labels' => $labels,
            'moy' => $moy,
            'passe' => $passe,
            'repechage' => $rep,
            'double' => $dbl,
            'totaux' => $totaux,
            'top5' => $top5,
        ];
    }

    // ────────────────────────────────────────────────────────────
    // HELPER : toutes les données en un seul appel
    // ────────────────────────────────────────────────────────────

    /**
     * Retourne TOUTES les données du dashboard en un seul appel.
     * Utilisation dans dashboard.php :
     *   $dash = new DashboardStats();
     *   $data = $dash->all();
     */
    public function all(bool $includeAcademic = false): array
    {
        $finance = $this->monthlyFinance();
        $yearly = $this->yearlyFinance();
        $lib = $this->monthlyBorrowedAndLate();

        $data = [
            // Financier
            'todayPayments' => $this->todayPayments(),
            'todayExpenses' => $this->todayExpenses(),
            'balance' => $this->todayPayments() - $this->todayExpenses(),
            'pendingExp' => $this->pendingExpenses(),
            'monthlyFinance' => $finance,
            'yearlyFinance' => $yearly,
            'paymentByClass' => $this->paymentByClass(),

            // Élèves
            'totalStudents' => $this->totalStudents(),
            'activeStudents' => $this->activeStudents(),
            'activeMale' => $this->activeStudentsMale(),
            'activeFemale' => $this->activeStudentsFemale(),
            'studentsByClassGender' => $this->studentsByClassGender(),
            'studentsByYear' => $this->studentsByYear(),
            'studentsByClass' => $this->studentsByClass(),

            // Structure
            'totalClasses' => $this->totalClasses(),
            'totalOptions' => $this->totalOptions(),

            // Utilisateurs
            'totalUsers' => $this->totalUsers(),
            'onlineUsers' => $this->onlineUsers(),

            // Bibliothèque
            'library' => $lib,

            // Année
            'activeYear' => $this->year,
            'year_id' => $this->year_id,
        ];

        if ($includeAcademic) {
            $data['academic'] = $this->academicResults();
        }

        return $data;
    }
}
// classes/VoteSystem.php

class VoteSystem
{
    public $con;

    public function __construct()
    {
        $this->con = Database::getConnection();
    }

    // ─── POSITIONS ──────────────────────────────────────────────

    public function getPositions()
    {
        $sql = "SELECT * FROM positions_tb WHERE is_active = 1";
        $stmt = $this->con->query($sql);
        return $stmt->fetchAll();
    }

    public function getPositionId($code)
    {
        $sql = "SELECT id FROM positions_tb WHERE code = :code";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([':code' => $code]);
        $result = $stmt->fetch();
        return $result ? $result['id'] : null;
    }

    // ─── CANDIDATURES (PAR DD) ─────────────────────────────────

    public function addCandidate($student_id, $position_id, $class_id = null, $manifesto = '', $created_by)
    {
        try {
            // Vérifier si l'élève a déjà postulé
            $check = $this->con->prepare("SELECT id FROM candidates_tb 
                                         WHERE student_id = ? AND position_id = ? AND class_id " . ($class_id ? "= ?" : "IS NULL"));

            if ($class_id) {
                $check->execute([$student_id, $position_id, $class_id]);
            } else {
                $check->execute([$student_id, $position_id]);
            }

            if ($check->fetch()) {
                return ['success' => false, 'message' => 'Cet élève a déjà postulé pour ce poste'];
            }

            $sql = "INSERT INTO candidates_tb (student_id, position_id, class_id, manifesto, created_by) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([$student_id, $position_id, $class_id, $manifesto, $created_by]);

            return ['success' => true, 'message' => 'Candidature ajoutée avec succès'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erreur: ' . $e->getMessage()];
        }
    }

    // ─── VALIDATION PAR DD ─────────────────────────────────────

    public function getCandidatesForDD()
    {
        $sql = "SELECT 
                    c.id,
                    c.manifesto,
                    c.status_dd,
                    c.status_de,
                    c.created_at,
                    s.id AS student_id,
                    s.fname,
                    s.lname,
                    s.sname,
                    s.matricule,
                    cl.id AS class_id,
                    cl.class,
                    o.options AS option_name,
                    p.id AS position_id,
                    p.name AS position_name,
                    p.code AS position_code,
                    u.user_lname AS created_by_name
                FROM candidates_tb c
                JOIN student_tb s ON s.id = c.student_id
                JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status = 'active'
                JOIN class_tb cl ON cl.id = se.class_id
                LEFT JOIN option_tb o ON o.id = cl.option_id
                JOIN positions_tb p ON p.id = c.position_id
                JOIN user_tb u ON u.id = c.created_by
                WHERE c.status_dd = 'pending'
                ORDER BY c.created_at DESC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function approveByDD($candidate_id)
    {
        $sql = "UPDATE candidates_tb SET status_dd = 'approved', updated_at = NOW() WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([':id' => $candidate_id]);
    }

    public function rejectByDD($candidate_id)
    {
        $sql = "UPDATE candidates_tb SET status_dd = 'rejected', updated_at = NOW() WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([':id' => $candidate_id]);
    }

    // ─── VALIDATION PAR DE ─────────────────────────────────────

    public function getCandidatesForDE()
    {
        $sql = "SELECT 
                    c.id,
                    c.manifesto,
                    c.status_dd,
                    c.status_de,
                    c.created_at,
                    s.id AS student_id,
                    s.fname,
                    s.lname,
                    s.sname,
                    s.matricule,
                    cl.id AS class_id,
                    cl.class,
                    o.options AS option_name,
                    p.id AS position_id,
                    p.name AS position_name,
                    p.code AS position_code,
                    u.user_lname AS created_by_name
                FROM candidates_tb c
                JOIN student_tb s ON s.id = c.student_id
                JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status = 'active'
                JOIN class_tb cl ON cl.id = se.class_id
                LEFT JOIN option_tb o ON o.id = cl.option_id
                JOIN positions_tb p ON p.id = c.position_id
                JOIN user_tb u ON u.id = c.created_by
                WHERE c.status_dd = 'approved'
                AND c.status_de = 'pending'
                ORDER BY c.created_at DESC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function approveByDE($candidate_id)
    {
        $sql = "UPDATE candidates_tb SET status_de = 'approved', updated_at = NOW() WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([':id' => $candidate_id]);
    }

    public function rejectByDE($candidate_id)
    {
        $sql = "UPDATE candidates_tb SET status_de = 'rejected', updated_at = NOW() WHERE id = :id";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([':id' => $candidate_id]);
    }

    // ─── CANDIDATS APPROUVÉS (pour le vote) ──────────────────

    public function getApprovedCandidates($position_id, $class_id = null)
    {
        $sql = "SELECT 
                    c.id AS candidate_id,
                    c.manifesto,
                    s.id AS student_id,
                    s.fname,
                    s.lname,
                    s.sname,
                    s.matricule,
                    s.image,
                    cl.class,
                    o.options AS option_name,
                    (SELECT COUNT(*) FROM votes_tb v WHERE v.candidate_id = c.id) AS vote_count
                FROM candidates_tb c
                JOIN student_tb s ON s.id = c.student_id
                JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status = 'active'
                JOIN class_tb cl ON cl.id = se.class_id
                LEFT JOIN option_tb o ON o.id = cl.option_id
                WHERE c.position_id = :position_id
                AND c.status_dd = 'approved'
                AND c.status_de = 'approved'";

        $params = [':position_id' => $position_id];

        if ($class_id !== null) {
            $sql .= " AND c.class_id = :class_id";
            $params[':class_id'] = $class_id;
        }

        $sql .= " ORDER BY vote_count DESC, s.fname ASC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ─── VOTES ──────────────────────────────────────────────────

    public function hasVoted($voter_id, $position_id, $class_id = null)
    {
        $sql = "SELECT id FROM votes_tb 
                WHERE voter_id = :voter_id 
                AND position_id = :position_id";

        $params = [
            ':voter_id' => $voter_id,
            ':position_id' => $position_id
        ];

        if ($class_id !== null) {
            $sql .= " AND class_id = :class_id";
            $params[':class_id'] = $class_id;
        } else {
            $sql .= " AND class_id IS NULL";
        }

        $stmt = $this->con->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ? true : false;
    }

    public function castVote($voter_id, $candidate_id, $position_id, $class_id = null)
    {
        try {
            if ($this->hasVoted($voter_id, $position_id, $class_id)) {
                return ['success' => false, 'message' => 'Vous avez déjà voté pour ce poste'];
            }

            $sql = "INSERT INTO votes_tb (voter_id, candidate_id, position_id, class_id) 
                    VALUES (:voter_id, :candidate_id, :position_id, :class_id)";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([
                ':voter_id' => $voter_id,
                ':candidate_id' => $candidate_id,
                ':position_id' => $position_id,
                ':class_id' => $class_id
            ]);

            return ['success' => true, 'message' => 'Votre vote a été enregistré'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erreur lors du vote'];
        }
    }

    // ─── RÉSULTATS ─────────────────────────────────────────────

    public function getResults($position_id, $class_id = null)
    {
        $sql = "SELECT 
                    c.id AS candidate_id,
                    s.fname,
                    s.lname,
                    s.sname,
                    s.matricule,
                    s.image,
                    cl.class,
                    o.options AS option_name,
                    c.manifesto,
                    COUNT(v.id) AS vote_count,
                    (SELECT COUNT(DISTINCT voter_id) FROM votes_tb v2 
                     WHERE v2.position_id = :position_id 
                     AND (v2.class_id = :class_id OR (:class_id IS NULL AND v2.class_id IS NULL))) AS total_votes
                FROM candidates_tb c
                JOIN student_tb s ON s.id = c.student_id
                JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status = 'active'
                JOIN class_tb cl ON cl.id = se.class_id
                LEFT JOIN option_tb o ON o.id = cl.option_id
                LEFT JOIN votes_tb v ON v.candidate_id = c.id
                WHERE c.position_id = :position_id
                AND c.status_dd = 'approved'
                AND c.status_de = 'approved'";

        $params = [
            ':position_id' => $position_id
        ];

        if ($class_id !== null) {
            $sql .= " AND c.class_id = :class_id";
            $params[':class_id'] = $class_id;
        } else {
            $sql .= " AND c.class_id IS NULL";
            $params[':class_id'] = null;
        }

        $sql .= " GROUP BY c.id
                  ORDER BY vote_count DESC, s.fname ASC";

        $stmt = $this->con->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getClassMonitorResults($class_id)
    {
        $position_id = $this->getPositionId('class_monitor');
        return $this->getResults($position_id, $class_id);
    }

    public function getHeadStudentResults()
    {
        $position_id = $this->getPositionId('head_student');
        return $this->getResults($position_id, null);
    }

    // ─── SESSIONS DE VOTE ─────────────────────────────────────

    public function canVote($position_id, $class_id = null)
    {
        $sql = "SELECT * FROM vote_sessions_tb 
                WHERE position_id = :position_id 
                AND is_active = 1 
                AND NOW() BETWEEN start_date AND end_date";

        $params = [':position_id' => $position_id];

        if ($class_id !== null) {
            $sql .= " AND class_id = :class_id";
            $params[':class_id'] = $class_id;
        } else {
            $sql .= " AND class_id IS NULL";
        }

        $stmt = $this->con->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ? true : false;
    }

    // ─── HELPERS ───────────────────────────────────────────────

    public function getStudentClass($student_id)
    {
        $sql = "SELECT class_id FROM student_enrollment_tb 
                WHERE student_id = :student_id 
                AND status = 'active' 
                AND year_id = (SELECT id FROM year_tb WHERE active = 1)";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([':student_id' => $student_id]);
        $result = $stmt->fetch();
        return $result ? $result['class_id'] : null;
    }

    public function searchStudents($query)
    {
        $sql = "SELECT 
                    s.id,
                    s.matricule,
                    s.fname,
                    s.lname,
                    s.sname,
                    c.class,
                    o.options AS option_name
                FROM student_tb s
                JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status = 'active'
                JOIN class_tb c ON c.id = se.class_id
                LEFT JOIN option_tb o ON o.id = c.option_id
                JOIN year_tb y ON se.year_id = y.id
                WHERE y.active = 1
                AND (s.fname LIKE :query 
                     OR s.lname LIKE :query 
                     OR s.sname LIKE :query 
                     OR s.matricule LIKE :query)
                ORDER BY s.fname ASC
                LIMIT 10";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([':query' => '%' . $query . '%']);
        return $stmt->fetchAll();
    }

    public function getStats()
    {
        $sql = "SELECT 
                    COUNT(*) AS total,
                    SUM(CASE WHEN status_dd = 'pending' THEN 1 ELSE 0 END) AS dd_pending,
                    SUM(CASE WHEN status_dd = 'approved' AND status_de = 'pending' THEN 1 ELSE 0 END) AS de_pending,
                    SUM(CASE WHEN status_dd = 'approved' AND status_de = 'approved' THEN 1 ELSE 0 END) AS approved,
                    SUM(CASE WHEN status_dd = 'rejected' OR status_de = 'rejected' THEN 1 ELSE 0 END) AS rejected
                FROM candidates_tb";

        $stmt = $this->con->query($sql);
        return $stmt->fetch();
    }
}

class Schedule
{
    protected $con;

    public function __construct()
    {
        $this->con = Database::getConnection();
    }

    // ── ENSEIGNANTS ──────────────────────────────────────────

    public function getAllTeachers()
    {
        return $this->con->query(
            "SELECT t.*, u.user_fname, u.user_lname, u.fonction, u.phone
             FROM teacher_tb t
             JOIN user_tb u ON u.id=t.user_id
             WHERE t.active=1
             ORDER BY t.name"
        )->fetchAll();
    }

    public function addTeacher($user_id, $name, $short, $phone = '')
    {
        $stmt = $this->con->prepare(
            "INSERT INTO teacher_tb (user_id,name,short,phone) VALUES (?,?,?,?)"
        );
        return $stmt->execute([$user_id, $name, $short, $phone]);
    }

    public function updateTeacher($id, $name, $short, $phone)
    {
        $stmt = $this->con->prepare(
            "UPDATE teacher_tb SET name=?,short=?,phone=? WHERE id=?"
        );
        return $stmt->execute([$name, $short, $phone, $id]);
    }

    public function deleteTeacher($id)
    {
        return $this->con->prepare("DELETE FROM teacher_tb WHERE id=?")
            ->execute([$id]);
    }

    // ── CRÉNEAUX ─────────────────────────────────────────────

    public function getAllSlots()
    {
        return $this->con->query(
            "SELECT * FROM time_slot_tb ORDER BY ordre"
        )->fetchAll();
    }

    public function addSlot($start, $end, $label, $ordre)
    {
        $stmt = $this->con->prepare(
            "INSERT INTO time_slot_tb (start_time,end_time,label,ordre) VALUES (?,?,?,?)"
        );
        return $stmt->execute([$start, $end, $label, $ordre]);
    }

    public function deleteSlot($id)
    {
        return $this->con->prepare("DELETE FROM time_slot_tb WHERE id=?")
            ->execute([$id]);
    }

    // ── PLANNING ─────────────────────────────────────────────

    /**
     * Récupère l'horaire complet d'une classe pour une année
     * Retourne [day][slot_id] => ['course','teacher','salle',...]
     */
    public function getScheduleByClass($class_id, $year_id)
    {
        $stmt = $this->con->prepare(
            "SELECT s.day, s.slot_id, s.salle,
                    c.name AS course_name, c.code AS course_code,
                    t.name AS teacher_name, t.short AS teacher_short,
                    ts.start_time, ts.end_time, ts.label AS slot_label
             FROM schedule_tb s
             JOIN course_tb c      ON c.id  = s.course_tb_id
             JOIN teacher_tb t     ON t.id  = s.teacher_id
             JOIN time_slot_tb ts  ON ts.id = s.slot_id
             WHERE s.class_id=? AND s.year_id=?
             ORDER BY FIELD(s.day,'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'),
                      ts.ordre"
        );
        $stmt->execute([$class_id, $year_id]);
        $rows = $stmt->fetchAll();

        $grid = [];
        foreach ($rows as $r) {
            $grid[$r['day']][$r['slot_id']] = $r;
        }
        return $grid;
    }

    /**
     * Horaire d'un enseignant (toutes ses classes)
     * Retourne [day][slot_id] => ['class','course','salle',...]
     */
    public function getScheduleByTeacher($teacher_id, $year_id)
    {
        $stmt = $this->con->prepare(
            "SELECT s.day, s.slot_id, s.salle,
                    c.name AS course_name, c.code AS course_code,
                    cl.class AS class_name, o.options AS option_name,
                    ts.start_time, ts.end_time, ts.label AS slot_label, ts.ordre
             FROM schedule_tb s
             JOIN course_tb c      ON c.id  = s.course_tb_id
             JOIN class_tb cl      ON cl.id = s.class_id
             LEFT JOIN option_tb o ON o.id  = cl.option_id
             JOIN time_slot_tb ts  ON ts.id = s.slot_id
             WHERE s.teacher_id=? AND s.year_id=?
             ORDER BY FIELD(s.day,'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'),
                      ts.ordre"
        );
        $stmt->execute([$teacher_id, $year_id]);
        $rows = $stmt->fetchAll();

        $grid = [];
        foreach ($rows as $r) {
            $grid[$r['day']][$r['slot_id']] = $r;
        }
        return $grid;
    }

    /**
     * Ajouter ou mettre à jour un créneau dans le planning
     */
    public function saveSlot($class_id, $teacher_id, $course_id, $day, $slot_id, $salle, $year_id)
    {
        // Vérifier conflit enseignant (même jour + même créneau + autre classe)
        $chk = $this->con->prepare(
            "SELECT id FROM schedule_tb
             WHERE teacher_id=? AND day=? AND slot_id=? AND year_id=? AND class_id!=?"
        );
        $chk->execute([$teacher_id, $day, $slot_id, $year_id, $class_id]);
        if ($chk->fetch()) {
            return ['ok' => false, 'error' => 'Conflit : cet enseignant a déjà un cours à ce créneau.'];
        }

        $stmt = $this->con->prepare(
            "INSERT INTO schedule_tb (class_id,teacher_id,course_tb_id,day,slot_id,salle,year_id)
             VALUES (?,?,?,?,?,?,?)
             ON DUPLICATE KEY UPDATE
                teacher_id=VALUES(teacher_id),
                course_tb_id=VALUES(course_tb_id),
                salle=VALUES(salle)"
        );
        $ok = $stmt->execute([$class_id, $teacher_id, $course_id, $day, $slot_id, $salle, $year_id]);
        return ['ok' => $ok, 'error' => null];
    }

    /**
     * Supprimer un créneau
     */
    public function deleteSlotFromSchedule($class_id, $day, $slot_id, $year_id)
    {
        $stmt = $this->con->prepare(
            "DELETE FROM schedule_tb WHERE class_id=? AND day=? AND slot_id=? AND year_id=?"
        );
        return $stmt->execute([$class_id, $day, $slot_id, $year_id]);
    }

    /**
     * Statistiques : nb heures par matière pour une classe
     */
    public function getHoursBySubject($class_id, $year_id)
    {
        $stmt = $this->con->prepare(
            "SELECT c.name AS course, COUNT(*) AS nb_heures
             FROM schedule_tb s
             JOIN course_tb c ON c.id=s.course_tb_id
             WHERE s.class_id=? AND s.year_id=?
             GROUP BY c.id ORDER BY nb_heures DESC"
        );
        $stmt->execute([$class_id, $year_id]);
        return $stmt->fetchAll();
    }

    /**
     * Charge horaire d'un enseignant (nb heures/semaine)
     */
    // ── Calcul heures réelles par enseignant (à utiliser dans le tableau des charges)
// Remplacer getTeacherWorkload() dans la classe Schedule par cette version précise :

    public function getTeacherWorkload($year_id)
    {
        // Récupérer tous les créneaux occupés avec leur durée réelle
        $sql = "SELECT t.id, t.name, t.short,
                   FLOOR(SUM(TIME_TO_SEC(TIMEDIFF(ts.end_time, ts.start_time))) / 3600) AS heures,
                   MOD(SUM(TIME_TO_SEC(TIMEDIFF(ts.end_time, ts.start_time))) / 60, 60) AS minutes,
                   SUM(TIME_TO_SEC(TIMEDIFF(ts.end_time, ts.start_time)) / 60) AS total_minutes
            FROM teacher_tb t
            LEFT JOIN schedule_tb s  ON s.teacher_id = t.id AND s.year_id = ?
            LEFT JOIN time_slot_tb ts ON ts.id = s.slot_id
            WHERE t.active = 1
            GROUP BY t.id
            ORDER BY total_minutes DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$year_id]);
        return $stmt->fetchAll();
    }
}