<?php 

$books = [
    [
        'title' => 'Dune',
        'author' => 'Frank Herbert',
        'genre' => 'Science Fiction',
        'price' => 29.99
    ],
     [
        'title' => 'The Silent Forest',
        'author' => 'Lena Carter',
        'genre' => 'Mystery',
        'price' => 18.50
    ],
    [
        'title' => 'Moonlight Over Tokyo',
        'author' => 'Hiroshi Tanaka',
        'genre' => 'Romance',
        'price' => 22.99
    ],
    [
        'title' => 'Beyond the Horizon',
        'author' => 'Samuel Briggs',
        'genre' => 'Adventure',
        'price' => 25.00
    ],
    [
        'title' => 'The Quantum Paradox',
        'author' => 'Elena Volkov',
        'genre' => 'Science Fiction',
        'price' => 30.75
    ],
    [
        'title' => 'Whispers of the Ancients',
        'author' => 'Amina Farouk',
        'genre' => 'Historical Fiction',
        'price'=> 27.40
    ]
];

//part 2
function applyDiscounts(array &$books) {
    foreach ($books as &$book) {
        if($book['genre']=== "Science Fiction") {
            $book['price']*= 0.9; //discount 10%
        };
    }
}

//check!
applyDiscounts($books);
// print_r($books);

//part 3: POST
switch ($_SERVER["REQUEST_METHOD"]) {
    case "POST":
    switch(basename($_SERVER["PATH_INFO"])) {
        case "input": //lower case
            if(isset($_REQUEST["title"]) && isset($_REQUEST["author"]) && isset($_REQUEST["genre"])&& isset($_REQUEST["price"])) {

            $title = $_REQUEST["title"];
            $author = $_REQUEST["author"];
            $genre = $_REQUEST["genre"];
            $price = $_REQUEST["price"];

            $addBooks = [
                'title' => $title,
                'author'=> $author,
                'genre'=> $genre,
                'price' => $price
            ];

            $books[] =$addBooks;
            applyDiscounts($books);

            //(fopen / fwrite) ///study!!!!!!!
            date_default_timezone_set("America/Vancouver");

            $timestamp = date("Y-m-d H:i:s", $_SERVER["REQUEST_TIME"]);
            $ip = $_SERVER["REMOTE_ADDR"];
            $ua = $_SERVER["HTTP_USER_AGENT"];

            $logLine = "[$timestamp] IP: $ip | UA: $ua | Added book: \"$title\" ($genre, $price)\n";

            // (a: append)
            $logFile = fopen("bookstore_log.txt", "a");

            fwrite($logFile, $logLine);
            fclose($logFile);
            // print_r($books); //check

            // //4. Total Price Calculation 
            // $totalPrice = 0;
            // foreach ($books as $book) {
            //     $totalPrice += $book ["price"];//not books book!
            // }
            // echo "Total price ahter discount : $$totalPrice "; ==> move to bottom
        } else {
            echo "write correct input";
        }
    } //break;
}
//caculate again
$totalPrice = 0; 
foreach ($books as $book) {
    $totalPrice += $book["price"];
}
?>
<!--part 5 -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Online Bookstore</title>
</head>
<body>

<h2>Book List</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Price (After Discount)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td><?= htmlspecialchars($book['genre']) ?></td>
                <td>$<?= number_format($book['price'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br>

<h2>Add a New Book</h2>
<form method="POST" action="index.php/input">
   <input type="text" name="title" placeholder="Enter book title">
   <input type="text" name="author" placeholder="Enter author name">
   <input type="text" name="genre" placeholder="e.g. Science Fiction">
   <input type="number" name="price" placeholder="e.g. 19.99">
   <button type="submit">Add Book</button>
</form>

<br>
<!--part 6-->
<h2>Server Info & Timestamp</h2>
<?php
$requestTime = date("Y-m-d H:i:s", $_SERVER["REQUEST_TIME"]);
$ip = $_SERVER["REMOTE_ADDR"];
$userAgent = $_SERVER["HTTP_USER_AGENT"];
?>

<p>Request time: <?= $requestTime ?></p>
<p>IP: <?= $ip ?></p>
<p>User agent: <?= htmlspecialchars($userAgent) ?></p>

<br>

<h3>
    Total Price After Discount: 
    $<?= number_format($totalPrice, 2) ?>
</h3>

</body>
</html>

