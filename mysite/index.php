<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Document</title>
</head>

<body>
    <main>
        <form action="includes/formhandler.php" method="post">
            <label for="firstname">FirstName?</label>
            <input required type="text" name="firstname" id="firstname" placeholder="Firstname...">

            <label for="lastname">Lastname?</label>
            <input required type="text" name="lastname" id="lastname" placeholder="Lastname...">

            <label for="favouritepet">Favourite Pet?</label>
            <select name="favouritepet" id="favouritepet">
                <option value="none">none</option>
                <option value="dog">dog</option>
                <option value="cat">cat</option>
                <option value="hamster">hamster</option>
            </select>
            <button type="submit" name="submit">Submit</button>
        </form>
    </main>
    <pre>

        <?php echo "</br>";
        echo strlen("Hello world!");
        echo "</br>";
        echo str_word_count("Hello world!");
        echo "</br>";
        $txt = "I really love PHP!";
        echo "$txt</br>";
        var_dump(str_contains($txt, "love"));
        echo "</br>";
        var_dump(str_contains($txt, "hate"));
        echo "</br>";
        $x = "Hello World!";
        echo strtoupper($x);
        echo "</br>";
        echo strtolower($x);
        echo "</br>";
        $x = "Hello World!";
        echo str_replace("World", "Jolly", $x);
        echo "</br>";
        $x = "Hello World!";
        echo strrev($x);
        echo "</br>";
        $x = "    Hello World! ";
        echo trim("trim, $x");
        echo "</br>";
        $x = "Hello lovely World!";
        $y = explode(" ", $x);

        //Use print_r() to display the result
        print_r($y);
        echo "</br>";
        $x = "Hello";
        $y = "World";
        $z = $x . $y;
        echo "concat, $z";
        echo "</br>";
        $x = "Hello World!";
        echo substr($x, 6, 5);
        echo "</br>";
        $x = "Hello World!";
        echo substr($x, 6);
        echo "</br>";
        $x = "Hello World!";
        echo substr($x, -5, 3);
        echo "</br>";

        $x = "Hi, how are you?";
        echo substr($x, 5, -3);
        echo "</br>";
        $x = "We are the so-called \"Vikings\" from the north.";
        echo $x;
        echo "</br>";
        $x = 5985;
        var_dump(is_numeric($x));
        echo "</br>";
        $x = "5985";
        var_dump(is_numeric($x));
        echo "</br>";
        $x = "59.85" + 100;
        var_dump(is_numeric($x));
        echo "</br>";
        $x = "Hello";
        var_dump(is_numeric($x));
        $a = 5;       // Integer
        $b = 5.34;    // Float
        $c = "hello"; // String
        $d = true;    // Boolean
        $e = NULL;    // NULL
        
        $a = (string) $a;
        $b = (string) $b;
        $c = (string) $c;
        $d = (string) $d;
        $e = (string) $e;

        // Use var_dump() to verify the data type
        var_dump($a);
        var_dump($b);
        var_dump($c);
        var_dump($d);
        var_dump($e);

        $a = 5;       // Integer
        $b = 5.34;    // Float
        $c = "25 km"; // String
        $d = "km 25"; // String
        $e = "hello"; // String
        $f = true;    // Boolean
        $g = NULL;    // NULL
        
        $a = (float) $a;
        $b = (float) $b;
        $c = (float) $c;
        $d = (float) $d;
        $e = (float) $e;
        $f = (float) $f;
        $g = (float) $g;

        // Use var_dump() to verify the data type
        var_dump($a);
        var_dump($b);
        var_dump($c);
        var_dump($d);
        var_dump($e);
        var_dump($f);
        var_dump($g);
        define("CARS", array("Volvo", "BMW", "Toyota"));
        echo CARS[0];
        echo "<br>";

        // Using const
        const ANIMALS = array("Cat", "Dog", "Horse");
        echo ANIMALS[1];
        class Fruits
        {
            public function myValue()
            {
                return __CLASS__;
            }
        }
        $kiwi = new Fruits();
        echo $kiwi->myValue();

        echo __DIR__;

        echo __FILE__;

        function myMessage()
        {
            return __FUNCTION__;
        }
        echo myMessage();

        echo __LINE__;
        $x = 5;
        $y = 10;

        echo ($x <=> $y);
        echo $_SERVER['SERVER_ADDR'];
        ?></pre>
</body>
</body>

</html>