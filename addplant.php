<?php
include "db.php";
session_start();
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $plantname=$_POST["plantname"];
    $botanicalname=$_POST["botanicalname"];
    $category=$_POST["category"];
    $selling_price=$_POST["sellingprice"];
    $quantity=$_POST["quantity"];
    $sun_requirement=$_POST["sunrequirement"];
    $
    $
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <div
                class="container"
            >
                <form action="" method="post">
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="plantname"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Plant Name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="botanicalname"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Botanical Name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="categry"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Category</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="number"
                            class="form-control"
                            name="sellingprice"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Selling Price</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="number"
                            class="form-control"
                            name="quantity"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Availabke Quantity</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="sunrequirement"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Sunlight Requirement</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="waterfrequency"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Water Frequency</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input
                            type="email"
                            class="form-control"
                            name="supplieremail"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Supplier Email</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input
                            type="date"
                            class="form-control"
                            name="adddate"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">
                            Added Date
                        </label>
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
