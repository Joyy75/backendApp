<?php


require_once "./db_connect.php";

// Handle POST: update product
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["row_id"], $_POST["name"], $_POST["price"], $_POST["stock"])
) {
    $id = $_POST["row_id"];
    $name = $_POST["name"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];

    $sql = "UPDATE products SET name='$name',price=$price,stock=$stock WHERE id=$id";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        header("Location:product-create-list.php");
        exit;
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
    exit;
}

// Handle GET: show form
if (isset($_GET["row_id"])) {
    $id = $_GET["row_id"];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($result);
    if (!$product) {
        echo "Product not found.";
        exit;
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Edit Product</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 flex items-center justify-center min-h-screen">
        <form method="post" class="bg-red-200 p-8 rounded-lg shadow-md w-full max-w-md">
            <input type="hidden" name="row_id" value="<?php echo $product['id']; ?>">
            <div class="mb-4">
                <label class="block mb-1 font-bold" for="name">Name:</label>
                <input class="py-2 px-3 block w-full border border-gray-300 rounded focus:border-blue-500 focus:ring focus:ring-blue-200" type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-bold" for="price">Price:</label>
                <input class="py-2 px-3 block w-full border border-gray-300 rounded focus:border-blue-500 focus:ring focus:ring-blue-200" type="number" id="price" name="price" value="<?php echo $product['price']; ?>">
            </div>
            <div class="mb-6">
                <label class="block mb-1 font-bold" for="stock">Stock:</label>
                <input class="py-2 px-3 block w-full border border-gray-300 rounded focus:border-blue-500 focus:ring focus:ring-blue-200" type="number" id="stock" name="stock" value="<?php echo $product['stock']; ?>">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">Update</button>
        </form>
    </body>
    </html>
    <?php
    exit;
}

echo "Invalid request or missing data.";