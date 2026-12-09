<?php
class Person
{
    protected $name;
    protected $age;

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function getAge()
    {
        return $this->age;
    }

    public function setAge($age)
    {
        $this->age = $age;
    }
}



class Student extends Person
{
    private $course;
    private $grade;

    public function getCourse()
    {
        return $this->course;
    }

    public function setCourse($course)
    {
        $this->course = $course;
    }

    public function getGrade()
    {
        return $this->grade;
    }

    public function setGrade($grade)
    {
        $this->grade = $grade;
    }
}

$student = new Student();
$student->setName('Ana López');
$student->setAge(20);
$student->setCourse('2 DAW');
$student->setGrade(8);




echo "Nombre:  " . $student->getName() . "<br>";
echo "Edad: " . $student->getAge() . "<br>";
echo "Curso: " . $student->getCourse() . "<br>";
echo " Grado: " . $student->getGrade() . "<br>";
