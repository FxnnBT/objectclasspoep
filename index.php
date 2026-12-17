<?php

class Cat
{
    private string $_type;
    private string $name;
    private string $age;
    private string $breed;
    private string $color;
    private string $weight;
    public bool $hungry;
    public string $food;

    public function __construct(string $name, string $age, string $breed, string $color, string $weight, bool $hungry, string $food)
    {
        $this->name = $name;
        $this->age = $age;
        $this->breed = $breed;
        $this->color = $color;
        $this->weight = $weight;
        $this->hungry = $hungry;
        $this->food = $food;
    }
}

function getCategories(array $cats): array
{
    $result = [];

    foreach ($cats as $cat) {
        $result[] = $cat;
    }

    return $result;
}

$cats = [
    new Cat("Minoes", "3", "Europese korthaar", "grijs", "4.2 kg", 1, "kfc"),
    new Cat("Simba", "5", "Britse korthaar", "oranje", "5.5 kg", 0, "kfc"),
    new Cat("Koen", "4", "Manx", "zwart", "10,3 kg", 1, "kfc")

];

$result = getCategories($cats);
$kip = "";
print_r($result);
echo "welke kip zie je?";
readline($kip);

if ($kip = "kip") {
    $cats = [
        new Cat("kip", "3", "Europese korthaar", "grijs", "4.2 kg",  0, "hfc"),
        new Cat("Simba", "5", "Britse korthaar", "oranje", "5.5 kg",  1, "kfc"),
        new Cat("Koen", "4", "Manx", "zwart", "10,3 kg",  0, "hfc")
    ];
}
print_r($result);

?>