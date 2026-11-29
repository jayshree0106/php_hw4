<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $eid=$_POST['id'];
    $ename=$_POST['name'];
    $dept=$_POST['dept'];
    $designation=$_POST['desn'];
    $salary=$_POST['salary'];
    $dob=$_POST['dob'];
    $email=$_POST['email'];

    $sql=$conn->prepare('insert into employee values(?,?,?,?,?,?,?)');
    $sql->bind_param('isssdss',$eid,$ename,$dept,$designation,$salary,$dob,$email);
    if($sql->execute()){
        echo 'data inserted';
    }
    else{
        echo 'error';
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
          <h3>Insert The Data</h3>
        </header>
        <main>
            <div
                class="container"
            >
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="" class="form-label">ID</label>
                    <input
                        type="number"
                        class="form-control"
                        name="id"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                  
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Department</label>
                    <input
                        type="text"
                        class="form-control"
                        name="dept"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Designation</label>
                    <input
                        type="text"
                        class="form-control"
                        name="desn"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Salary</label>
                    <input
                        type="number"
                        class="form-control"
                        name="salary"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Joining Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="dob"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                   
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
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
