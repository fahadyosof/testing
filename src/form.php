
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-6"> 

    <div class="max-w-6xl mx-auto">

        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            Product Management
        </h1>

        <!-- PRODUCT FORM -->
        <div class="bg-white p-6 rounded-xl shadow mb-8">

            <h2 class="text-xl font-semibold mb-5">
                <?php echo $editData ? 'Update Product' : 'Add New Product'; ?>
            </h2>

            <form action="index.php" method="POST">

                <?php if ($editData): ?>
                    <input type="hidden" name="id"
                           value="<?php echo $editData['id']; ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <div>
                        <label class="block text-gray-700 mb-2">
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            required
                            value="<?php echo htmlspecialchars($editData['name'] ?? ''); ?>"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Enter product name"
                        >
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2">
                            Product Price
                        </label>

                        <input
                            type="number"
                            name="price"
                            step="0.01"
                            required
                            value="<?php echo htmlspecialchars($editData['price'] ?? ''); ?>"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Enter price"
                        >
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2">
                            Product Stock
                        </label>

                        <input
                            type="number"
                            name="stock"
                            required
                            value="<?php echo htmlspecialchars($editData['stock'] ?? ''); ?>"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Enter stock"
                        >
                    </div>

                </div>

                <div class="mt-5 flex gap-3">

                    <?php if ($editData): ?>

                        <button
                            type="submit"
                            name="update"
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">
                            Update Product
                        </button>

                        <a href="index.php"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">
                            Cancel
                        </a>

                    <?php else: ?>

                        <button
                            type="submit"
                            name="insert"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                            Save Product
                        </button>

                    <?php endif; ?>

                </div>

            </form>

        </div>

        <!-- PRODUCT TABLE -->
        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="text-xl font-semibold mb-5">
                Product Records
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="p-4">ID</th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-4">
                                    <?php echo $row['id']; ?>
                                </td>

                                <td class="p-4">
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </td>

                                <td class="p-4">
                                    $<?php echo $row['price']; ?>
                                </td>

                                <td class="p-4">
                                    <?php echo $row['stock']; ?>
                                </td>

                                <td class="p-4 flex gap-3">

                                    <a
                                        href="index.php?edit=<?php echo $row['id']; ?>"
                                        class="text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="index.php" method="POST"
                                          onsubmit="return confirm('Delete this product?');">

                                        <input type="hidden" name="id"
                                               value="<?php echo $row['id']; ?>">

                                        <button
                                            type="submit"
                                            name="delete"
                                            class="text-red-600 hover:underline">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>
</html>
