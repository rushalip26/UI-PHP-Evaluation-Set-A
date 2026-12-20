<?php
include "db.php";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
   $fullname=$_POST["fullname"];
   $email=$_POST["email"];
   $password=password_hash($_POST["password"],PASSWORD_BCRYPT);
   $phone=$_POST["phone"];
   $dob=$_POST["dob"];
   $address=$_POST["address"];
   $city=$_POST["city"];
   $acc_type=$_POST["acc_type"];
   $pre_contact=$_POST["pre_contact"];
   $sql=$conn->prepare("insert into users(fullname,email,password,phone,dob,address,city,acc_type,pre_contact) values (?,?,?,?,?,?,?,?,?)");
   $sql->bind_param("sssiisssi",$fullname,$email,$password,$phone,$dob,$address,$city,$acc_type,$pre_contact);
   if ($sql->execute()) {
    header("Location:login.php");
   }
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
            <center><h2>GreenLeaf - Register Here!!!</h2></center>
            <div
                class="container col-6 mt-4 p-4 border rounded shadow"
            >
                <form action="" method="POST">
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="fullname"
                            id="fullname"
                            placeholder=""
                        />
                        <label for="fullname">Full Name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="email"
                            id="email"
                            placeholder=""
                        />
                        <label for="email">Email</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="password"
                            id="password"
                            placeholder=""
                        />
                        <label for="password">Password</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="password"
                            class="form-control"
                            name="phone"
                            id="phone"
                            placeholder=""
                        />
                        <label for="phone">Phone Number</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="date"
                            class="form-control"
                            name="dob"
                            id="dob"
                            placeholder=""
                        />
                        <label for="dob">DOB</label>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <textarea class="form-control" name="address" id="" rows="3"></textarea>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id="city"
                            placeholder=""
                        />
                        <label for="city">City</label>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Account Type</label>
                        <select
                            class="form-select form-select-md"
                            name=""
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="">Customer</option>
                            <option value="">Staff</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Preferred Contact</label>
                        <select
                            class="form-select form-select-md"
                            name=""
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="">Email</option>
                            <option value="">Phone</option>
                            <option value="">SMS</option>
                        </select>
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
