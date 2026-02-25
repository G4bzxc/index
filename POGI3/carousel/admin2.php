<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        @import url();

:root {
    --blue:#2980b9;
    --red:tomato;
    --orange:orange;
    --black:#333;
    --white:white;
    --bg-color:#eee;
    --dark-bg:rgba(0,0,0,.7);
    --box-shadow:0.5rem 1rem rgba(0,0,0,.1);
    --border:1rem solid gray;
}

* {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    outline: none;
    border: none;
    text-decoration: none;
    text-transform: capitalize;
}

html {
    font-size: 62.5%;
    overflow-x: hidden;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

section {
    padding: 2rem;
}

.btn, .option-btn, .delete-btn {
    display: block;
    width: 100%;
    text-align: center;
    background-color: var(--blue);
    color: var(--white);
    font-size: 1.7rem;
    padding: 1.2rem 3rem;
    border-radius: 5rem;
    cursor: pointer;
    margin-top: 1rem;
}

.btn:hover, .option-btn:hover, .delete-btn:hover {
    background-color: var(--black);
}

.option-btn {
    background-color: var(--black);
}

.delete-btn {
    margin-top: 0;
    background-color: var(--red);
}

.header {
    background-color: var(--blue);
    position: sticky;
    top: 0;
    left: 0;
    z-index: 1000;
}

.header .flex {
    display: flex;
    align-items: center;
    padding: 1.5rem 2rem;
    max-width: 1200px;
    margin: 0 auto;
}

.header .flex .logo {
    margin-right: auto;
    font-size: 2.5rem;
    color: var(--white);
}

.header .flex .navbar a {
    margin-left: 2rem;
    font-size: 2rem;
    color: var(--white);
}
.header .flex .navbar a:hover {
    color: yellow;
}

.header .flex .cart {
    margin-left: 2rem;
    font-size: 2rem;
    color: var(--white);
}

.header .flex .cart:hover {
    color: yellow;
}

.header .flex .cart span {
    padding: .1rem .5rem;
    border-radius: .5rem;
    background-color: var(--white);
    color: var(--blue);
    font-size: .2rem;
}

#menu-btn {
    margin-left: 2rem;
    font-size: 3rem;
    cursor: pointer;
    color: var(--white);
    display: none;
}

.add-product-form {
    max-width: 50rem;
    background-color: var(--bg-color);
    border-radius: 5rem;
    padding: 2rem;
    margin:0 auto;
    margin-top: 2rem;
}

.add-product-form h3 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: var(--black);
    text-transform: uppercase;
    text-align: center;
}

.add-product-form .box {
    text-transform: none;
    padding: 1.2rem 1.4rem;
    font-size: 1.7rem;
    color: var(--black);
    border-radius: 5rem;
    background-color: var(--white);
    margin: 1rem 0;
    width: 100%;
}

/* media queries */

@media (max-width:1200px) {

}

@media (max-width:991px) {

    html {
        font-size: 55%;
    }
}

.cart {
    background-color: var(--blue);
    position: sticky;
    top: 0;
    left: 0;
    z-index: 1000;
}

.cart-count {
  background-color: #e63946;
  color: #fff;
  font-size: 12px;
  font-weight: bold;
  padding: 2px 6px;
  border-radius: 50%;
  margin-left: 6px;
  vertical-align: top;
}

    </style>
</head>

<body>

    <form action="G.php" method="POST" enctype="multipart/form-data">
        <h2>Add Product</h2>

        <input type="text" name="id" placeholder="Product ID" class="box" required>

        <input type="number" name="name" placeholder="Enter product name" class="box" required>

        <label for="file-upload" class="custom-file">Upload Image</label>
        <input id="file-upload" type="hidden">

        <input type="number" name="p_name" placeholder="Price" class="box" required>

        <input type="stocks" name="p_name" placeholder="Stocks" class="box" required>

        <input type="submit" value="Add product" name="add_product" class="btn">
    </form>

</body>
</html>
