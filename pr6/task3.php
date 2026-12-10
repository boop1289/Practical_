<?php
header("Content-Type: text/html; charset=UTF-8");
class Employee {
    protected string $name;
    protected float $salary;

    public function __construct(string $name, float $salary) {
        $this->name = $name;
        $this->salary = $salary;
    }
    public function getInfo(): string {
        return "Имя: {$this->name}, зарплата: {$this->salary} руб.";
    }
}
class Manager extends Employee {
    private string $department;

    public function __construct(string $name, float $salary, string $department) {
        $this->department = $department;
        parent::__construct($name, $salary);
    }
    public function getInfo(): string {
        return parent::getInfo() . ", отдел: {$this->department}";
    }
    public function __destruct() {
        echo "Менеджер {$this->name} освобождён от должности<br>";
    }
}
$employees = [new Employee('Иван', 40000), new Manager('Анна', 60000, 'Продажи'), new Employee('Олег', 45000)];
foreach ($employees as $employee) {
    echo $employee->getInfo() . '<br>';
}
