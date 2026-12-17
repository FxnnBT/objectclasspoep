<?php

class Cat
{
    private string $_type;
    private string $name;
    private string $age;
    private string $breed;
    private string $color;
    private string $weight;

    public function __construct(string $name, string $age, string $breed, string $color, string $weight)
    {
        $this->name = $name;
        $this->age = $age;
        $this->breed = $breed;
        $this->color = $color;
        $this->weight = $weight;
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
    new Cat("Minoes", "3", "Europese korthaar", "grijs", "4.2 kg"),
    new Cat("Simba", "5", "Britse korthaar", "oranje", "5.5 kg"),
    new Cat("Koen", "4", "Manx", "zwart", "10,3 kg")

];

$result = getCategories($cats);
$kip = "";
print_r($result);
echo "welke kip zie je?";
readline($kip);

if ($kip = "kip") {
    $cats = [
        new Cat("kip", "3", "Europese korthaar", "grijs", "4.2 kg"),
        new Cat("Simba", "5", "Britse korthaar", "oranje", "5.5 kg"),
        new Cat("Koen", "4", "Manx", "zwart", "10,3 kg")
    ];
}
print_r($result);

?>