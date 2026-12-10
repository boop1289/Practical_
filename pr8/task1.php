<?php
header("Content-Type: text/html; charset=UTF-8");
interface Shape {
    public function area(): float;
    public function perimeter(): float;
}
class Rectangle implements Shape {
    private float $a;
    private float $b;

    public function __construct(float $a, float $b) {
        $this->a = $a;
        $this->b = $b;
    }
    public function area(): float {
        return $this->a * $this->b;
    }
    public function perimeter(): float {
        return 2 * ($this->a + $this->b);
    }
}
class Circle implements Shape {
    private float $radius;

    public function __construct(float $radius) {
        $this->radius = $radius;
    }
    public function area(): float {
        return pi() * $this->radius * $this->radius;
    }
    public function perimeter(): float {
        return 2 * pi() * $this->radius;
    }
}
$shapes = [new Rectangle(3, 4), new Circle(2), new Rectangle(5, 6), new Circle(3)];
foreach ($shapes as $shape) {
    echo get_class($shape) . ': площадь = ' . round($shape->area(), 2) . ', периметр = ' . round($shape->perimeter(), 2) . '<br>';
}
