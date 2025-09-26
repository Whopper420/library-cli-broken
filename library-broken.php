<?php

$continue = true;
$books = [
    1 => [
        'title' => 'The Great Gatsby',
        'author' => 'F. Scott Fitzgerald',
        'status' => 'avalable',
    ],
    2 => [
        'title' => '1984',
        'author' => 'George Orwell',
        'status' => 'avalable',
    ],
    3 => [
        'title' => 'Pride and Prejudice',
        'author' => 'Jane Austen',
        'status' => 'avalable',
    ],
];

// require_once('Book.php');
// $books = new Books($id, $books['title'], $books['author'], $books['status']);

function addBook(&$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $status = "avalable";
    $books[] = ['title' => $title, 'author' => $author, 'status' => $status];
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

function displayBook($id, $book) {
    echo "ID: {$id} // Title: ". $book['title'] . " // Author: " . $book['author']. "// Status: " . $book['status'] . "\n\n";
}

function displayall($books) {
    foreach ($books as $id => $book) {
                displayBook($id, $book);
            }
}

function setstatus(&$books) {
    $id = readline("Enter book ID you want to change status: ");
    echo "1 - avalable\n";
    echo "2 - not avalable\n\n";
    $c = readline();
    switch ($c) {
        case 1:
            $status = "avalable";
            break;
        case 2:
            $status = "not avalable";
            break;
    }
    $books[$id]['status'] = $status;
}

echo "\n\nWelcome to the Library\n";

do {
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "5 - quit\n";
    echo "6 - change status\n\n";
    $choice = readline();

    switch ($choice) {
        case 1:
            displayall($books);
            break;
        case 2:
            $id = readline("Enter book id: ");
            displayBook($id, $books[$id]);
            break;
        case 3:
            addBook($books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 5:
            echo "Goodbye!\n";
            $continue = false;
            break;
        case 6:
            setstatus($books);
            break;
        case 13:
            print_r($books); // hidden option to see full $books content
            break;
        default:
            echo "Invalid choice\n";
    };

} while ($continue == true);