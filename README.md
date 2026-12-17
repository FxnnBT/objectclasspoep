# objectclasspoep

In index.php daar zie ik:

Een class genaamd `cat`. Daar woorden paar er paar properties aangemaakt.
Dit zijn de properties die ik heb toegevoegd:
```php
    public bool $hungry;
    public string $food;
```

Ook woorden de properties door een constructor verwerkt.
Dit zijn de properties die ik heb toegevoegd:
```php
    public function __construct(bool $hungry, string $food)
    {
        $this->hungry = $hungry;
        $this->food = $food;
    }
```