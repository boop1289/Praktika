<?php
// Розенберг Денис, ИС-381
header('Content-Type: text/html; charset=utf-8');
class Employee {
    public function __construct(protected string $name, protected float $salary) {}
    public function getInfo(): string {
        return "Имя: {$this->name}, зарплата: {$this->salary} руб.";
    }
}
class Manager extends Employee {
    public function __construct(string $name, float $salary, private string $department) {
        parent::__construct($name, $salary);
    }
    public function getInfo(): string {
        return parent::getInfo() . ", отдел: {$this->department}";
    }
    public function __destruct() {
        echo "Менеджер {$this->name} освобождён от должности<br>";
    }
}
$employees = [
    new Employee('Иван', 45000),
    new Manager('Анна', 65000, 'Продажи'),
    new Employee('Денис', 50000)
];
foreach ($employees as $employee) {
    echo $employee->getInfo() . '<br>';
}
unset($employee);
