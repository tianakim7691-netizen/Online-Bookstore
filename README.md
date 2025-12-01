# Online Bookstore – PHP Coursework 1
Variables, strings, arrays (indexed + associative)
Functions and parameters (including pass-by-reference)
Conditionals (if / else)
Loops
Superglobals ($_POST, $_SERVER)
Date & time
File handling (write/append)


### 1. Book Inventory  
Books are stored in an array of associative arrays.  
Each book includes: `title`, `author`, `genre`, and `price`.

### 2. Discount Logic  
A function applies a 10% discount to books in the Science Fiction genre.  
The function uses pass-by-reference to update the original array.

### 3. Add a New Book (POST Form)  
A simple HTML form allows users to add a new book.  
When submitted:
- Input is checked (no empty fields, price numeric)
- The new book is added to the inventory
- Discounts are applied again
- The action is logged into bookstore_log.txt

### 4. Total Price  
The script calculates the total price of all books after discount using a loop.

### 5. Server Information  
The page displays:
- Current timestamp  
- User IP address  
- User agent string  

### 6. File Logging  
Every time a new book is added, a log entry is written to `bookstore_log.txt` including:
- Timestamp  
- IP address  
- User agent  
- Book information  

### 7. Nonrepudiation Essay  
A short written explanation about nonrepudiation and its relevance to online systems.  
Stored in: `nonrepudiation_essay.txt`


=========================


### Algorithm

1. Set up the book inventory

    1) create a $books array.
    2) Each book has title, author, genre, and price.
    3) starting inventory for the bookstore.


2. Create the discount function
    1) make a function called applyDiscounts().
    2) It receives the books array by reference.
    3) loop through each book.
    4) If a book’s genre is "Science Fiction", than reduce its price by 10% (price * 0.9).

3. Handle POST request when a user adds a book

    1) When the form sends data through POST, check if $_SERVER["REQUEST_METHOD"] is "POST".
    2) check if PATH_INFO is /input.
    3) make sure all fields are entered: title, author, genre, price.
    4) If everything is valid, I create a new book array.
    5) push the new book into the $books array.
    6) then, run applyDiscounts() again so the new book also gets a discount if needed.

4. Write a log entry

    1) Every time a book is added, collect: timestamp, IP address, user agent //easy part
    2) open bookstore_log.txt in append ("a") mode.

5. Calculate the total price

    1) set $totalPrice = 0.
    2) loop through $books again.
    3) add all the prices together.


6. Display everything with HTML

    1) show the book list in an HTML table.
    2) Each row shows the title, author, genre, and discounted price.

7. Add add a new book form! alomost forgot
